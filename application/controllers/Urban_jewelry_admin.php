<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Urban Jewelry Admin — urban_jewelry (Diamond Bayou house brand)
 *
 * Category-driven filter panel, per the Overview + Filter Glossary sheets.
 *
 * Data notes handled here (per the Glossary's explicit callouts):
 *   - Gender is stored as combo strings ("Men, Women, Unisex") rather than
 *     true multi-select tags — split into a real Men/Women/Unisex
 *     multi-select that matches any row containing the selected token(s).
 *   - Stone Color/Stone Clarity are stored as RANGE strings ("H-I",
 *     "SI2-I1") mixed with plain color-name values ("Yellow", "Black") in
 *     the same column — true range-overlap filtering isn't implemented
 *     (would need a defined grade scale that doesn't cleanly cover the
 *     mixed color-word entries); these stay as plain exact-match dropdowns
 *     on the raw stored values.
 *   - `price` (base field, populated on every row) is used per the
 *     Glossary's primary mapping — the 16 karat/stone-type price_* columns
 *     it also mentions are sparse (only one applies per row, many rows have
 *     none populated) and are supplementary detail, not a replacement.
 *
 * URL: urban_jewelry_admin/listing?pc=tpj&cp=tpj22
 */
class Urban_jewelry_admin extends CI_Controller
{
    private $table = 'urban_jewelry';

    // Category (Website Nav Name) → real menu_category DB value. Already
    // clean 1:1 in the live data (confirmed: only Pendants/Chains/Bracelets
    // exist, matching the Overview sheet's counts exactly).
    private $category_map = array(
        'Pendants'  => 'Pendants',
        'Chains'    => 'Chains',
        'Bracelets' => 'Bracelets',
    );

    // Gender: real clean values to split the combo strings into.
    private $genders = array('Men', 'Women', 'Unisex');

    // Price buckets scaled to the live data's actual range (confirmed
    // $0-$999.99 across the whole table — the Overview sheet's stated
    // ranges, up to $59,999.99, reflect an older snapshot; the underlying
    // pricing has since been rebased). Same range-bucket pattern as the
    // Diamonds/Stuller/Overnight pages, for the same reasons: faster than a
    // ~700-value raw dropdown, and more usable.
    private $price_buckets = array(
        'Under $50'      => array(null, 50),
        '$50 - $99'      => array(50, 100),
        '$100 - $199'    => array(100, 200),
        '$200 - $349'    => array(200, 350),
        '$350 - $499'    => array(350, 500),
        '$500 - $749'    => array(500, 750),
        '$750 & Up'      => array(750, null),
    );

    // Category → Recommended Filters, per the Overview sheet. Chain Width /
    // Chain Length only apply to Chains; Stone Shape/Color/Clarity only
    // apply to Pendants/Bracelets (Overview doesn't list them for Chains).
    private $category_filter_map = array(
        'Pendants' => array(
            array('key' => 'style',         'label' => 'Style / Sub-Type', 'type' => 'select'),
            array('key' => 'metal_color',   'label' => 'Metal Color',      'type' => 'select'),
            array('key' => 'karat',         'label' => 'Karat / Purity',   'type' => 'select'),
            array('key' => 'stone_type',    'label' => 'Stone Type',       'type' => 'select'),
            array('key' => 'stone_shape',   'label' => 'Stone Shape',      'type' => 'select'),
            array('key' => 'stone_color',   'label' => 'Stone Color',      'type' => 'select'),
            array('key' => 'stone_clarity', 'label' => 'Stone Clarity',    'type' => 'select'),
            array('key' => 'gender',        'label' => 'Gender',           'type' => 'multi'),
            array('key' => 'price',         'label' => 'Price',            'type' => 'select'),
        ),
        'Chains' => array(
            array('key' => 'style',         'label' => 'Style / Sub-Type', 'type' => 'select'),
            array('key' => 'metal_color',   'label' => 'Metal Color',      'type' => 'select'),
            array('key' => 'karat',         'label' => 'Karat / Purity',   'type' => 'select'),
            array('key' => 'stone_type',    'label' => 'Stone Type',       'type' => 'select'),
            array('key' => 'width_mm',      'label' => 'Chain Width',      'type' => 'select'),
            array('key' => 'length_range',  'label' => 'Chain Length',     'type' => 'select'),
            array('key' => 'gender',        'label' => 'Gender',           'type' => 'multi'),
            array('key' => 'price',         'label' => 'Price',            'type' => 'select'),
        ),
        'Bracelets' => array(
            array('key' => 'style',         'label' => 'Style / Sub-Type', 'type' => 'select'),
            array('key' => 'metal_color',   'label' => 'Metal Color',      'type' => 'select'),
            array('key' => 'karat',         'label' => 'Karat / Purity',   'type' => 'select'),
            array('key' => 'stone_type',    'label' => 'Stone Type',       'type' => 'select'),
            array('key' => 'stone_shape',   'label' => 'Stone Shape',      'type' => 'select'),
            array('key' => 'stone_color',   'label' => 'Stone Color',      'type' => 'select'),
            array('key' => 'stone_clarity', 'label' => 'Stone Clarity',    'type' => 'select'),
            array('key' => 'gender',        'label' => 'Gender',           'type' => 'multi'),
            array('key' => 'price',         'label' => 'Price',            'type' => 'select'),
        ),
    );

    // Perf: FORCE the new (menu_category, X) composite indexes.
    private $force_index_map = array(
        'style'        => 'idx_mc_style',
        'metal_color'  => 'idx_mc_metal',
        'karat'        => 'idx_mc_karat',
        'stone_type'   => 'idx_mc_stonetype',
        'stone_shape'  => 'idx_mc_stoneshape',
        'width_mm'     => 'idx_mc_width',
        'length_range' => 'idx_mc_length',
    );

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'admin_common_func', 'admin_mainmenu'));
        $this->load->database();
    }

    public function index()
    {
        $this->listing();
    }

    public function listing()
    {
        $data = array();
        $data['name'] = function_exists('getAdminDetails') ? getAdminDetails() : array();

        if (!function_exists('isadminlogin') || !isadminlogin()) {
            $output = $this->load->view('admin/login', $data, true);
            if (function_exists('output_page')) {
                output_page($output, $data);
            } else {
                echo $output;
            }
            return;
        }

        $page   = max(1, (int) $this->input->get('page'));
        $limit  = max(10, min(200, (int) $this->input->get('limit') ?: 50));
        $offset = ($page - 1) * $limit;
        $q      = trim((string) $this->input->get('q'));

        $f_category = trim((string) $this->input->get('category'));

        $columns = $this->get_table_columns($this->table);
        if (empty($columns)) {
            show_error('Table not found or has no columns: urban_jewelry');
            return;
        }

        $col_category = $this->resolve_col($columns, array('menu_category', 'category', 'Category'));

        // Imports of the Urban feed have used both normalized database names
        // and the original spreadsheet headings. Resolve either form so a
        // fresh table upload cannot leave the admin dropdowns empty.
        $col_by_key = array(
            'style'         => $this->resolve_col($columns, array('style_sub_type', 'Sub-Type', 'sub_type', 'Style / Sub-Type', 'style')),
            'metal_color'   => $this->resolve_col($columns, array('metal_color', 'Metal Color')),
            'karat'         => $this->resolve_col($columns, array('karat', 'Karat / Purity', 'Metal Karat', 'metal_karat')),
            'stone_type'    => $this->resolve_col($columns, array('stone_type', 'Stone Type')),
            'stone_shape'   => $this->resolve_col($columns, array('stone_shape', 'Stone Shape')),
            'stone_color'   => $this->resolve_col($columns, array('stone_color', 'Stone Color')),
            'stone_clarity' => $this->resolve_col($columns, array('stone_clarity', 'Stone Clarity')),
            'width_mm'      => $this->resolve_col($columns, array('width_mm', 'Width MM', 'Chain Width')),
            'length_range'  => $this->resolve_col($columns, array('length_range', 'Length Range', 'Chain Length')),
            'price'         => $this->resolve_col($columns, array('price', 'Lowest Price', 'List Price (source)', 'list_price')),
        );
        $col_gender = $this->resolve_col($columns, array('gender'));

        $active_defs = isset($this->category_filter_map[$f_category])
            ? $this->category_filter_map[$f_category]
            : array();
        $active_keys = array();
        foreach ($active_defs as $def) {
            $active_keys[$def['key']] = true;
        }

        $filters = array();
        foreach (array('style', 'metal_color', 'karat', 'stone_type', 'stone_shape', 'stone_color', 'stone_clarity', 'width_mm', 'length_range', 'price') as $key) {
            $filters[$key] = isset($active_keys[$key]) ? trim((string) $this->input->get($key)) : '';
        }

        $genders_sel = array();
        if (isset($active_keys['gender'])) {
            $raw = $this->input->get('gender');
            if (!is_array($raw)) {
                $raw = ($raw !== null && $raw !== '') ? array($raw) : array();
            }
            $genders_sel = array_values(array_intersect($this->genders, array_map('trim', $raw)));
        }

        $safe = str_replace('`', '``', $this->table);
        $where = '1=1';
        $binds = array();

        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $prefer = array('id', 'sku', 'SKU', 'name', 'Name', 'title', 'product_name', 'menu_category', 'style_sub_type', 'description');
            $parts = array();
            foreach ($prefer as $col) {
                if (in_array($col, $columns, true)) {
                    $parts[] = '`' . str_replace('`', '``', $col) . "` LIKE '%{$esc}%'";
                }
            }
            if (!empty($parts)) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        $where .= $this->category_where($col_category, $f_category, $binds);

        foreach (array('style', 'metal_color', 'karat', 'stone_type', 'stone_shape', 'stone_color', 'stone_clarity', 'width_mm', 'length_range') as $key) {
            if (isset($active_keys[$key])) {
                $where .= $this->append_eq_filter($col_by_key[$key], $filters[$key], $binds);
            }
        }
        if (isset($active_keys['price'])) {
            $where .= $this->price_bucket_where($col_by_key['price'], $filters['price'], $binds);
        }
        if (isset($active_keys['gender']) && !empty($genders_sel) && $col_gender !== '') {
            $where .= $this->gender_where($col_gender, $genders_sel, $binds);
        }

        $count_sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
        $count_q = empty($binds) ? $this->db->query($count_sql) : $this->db->query($count_sql, $binds);
        $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

        $order_col = in_array('id', $columns, true) ? 'id' : $columns[0];
        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY `" . str_replace('`', '``', $order_col) . "` ASC LIMIT " . (int) $offset . ', ' . (int) $limit;
        $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        $rows = ($query) ? $query->result_array() : array();

        $image_cols = array('image_gallery_urls');
        foreach ($columns as $col) {
            $cl = strtolower($col);
            if ($cl === 'product_url' || $cl === 'image_gallery_urls') {
                continue;
            }
            if (strpos($cl, 'image') !== false || strpos($cl, 'photo') !== false || strpos($cl, 'img') !== false) {
                $image_cols[] = $col;
            }
        }

        $data['page_name']   = 'Urban Jewelry';
        $data['table_name']  = $this->table;
        $data['columns']     = $columns;
        $data['rows']        = $rows;
        $data['total']       = $total;
        $data['page']        = $page;
        $data['limit']       = $limit;
        $data['total_pages'] = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']           = $q;
        $data['image_cols']  = $image_cols;
        $data['link_cols']   = array('product_url');

        $data['filter_category'] = $f_category;
        $data['filter_defs']     = $active_defs;
        $data['filters']         = $filters;
        $data['genders_sel']     = $genders_sel;

        $data['options_category'] = array_keys($this->category_map);

        $ctx = array(
            'f_category' => $f_category, 'filters' => $filters, 'genders_sel' => $genders_sel,
            'active_keys' => $active_keys,
            'col_category' => $col_category, 'col_gender' => $col_gender, 'col_by_key' => $col_by_key,
        );

        $data['filter_options'] = array();
        foreach ($active_defs as $def) {
            $key = $def['key'];
            if ($key === 'gender') {
                $data['filter_options'][$key] = $this->genders;
                continue;
            }
            if ($key === 'price') {
                $data['filter_options'][$key] = array_keys($this->price_buckets);
                continue;
            }
            list($w, $b) = $this->build_where_excluding($key, $ctx);
            // The feed table may be replaced during import, so its optional
            // indexes are not guaranteed to survive. At only a few thousand
            // rows the unforced DISTINCT query is fast and, more importantly,
            // always returns the complete style/sub-style list.
            $data['filter_options'][$key] = $this->distinct_values($safe, $col_by_key[$key], $w, $b, 500);
        }

        $output = $this->load->view('admin/urban_jewelry_listing', $data, true);
        output_page($output, $data);
    }

    /**
     * Edit form for a single product's images. Shows the current Main
     * Image plus up to 4 gallery slots (image_gallery_urls is stored as
     * "url1||url2||url3||url4"), each with its own replace-file input and
     * recommended-size guidance text (informational only — uploaded images
     * are accepted as-is, not resized or rejected).
     */
    public function edit()
    {
        $data = array();
        $data['name'] = function_exists('getAdminDetails') ? getAdminDetails() : array();

        if (!function_exists('isadminlogin') || !isadminlogin()) {
            $output = $this->load->view('admin/login', $data, true);
            output_page($output, $data);
            return;
        }

        $id = (int) $this->input->get('id');
        if ($id <= 0) {
            show_error('Missing or invalid product id.');
            return;
        }

        $row = $this->db->query('SELECT * FROM `urban_jewelry` WHERE id = ?', array($id))->row_array();
        if (!$row) {
            show_error('Product not found: ' . $id);
            return;
        }

        $data['row'] = $row;
        $data['gallery'] = $this->split_gallery($row['image_gallery_urls']);
        $data['back_url'] = SITE_URL . 'urban_jewelry_admin/listing?pc=tpj&cp=tpj22';
        $data['msg'] = $this->session->flashdata('uj_msg');

        $output = $this->load->view('admin/urban_jewelry_edit', $data, true);
        output_page($output, $data);
    }

    /**
     * Handles the edit form's image replacements. Any slot left blank
     * (no file chosen) keeps its existing URL untouched.
     */
    public function save_image()
    {
        if (!function_exists('isadminlogin') || !isadminlogin()) {
            redirect('admin');
            return;
        }

        $id = (int) $this->input->post('id');
        if ($id <= 0) {
            show_error('Missing or invalid product id.');
            return;
        }

        $row = $this->db->query('SELECT * FROM `urban_jewelry` WHERE id = ?', array($id))->row_array();
        if (!$row) {
            show_error('Product not found: ' . $id);
            return;
        }

        $update = array();

        $new_main = $this->handle_image_upload('main_image', $id, 'main');
        if ($new_main !== '') {
            $update['image_main_url'] = $new_main;
        }

        $gallery = $this->split_gallery($row['image_gallery_urls']);
        $gallery_changed = false;
        for ($i = 0; $i < 4; $i++) {
            $new_slot = $this->handle_image_upload('gallery_image_' . $i, $id, 'gallery' . $i);
            if ($new_slot !== '') {
                $gallery[$i] = $new_slot;
                $gallery_changed = true;
            }
        }
        if ($gallery_changed) {
            $update['image_gallery_urls'] = implode('||', array_filter($gallery, function ($u) {
                return trim((string) $u) !== '';
            }));
        }

        if (!empty($update)) {
            $this->db->update('urban_jewelry', $update, array('id' => $id));
            $this->session->set_flashdata('uj_msg', 'Image(s) updated.');
        } else {
            $this->session->set_flashdata('uj_msg', 'No new image selected — nothing changed.');
        }

        redirect('urban_jewelry_admin/edit?id=' . $id);
    }

    /** Enable/Disable toggle — disabled products are hidden from the live
     *  storefront (Shop.php filters on is_enabled) but stay visible here in
     *  the admin list so they can be re-enabled. */
    public function toggle()
    {
        if (!function_exists('isadminlogin') || !isadminlogin()) {
            redirect('admin');
            return;
        }

        $id = (int) $this->input->get('id');
        if ($id <= 0) {
            show_error('Missing or invalid product id.');
            return;
        }

        $row = $this->db->query('SELECT is_enabled FROM `urban_jewelry` WHERE id = ?', array($id))->row_array();
        if (!$row) {
            show_error('Product not found: ' . $id);
            return;
        }

        $new_state = ((int) $row['is_enabled'] === 1) ? 0 : 1;
        $this->db->update('urban_jewelry', array('is_enabled' => $new_state), array('id' => $id));

        redirect($this->input->get('return') ?: 'urban_jewelry_admin/listing?pc=tpj&cp=tpj22');
    }

    /**
     * Per-image Enable/Disable within a product's 4-image gallery — lets
     * the admin choose to keep 2, 3, or all 4 of the gallery images active,
     * independent of the Main Image / whole-product toggle above.
     */
    public function toggle_gallery()
    {
        if (!function_exists('isadminlogin') || !isadminlogin()) {
            redirect('admin');
            return;
        }

        $id   = (int) $this->input->get('id');
        $slot = (int) $this->input->get('slot');
        if ($id <= 0 || $slot < 1 || $slot > 4) {
            show_error('Missing or invalid product id / gallery slot.');
            return;
        }

        $col = 'gallery' . $slot . '_enabled';
        $row = $this->db->query('SELECT `' . $col . '` AS v FROM `urban_jewelry` WHERE id = ?', array($id))->row_array();
        if (!$row) {
            show_error('Product not found: ' . $id);
            return;
        }

        $new_state = ((int) $row['v'] === 1) ? 0 : 1;
        $this->db->update('urban_jewelry', array($col => $new_state), array('id' => $id));

        redirect($this->input->get('return') ?: 'urban_jewelry_admin/listing?pc=tpj&cp=tpj22');
    }

    private function split_gallery($raw)
    {
        $raw = trim((string) $raw);
        $parts = $raw === '' ? array() : explode('||', $raw);
        $parts = array_map('trim', $parts);
        while (count($parts) < 4) {
            $parts[] = '';
        }
        return array_slice($parts, 0, 4);
    }

    /**
     * Uploads a single file field, if present, into uploads/urban_jewelry/
     * and returns the new public URL — or '' if no file was chosen (the
     * caller then leaves the existing URL untouched).
     */
    private function handle_image_upload($field, $id, $slot_label)
    {
        if (empty($_FILES[$field]) || empty($_FILES[$field]['name'])) {
            return '';
        }

        $upload_dir = FCPATH . 'uploads/urban_jewelry/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        $safe_name = 'uj-' . $id . '-' . $slot_label . '-' . time() . '.' . $ext;

        $config = array(
            'upload_path'   => $upload_dir,
            'allowed_types' => 'gif|jpg|jpeg|png|webp',
            'file_name'     => $safe_name,
            'overwrite'     => true,
            'max_size'      => 8192, // 8MB
        );
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!$this->upload->do_upload($field)) {
            $this->session->set_flashdata('uj_msg', 'Upload failed for ' . $slot_label . ': ' . strip_tags($this->upload->display_errors()));
            return '';
        }

        return SITE_URL . 'uploads/urban_jewelry/' . $safe_name;
    }

    private function category_where($col, $f_category, &$binds)
    {
        if ($col === '' || $f_category === '' || !isset($this->category_map[$f_category])) {
            return '';
        }
        $binds[] = $this->category_map[$f_category];
        return ' AND `' . str_replace('`', '``', $col) . '` = ?';
    }

    /**
     * Gender is stored as combo strings ("Men, Women, Unisex") rather than
     * true multi-select tags. Matches any row whose gender string contains
     * ANY of the selected tokens (OR across selections, LIKE per token —
     * same OR-of-LIKE pattern as Stuller's Style Tag multi-select).
     */
    private function gender_where($col, $genders_sel, &$binds)
    {
        $parts = array();
        foreach ($genders_sel as $g) {
            $esc = $this->db->escape_like_str($g);
            $parts[] = '`' . str_replace('`', '``', $col) . "` LIKE '%{$esc}%'";
        }
        return $parts ? (' AND (' . implode(' OR ', $parts) . ')') : '';
    }

    private function price_bucket_where($col, $bucket, &$binds)
    {
        if ($col === '' || $bucket === '' || !isset($this->price_buckets[$bucket])) {
            return '';
        }
        list($min, $max) = $this->price_buckets[$bucket];
        $expr = 'CAST(`' . str_replace('`', '``', $col) . '` AS DECIMAL(10,2))';
        $parts = array();
        if ($min !== null) {
            $parts[] = "{$expr} >= ?";
            $binds[] = $min;
        }
        if ($max !== null) {
            $parts[] = "{$expr} < ?";
            $binds[] = $max;
        }
        return $parts ? (' AND (' . implode(' AND ', $parts) . ')') : '';
    }

    private function append_eq_filter($col, $value, &$binds)
    {
        if ($col === '' || $value === '') {
            return '';
        }
        $binds[] = $value;
        return ' AND `' . str_replace('`', '``', $col) . '` = ?';
    }

    private function resolve_col($columns, $candidates)
    {
        $lower = array();
        foreach ($columns as $c) {
            $lower[strtolower($c)] = $c;
        }
        foreach ($candidates as $name) {
            if (isset($lower[strtolower($name)])) {
                return $lower[strtolower($name)];
            }
        }
        return '';
    }

    /**
     * Builds a WHERE clause from Category plus every active filter EXCEPT
     * $exclude_key, for computing that one dropdown's own option list.
     */
    private function build_where_excluding($exclude_key, $ctx)
    {
        $where = '';
        $binds = array();

        $where .= $this->category_where($ctx['col_category'], $ctx['f_category'], $binds);

        $filters = $ctx['filters'];
        foreach (array('style', 'metal_color', 'karat', 'stone_type', 'stone_shape', 'stone_color', 'stone_clarity', 'width_mm', 'length_range') as $key) {
            if ($key === $exclude_key || !isset($ctx['active_keys'][$key])) {
                continue;
            }
            $val = isset($filters[$key]) ? $filters[$key] : '';
            $col = $ctx['col_by_key'][$key];
            if ($val === '' || $col === '') {
                continue;
            }
            $where .= ' AND `' . str_replace('`', '``', $col) . '` = ?';
            $binds[] = $val;
        }

        if ($exclude_key !== 'price' && isset($ctx['active_keys']['price'])) {
            $where .= $this->price_bucket_where($ctx['col_by_key']['price'], $filters['price'], $binds);
        }
        if ($exclude_key !== 'gender' && isset($ctx['active_keys']['gender'])
            && !empty($ctx['genders_sel']) && $ctx['col_gender'] !== ''
        ) {
            $where .= $this->gender_where($ctx['col_gender'], $ctx['genders_sel'], $binds);
        }

        return array($where, $binds);
    }

    private function distinct_values($safe_table, $col, $extra_where = '', $extra_binds = array(), $limit = 500, $force_index = '')
    {
        if ($col === '') {
            return array();
        }
        $c = str_replace('`', '``', $col);
        $force_sql = $force_index !== '' ? ' FORCE INDEX (`' . str_replace('`', '``', $force_index) . '`)' : '';
        $sql = "SELECT DISTINCT `{$c}` AS v FROM `{$safe_table}`{$force_sql} WHERE `{$c}` IS NOT NULL AND TRIM(`{$c}`) <> ''{$extra_where} ORDER BY `{$c}` ASC LIMIT " . (int) $limit;
        $q = empty($extra_binds) ? $this->db->query($sql) : $this->db->query($sql, $extra_binds);
        $out = array();
        if ($q && $q->num_rows() > 0) {
            foreach ($q->result_array() as $r) {
                $v = trim((string) $r['v']);
                if ($v !== '') {
                    $out[] = $v;
                }
            }
        }
        return $out;
    }

    private function get_table_columns($table)
    {
        $cols = array();
        $q = $this->db->query('SHOW COLUMNS FROM `' . str_replace('`', '``', $table) . '`');
        if ($q && $q->num_rows() > 0) {
            foreach ($q->result_array() as $r) {
                $cols[] = $r['Field'];
            }
        }
        return $cols;
    }
}
