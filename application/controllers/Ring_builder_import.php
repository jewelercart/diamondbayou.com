<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/** CLI-only, idempotent import of the client-approved ring-builder mapping. */
class Ring_builder_import extends CI_Controller
{
    public function index()
    {
        if (!$this->input->is_cli_request()) {
            show_404();
            return;
        }
        set_time_limit(0);
        $file = FCPATH . 'import/ring-builder-mountings.csv';
        if (!is_file($file)) exit("Missing {$file}\n");

        $this->db->query("CREATE TABLE IF NOT EXISTS `ring_builder_mountings` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `supported_shape` VARCHAR(80) NOT NULL,
            `sku_family_prefix` VARCHAR(100) NOT NULL,
            `product_name` VARCHAR(255) NOT NULL,
            `category` TEXT NULL,
            `size_variants` INT UNSIGNED NOT NULL DEFAULT 0,
            `price_10k` DECIMAL(12,2) NOT NULL DEFAULT 0,
            `price_14k` DECIMAL(12,2) NOT NULL DEFAULT 0,
            `price_18k` DECIMAL(12,2) NOT NULL DEFAULT 0,
            `price_platinum` DECIMAL(12,2) NOT NULL DEFAULT 0,
            `is_three_stone` TINYINT(1) NOT NULL DEFAULT 0,
            `overnight_id` INT UNSIGNED NULL,
            PRIMARY KEY (`id`), UNIQUE KEY `uq_builder_prefix` (`sku_family_prefix`),
            KEY `idx_builder_shape` (`supported_shape`), KEY `idx_builder_three` (`is_three_stone`),
            KEY `idx_builder_overnight` (`overnight_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        // Existing installations may have the first version of the table.
        if (!$this->db->field_exists('overnight_id', 'ring_builder_mountings')) {
            $this->db->query('ALTER TABLE `ring_builder_mountings` ADD COLUMN `overnight_id` INT UNSIGNED NULL AFTER `is_three_stone`, ADD KEY `idx_builder_overnight` (`overnight_id`)');
        }

        // Older local/production catalog imports predate family grouping. Build
        // the same fields used by the current Overnight importer so this ring
        // builder import remains self-contained and works on those databases.
        $this->ensureOvernightFamilies();

        $fh = fopen($file, 'rb');
        $header = fgetcsv($fh);
        $batch = array(); $rows = 0;
        $this->db->trans_start();
        $this->db->empty_table('ring_builder_mountings');
        while (($values = fgetcsv($fh)) !== false) {
            $r = array_combine($header, array_pad($values, count($header), ''));
            if (empty($r['sku_family_prefix'])) continue;
            $category = (string) $r['category'];
            $name = (string) $r['product_name'];
            $r['is_three_stone'] = (stripos($category . ' ' . $name, '3 stone') !== false || stripos($category . ' ' . $name, 'three stone') !== false) ? 1 : 0;
            $batch[] = $r; $rows++;
            if (count($batch) >= 500) { $this->db->insert_batch('ring_builder_mountings', $batch); $batch = array(); }
        }
        fclose($fh);
        if ($batch) $this->db->insert_batch('ring_builder_mountings', $batch);
        $this->db->trans_complete();
        if (!$this->db->trans_status()) exit("Import failed; transaction rolled back.\n");

        // Resolve through compact PHP lookup maps. This avoids non-indexable
        // UPPER/TRIM/LIKE joins that take minutes on older large catalogs.
        $this->mapApprovedFamilies();

        $matched = $this->db->query("SELECT COUNT(*) AS cnt FROM ring_builder_mountings WHERE overnight_id IS NOT NULL")->row_array();
        $three = $this->db->query("SELECT COUNT(*) AS cnt FROM ring_builder_mountings WHERE is_three_stone=1")->row_array();
        $missing = $rows - (int) $matched['cnt'];
        echo "Ring builder import complete: {$rows} approved families, {$matched['cnt']} matched to Overnight media, {$missing} missing media matches, {$three['cnt']} three-stone families.\n";
    }

    private function ensureOvernightFamilies()
    {
        $table = 'overnight_mounting_api';
        $needsBackfill = false;
        if (!$this->db->field_exists('family_prefix', $table)) {
            $this->db->query("ALTER TABLE `{$table}` ADD COLUMN `family_prefix` VARCHAR(120) NOT NULL DEFAULT ''");
            $needsBackfill = true;
        }
        if (!$this->db->field_exists('family_key', $table)) {
            $this->db->query("ALTER TABLE `{$table}` ADD COLUMN `family_key` CHAR(40) NOT NULL DEFAULT '', ADD KEY `idx_overnight_family_key` (`family_key`)");
            $needsBackfill = true;
        }
        if (!$this->db->field_exists('family_first', $table)) {
            $this->db->query("ALTER TABLE `{$table}` ADD COLUMN `family_first` TINYINT(1) NOT NULL DEFAULT 0, ADD KEY `idx_overnight_family_first` (`family_first`)");
            $needsBackfill = true;
        }
        if (!$needsBackfill) {
            $missing = $this->db->query("SELECT id FROM `{$table}` WHERE family_key = '' LIMIT 1");
            if ($missing && $missing->num_rows() === 0) return;
        }

        $query = $this->db->select('id, sku, family_key')->order_by('id', 'ASC')->get($table);
        if (!$query) return;

        $seen = array();
        $batch = array();
        foreach ($query->result_array() as $row) {
            $prefix = $this->overnightFamilyPrefix(isset($row['sku']) ? $row['sku'] : '');
            $key = sha1('overnight|' . strtolower($prefix));
            $batch[] = array(
                'id' => (int) $row['id'],
                'family_prefix' => $prefix,
                'family_key' => $key,
                'family_first' => isset($seen[$key]) ? 0 : 1,
            );
            $seen[$key] = true;
            if (count($batch) >= 500) {
                $this->db->update_batch($table, $batch, 'id');
                $batch = array();
            }
        }
        if ($batch) $this->db->update_batch($table, $batch, 'id');
    }

    private function mapApprovedFamilies()
    {
        $catalog = $this->db->select('id, sku, family_prefix, family_first')
            ->order_by('family_first', 'DESC')->order_by('id', 'ASC')
            ->get('overnight_mounting_api');
        if (!$catalog) return;

        $bySku = array();
        $byFamily = array();
        foreach ($catalog->result_array() as $row) {
            $id = (int) $row['id'];
            $sku = strtoupper(trim((string) $row['sku']));
            $family = strtoupper(trim((string) $row['family_prefix']));
            if ($sku !== '' && !isset($bySku[$sku])) $bySku[$sku] = $id;
            if ($family !== '' && !isset($byFamily[$family])) $byFamily[$family] = $id;
        }

        $approved = $this->db->select('id, sku_family_prefix')->get('ring_builder_mountings');
        if (!$approved) return;
        $batch = array();
        foreach ($approved->result_array() as $row) {
            $raw = strtoupper(trim((string) $row['sku_family_prefix']));
            $family = strtoupper($this->overnightFamilyPrefix($raw));
            $overnightId = isset($bySku[$raw]) ? $bySku[$raw]
                : (isset($byFamily[$raw]) ? $byFamily[$raw]
                : (isset($byFamily[$family]) ? $byFamily[$family] : null));
            if ($overnightId === null) continue;
            $batch[] = array('id' => (int) $row['id'], 'overnight_id' => $overnightId);
            if (count($batch) >= 500) {
                $this->db->update_batch('ring_builder_mountings', $batch, 'id');
                $batch = array();
            }
        }
        if ($batch) $this->db->update_batch('ring_builder_mountings', $batch, 'id');
    }

    private function overnightFamilyPrefix($sku)
    {
        $sku = strtoupper(trim((string) $sku));
        $prefix = preg_replace('/-S\d+(?:\.\d+)?$/i', '', $sku);
        $prefix = preg_replace('/S\d+(?:\.\d+)?$/i', '', $prefix);
        $prefix = preg_replace('/^(\d+)-\d+(?:\.\d+)?(?:X\d+(?:\.\d+)?){0,2}(?:\s*[A-Z]{1,3})?$/i', '$1', $prefix);
        $prefix = preg_replace(
            '/(?<=[A-Z])(?:-|\s)?(?:\d+(?:\.\d+)?|\.\d+|(?:\d+)?\d+\/\d+)'
            . '(?:X\d+(?:\.\d+)?){0,2}(?:\s*[A-Z]{1,3})?$/i',
            '',
            $prefix
        );
        $prefix = trim((string) $prefix, " \t\n\r\0\x0B-");
        return $prefix !== '' ? $prefix : $sku;
    }
}
