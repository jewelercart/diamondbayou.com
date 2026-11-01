<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Cron_odoo_csv
 *
 * Downloads vendor CSVs from https://odoo.jbetadev.com/export and imports
 * them into the Diamond Bayou filtered product tables so admin "Copy" pages
 * and the public site show updated inventory.
 *
 * Cron (HTTP):
 *   curl -X POST "https://demo.diamondbayou.com/cron_odoo_csv/run" \
 *     -H "X-Cron-Secret: YOUR_SECRET" -F "vendor=all"
 *
 * Cron (CLI, from app root):
 *   php index.php cron_odoo_csv run
 *   php index.php cron_odoo_csv run stuller
 *
 * Shell wrapper: scripts/odoo_csv_sync_cron.sh
 */
class Cron_odoo_csv extends CI_Controller
{
    /** @var string */
    private $log_dir;

    /** @var string */
    private $download_dir;

    /** @var string */
    private $run_log;

    /**
     * How long a cached CSV on disk is trusted before a run forces a fresh
     * download instead of reusing it. Sync cadence is weekly (confirmed in
     * application/logs/odoo_cron/ — runs land 7 days apart); 6 days leaves a
     * one-day buffer so same-week manual re-runs still reuse the file they
     * just fetched instead of re-pulling a multi-GB CSV, while every real
     * weekly cron cycle is guaranteed to see the cached copy as stale and
     * pull fresh data. Without this, "Reusing existing CSV" reused the same
     * file forever once first downloaded — vendor CSVs never actually
     * refreshed on any run that didn't pass csv_path/force_download.
     */
    private $csv_max_age_seconds = 518400; // 6 days

    /** Workbook-approved family prefixes allowed through blank-carat guard. */
    private $ring_builder_family_prefixes = array();

    /** Vendor key => config */
    private $vendors = array(
        'diamond-jewelry' => array(
            'name'       => 'Lab Jewelry',
            'csv_url'    => 'https://odoo.jbetadev.com/export/diamond-jewelry-full.csv',
            'import_url' => 'https://www.diamondbayou.com/lab_jewelry_admin/listing?pc=tpj&cp=tpj23',
            'table'      => 'lab_jewelry_products',
            'type'       => 'lab_jewelry',
        ),
        'richard-cannon' => array(
            'name'       => 'Richard Cannon',
            'csv_url'    => 'https://odoo.jbetadev.com/export/richard-cannon-full.csv',
            'import_url' => 'https://www.diamondbayou.com/richard_cannon_admin/listing?pc=tpj&cp=tpd4',
            'table'      => 'filtered_richard_cannon_products_fixed',
            'type'       => 'richard_cannon',
        ),
        'urban-jewelry' => array(
            'name'       => 'Urban Jewelry',
            'csv_url'    => 'https://odoo.jbetadev.com/export/urban-jewelry-full.csv',
            'import_url' => 'https://www.diamondbayou.com/urban_jewelry_admin/listing?pc=tpj&cp=tpj22',
            'table'      => 'urban_jewelry',
            'type'       => 'urban_jewelry',
        ),
        'overnight' => array(
            'name'       => 'Overnight',
            'csv_url'    => 'https://odoo.jbetadev.com/export/overnight-full.csv',
            'import_url' => 'https://www.diamondbayou.com/overnight_mounting_admin/listing?pc=tpj&cp=tpj13',
            'table'      => 'overnight_mounting_api',
            'type'       => 'overnight',
        ),
        'overnight-china' => array(
            'name'       => 'Overnight China / Lab',
            'csv_url'    => 'https://odoo.jbetadev.com/export/overnight-china-full.csv',
            'import_url' => 'https://www.diamondbayou.com/odoo_cron_log/listing?pc=tpj&cp=tpj21',
            'table'      => 'overnight_china_lab_products',
            'type'       => 'overnight_china',
        ),
    );

    public function __construct()
    {
        parent::__construct();
        $this->load->database();

        // Allow long-running imports (Stuller CSV can be multi-GB)
        @ini_set('memory_limit', '1024M');
        @ini_set('max_execution_time', '0');
        @set_time_limit(0);

        $base = rtrim(config_item('base_path'), '/');
        if ($base === '' || $base === false) {
            $base = FCPATH;
        }

        $this->download_dir = $base . '/import/odoo';
        $this->log_dir      = APPPATH . 'logs/odoo_cron';

        if (!is_dir($this->download_dir)) {
            @mkdir($this->download_dir, 0755, true);
        }
        if (!is_dir($this->log_dir)) {
            @mkdir($this->log_dir, 0755, true);
        }

        $this->run_log = $this->log_dir . '/odoo_php_' . date('Y-m-d_His') . '.log';

        // Long cron runs: don't HTML-die on DB errors; keep queries out of memory
        if (isset($this->db) && is_object($this->db)) {
            $this->db->db_debug = false;
            if (property_exists($this->db, 'save_queries')) {
                $this->db->save_queries = false;
            }
        }

        $this->ensure_cron_history_table();
    }

    /**
     * Entry point for cron / shell script.
     * Optional URI segment or POST vendor=stuller|overnight|diamond|richard-cannon|all
     */
    public function run($vendor = 'all')
    {
        if (!$this->authorize()) {
            $this->respond(array('ok' => false, 'error' => 'Unauthorized'), 403);
            return;
        }

        $posted = $this->input->post('vendor');
        if (!empty($posted)) {
            $vendor = $posted;
        }
        $vendor = strtolower(trim((string) $vendor));
        if ($vendor === '' || $vendor === 'all') {
            $keys = array_keys($this->vendors);
        } elseif (isset($this->vendors[$vendor])) {
            $keys = array($vendor);
        } else {
            $this->respond(array('ok' => false, 'error' => 'Unknown vendor: ' . $vendor), 400);
            return;
        }

        $this->log('INFO', 'PHP Odoo CSV import started; vendors=' . implode(',', $keys));

        $batch_id = date('YmdHis') . '_' . substr(md5(uniqid('', true)), 0, 8);
        $results = array();
        foreach ($keys as $key) {
            // Isolate failures — one vendor must not stop the others
            try {
                $results[$key] = $this->process_vendor($key, $batch_id);
            } catch (Exception $e) {
                $this->log('ERROR', $key . ' exception: ' . $e->getMessage());
                $results[$key] = array(
                    'ok'       => false,
                    'download' => false,
                    'import'   => false,
                    'error'    => $e->getMessage(),
                );
            }
        }

        $ok = true;
        foreach ($results as $r) {
            if (empty($r['ok'])) {
                $ok = false;
                break;
            }
        }

        $this->log('INFO', 'PHP Odoo CSV import finished; ok=' . ($ok ? '1' : '0'));
        $this->respond(array(
            'ok'      => $ok,
            'status'  => $ok ? 'success' : 'partial_failure',
            'results' => $results,
            'log'     => $this->run_log,
        ), $ok ? 200 : 207);
    }

    /**
     * Download only (no DB import). Useful for testing connectivity.
     */
    public function download($vendor = 'all')
    {
        if (!$this->authorize()) {
            $this->respond(array('ok' => false, 'error' => 'Unauthorized'), 403);
            return;
        }

        $posted = $this->input->post('vendor');
        if (!empty($posted)) {
            $vendor = $posted;
        }
        $vendor = strtolower(trim((string) $vendor));
        $keys = ($vendor === '' || $vendor === 'all')
            ? array_keys($this->vendors)
            : (isset($this->vendors[$vendor]) ? array($vendor) : array());

        if (empty($keys)) {
            $this->respond(array('ok' => false, 'error' => 'Unknown vendor'), 400);
            return;
        }

        $results = array();
        foreach ($keys as $key) {
            try {
                $path = $this->download_vendor_csv($key);
                $results[$key] = array('ok' => true, 'file' => $path, 'bytes' => filesize($path));
            } catch (Exception $e) {
                $results[$key] = array('ok' => false, 'error' => $e->getMessage());
            }
        }

        $this->respond(array('ok' => true, 'results' => $results));
    }

    /**
     * Import a CSV already on disk (used by the shell script after download).
     * POST: vendor, csv_path (optional — defaults to import/odoo/{vendor}-full.csv)
     */
    public function import_file()
    {
        if (!$this->authorize()) {
            $this->respond(array('ok' => false, 'error' => 'Unauthorized'), 403);
            return;
        }

        $key = strtolower(trim((string) $this->input->post('vendor')));
        if (!isset($this->vendors[$key])) {
            $this->respond(array('ok' => false, 'error' => 'Unknown vendor'), 400);
            return;
        }

        $csv_path = $this->input->post('csv_path');
        if (empty($csv_path)) {
            $csv_path = $this->download_dir . '/' . $key . '-full.csv';
        }

        // Only allow files under the download dir (path traversal guard)
        $real_base = realpath($this->download_dir);
        $real_file = realpath($csv_path);
        if ($real_base === false || $real_file === false || strpos($real_file, $real_base) !== 0) {
            $this->respond(array('ok' => false, 'error' => 'Invalid csv_path'), 400);
            return;
        }

        if (!is_file($real_file) || filesize($real_file) < 1) {
            $this->log('ERROR', 'Missing CSV for ' . $key . ': ' . $real_file);
            $this->respond(array('ok' => false, 'error' => 'Missing CSV file', 'download' => false, 'import' => false), 404);
            return;
        }

        try {
            $this->ensure_db_alive(true);
            $this->ensure_cron_history_table();
            $batch_id = date('YmdHis') . '_' . substr(md5(uniqid('', true)), 0, 8);
            $log_id = $this->cron_history_start($key, $batch_id);
            $imported = $this->import_csv_into_table($key, $real_file);
            $this->cron_history_finish($log_id, true, $imported, null, true, true, $real_file);
            $this->respond(array(
                'ok'       => true,
                'status'   => 'success',
                'download' => true,
                'import'   => true,
                'rows'     => $imported,
                'table'    => $this->vendors[$key]['table'],
                'import_url' => $this->vendors[$key]['import_url'],
                'history_id' => $log_id,
            ));
        } catch (Exception $e) {
            if (isset($log_id) && $log_id > 0) {
                $this->cron_history_finish($log_id, false, 0, $e->getMessage(), true, false, isset($real_file) ? $real_file : null);
            }
            $this->log('ERROR', 'Import failed for ' . $key . ': ' . $e->getMessage());
            $this->respond(array('ok' => false, 'error' => $e->getMessage(), 'import' => false), 500);
        }
    }

    // -------------------------------------------------------------------------
    // Internals
    // -------------------------------------------------------------------------

    private function process_vendor($key, $batch_id = '')
    {
        $cfg = $this->vendors[$key];
        $this->log('INFO', 'Processing ' . $cfg['name'] . ' → ' . $cfg['import_url']);

        // History: start time as soon as vendor job begins
        $this->ensure_db_alive(true);
        $log_id = $this->cron_history_start($key, $batch_id);

        $result = array(
            'ok'         => false,
            'name'       => $cfg['name'],
            'import_url' => $cfg['import_url'],
            'table'      => $cfg['table'],
            'download'   => false,
            'import'     => false,
            'rows'       => 0,
            'file'       => null,
            'error'      => null,
            'history_id' => $log_id,
        );

        // Prefer path posted by shell script; otherwise reuse existing download; else download fresh
        $posted_path = $this->input->post('csv_path');
        $csv_file    = null;
        $force_dl    = (string) $this->input->post('force_download') === '1'
            || (is_cli() && in_array('--force-download', isset($_SERVER['argv']) ? $_SERVER['argv'] : array(), true));

        $default_csv = $this->download_dir . '/' . $key . '-full.csv';

        $cache_age = is_file($default_csv) ? (time() - filemtime($default_csv)) : null;
        $cache_fresh = $cache_age !== null && $cache_age < $this->csv_max_age_seconds;

        if (!empty($posted_path) && is_file($posted_path) && filesize($posted_path) > 0) {
            $csv_file = $posted_path;
            $this->log('INFO', 'Using provided CSV for ' . $cfg['name'] . ': ' . $csv_file);
            $result['download'] = true;
        } elseif (!$force_dl && is_file($default_csv) && filesize($default_csv) > 1000 && $cache_fresh) {
            $csv_file = $default_csv;
            $this->log('INFO', 'Reusing existing CSV for ' . $cfg['name'] . ': ' . $csv_file . ' (' . filesize($csv_file) . ' bytes, age ' . round($cache_age / 3600, 1) . 'h)');
            $result['download'] = true;
            $result['file'] = $csv_file;
        } else {
            if (is_file($default_csv) && !$cache_fresh && !$force_dl) {
                $this->log('INFO', 'Cached CSV for ' . $cfg['name'] . ' is stale (age ' . round($cache_age / 3600, 1) . 'h, max ' . round($this->csv_max_age_seconds / 3600, 1) . 'h) — downloading fresh');
            }
            try {
                $csv_file = $this->download_vendor_csv($key);
                $result['download'] = true;
                $result['file'] = $csv_file;
            } catch (Exception $e) {
                $result['error'] = 'download_failed: ' . $e->getMessage();
                $this->log('ERROR', 'Download failed for ' . $cfg['name'] . ': ' . $e->getMessage());
                $this->cron_history_finish($log_id, false, 0, $result['error'], false, false, null);
                return $result;
            }
        }

        try {
            // Long downloads (Stuller ~7GB) idle the MySQL connection → reconnect before import
            $this->ensure_db_alive(true);
            $rows = $this->import_csv_into_table($key, $csv_file);
            $result['import'] = true;
            $result['rows']   = $rows;
            $result['ok']     = true;
            $result['file']   = $csv_file;
            $this->log('INFO', 'Import SUCCESS for ' . $cfg['name'] . ': ' . $rows . ' rows → ' . $cfg['table']);
            $this->cron_history_finish($log_id, true, $rows, null, true, true, $csv_file);
        } catch (Exception $e) {
            $result['error'] = 'import_failed: ' . $e->getMessage();
            $this->log('ERROR', 'Import FAILED for ' . $cfg['name'] . ': ' . $e->getMessage());
            $this->cron_history_finish($log_id, false, 0, $result['error'], true, false, $csv_file);
        }

        return $result;
    }

    private function download_vendor_csv($key)
    {
        $cfg  = $this->vendors[$key];
        $dest = $this->download_dir . '/' . $key . '-full.csv';
        $tmp  = $dest . '.partial';

        $this->log('INFO', 'Downloading ' . $cfg['name'] . ' from ' . $cfg['csv_url']);

        $fp = fopen($tmp, 'wb');
        if ($fp === false) {
            throw new Exception('Cannot open temp file for writing: ' . $tmp);
        }

        $ch = curl_init($cfg['csv_url']);
        curl_setopt_array($ch, array(
            CURLOPT_FILE           => $fp,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 60,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FAILONERROR    => false,
            CURLOPT_USERAGENT      => 'DiamondBayou-OdooCron/1.0',
            CURLOPT_HTTPHEADER     => array('Accept: text/csv,*/*'),
        ));
        $ok       = curl_exec($ch);
        $http     = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_err = curl_error($ch);
        curl_close($ch);
        fclose($fp);

        if ($ok === false || $http !== 200) {
            @unlink($tmp);
            throw new Exception('HTTP ' . $http . ($curl_err ? ' / ' . $curl_err : ''));
        }

        if (!is_file($tmp) || filesize($tmp) < 10) {
            @unlink($tmp);
            throw new Exception('Downloaded file empty or missing');
        }

        // Sanity: CSV header should contain a comma
        $fh = fopen($tmp, 'rb');
        $header = $fh ? fgets($fh) : '';
        if ($fh) {
            fclose($fh);
        }
        if (strpos($header, ',') === false) {
            @unlink($tmp);
            throw new Exception('Response does not look like CSV');
        }

        if (!@rename($tmp, $dest)) {
            @unlink($tmp);
            throw new Exception('Failed to move download into place');
        }

        $this->log('INFO', 'Download SUCCESS for ' . $cfg['name'] . ': ' . $dest . ' (' . filesize($dest) . ' bytes)');
        return $dest;
    }

    /**
     * Simple import:
     *  1) CSV header missing in table → CREATE COLUMN
     *  2) TRUNCATE table (full CSV sync)
     *  3) Insert only rows with a valid unique key (skip blanks / dupes)
     *
     * Unique keys:
     *  overnight → entity_id + GemstoneCaratWeight1 (CSV: entity_id + GemstoneCaratWeight)
     *  stuller / richard_cannon / diamond → sku
     */
    private function import_csv_into_table($key, $csv_file)
    {
        $cfg   = $this->vendors[$key];
        $table = $cfg['table'];
        $type  = $cfg['type'];
        // Validate required pricing input before touching the live table.
        $price_lookup = $this->load_authoritative_prices($type);

        if (!is_readable($csv_file)) {
            throw new Exception('CSV not readable: ' . $csv_file);
        }

        // Fresh DB after long download / idle
        $this->ensure_db_alive(true);

        $fh = fopen($csv_file, 'rb');
        if ($fh === false) {
            throw new Exception('Cannot open CSV: ' . $csv_file);
        }

        $header = fgetcsv($fh);
        if ($header === false || count($header) < 2) {
            fclose($fh);
            throw new Exception('Invalid CSV header');
        }

        $cols = array();
        $csv_headers = array();
        foreach ($header as $i => $name) {
            $name = trim($name);
            if ($name === '') {
                continue;
            }
            $cols[$name] = $i;
            $csv_headers[] = $name;
        }

        $this->ensure_import_table($table);

        // Family fields drive one-card-per-design storefront listings.
        $extra = array('sku', 'family_key', 'family_prefix', 'family_first');
        if ($type === 'overnight') {
            $extra = array_merge($extra, array(
                'manufacturer_cost_raw', 'default_price_incl_shipping_cad',
                'list_web_price', 'online_profit', 'price_basis', 'price', 'priceRetail',
                'entity_id', 'GemstoneCaratWeight1',
                'GemstoneType1', 'NoOfGemstones1', 'GemstoneShape1',
                'GemstoneLotNo1', 'GemstoneLotCode1', 'GemstoneSettingLaborCode1',
                'GemstoneDimensions1', 'GemstoneQuality1', 'DiamondClarity1', 'AdditionalInfo1',
                'default_image_url', 'metaltypecolor',
                'image1', 'image2', 'image3', 'image4',
                'video1', 'video2', 'video3', 'video4',
            ));
        } elseif ($type === 'lab_jewelry') {
            $extra = array_merge($extra, array(
                'style_no', 'product_name', 'list_web_price', 'main_image_url',
                'image_gallery_urls', 'video_url',
                'category', 'sub_type', 'metal', 'karat',
                'manufacturer_cost_raw', 'default_price_incl_shipping_cad', 'online_profit',
            ));
        } elseif ($type === 'urban_jewelry') {
            $extra = array_merge($extra, array(
                'product_name', 'menu_category', 'style_sub_type', 'price',
                'default_price_incl_shipping_cad', 'list_web_price', 'price_basis',
                'default_metal_option', 'default_stone_type', 'price_variations_json', 'display_order',
                'image_main_url', 'image_gallery_urls', 'brand', 'gender',
                'metal_weight_grams', 'stone_weight_ct', 'stone_type',
                'stone_shape', 'stone_color', 'stone_clarity', 'is_enabled',
            ));
        }

        $created_cols = $this->ensure_table_columns_from_csv($table, $csv_headers, $extra);
        if (!empty($created_cols)) {
            $this->log('INFO', $table . ' created missing columns: ' . implode(', ', $created_cols));
        }

        // Legacy Lab tables can have short VARCHAR media columns. A complete
        // x_images JSON value is much longer and would be silently truncated.
        if ($type === 'lab_jewelry') {
            $this->ensure_media_column_capacity($table, array(
                'x_image_url', 'x_images', 'x_video',
                'main_image_url', 'image_gallery_urls', 'video_url',
            ));
        }

        $this->ensure_db_alive();
        $table_cols = $this->get_table_columns($table);
        if (empty($table_cols)) {
            fclose($fh);
            throw new Exception('Cannot read columns for table ' . $table);
        }

        if ($type === 'overnight') {
            $this->load_ring_builder_family_prefixes();
        }

        $unique_label = ($type === 'overnight')
            ? 'entity_id + GemstoneCaratWeight1'
            : 'sku';

        $this->ensure_db_alive();
        if (!$this->db_query_retry('TRUNCATE TABLE `' . str_replace('`', '``', $table) . '`')) {
            fclose($fh);
            $err = $this->db->error();
            throw new Exception('TRUNCATE failed for ' . $table . ': ' . (isset($err['message']) ? $err['message'] : 'unknown'));
        }
        $this->log('INFO', 'Truncated ' . $table . ' — unique key: ' . $unique_label);

        // Stuller is multi-GB: smaller batches + periodic reconnect; skip in-memory dedupe (uses too much RAM)
        $is_huge = ($type === 'stuller') || (filesize($csv_file) > 500 * 1024 * 1024);
        $batch_size = $is_huge ? 50 : 100;
        $dedupe = !$is_huge;

        $batch         = array();
        $inserted      = 0;
        $skipped_blank = 0;
        $skipped_dup   = 0;
        $seen          = array();
        $seen_families = array();
        $batches_since_ping = 0;
        $price_matched = 0;
        $price_missing = 0;

        while (($row = fgetcsv($fh)) !== false) {
            if ($this->row_is_empty($row)) {
                continue;
            }

            $data = $this->build_simple_row($type, $cols, $row, $table_cols);
            if ($data === null || empty($data)) {
                $skipped_blank++;
                continue;
            }

            $ukey = $this->row_unique_key($type, $data);
            if ($ukey === '') {
                $skipped_blank++;
                continue;
            }

            if ($dedupe) {
                if (isset($seen[$ukey])) {
                    $skipped_dup++;
                    continue;
                }
                $seen[$ukey] = true;
            }

            if (!empty($price_lookup)) {
                $sku_for_price = $this->row_sku($data, $type === 'urban_jewelry');
                if ($sku_for_price !== '' && isset($price_lookup[$sku_for_price])) {
                    $this->apply_authoritative_price($data, $table_cols, $price_lookup[$sku_for_price], $type);
                    $price_matched++;
                } else {
                    $price_missing++;
                }
            }

            $family = $this->product_family($type, $data);
            $data['family_prefix'] = $family['prefix'];
            $data['family_key'] = $family['key'];
            $data['family_first'] = isset($seen_families[$family['key']]) ? '0' : '1';
            $seen_families[$family['key']] = true;

            $batch[] = $data;
            if (count($batch) >= $batch_size) {
                $this->insert_batch_safe($table, $batch);
                $inserted += count($batch);
                $batch = array();
                $batches_since_ping++;
                if ($batches_since_ping >= 20) {
                    $this->ensure_db_alive();
                    $batches_since_ping = 0;
                    if ($inserted % 10000 < $batch_size) {
                        $this->log('INFO', $table . ' progress: inserted=' . $inserted);
                    }
                }
            }
        }
        fclose($fh);

        if (!empty($batch)) {
            $this->insert_batch_safe($table, $batch);
            $inserted += count($batch);
        }

        $this->log(
            'INFO',
            $table . ' import done: inserted=' . $inserted
            . ' skipped_blank_unique=' . $skipped_blank
            . ' skipped_duplicate=' . $skipped_dup
        );

        if (!empty($price_lookup)) {
            $this->log('INFO', $table . ' authoritative pricing: matched=' . $price_matched . ' missing=' . $price_missing);
            if ($price_matched === 0) {
                throw new Exception('Authoritative pricing file loaded but no SKU matched for ' . $cfg['name']);
            }
        }

        if ($inserted === 0) {
            throw new Exception(
                'Import produced zero rows for ' . $cfg['name']
                . ' (blank unique keys=' . $skipped_blank . ', duplicates=' . $skipped_dup . ')'
            );
        }

        // insert_batch() returning successfully only proves that the current
        // connection accepted each batch. Explicitly commit, reconnect, and
        // verify from a fresh connection before reporting SUCCESS. This also
        // protects CLI imports on hosts whose MySQL session has autocommit
        // disabled outside CodeIgniter.
        $safe_table = str_replace('`', '``', $table);
        $before_commit = $this->verified_table_count($safe_table);
        $this->log('INFO', $table . ' verification before COMMIT: ' . $before_commit);
        if (!$this->db_query_retry('COMMIT')) {
            throw new Exception('Could not commit imported rows for ' . $cfg['name']);
        }
        $after_commit = $this->verified_table_count($safe_table);
        $this->log('INFO', $table . ' verification after COMMIT: ' . $after_commit);

        // Filter / unique-key indexes for admin listing performance
        $this->ensure_filter_indexes($key, $table);

        $this->ensure_db_alive(true);
        $persisted = $this->verified_table_count($safe_table);
        $this->log('INFO', $table . ' persisted row verification: expected=' . $inserted . ' actual=' . $persisted);
        if ($persisted <= 0) {
            throw new Exception(
                'Import batches ran but no rows persisted for ' . $cfg['name']
                . '. Check CLI/web MySQL connection and autocommit configuration.'
            );
        }

        return $persisted;
    }

    private function verified_table_count($safe_table)
    {
        $verify_query = $this->db_query_retry("SELECT COUNT(*) AS cnt FROM `{$safe_table}`");
        if (!$verify_query || !$verify_query->num_rows()) {
            return 0;
        }
        $row = $verify_query->row_array();
        $identity_query = $this->db_query_retry('SELECT DATABASE() AS db_name, @@hostname AS db_host, CONNECTION_ID() AS connection_id');
        $identity = ($identity_query && $identity_query->num_rows()) ? $identity_query->row_array() : array();
        $this->log(
            'INFO',
            'DB verification target: host=' . (isset($identity['db_host']) ? $identity['db_host'] : '')
            . ' database=' . (isset($identity['db_name']) ? $identity['db_name'] : '')
            . ' connection=' . (isset($identity['connection_id']) ? $identity['connection_id'] : '')
        );
        return isset($row['cnt']) ? (int) $row['cnt'] : 0;
    }

    /** Load client-approved exact-SKU prices generated from the supplied workbooks. */
    private function load_authoritative_prices($type)
    {
        $files = array(
            'lab_jewelry' => FCPATH . 'import/pricing/lab-jewelry-prices.csv',
            'overnight' => FCPATH . 'import/pricing/overnight-prices.csv',
            'urban_jewelry' => FCPATH . 'import/pricing/urban-jewelry-prices.csv',
        );
        if (!isset($files[$type])) {
            return array();
        }
        $file = $files[$type];
        if (!is_readable($file)) {
            throw new Exception('Required authoritative pricing file not found: ' . $file);
        }
        $fh = fopen($file, 'rb');
        $header = $fh ? fgetcsv($fh) : false;
        if ($header === false) {
            if ($fh) { fclose($fh); }
            throw new Exception('Invalid authoritative pricing file: ' . $file);
        }
        $header = array_map('trim', $header);
        $lookup = array();
        while (($values = fgetcsv($fh)) !== false) {
            $record = array();
            foreach ($header as $i => $name) {
                $record[$name] = isset($values[$i]) ? trim((string) $values[$i]) : '';
            }
            $sku = isset($record['sku']) ? trim($record['sku']) : '';
            if ($type !== 'urban_jewelry') {
                $sku = strtoupper($sku);
            }
            if ($sku !== '') {
                $lookup[$sku] = $record;
            }
        }
        fclose($fh);
        $this->log('INFO', 'Loaded authoritative ' . $type . ' prices: ' . count($lookup));
        return $lookup;
    }

    private function row_sku($data, $preserve_case = false)
    {
        foreach (array('sku', 'SKU', 'style_no') as $name) {
            if (isset($data[$name]) && trim((string) $data[$name]) !== '') {
                $sku = trim((string) $data[$name]);
                return $preserve_case ? $sku : strtoupper($sku);
            }
        }
        return '';
    }

    private function apply_authoritative_price(&$data, $table_cols, $price, $type)
    {
        foreach (array('manufacturer_cost_raw', 'default_price_incl_shipping_cad', 'list_web_price', 'online_profit', 'price_basis') as $name) {
            if (isset($price[$name])) {
                $this->set_alias($data, $table_cols, $name, $price[$name]);
            }
        }
        if ($type === 'urban_jewelry') {
            foreach (array('default_metal_option', 'default_stone_type', 'price_variations_json', 'display_order') as $name) {
                if (isset($price[$name])) {
                    $this->set_alias($data, $table_cols, $name, $price[$name]);
                }
            }
            if (isset($price['list_web_price'])) {
                $this->set_alias($data, $table_cols, 'price', $price['list_web_price']);
            }
            // titles from the client's BOM workbook win over the supplier feed (only when filled in)
            if (isset($price['product_name']) && trim((string) $price['product_name']) !== '') {
                $this->set_alias($data, $table_cols, 'product_name', trim((string) $price['product_name']));
            }
        }
        // Retail-facing compatibility fields must contain retail, never supplier cost.
        if ($type === 'overnight' && isset($price['list_web_price'])) {
            $this->set_alias($data, $table_cols, 'price', $price['list_web_price']);
            $this->set_alias($data, $table_cols, 'priceRetail', $price['list_web_price']);
        }
    }

    /**
     * Create indexes used by admin filter dropdowns + unique keys.
     * Safe to re-run (skips if index already exists).
     */
    private function ensure_filter_indexes($vendor_key, $table)
    {
        $this->ensure_db_alive();

        // Vendor → columns that need indexes (filter + unique)
        $map = array(
            'overnight' => array(
                'entity_id', 'GemstoneCaratWeight1', 'GemstoneCaratWeight',
                'Category', 'categoryvalue', 'metalType', 'metalColor',
                'finishLevel', 'CenterShape', 'GemstoneType', 'GemstoneType1',
                'FingerSize', 'TotalDiamondWeight', 'sku', 'family_key', 'family_first',
            ),
            'diamond-jewelry' => array('sku', 'category_name', 'categ_id', 'family_key', 'family_first'),
            'urban-jewelry' => array('sku', 'Category', 'Sub_Type', 'family_key', 'family_first'),
            'overnight-china' => array('sku', 'Category', 'ProductClass', 'family_key', 'family_first'),
            'diamond' => array(
                'sku', 'category_name', 'Category', 'x_shape', 'Shape',
                'x_color_metal', 'Color_Metal', 'x_clarity', 'Clarity',
                'x_cut', 'Cut', 'x_polish', 'Polish', 'x_symmetry', 'Symmetry',
                'x_fluorescence', 'Fluorescence', 'x_lab', 'Lab',
                'x_country', 'x_eye_clean', 'x_availability',
                'x_carat', 'Carat', 'list_price',
            ),
            'richard-cannon' => array(
                'sku', 'category_name', 'Category', 'x_shape', 'Shape',
                'x_type', 'x_color_metal', 'Color_Metal', 'x_carat', 'Carat',
                'family_key', 'family_first',
            ),
            'stuller' => array(
                'sku', 'SKU', 'stuller_sku', 'name', 'Name',
                'stuller_category', 'Category',
                'stuller_group_description',
                'stuller_product_type',
                'stuller_center_stone_shape',
                'list_price', 'stuller_showcase_price',
                'stuller_merchandising_cat1', 'stuller_status',
                'stuller_quality_catalog_value',
            ),
        );

        if (!isset($map[$vendor_key])) {
            return;
        }

        $table_cols = $this->get_table_columns($table);
        if (empty($table_cols)) {
            return;
        }

        $existing_indexes = $this->get_table_index_columns($table);
        $safe_table = str_replace('`', '``', $table);
        $created = 0;

        foreach ($map[$vendor_key] as $col) {
            if (!isset($table_cols[$col])) {
                continue;
            }
            // Already indexed?
            if (isset($existing_indexes[strtolower($col)])) {
                continue;
            }

            $safe_col = str_replace('`', '``', $col);
            // Short index name: idx_{table_short}_{col} max 64 chars
            $idx_name = 'idx_' . substr(preg_replace('/[^a-z0-9_]/i', '_', $table), 0, 20)
                . '_' . substr(preg_replace('/[^a-z0-9_]/i', '_', $col), 0, 30);
            $idx_name = substr($idx_name, 0, 64);

            // TEXT/BLOB need prefix length for index
            $col_def = $this->get_column_type($table, $col);
            $prefix = '';
            if ($col_def !== '' && preg_match('/^(text|blob|longtext|mediumtext|tinytext)/i', $col_def)) {
                $prefix = '(191)';
            } elseif ($col_def !== '' && preg_match('/varchar\((\d+)\)/i', $col_def, $m) && (int) $m[1] > 191) {
                $prefix = '(191)';
            }

            $sql = "CREATE INDEX `{$idx_name}` ON `{$safe_table}` (`{$safe_col}`{$prefix})";
            $ok = $this->db_query_retry($sql);
            if ($ok) {
                $created++;
                $existing_indexes[strtolower($col)] = true;
                $this->log('INFO', "Index created: {$idx_name} on {$table}.{$col}");
            } else {
                $err = $this->db->error();
                $msg = isset($err['message']) ? $err['message'] : '';
                // Duplicate index name / already exists — ignore
                if (stripos($msg, 'Duplicate') === false && stripos($msg, 'exists') === false) {
                    $this->log('WARN', "Index failed on {$table}.{$col}: " . $msg);
                }
            }
        }

        $this->log('INFO', $table . ' filter indexes: created=' . $created);
    }

    private function get_table_index_columns($table)
    {
        $indexed = array();
        $safe = str_replace('`', '``', $table);
        $q = $this->db_query_retry("SHOW INDEX FROM `{$safe}`");
        if ($q && $q->num_rows() > 0) {
            foreach ($q->result_array() as $r) {
                if (!empty($r['Column_name'])) {
                    $indexed[strtolower($r['Column_name'])] = true;
                }
            }
        }
        return $indexed;
    }

    private function get_column_type($table, $col)
    {
        $safe_t = str_replace('`', '``', $table);
        $safe_c = $this->db->escape($col);
        $q = $this->db_query_retry("SHOW COLUMNS FROM `{$safe_t}` LIKE {$safe_c}");
        if ($q && $q->num_rows() > 0) {
            $row = $q->row_array();
            return isset($row['Type']) ? $row['Type'] : '';
        }
        return '';
    }

    /**
     * Unique key string for a prepared row. Empty = skip row.
     */
    private function row_unique_key($type, $data)
    {
        if ($type === 'overnight') {
            $entity = isset($data['entity_id']) ? trim((string) $data['entity_id']) : '';
            $carat  = isset($data['GemstoneCaratWeight1']) ? trim((string) $data['GemstoneCaratWeight1']) : '';
            // Both required — blank carat caused duplicate junk / 65k bloat
            if ($entity === '' || ($carat === '' && !$this->is_ring_builder_row($data))) {
                return '';
            }
            return $entity . '|' . ($carat !== '' ? $carat : 'builder|' . $this->row_sku($data));
        }

        $sku = '';
        foreach (array('sku', 'SKU', 'style_no', 'Style_No', 'Stock_Number', 'Internal_Reference') as $column) {
            if (isset($data[$column]) && trim((string) $data[$column]) !== '') {
                $sku = trim((string) $data[$column]);
                break;
            }
        }
        return $sku;
    }

    /**
     * Build one DB row from CSV:
     * - all CSV headers → matching table columns (1:1)
     * - overnight gemstone CSV → *1 columns + images
     * - other vendors → ensure sku is set
     */
    private function build_simple_row($type, $cols, $row, $table_cols)
    {
        $data = array();

        // 1:1 CSV → table
        foreach ($cols as $csv_name => $idx) {
            $db_col = $this->resolve_table_column_name($table_cols, $csv_name);
            if ($db_col === '' || $db_col === 'id') {
                continue;
            }
            if (!isset($table_cols[$db_col])) {
                continue;
            }
            $data[$db_col] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
        }

        if ($type === 'overnight') {
            // CSV Gemstone* → table Gemstone*1 (site uses *1 columns)
            $gem_map = array(
                'GemstoneType'             => 'GemstoneType1',
                'NoOfGemstones'            => 'NoOfGemstones1',
                'GemstoneShape'            => 'GemstoneShape1',
                'GemstoneCaratWeight'      => 'GemstoneCaratWeight1',
                'GemstoneLotNo'            => 'GemstoneLotNo1',
                'GemstoneLotCode'          => 'GemstoneLotCode1',
                'GemstoneSettingLaborCode' => 'GemstoneSettingLaborCode1',
                'GemstoneDimensions'       => 'GemstoneDimensions1',
                'GemstoneQuality'          => 'GemstoneQuality1',
                'DiamondClarity'           => 'DiamondClarity1',
                'AdditionalInfo'           => 'AdditionalInfo1',
            );
            foreach ($gem_map as $csv_col => $db_col) {
                if (!isset($table_cols[$db_col])) {
                    continue;
                }
                $val = $this->cell($cols, $row, array($db_col, $csv_col));
                $data[$db_col] = $val;
            }

            if (isset($table_cols['default_image_url'])) {
                $data['default_image_url'] = $this->normalize_overnight_media_url(
                    $this->cell($cols, $row, array('Default_image_url', 'default_image_url'))
                );
            }

            $images = $this->parse_overnight_media_links(
                $this->cell($cols, $row, array('Images Link', 'Images_Link', 'images_link'))
            );
            $videos = $this->parse_overnight_media_links(
                $this->cell($cols, $row, array('Videos Link', 'Videos_Link', 'videos_link'))
            );
            for ($i = 1; $i <= 4; $i++) {
                if (isset($table_cols['image' . $i])) {
                    $data['image' . $i] = isset($images[$i - 1]) ? $images[$i - 1] : '';
                }
                if (isset($table_cols['video' . $i])) {
                    $data['video' . $i] = isset($videos[$i - 1]) ? $videos[$i - 1] : '';
                }
            }
            if (isset($table_cols['image1']) && empty($data['image1']) && !empty($data['default_image_url'])) {
                $data['image1'] = $data['default_image_url'];
            }

            if (isset($table_cols['metaltypecolor'])) {
                $data['metaltypecolor'] = $this->build_overnight_metaltypecolor(
                    $this->cell($cols, $row, array('metalType')),
                    $this->cell($cols, $row, array('metalColor'))
                );
            }

            // Must have unique parts
            $entity = isset($data['entity_id']) ? trim($data['entity_id']) : '';
            $carat  = isset($data['GemstoneCaratWeight1']) ? trim($data['GemstoneCaratWeight1']) : '';
            if ($entity === '' || ($carat === '' && !$this->is_ring_builder_row($data))) {
                return null;
            }
        } else {
            // Stuller / Richard Cannon / Diamond → unique sku
            $sku = $this->cell($cols, $row, array('sku', 'default_code', 'stuller_sku', 'SKU', 'Style No', 'Stock Number', 'Internal_Reference'));
            if ($sku === '') {
                return null;
            }
            if (isset($table_cols['sku'])) {
                $data['sku'] = $sku;
            }
            if (isset($table_cols['SKU'])) {
                $data['SKU'] = $sku;
            }
            if (isset($table_cols['Internal_Reference'])) {
                $data['Internal_Reference'] = $sku;
            }
        }

        // Compatibility aliases used by the existing admin and retail code.
        if ($type === 'lab_jewelry') {
            $lab_name = $this->cell($cols, $row, array('name'));
            $lab_style = $this->cell($cols, $row, array('category_name'));
            $this->set_alias($data, $table_cols, 'style_no', $sku);
            $this->set_alias($data, $table_cols, 'product_name', $lab_name);
            $this->set_alias($data, $table_cols, 'list_web_price', $this->cell($cols, $row, array('list_price')));
            $this->set_alias($data, $table_cols, 'main_image_url', $this->cell($cols, $row, array('x_image_url')));
            $this->set_alias($data, $table_cols, 'image_gallery_urls', $this->cell($cols, $row, array('x_images')));
            $this->set_alias($data, $table_cols, 'video_url', $this->cell($cols, $row, array('x_video')));
            $this->set_alias($data, $table_cols, 'category', $this->lab_department($sku, $lab_name));
            $this->set_alias($data, $table_cols, 'sub_type', $lab_style);
            $this->set_alias($data, $table_cols, 'metal', $this->cell($cols, $row, array('x_color_metal')));
            $this->set_alias($data, $table_cols, 'karat', $this->cell($cols, $row, array('x_metal_content')));
        } elseif ($type === 'urban_jewelry') {
            $this->set_alias($data, $table_cols, 'product_name', $this->cell($cols, $row, array('Product Name')));
            $this->set_alias($data, $table_cols, 'menu_category', $this->cell($cols, $row, array('Category')));
            $this->set_alias($data, $table_cols, 'style_sub_type', $this->cell($cols, $row, array('Sub-Type')));
            $this->set_alias($data, $table_cols, 'price', $this->cell($cols, $row, array('Lowest Price')));
            $this->set_alias($data, $table_cols, 'image_main_url', $this->cell($cols, $row, array('Main Image URL')));
            $this->set_alias($data, $table_cols, 'brand', $this->cell($cols, $row, array('Brand')));
            $this->set_alias($data, $table_cols, 'gender', $this->cell($cols, $row, array('Gender')));
            $this->set_alias($data, $table_cols, 'metal_weight_grams', $this->cell($cols, $row, array('Metal Weight (g)')));
            $this->set_alias($data, $table_cols, 'stone_weight_ct', $this->cell($cols, $row, array('Stone Weight (ct)')));
            $this->set_alias($data, $table_cols, 'stone_type', $this->cell($cols, $row, array('Stone Type')));
            $this->set_alias($data, $table_cols, 'stone_shape', $this->cell($cols, $row, array('Stone Shape')));
            $this->set_alias($data, $table_cols, 'stone_color', $this->cell($cols, $row, array('Stone Color')));
            $this->set_alias($data, $table_cols, 'stone_clarity', $this->cell($cols, $row, array('Stone Clarity')));
            $this->set_alias($data, $table_cols, 'is_enabled', '1');
        }

        // Never write id
        unset($data['id']);
        return $data;
    }

    private function set_alias(&$data, $table_cols, $column, $value)
    {
        if (isset($table_cols[$column])) {
            $data[$column] = trim((string) $value);
        }
    }

    /** Convert the Lab feed's SKU convention into the storefront department. */
    private function lab_department($sku, $name)
    {
        $sku = strtoupper(trim((string) $sku));
        if (strpos($sku, 'BR') === 0 || strpos($sku, 'BGL') === 0) { return 'Bracelets'; }
        if (strpos($sku, 'PSE') === 0 || strpos($sku, 'E') === 0) { return 'Earrings'; }
        if (strpos($sku, 'PSP') === 0 || strpos($sku, 'P') === 0) { return 'Pendants'; }
        if (strpos($sku, 'N') === 0 || strpos($sku, 'CH') === 0) { return 'Chains'; }
        if (strpos($sku, 'R') === 0 || strpos($sku, 'WB') === 0) { return 'Rings'; }

        $plain_name = strtoupper((string) $name);
        if (strpos($plain_name, 'EARRING') !== false || strpos($plain_name, 'HOOP') !== false) { return 'Earrings'; }
        if (strpos($plain_name, 'PENDANT') !== false || strpos($plain_name, 'PENDENT') !== false) { return 'Pendants'; }
        if (strpos($plain_name, 'BRACELET') !== false || strpos($plain_name, 'BANGLE') !== false) { return 'Bracelets'; }
        if (strpos($plain_name, 'NECKLACE') !== false || strpos($plain_name, 'CHAIN') !== false || strpos($plain_name, 'CHOKER') !== false) { return 'Chains'; }
        if (strpos($plain_name, 'RING') !== false || strpos($plain_name, 'BAND') !== false) { return 'Rings'; }
        return 'Other';
    }

    private function product_family($type, $data)
    {
        $sku = '';
        foreach (array('sku', 'SKU', 'style_no', 'Style_No', 'Stock_Number', 'Internal_Reference', 'entity_id') as $column) {
            if (!empty($data[$column])) { $sku = trim((string) $data[$column]); break; }
        }
        $prefix = $sku;
        if ($type === 'lab_jewelry') {
            $prefix = preg_replace('/-(?:\d+(?:\.\d+)?CT|\d+(?:\.\d+)?IN|S(?:-|$)).*$/i', '', $sku);
            if ($prefix === $sku && strpos($sku, '-') !== false) { $prefix = strstr($sku, '-', true); }
        } elseif ($type === 'richard_cannon') {
            $prefix = preg_replace('/-\d+(?:\.\d+)?$/', '', $sku);
        } elseif ($type === 'overnight' || $type === 'overnight_china') {
            // Overnight appends the selectable center size, carat, dimensions,
            // or ring size to the design code. All examples below are one
            // design family, not separate catalog products:
            //   51318-E-6.5X5 / 51318-E-8.5X6 -> 51318-E
            //   51313-E-2 / 51313-E-21/2     -> 51313-E
            //   81415-S4 / 81415-S9          -> 81415
            //   51121-E 8.8 RD               -> 51121-E
            $prefix = preg_replace('/-S\d+(?:\.\d+)?$/i', '', $sku);
            $prefix = preg_replace('/S\d+(?:\.\d+)?$/i', '', $prefix);
            $prefix = preg_replace('/^(\d+)-\d+(?:\.\d+)?(?:X\d+(?:\.\d+)?){0,2}(?:\s*[A-Z]{1,3})?$/i', '$1', $prefix);
            $prefix = preg_replace(
                '/(?<=[A-Z])(?:-|\s)?(?:\d+(?:\.\d+)?|\.\d+|(?:\d+)?\d+\/\d+)'
                . '(?:X\d+(?:\.\d+)?){0,2}(?:\s*[A-Z]{1,3})?$/i',
                '',
                $prefix
            );
        }
        $prefix = trim((string) $prefix, " \t\n\r\0\x0B-");
        if ($prefix === '') { $prefix = $sku; }

        // A vendor SKU prefix is the design identity. Category is deliberately
        // excluded: suppliers frequently classify variations of one design in
        // different collections (for example New Bridal vs New Styles).
        return array('prefix' => $prefix, 'key' => sha1($type . '|' . strtolower($prefix)));
    }

    /** Cache workbook-approved prefixes once per Overnight import. */
    private function load_ring_builder_family_prefixes()
    {
        $this->ring_builder_family_prefixes = array();
        if (!$this->db->table_exists('ring_builder_mountings')) {
            return;
        }
        $query = $this->db->select('sku_family_prefix')->get('ring_builder_mountings');
        if (!$query) {
            return;
        }
        foreach ($query->result_array() as $row) {
            $prefix = strtoupper(trim((string) $row['sku_family_prefix']));
            if ($prefix !== '') {
                $this->ring_builder_family_prefixes[$prefix] = true;
            }
        }
        $this->log('INFO', 'Loaded ring-builder approved families: ' . count($this->ring_builder_family_prefixes));
    }

    /** True only when this vendor row belongs to the approved builder sheet. */
    private function is_ring_builder_row($data)
    {
        if (empty($this->ring_builder_family_prefixes)) {
            return false;
        }
        $sku = strtoupper($this->row_sku($data));
        if ($sku !== '' && isset($this->ring_builder_family_prefixes[$sku])) {
            return true;
        }
        $family = $this->product_family('overnight', $data);
        $prefix = strtoupper(trim((string) $family['prefix']));
        return $prefix !== '' && isset($this->ring_builder_family_prefixes[$prefix]);
    }

    private function ensure_import_table($table)
    {
        $safe = str_replace('`', '``', $table);
        $sql = "CREATE TABLE IF NOT EXISTS `{$safe}` (`id` INT UNSIGNED NOT NULL AUTO_INCREMENT, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if (!$this->db_query_retry($sql)) {
            $err = $this->db->error();
            throw new Exception('Cannot create/read import table ' . $table . ': ' . (isset($err['message']) ? $err['message'] : 'unknown'));
        }
    }

    private function get_table_columns($table)
    {
        $this->ensure_db_alive();
        $cols = array();
        $query = $this->db_query_retry('SHOW COLUMNS FROM `' . str_replace('`', '``', $table) . '`');
        if ($query && $query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                $cols[$row['Field']] = true;
            }
        }
        return $cols;
    }

    /**
     * Keep MySQL alive for long downloads / multi-hour imports.
     * Error 2006 "MySQL server has gone away" happens when wait_timeout
     * expires during Stuller (~7GB) download.
     */
    private function ensure_db_alive($force_reconnect = false)
    {
        // Avoid CI HTML "Database Error" page — we handle errors ourselves
        $this->db->db_debug = false;
        if (property_exists($this->db, 'save_queries')) {
            $this->db->save_queries = false;
        }

        $alive = false;
        if (!$force_reconnect && !empty($this->db->conn_id)) {
            if (is_object($this->db->conn_id) && method_exists($this->db->conn_id, 'ping')) {
                $alive = (bool) @$this->db->conn_id->ping();
            } else {
                $alive = (bool) @$this->db->simple_query('SELECT 1');
            }
        }

        if (!$alive) {
            $this->log('WARN', 'Reconnecting MySQL' . ($force_reconnect ? ' (forced)' : ' (connection lost)'));
            if (method_exists($this->db, 'close')) {
                @$this->db->close();
            }
            // CI3: re-open connection
            if (method_exists($this->db, 'initialize')) {
                $this->db->initialize();
            } else {
                $this->load->database();
            }
            $this->db->db_debug = false;
            if (property_exists($this->db, 'save_queries')) {
                $this->db->save_queries = false;
            }
        }

        // Session timeouts: 8 hours — long enough for huge CSV imports
        @$this->db->simple_query('SET SESSION wait_timeout=28800');
        @$this->db->simple_query('SET SESSION interactive_timeout=28800');
        @$this->db->simple_query('SET SESSION net_read_timeout=600');
        @$this->db->simple_query('SET SESSION net_write_timeout=600');
    }

    /**
     * Run a query; on MySQL gone away (2006/2013) reconnect and retry once.
     */
    private function db_query_retry($sql, $retries = 2)
    {
        $last_err = '';
        for ($i = 0; $i <= $retries; $i++) {
            if ($i > 0) {
                $this->ensure_db_alive(true);
            }
            $q = $this->db->query($sql);
            if ($q !== false) {
                return $q;
            }
            $err = $this->db->error();
            $code = isset($err['code']) ? (int) $err['code'] : 0;
            $msg  = isset($err['message']) ? $err['message'] : '';
            $last_err = $code . ' ' . $msg;
            if ($code === 2006 || $code === 2013 || stripos($msg, 'gone away') !== false || stripos($msg, 'Lost connection') !== false) {
                $this->log('WARN', 'MySQL gone away on query — retry ' . $i . ': ' . $msg);
                continue;
            }
            break;
        }
        $this->log('ERROR', 'Query failed after retries: ' . $last_err);
        return false;
    }

    /**
     * Ensure every CSV header exists on the table.
     * If a column is missing, CREATE it (TEXT NULL). Runs on every import.
     *
     * @param string $table
     * @param array  $csv_headers Raw CSV header names
     * @param array  $extra_columns Optional extra DB column names to ensure
     * @return array List of newly created column names
     */
    private function ensure_table_columns_from_csv($table, $csv_headers, $extra_columns = array())
    {
        $existing = $this->get_table_columns($table);
        $existing_lower = array();
        foreach ($existing as $col => $_) {
            $existing_lower[strtolower($col)] = $col;
        }

        $safe_table = str_replace('`', '``', $table);
        $created = array();
        $to_check = array_merge((array) $csv_headers, (array) $extra_columns);

        foreach ($to_check as $raw) {
            $raw = trim((string) $raw);
            if ($raw === '' || strtolower($raw) === 'id') {
                continue;
            }

            $candidate = $this->sanitize_mysql_column($raw);
            if ($candidate === '') {
                continue;
            }

            // Exists already? (exact CSV name, sanitized name, or case-insensitive)
            if (isset($existing[$raw])
                || isset($existing[$candidate])
                || isset($existing_lower[strtolower($raw)])
                || isset($existing_lower[strtolower($candidate)])
            ) {
                continue;
            }

            $col_sql = str_replace('`', '``', $candidate);
            $sql = "ALTER TABLE `{$safe_table}` ADD COLUMN `{$col_sql}` TEXT NULL DEFAULT NULL";
            $ok = $this->db_query_retry($sql);
            if ($ok) {
                $created[] = $candidate;
                $existing[$candidate] = true;
                $existing_lower[strtolower($candidate)] = $candidate;
                $this->log('INFO', "Added column `{$candidate}` to {$table}");
            } else {
                $err = $this->db->error();
                $this->log('ERROR', "Failed ADD COLUMN `{$candidate}` on {$table}: " . (isset($err['message']) ? $err['message'] : 'unknown'));
            }
            // Keep connection warm during many ALTERs
            if (count($created) > 0 && (count($created) % 10) === 0) {
                $this->ensure_db_alive();
            }
        }

        return $created;
    }

    /** Ensure imported media JSON and URLs cannot be truncated. */
    private function ensure_media_column_capacity($table, $columns)
    {
        $table_cols = $this->get_table_columns($table);
        $safe_table = str_replace('`', '``', $table);

        foreach ((array) $columns as $column) {
            $real_column = $this->resolve_table_column_name($table_cols, $column);
            if ($real_column === '') {
                continue;
            }
            $type = strtolower($this->get_column_type($table, $real_column));
            if (preg_match('/^(text|mediumtext|longtext)/', $type)) {
                continue;
            }
            $safe_column = str_replace('`', '``', $real_column);
            if ($this->db_query_retry("ALTER TABLE `{$safe_table}` MODIFY COLUMN `{$safe_column}` LONGTEXT NULL")) {
                $this->log('INFO', "Expanded media column {$table}.{$real_column} to LONGTEXT");
            }
        }
    }

    /**
     * Make a safe MySQL column name from a CSV header.
     * e.g. "Images Link" → "Images_Link"
     */
    /**
     * Find the real table column name for a CSV header
     * (exact, sanitized, or case-insensitive match).
     */
    private function resolve_table_column_name($table_cols, $csv_header)
    {
        $csv_header = trim((string) $csv_header);
        if ($csv_header === '') {
            return '';
        }
        if (isset($table_cols[$csv_header])) {
            return $csv_header;
        }
        $sanitized = $this->sanitize_mysql_column($csv_header);
        if ($sanitized !== '' && isset($table_cols[$sanitized])) {
            return $sanitized;
        }
        $lower = strtolower($csv_header);
        $san_lower = strtolower($sanitized);
        foreach ($table_cols as $col => $_) {
            $cl = strtolower($col);
            if ($cl === $lower || ($san_lower !== '' && $cl === $san_lower)) {
                return $col;
            }
        }
        return $sanitized !== '' ? $sanitized : '';
    }

    private function sanitize_mysql_column($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return '';
        }

        $name = preg_replace('/\s+/', '_', $name);
        $name = preg_replace('/[^A-Za-z0-9_]/', '_', $name);
        $name = preg_replace('/_+/', '_', $name);
        $name = trim($name, '_');

        if ($name === '') {
            return '';
        }
        if (preg_match('/^[0-9]/', $name)) {
            $name = 'col_' . $name;
        }
        if (strlen($name) > 64) {
            $name = substr($name, 0, 64);
        }

        $reserved = array('add', 'all', 'alter', 'and', 'as', 'asc', 'by', 'create', 'default', 'delete', 'desc', 'drop', 'exists', 'from', 'group', 'having', 'in', 'index', 'insert', 'into', 'is', 'join', 'key', 'like', 'limit', 'not', 'null', 'or', 'order', 'select', 'set', 'table', 'update', 'values', 'where');
        if (in_array(strtolower($name), $reserved, true)) {
            $name = 'col_' . $name;
        }

        return $name;
    }

    private function insert_batch_safe($table, $batch)
    {
        if (empty($batch)) {
            return;
        }

        // This project runs an older CI database layer on production where
        // insert_batch() can return NULL without executing the INSERT when
        // db_debug is disabled. Build the multi-row INSERT explicitly so a
        // reported batch always corresponds to a real MySQL statement.
        $columns = array_keys(reset($batch));
        $safe_columns = array();
        foreach ($columns as $column) {
            $safe_columns[] = '`' . str_replace('`', '``', $column) . '`';
        }
        $values_sql = array();
        foreach ($batch as $row) {
            $values = array();
            foreach ($columns as $column) {
                $values[] = array_key_exists($column, $row) && $row[$column] !== null
                    ? $this->db->escape($row[$column]) : 'NULL';
            }
            $values_sql[] = '(' . implode(',', $values) . ')';
        }
        $safe_table = str_replace('`', '``', $table);
        $insert_sql = 'INSERT INTO `' . $safe_table . '` (' . implode(',', $safe_columns) . ') VALUES '
            . implode(',', $values_sql);

        $attempts = 0;
        while ($attempts < 3) {
            $attempts++;
            $this->ensure_db_alive($attempts > 1);
            $ok = $this->db->query($insert_sql);
            if ($ok !== false) {
                $affected = method_exists($this->db, 'affected_rows') ? (int) $this->db->affected_rows() : count($batch);
                if ($affected > 0) {
                    return;
                }
                throw new Exception('INSERT executed but affected zero rows for ' . $table);
            }
            $err = $this->db->error();
            $code = isset($err['code']) ? (int) $err['code'] : 0;
            $msg  = isset($err['message']) ? $err['message'] : 'unknown';
            if ($code === 2006 || $code === 2013 || stripos($msg, 'gone away') !== false || stripos($msg, 'Lost connection') !== false) {
                $this->log('WARN', 'insert_batch MySQL gone away — retry ' . $attempts);
                continue;
            }
            // Packet too large: split batch in half
            if ($code === 1153 || stripos($msg, 'max_allowed_packet') !== false) {
                if (count($batch) <= 1) {
                    throw new Exception('insert_batch failed on ' . $table . ': ' . $msg);
                }
                $mid = (int) floor(count($batch) / 2);
                $this->log('WARN', 'Packet too large — splitting batch of ' . count($batch));
                $this->insert_batch_safe($table, array_slice($batch, 0, $mid));
                $this->insert_batch_safe($table, array_slice($batch, $mid));
                return;
            }
            throw new Exception('insert_batch failed on ' . $table . ': ' . $msg);
        }
        throw new Exception('insert_batch failed on ' . $table . ' after retries (MySQL gone away)');
    }

    /**
     * Build metaltypecolor like existing site logic (e.g. "14K White 14K Yellow").
     */
    private function build_overnight_metaltypecolor($metal_type, $metal_color)
    {
        $metal_type  = trim((string) $metal_type);
        $metal_color = trim((string) $metal_color);
        if ($metal_type === '' && $metal_color === '') {
            return '';
        }

        $parts = preg_split('/\s*KT\s*/i', $metal_type, 2);
        $karat = isset($parts[0]) ? trim($parts[0]) : '';
        $suffix = isset($parts[1]) ? trim($parts[1]) : '';

        $colors = preg_split('/\s*\/\s*/', $metal_color);
        $out = array();
        foreach ($colors as $color) {
            $color = trim($color);
            if ($color === '') {
                continue;
            }
            if (strcasecmp($color, 'All White') === 0) {
                $color = 'White';
            }
            if ($karat !== '') {
                $out[] = $karat . 'K ' . $color . ($suffix !== '' ? $suffix : '');
            } else {
                $out[] = $color;
            }
        }

        return !empty($out) ? implode(' ', $out) : trim($metal_type . ' ' . $metal_color);
    }

    /**
     * Parse Overnight media fields:
     *  - Python/JSON dict: {'4': 'https://...', '5': 'https://...'}
     *  - comma / pipe separated URLs
     * Returns a 0-indexed list of up to 4 URLs.
     */
    private function parse_overnight_media_links($raw)
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return array();
        }

        $urls = array();

        // Dict-like: {'4': 'url', ...} or {"4":"url"}
        if ($raw[0] === '{' || $raw[0] === '[') {
            $json = $raw;
            // Python single-quoted dict → JSON
            if (strpos($json, "'") !== false) {
                $json = str_replace("'", '"', $json);
            }
            $decoded = json_decode($json, true);
            if (is_array($decoded)) {
                // Prefer numeric key order
                $keys = array_keys($decoded);
                sort($keys, SORT_NUMERIC);
                foreach ($keys as $k) {
                    $u = trim((string) $decoded[$k]);
                    if ($u !== '') {
                        $urls[] = $this->normalize_overnight_media_url($u);
                    }
                }
            }
        }

        if (empty($urls)) {
            $parts = preg_split('/\s*[|,]\s*/', $raw);
            foreach ($parts as $p) {
                $p = trim($p, " \t\n\r\0\x0B\"'");
                if ($p !== '' && (stripos($p, 'http') === 0 || strpos($p, '/') !== false)) {
                    $urls[] = $this->normalize_overnight_media_url($p);
                }
            }
        }

        return array_slice(array_values(array_unique($urls)), 0, 4);
    }

    /** Convert retired connect-host paths to Overnight's current public S3 media. */
    private function normalize_overnight_media_url($url)
    {
        $url = trim((string) $url);
        // The retired Magento host used generated-size filenames (for
        // example R28851-W-2_39.jpg); S3 keeps the base file R28851-W.jpg.
        if (stripos($url, 'connect.overnightmountings.com/media/catalog/product/') !== false) {
            $path = parse_url($url, PHP_URL_PATH);
            $filename = $path ? basename($path) : '';
            if ($filename !== '') {
                $filename = rawurldecode($filename);
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $stem = pathinfo($filename, PATHINFO_FILENAME);
                $stem = preg_replace('/_\d+$/', '', $stem);
                $stem = preg_replace('/-\d+$/', '', $stem);
                if ($stem !== '' && $extension !== '') {
                    return 'https://overnightmountings.s3.amazonaws.com/'
                        . rawurlencode($stem) . '.' . rawurlencode($extension);
                }
            }
        }
        if (stripos($url, 'connect.overnightmountings.com/gemfind/library/Images_And_Videos/') !== false
            || stripos($url, 'www.overnightmountings.com/gemfind/library/Images_And_Videos/') !== false) {
            $path = parse_url($url, PHP_URL_PATH);
            $filename = $path ? basename($path) : '';
            if ($filename !== '') {
                $filename = preg_replace('/\s+\.(?=[^.]+$)/', '.', trim(rawurldecode($filename)));
                return 'https://overnightmountings.s3.amazonaws.com/' . rawurlencode($filename);
            }
        }
        return str_replace(' ', '%20', $url);
    }

    private function cell($cols, $row, $names)
    {
        foreach ((array) $names as $name) {
            if (isset($cols[$name]) && isset($row[$cols[$name]])) {
                $val = trim((string) $row[$cols[$name]]);
                if ($val !== '') {
                    return $val;
                }
            }
        }
        return '';
    }

    private function row_is_empty($row)
    {
        if (!is_array($row) || count($row) === 0) {
            return true;
        }
        foreach ($row as $v) {
            if (trim((string) $v) !== '') {
                return false;
            }
        }
        return true;
    }

    /**
     * Create cron run history table if missing.
     */
    private function ensure_cron_history_table()
    {
        if (!isset($this->db) || !is_object($this->db)) {
            $this->load->database();
        }
        $sql = "CREATE TABLE IF NOT EXISTS `odoo_cron_run_log` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `batch_id` VARCHAR(64) NULL DEFAULT NULL,
            `vendor_key` VARCHAR(64) NOT NULL,
            `vendor_name` VARCHAR(128) NOT NULL,
            `status` VARCHAR(20) NOT NULL DEFAULT 'running',
            `started_at` DATETIME NOT NULL,
            `finished_at` DATETIME NULL DEFAULT NULL,
            `duration_seconds` INT UNSIGNED NULL DEFAULT NULL,
            `rows_imported` INT UNSIGNED NULL DEFAULT 0,
            `download_ok` TINYINT(1) NULL DEFAULT NULL,
            `import_ok` TINYINT(1) NULL DEFAULT NULL,
            `error_message` TEXT NULL,
            `file_path` VARCHAR(512) NULL DEFAULT NULL,
            `triggered_by` VARCHAR(20) NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_vendor_started` (`vendor_key`, `started_at`),
            KEY `idx_status` (`status`),
            KEY `idx_batch` (`batch_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
        @$this->db->query($sql);
    }

    /**
     * Insert history row when vendor cron starts. Returns log id.
     */
    private function cron_history_start($vendor_key, $batch_id = '')
    {
        $this->ensure_cron_history_table();
        $cfg = isset($this->vendors[$vendor_key]) ? $this->vendors[$vendor_key] : array('name' => $vendor_key);
        $row = array(
            'batch_id'    => $batch_id !== '' ? $batch_id : null,
            'vendor_key'  => $vendor_key,
            'vendor_name' => $cfg['name'],
            'status'      => 'running',
            'started_at'  => date('Y-m-d H:i:s'),
            'triggered_by'=> is_cli() ? 'cli' : 'http',
        );
        $ok = $this->db->insert('odoo_cron_run_log', $row);
        if ($ok) {
            $id = (int) $this->db->insert_id();
            $this->log('INFO', 'Cron history started id=' . $id . ' vendor=' . $cfg['name']);
            return $id;
        }
        $err = $this->db->error();
        $this->log('WARN', 'Cron history start failed: ' . (isset($err['message']) ? $err['message'] : 'unknown'));
        return 0;
    }

    /**
     * Update history row when vendor cron finishes.
     */
    private function cron_history_finish($log_id, $ok, $rows, $error, $download_ok, $import_ok, $file_path)
    {
        if ((int) $log_id <= 0) {
            return;
        }
        $this->ensure_db_alive();
        $q = $this->db->select('started_at')->where('id', (int) $log_id)->get('odoo_cron_run_log');
        $started = ($q && $q->num_rows()) ? $q->row()->started_at : date('Y-m-d H:i:s');
        $finished = date('Y-m-d H:i:s');
        $duration = max(0, strtotime($finished) - strtotime($started));

        $update = array(
            'status'           => $ok ? 'success' : 'failed',
            'finished_at'      => $finished,
            'duration_seconds' => $duration,
            'rows_imported'    => (int) $rows,
            'download_ok'      => $download_ok ? 1 : 0,
            'import_ok'        => $import_ok ? 1 : 0,
            'error_message'    => $error !== null && $error !== '' ? substr((string) $error, 0, 2000) : null,
            'file_path'        => $file_path ? substr((string) $file_path, 0, 500) : null,
        );
        $this->db->where('id', (int) $log_id);
        $this->db->update('odoo_cron_run_log', $update);
        $this->log('INFO', 'Cron history finished id=' . $log_id . ' status=' . $update['status'] . ' duration=' . $duration . 's');
    }

    private function authorize()
    {
        // CLI always allowed
        if (is_cli()) {
            return true;
        }

        $secret = $this->cron_secret();
        // If no secret configured, allow only from localhost / private networks
        $provided = $this->input->get_request_header('X-Cron-Secret', true);
        if ($provided === false || $provided === null || $provided === '') {
            $provided = $this->input->post('cron_secret');
        }
        if ($provided === false || $provided === null || $provided === '') {
            $provided = $this->input->get('key');
        }

        if ($secret !== '') {
            return hash_equals($secret, (string) $provided);
        }

        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
        return in_array($ip, array('127.0.0.1', '::1'), true);
    }

    private function cron_secret()
    {
        $from_config = config_item('odoo_cron_secret');
        if (!empty($from_config)) {
            return (string) $from_config;
        }
        $env = getenv('CRON_ODOO_SECRET');
        return $env ? (string) $env : '';
    }

    private function log($level, $message)
    {
        $line = '[' . date('Y-m-d H:i:s') . '] [' . $level . '] ' . $message . PHP_EOL;
        @file_put_contents($this->run_log, $line, FILE_APPEND);
        // Also mirror into CodeIgniter log
        log_message($level === 'ERROR' ? 'error' : 'info', 'Cron_odoo_csv: ' . $message);
        if (is_cli()) {
            echo $line;
        }
    }

    private function respond($payload, $http_code = 200)
    {
        $this->output
            ->set_status_header($http_code)
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }
}
