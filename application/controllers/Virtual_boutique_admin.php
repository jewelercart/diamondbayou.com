<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Virtual Boutique (Diamond) Admin
 * Table: filtered_diamond_products_fixed
 *
 * Filters:
 *   Category              → category_name
 *   Shape                 → x_shape
 *   Color                 → x_color_metal
 *   Clarity               → x_clarity
 *   Cut                   → x_cut
 *   Polish                → x_polish
 *   Symmetry              → x_symmetry
 *   Fluorescence          → x_fluorescence
 *   Certification (Lab)   → x_lab
 *   Origin / Country      → x_country
 *   Eye Clean             → x_eye_clean
 *   Availability          → x_availability
 *   Carat Weight          → x_carat
 *   Price                 → list_price
 *
 * URL: virtual_boutique_admin/listing?pc=tpj&cp=tpj3
 */
class Virtual_boutique_admin extends CI_Controller
{
    private $table = 'filtered_diamond_products_fixed';

    // Per the Filter Glossary: Cut/Polish/Symmetry/Fluorescence/Eye Clean
    // are stored as short codes — map to full names for display only (the
    // stored value/filter match is still the raw code).
    private $code_display_maps = array(
        'cut'          => array('EX' => 'Excellent', 'VG' => 'Very Good', 'GD' => 'Good', 'FR' => 'Fair', 'ID' => 'Ideal'),
        'polish'       => array('EX' => 'Excellent', 'VG' => 'Very Good', 'GD' => 'Good', 'FR' => 'Fair'),
        'symmetry'     => array('EX' => 'Excellent', 'VG' => 'Very Good', 'GD' => 'Good', 'FR' => 'Fair'),
        'fluorescence' => array('NON' => 'None', 'FNT' => 'Faint', 'SLT' => 'Slight', 'VSLT' => 'Very Slight', 'MED' => 'Medium', 'STG' => 'Strong', 'VST' => 'Very Strong'),
        'eye_clean'    => array('t' => 'Yes', 'f' => 'No'),
    );

    // Per the Filter Glossary: Carat Weight should be range-bucketed rather
    // than a full distinct-value dropdown (too many exact values). Each
    // bucket is [min, max) except the first (< max) and last (>= min).
    private $carat_buckets = array(
        'Under 0.50ct'  => array(null, 0.50),
        '0.50 - 0.69ct' => array(0.50, 0.70),
        '0.70 - 0.89ct' => array(0.70, 0.90),
        '0.90 - 0.99ct' => array(0.90, 1.00),
        '1.00 - 1.49ct' => array(1.00, 1.50),
        '1.50 - 1.99ct' => array(1.50, 2.00),
        '2.00 - 2.99ct' => array(2.00, 3.00),
        '3.00 - 3.99ct' => array(3.00, 4.00),
        '4.00 - 4.99ct' => array(4.00, 5.00),
        '5.00ct & Up'   => array(5.00, null),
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

        // Filter GET params
        // Client feedback 2026-07-23: Diamonds category (Color Diamonds
        // alone is 778k+ rows) was timing out computing cascading options
        // for all 14 filters on every page load. Cut down to just the 5
        // requested (Shape, Color, Clarity, Cut, Carat) — the rest are
        // commented out, not deleted, so they're a quick uncomment away if
        // performance is addressed later (e.g. DB indexes) and the client
        // wants them back.
        $filters = array(
            'category'     => trim((string) $this->input->get('category')),
            'shape'        => trim((string) $this->input->get('shape')),
            'color'        => trim((string) $this->input->get('color')),
            'clarity'      => trim((string) $this->input->get('clarity')),
            'cut'          => trim((string) $this->input->get('cut')),
            // 'polish'       => trim((string) $this->input->get('polish')),
            // 'symmetry'     => trim((string) $this->input->get('symmetry')),
            // 'fluorescence' => trim((string) $this->input->get('fluorescence')),
            // 'lab'          => trim((string) $this->input->get('lab')),
            // 'country'      => trim((string) $this->input->get('country')),
            // 'eye_clean'    => trim((string) $this->input->get('eye_clean')),
            // 'availability' => trim((string) $this->input->get('availability')),
            'carat'        => trim((string) $this->input->get('carat')),
            // 'price'        => trim((string) $this->input->get('price')),
        );

        $columns = $this->get_table_columns($this->table);
        if (empty($columns)) {
            show_error('Table not found: ' . htmlspecialchars($this->table));
            return;
        }

        // Logical filter key → candidate DB column names
        $filter_cols = array(
            'category'     => array('category_name', 'Category', 'x_category'),
            'shape'        => array('x_shape', 'Shape'),
            'color'        => array('x_color_metal', 'Color_Metal', 'color'),
            'clarity'      => array('x_clarity', 'Clarity'),
            'cut'          => array('x_cut', 'Cut'),
            // 'polish'       => array('x_polish', 'Polish'),
            // 'symmetry'     => array('x_symmetry', 'Symmetry'),
            // 'fluorescence' => array('x_fluorescence', 'Fluorescence'),
            // 'lab'          => array('x_lab', 'Lab'),
            // 'country'      => array('x_country', 'Country'),
            // 'eye_clean'    => array('x_eye_clean', 'Eye_Clean'),
            // 'availability' => array('x_availability', 'Availability'),
            'carat'        => array('x_carat', 'Carat'),
            // 'price'        => array('list_price', 'Price'),
        );

        $resolved = array();
        foreach ($filter_cols as $key => $candidates) {
            $resolved[$key] = $this->resolve_col($columns, $candidates);
        }

        $safe = str_replace('`', '``', $this->table);
        $where = '1=1';
        $binds = array();

        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $search_cols = array('id', 'sku', 'Internal_Reference', 'Name', 'default_code', 'category_name', 'Category', 'Certificate_No', 'x_certificate_no');
            $parts = array();
            foreach ($search_cols as $c) {
                if (in_array($c, $columns, true)) {
                    $parts[] = '`' . str_replace('`', '``', $c) . "` LIKE '%{$esc}%'";
                }
            }
            if (!empty($parts)) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        foreach ($filters as $key => $val) {
            if ($key === 'carat') {
                $where .= $this->carat_bucket_where($resolved['carat'], $val, $binds);
                continue;
            }
            $where .= $this->append_eq_filter($resolved[$key], $val, $binds);
        }

        $count_sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
        $count_q = empty($binds)
            ? $this->db->query($count_sql)
            : $this->db->query($count_sql, $binds);
        $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY `id` ASC LIMIT " . (int) $offset . ', ' . (int) $limit;
        $query = empty($binds)
            ? $this->db->query($sql)
            : $this->db->query($sql, $binds);
        $rows = ($query) ? $query->result_array() : array();

        // Client feedback 2026-07-23: filter columns (e.g. Color) weren't
        // visible in the results table — they existed but were buried among
        // this table's many columns off to the right. Put the active filter
        // columns (plus a few always-useful identity columns) first.
        $priority_cols = array_merge(
            array('id', 'sku', 'name', 'default_code'),
            array_values(array_filter($resolved))
        );
        $display_columns = $this->reorder_columns_for_display($columns, $priority_cols);

        $data['page_name']   = 'Loose Diamonds';
        $data['table_name']  = $this->table;
        $data['columns']     = $display_columns;
        $data['rows']        = $rows;
        $data['total']       = $total;
        $data['page']        = $page;
        $data['limit']       = $limit;
        $data['total_pages'] = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']           = $q;
        $data['image_cols']  = array('Image_URL', 'Image URL', 'image_url', 'x_image_url');
        $data['video_cols']  = array('Video_Link', 'Video Link', 'video_link', 'x_video_url', 'video_url');
        $data['filters']     = $filters;

        // Dropdown options from DISTINCT values
        $data['filter_defs'] = array(
            array('key' => 'category',     'label' => 'Category',            'all' => 'All Category'),
            array('key' => 'shape',        'label' => 'Shape',               'all' => 'All Shapes'),
            array('key' => 'color',        'label' => 'Color',               'all' => 'All Color'),
            array('key' => 'clarity',      'label' => 'Clarity',             'all' => 'All Clarity'),
            array('key' => 'cut',          'label' => 'Cut',                 'all' => 'All Cut'),
            // array('key' => 'polish',       'label' => 'Polish',              'all' => 'All Polish'),
            // array('key' => 'symmetry',     'label' => 'Symmetry',            'all' => 'All Symmetry'),
            // array('key' => 'fluorescence', 'label' => 'Fluorescence',        'all' => 'All Fluorescence'),
            // array('key' => 'lab',          'label' => 'Certification (Lab)', 'all' => 'All Labs'),
            // array('key' => 'country',      'label' => 'Origin / Country',    'all' => 'All Countries'),
            // array('key' => 'eye_clean',    'label' => 'Eye Clean',           'all' => 'All Eye Clean'),
            // array('key' => 'availability', 'label' => 'Availability',        'all' => 'All Availability'),
            array('key' => 'carat',        'label' => 'Carat Weight',        'all' => 'All Carat'),
            // array('key' => 'price',        'label' => 'Price',               'all' => 'All Price'),
        );

        $data['filter_options'] = array();
        $data['filter_option_labels'] = $this->code_display_maps;
        foreach ($filter_cols as $key => $_) {
            // Carat Weight is range-bucketed (see $carat_buckets), not a
            // distinct-value list — the buckets are fixed, but which ones
            // actually apply still respects every other active filter, so
            // we only need to know whether each bucket matches any row.
            if ($key === 'carat') {
                // Perf: skip the per-bucket existence check (10 extra
                // queries) — always offer the full fixed bucket list. A
                // bucket with no matches just returns 0 rows when picked,
                // same as any other filter combination with no results.
                $data['filter_options'][$key] = array_keys($this->carat_buckets);
                continue;
            }

            // FIX: each dropdown's options now respect every OTHER
            // currently-selected filter, so picking Category actually
            // narrows Shape, Color, Clarity, Cut, etc. instead of always
            // showing every value in the whole table (same bug/fix pattern
            // as the other 4 admin controllers in this project).
            list($where_excl, $binds_excl) = $this->build_where_excluding($resolved, $filters, $key);
            $options = $this->distinct_values($safe, $resolved[$key], $where_excl, $binds_excl);

            // Business rule: Color Diamonds and Color Lab Diamonds should
            // only ever show fancy color names (Black, Yellow, Pink, etc.)
            // in the Color dropdown, never the D-N colorless-scale letter
            // grades — even though both live in the same x_color_metal
            // column and both are technically present on these two
            // categories' rows. Natural Diamonds / Lab Diamonds are
            // unaffected and keep their normal D-N letter grade list.
            if ($key === 'color' && in_array($filters['category'], array('Color Diamonds', 'Color Lab Diamonds'), true)) {
                $options = array_values(array_filter($options, function ($v) {
                    return !preg_match('/^[D-N]$/', trim($v));
                }));
            }

            // Data-quality fix: category_name has stray non-diamond rows
            // (Earrings, Peg Head Mounts, Remounts, Round) mixed in that
            // don't belong in this table's 4 real categories. Whitelist the
            // Category dropdown to just those 4, per the Filter Glossary.
            if ($key === 'category') {
                $valid_categories = array('Natural Diamonds', 'Lab Diamonds', 'Color Diamonds', 'Color Lab Diamonds');
                $options = array_values(array_intersect($options, $valid_categories));
            }

            $data['filter_options'][$key] = $options;
        }

        $output = $this->load->view('admin/virtual_boutique_api_listing', $data, true);
        output_page($output, $data);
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
     * Puts $priority columns first (in the given order, skipping any that
     * don't exist or are duplicated), then every remaining column in its
     * original order. Used so the columns a filter can be set on are always
     * visible in the results table without scrolling.
     */
    private function reorder_columns_for_display($columns, $priority)
    {
        $priority = array_values(array_unique(array_filter($priority, function ($c) use ($columns) {
            return $c !== '' && in_array($c, $columns, true);
        })));
        $rest = array_values(array_diff($columns, $priority));
        return array_merge($priority, $rest);
    }

    /**
     * Builds a WHERE clause from every active filter EXCEPT $exclude_key,
     * for computing that one dropdown's own option list. Same
     * pattern/rationale as the other 4 admin controllers in this project.
     */
    private function build_where_excluding($resolved, $filters, $exclude_key)
    {
        $where = '';
        $binds = array();
        foreach ($filters as $key => $val) {
            if ($key === $exclude_key || $val === '') {
                continue;
            }
            $col = isset($resolved[$key]) ? $resolved[$key] : '';
            if ($col === '') {
                continue;
            }
            if ($key === 'carat') {
                $where .= $this->carat_bucket_where($col, $val, $binds);
                continue;
            }
            $where .= ' AND `' . str_replace('`', '``', $col) . '` = ?';
            $binds[] = $val;
        }
        return array($where, $binds);
    }

    /**
     * Builds a range WHERE fragment for a selected Carat Weight bucket
     * (e.g. "1.00 - 1.49ct"), per $carat_buckets. x_carat is stored as
     * varchar but contains clean numeric strings, so it's cast for the
     * comparison.
     */
    private function carat_bucket_where($col, $bucket, &$binds)
    {
        if ($col === '' || $bucket === '' || !isset($this->carat_buckets[$bucket])) {
            return '';
        }
        list($min, $max) = $this->carat_buckets[$bucket];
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

    /**
     * Returns only the carat buckets that have at least one matching row
     * under the current (other) active filters — same principle as the
     * cascading distinct_values() below, just for fixed buckets instead of
     * real distinct values.
     */
    private function carat_buckets_with_matches($safe_table, $col, $extra_where, $extra_binds)
    {
        if ($col === '') {
            return array();
        }
        $out = array();
        foreach ($this->carat_buckets as $label => $range) {
            $binds = $extra_binds;
            $bucket_where = $this->carat_bucket_where($col, $label, $binds);
            if ($bucket_where === '') {
                continue;
            }
            $c = str_replace('`', '``', $col);
            $sql = "SELECT 1 FROM `{$safe_table}` WHERE `{$c}` IS NOT NULL AND TRIM(`{$c}`) <> ''{$extra_where}{$bucket_where} LIMIT 1";
            $q = $this->db->query($sql, $binds);
            if ($q && $q->num_rows() > 0) {
                $out[] = $label;
            }
        }
        return $out;
    }

    private function distinct_values($safe_table, $col, $extra_where = '', $extra_binds = array())
    {
        if ($col === '') {
            return array();
        }
        $c = str_replace('`', '``', $col);
        $sql = "SELECT DISTINCT `{$c}` AS v FROM `{$safe_table}` WHERE `{$c}` IS NOT NULL AND TRIM(`{$c}`) <> ''{$extra_where} ORDER BY `{$c}` ASC LIMIT 500";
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
