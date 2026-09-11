<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Overnight Mounting Admin — overnight_mounting_api
 *
 * Category-driven filter panel, per the Overview + Filter Glossary sheets.
 *
 * Data-quality note (confirmed against the live table, not just the spec):
 * the column literally named `Category` actually holds sub-style/collection
 * labels (New Bridal, Twisted Shank, Round, ...), not a real top-level
 * category — despite the name. The real top-level category the Glossary
 * describes ("Category values: Rings, Pendants, Earrings, Bracelets,
 * Necklaces, matching ProductClass in the original file") is the
 * `ProductClass` column (RING/PENDANT/EARRING/BRACELET/NECKLACE). And
 * "Ring Type / Collection" is the top-level segment of the `categoryvalue`
 * column, which stores multiple comma-joined "Path/SubPath" strings (e.g.
 * "Engagement Rings/Halo/Round,New Styles,...") — parsed here via
 * SUBSTRING_INDEX, per the Glossary's "top-level segment of categoryvalue"
 * note.
 *
 * URL: overnight_mounting_admin/listing?pc=tpj&cp=tpj13
 */
class Overnight_mounting_admin extends CI_Controller
{
    private $table = 'overnight_mounting_api';

    /** categoryvalue holds "Path/SubPath,Path2/SubPath2,..." — this expression
     *  pulls the top-level segment of the first path. */
    const RING_TYPE_EXPR = "SUBSTRING_INDEX(SUBSTRING_INDEX(`categoryvalue`, ',', 1), '/', 1)";

    // Category (Website Nav Name) → real ProductClass DB value.
    private $category_map = array(
        'Rings'     => 'RING',
        'Pendants'  => 'PENDANT',
        'Earrings'  => 'EARRING',
        'Bracelets' => 'BRACELET',
        'Necklaces' => 'NECKLACE',
    );

    // Total Diamond Weight and Price are range-bucketed rather than raw
    // distinct-value dropdowns — same reasoning/pattern as Carat Weight and
    // Price on the Diamonds/Stuller pages: faster (avoids an expensive
    // DISTINCT scan — Price alone has up to 10,700 distinct raw values on
    // Rings) and a usable filter to begin with, since browsing thousands of
    // exact values isn't practical.
    private $weight_buckets = array(
        'Under 0.25ct'   => array(null, 0.25),
        '0.25 - 0.49ct'  => array(0.25, 0.50),
        '0.50 - 0.99ct'  => array(0.50, 1.00),
        '1.00 - 1.99ct'  => array(1.00, 2.00),
        '2.00 - 4.99ct'  => array(2.00, 5.00),
        '5.00 - 9.99ct'  => array(5.00, 10.00),
        '10.00ct & Up'   => array(10.00, null),
    );

    private $price_buckets = array(
        'Under $250'       => array(null, 250),
        '$250 - $499'      => array(250, 500),
        '$500 - $999'      => array(500, 1000),
        '$1,000 - $1,999'  => array(1000, 2000),
        '$2,000 - $3,999'  => array(2000, 4000),
        '$4,000 - $7,999'  => array(4000, 8000),
        '$8,000 & Up'      => array(8000, null),
    );

    // Perf: FORCE the new (ProductClass, X) composite indexes — table is
    // only ~28k rows so this matters less than on the Diamonds/Stuller
    // tables, but keeps every cascading query index-backed regardless.
    // No 'gemstone_type' entry: that filter unions 10 slot columns
    // (GemstoneType1..10, see distinct_gemstone_types()), so a single
    // named index doesn't apply the way it does for the others.
    private $force_index_map = array(
        'style'         => 'idx_pc_category',
        'metal_type'    => 'idx_pc_metaltype',
        'metal_color'   => 'idx_pc_metalcolor',
        'finish_level'  => 'idx_pc_finish',
        'center_shape'  => 'idx_pc_centershape',
        'ring_size'     => 'idx_pc_fingersize',
    );

    // Category → Recommended Filters, per the (client-updated) Overview
    // sheet. "Style" was added by the client after this page was first
    // built — it maps to the DB column literally named `Category` (see the
    // class docblock: that column is actually style/design labels like
    // Halo, Vintage, Marquise, Eternity, Cluster — confirmed 100% populated
    // across all 5 nav categories, e.g. "Graduating Necklaces"/"Paper Clip"
    // for Necklaces). Center Stone Shape has no data for Necklaces
    // (confirmed live: 0 populated rows) and isn't in the Overview's list
    // for Bracelets either, so both are excluded there. Ring Size only
    // applies to Rings.
    private $category_filter_map = array(
        'Rings' => array(
            array('key' => 'ring_type',      'label' => 'Ring Type / Collection', 'type' => 'select'),
            array('key' => 'style',          'label' => 'Style',                  'type' => 'select'),
            array('key' => 'metal_type',     'label' => 'Metal Type',             'type' => 'select'),
            array('key' => 'metal_color',    'label' => 'Metal Color',            'type' => 'select'),
            array('key' => 'finish_level',   'label' => 'Finish Level',           'type' => 'select'),
            array('key' => 'center_shape',   'label' => 'Center Stone Shape',     'type' => 'select'),
            array('key' => 'gemstone_type',  'label' => 'Gemstone Type',          'type' => 'select'),
            array('key' => 'ring_size',      'label' => 'Ring Size',              'type' => 'select'),
            array('key' => 'diamond_weight', 'label' => 'Total Diamond Weight',   'type' => 'select'),
            array('key' => 'price',          'label' => 'Price',                  'type' => 'select'),
        ),
        'Pendants' => array(
            array('key' => 'ring_type',      'label' => 'Collection',           'type' => 'select'),
            array('key' => 'style',          'label' => 'Style',                'type' => 'select'),
            array('key' => 'metal_type',     'label' => 'Metal Type',           'type' => 'select'),
            array('key' => 'metal_color',    'label' => 'Metal Color',          'type' => 'select'),
            array('key' => 'finish_level',   'label' => 'Finish Level',         'type' => 'select'),
            array('key' => 'center_shape',   'label' => 'Center Stone Shape',   'type' => 'select'),
            array('key' => 'gemstone_type',  'label' => 'Gemstone Type',        'type' => 'select'),
            array('key' => 'diamond_weight', 'label' => 'Total Diamond Weight', 'type' => 'select'),
            array('key' => 'price',          'label' => 'Price',                'type' => 'select'),
        ),
        'Earrings' => array(
            array('key' => 'ring_type',      'label' => 'Collection',           'type' => 'select'),
            array('key' => 'style',          'label' => 'Style',                'type' => 'select'),
            array('key' => 'metal_type',     'label' => 'Metal Type',           'type' => 'select'),
            array('key' => 'metal_color',    'label' => 'Metal Color',          'type' => 'select'),
            array('key' => 'finish_level',   'label' => 'Finish Level',         'type' => 'select'),
            array('key' => 'center_shape',   'label' => 'Center Stone Shape',   'type' => 'select'),
            array('key' => 'gemstone_type',  'label' => 'Gemstone Type',        'type' => 'select'),
            array('key' => 'diamond_weight', 'label' => 'Total Diamond Weight', 'type' => 'select'),
            array('key' => 'price',          'label' => 'Price',                'type' => 'select'),
        ),
        'Bracelets' => array(
            array('key' => 'ring_type',      'label' => 'Collection',           'type' => 'select'),
            array('key' => 'style',          'label' => 'Style',                'type' => 'select'),
            array('key' => 'metal_type',     'label' => 'Metal Type',           'type' => 'select'),
            array('key' => 'metal_color',    'label' => 'Metal Color',          'type' => 'select'),
            array('key' => 'finish_level',   'label' => 'Finish Level',         'type' => 'select'),
            array('key' => 'gemstone_type',  'label' => 'Gemstone Type',        'type' => 'select'),
            array('key' => 'diamond_weight', 'label' => 'Total Diamond Weight', 'type' => 'select'),
            array('key' => 'price',          'label' => 'Price',                'type' => 'select'),
        ),
        'Necklaces' => array(
            array('key' => 'ring_type',      'label' => 'Collection',           'type' => 'select'),
            array('key' => 'style',          'label' => 'Style',                'type' => 'select'),
            array('key' => 'metal_type',     'label' => 'Metal Type',           'type' => 'select'),
            array('key' => 'metal_color',    'label' => 'Metal Color',          'type' => 'select'),
            array('key' => 'finish_level',   'label' => 'Finish Level',         'type' => 'select'),
            array('key' => 'gemstone_type',  'label' => 'Gemstone Type',        'type' => 'select'),
            array('key' => 'diamond_weight', 'label' => 'Total Diamond Weight', 'type' => 'select'),
            array('key' => 'price',          'label' => 'Price',                'type' => 'select'),
        ),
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
            show_error('Table not found: ' . htmlspecialchars($this->table));
            return;
        }

        $col_product_class = $this->resolve_col($columns, array('ProductClass'));
        $col_style         = $this->resolve_col($columns, array('Category'));
        $col_metal_type    = $this->resolve_col($columns, array('metalType'));
        $col_metal_color   = $this->resolve_col($columns, array('metalColor'));
        $col_finish_level  = $this->resolve_col($columns, array('finishLevel'));
        $col_center_shape  = $this->resolve_col($columns, array('CenterShape'));
        // No single GemstoneType column — confirmed against the live schema,
        // it's flattened into up to 10 slots per row (GemstoneType1..10).
        $gemstone_type_cols = $this->resolve_multi_col($columns, 'GemstoneType', 10);
        $col_ring_size     = $this->resolve_col($columns, array('FingerSize'));
        $col_diamond_wt    = $this->resolve_col($columns, array('TotalDiamondWeight'));
        $col_price         = $this->resolve_col($columns, array('Price'));
        $col_categoryvalue = $this->resolve_col($columns, array('categoryvalue'));

        $active_defs = isset($this->category_filter_map[$f_category])
            ? $this->category_filter_map[$f_category]
            : array();
        $active_keys = array();
        foreach ($active_defs as $def) {
            $active_keys[$def['key']] = true;
        }

        $filters = array();
        foreach (array('ring_type', 'style', 'metal_type', 'metal_color', 'finish_level', 'center_shape', 'gemstone_type', 'ring_size', 'diamond_weight', 'price') as $key) {
            $filters[$key] = isset($active_keys[$key]) ? trim((string) $this->input->get($key)) : '';
        }

        $col_by_key = array(
            'style'         => $col_style,
            'metal_type'    => $col_metal_type,
            'metal_color'   => $col_metal_color,
            'finish_level'  => $col_finish_level,
            'center_shape'  => $col_center_shape,
            'gemstone_type' => $gemstone_type_cols,
            'ring_size'     => $col_ring_size,
        );

        $safe = str_replace('`', '``', $this->table);
        $where = '1=1';
        $binds = array();

        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $search_cols = array('sku', 'name', 'entity_id', 'id', 'categoryvalue', 'Category', 'ProductClass');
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

        $where .= $this->category_where($col_product_class, $f_category, $binds);

        foreach (array('style', 'metal_type', 'metal_color', 'finish_level', 'center_shape', 'gemstone_type', 'ring_size') as $key) {
            if (isset($active_keys[$key])) {
                $where .= $this->append_eq_filter($col_by_key[$key], $filters[$key], $binds);
            }
        }
        if (isset($active_keys['ring_type']) && $filters['ring_type'] !== '' && $col_categoryvalue !== '') {
            $where .= ' AND ' . self::RING_TYPE_EXPR . ' = ?';
            $binds[] = $filters['ring_type'];
        }
        if (isset($active_keys['diamond_weight'])) {
            $where .= $this->bucket_where($this->weight_buckets, $col_diamond_wt, $filters['diamond_weight'], $binds);
        }
        if (isset($active_keys['price'])) {
            $where .= $this->bucket_where($this->price_buckets, $col_price, $filters['price'], $binds);
        }

        $count_sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
        $count_q = empty($binds) ? $this->db->query($count_sql) : $this->db->query($count_sql, $binds);
        $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY `id` ASC LIMIT " . (int) $offset . ', ' . (int) $limit;
        $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        $rows = ($query) ? $query->result_array() : array();

        $data['page_name']   = 'Overnight Mounting';
        $data['table_name']  = $this->table;
        $data['columns']     = $columns;
        $data['rows']        = $rows;
        $data['total']       = $total;
        $data['page']        = $page;
        $data['limit']       = $limit;
        $data['total_pages'] = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']           = $q;
        $data['image_cols']  = array('Default_image_url', 'image1', 'image2', 'image3', 'image4');

        $data['filter_category'] = $f_category;
        $data['filter_defs']     = $active_defs;
        $data['filters']         = $filters;

        // Category dropdown: static list of the 5 real nav categories, per
        // the Overview sheet's order.
        $data['options_category'] = array_keys($this->category_map);

        $ctx = array(
            'f_category' => $f_category, 'filters' => $filters, 'active_keys' => $active_keys,
            'col_product_class' => $col_product_class, 'col_categoryvalue' => $col_categoryvalue,
            'col_diamond_wt' => $col_diamond_wt, 'col_price' => $col_price,
            'col_by_key' => $col_by_key,
        );

        $data['filter_options'] = array();
        foreach ($active_defs as $def) {
            $key = $def['key'];

            if ($key === 'diamond_weight') {
                $data['filter_options'][$key] = array_keys($this->weight_buckets);
                continue;
            }
            if ($key === 'price') {
                $data['filter_options'][$key] = array_keys($this->price_buckets);
                continue;
            }
            if ($key === 'ring_type') {
                list($w, $b) = $this->build_where_excluding($key, $ctx);
                $data['filter_options'][$key] = $this->distinct_ring_types($safe, $w, $b);
                continue;
            }
            if ($key === 'gemstone_type') {
                list($w, $b) = $this->build_where_excluding($key, $ctx);
                $data['filter_options'][$key] = $this->distinct_gemstone_types($safe, $gemstone_type_cols, $w, $b);
                continue;
            }

            list($w, $b) = $this->build_where_excluding($key, $ctx);
            $force_idx = isset($this->force_index_map[$key]) ? $this->force_index_map[$key] : '';
            $data['filter_options'][$key] = $this->distinct_values($safe, $col_by_key[$key], $w, $b, 500, $force_idx);
        }

        $output = $this->load->view('admin/overnight_mounting_api_listing', $data, true);
        output_page($output, $data);
    }

    /**
     * Category filter: ProductClass = the mapped raw value (RING, PENDANT,
     * etc.) — not the confusingly-named `Category` column, which actually
     * holds sub-style labels, not a real top-level category.
     */
    private function category_where($col, $f_category, &$binds)
    {
        if ($col === '' || $f_category === '' || !isset($this->category_map[$f_category])) {
            return '';
        }
        $binds[] = $this->category_map[$f_category];
        return ' AND `' . str_replace('`', '``', $col) . '` = ?';
    }

    private function bucket_where($buckets, $col, $bucket, &$binds)
    {
        if ($col === '' || $bucket === '' || !isset($buckets[$bucket])) {
            return '';
        }
        list($min, $max) = $buckets[$bucket];
        $expr = 'CAST(`' . str_replace('`', '``', $col) . '` AS DECIMAL(12,2))';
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

    // $col may be a single column name or an array of columns (matched if
    // ANY of them equals $value) — the latter is how gemstone_type's 10
    // slot columns get filtered.
    private function append_eq_filter($col, $value, &$binds)
    {
        if ($value === '') {
            return '';
        }
        $cols = array_filter(is_array($col) ? $col : array($col), 'strlen');
        if (empty($cols)) {
            return '';
        }
        $parts = array();
        foreach ($cols as $c) {
            $parts[] = '`' . str_replace('`', '``', $c) . '` = ?';
            $binds[] = $value;
        }
        return ' AND (' . implode(' OR ', $parts) . ')';
    }

    // Resolves "{$prefix}1".."{$prefix}{$max_n}" against the live columns,
    // returning only the slots that actually exist, in order.
    private function resolve_multi_col($columns, $prefix, $max_n)
    {
        $lower = array();
        foreach ($columns as $c) {
            $lower[strtolower($c)] = $c;
        }
        $out = array();
        for ($i = 1; $i <= $max_n; $i++) {
            $name = strtolower($prefix . $i);
            if (isset($lower[$name])) {
                $out[] = $lower[$name];
            }
        }
        return $out;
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

        $where .= $this->category_where($ctx['col_product_class'], $ctx['f_category'], $binds);

        $filters = $ctx['filters'];
        foreach (array('style', 'metal_type', 'metal_color', 'finish_level', 'center_shape', 'gemstone_type', 'ring_size') as $key) {
            if ($key === $exclude_key || !isset($ctx['active_keys'][$key])) {
                continue;
            }
            $val = isset($filters[$key]) ? $filters[$key] : '';
            $where .= $this->append_eq_filter($ctx['col_by_key'][$key], $val, $binds);
        }

        if ($exclude_key !== 'ring_type' && isset($ctx['active_keys']['ring_type'])
            && $filters['ring_type'] !== '' && $ctx['col_categoryvalue'] !== ''
        ) {
            $where .= ' AND ' . self::RING_TYPE_EXPR . ' = ?';
            $binds[] = $filters['ring_type'];
        }
        if ($exclude_key !== 'diamond_weight' && isset($ctx['active_keys']['diamond_weight'])) {
            $where .= $this->bucket_where($this->weight_buckets, $ctx['col_diamond_wt'], $filters['diamond_weight'], $binds);
        }
        if ($exclude_key !== 'price' && isset($ctx['active_keys']['price'])) {
            $where .= $this->bucket_where($this->price_buckets, $ctx['col_price'], $filters['price'], $binds);
        }

        return array($where, $binds);
    }

    // Request-scoped cache of which indexes actually exist on $this->table —
    // several force_index_map entries were never created on the live table
    // (confirmed: idx_pc_category exists, idx_pc_metaltype doesn't, error
    // 1176), so FORCE INDEX can't be trusted blindly. One SHOW INDEX query
    // covers every distinct_values() call in a request.
    private $_existing_indexes = null;

    private function index_exists($index_name)
    {
        if ($this->_existing_indexes === null) {
            $this->_existing_indexes = array();
            $q = $this->db->query('SHOW INDEX FROM `' . str_replace('`', '``', $this->table) . '`');
            if ($q) {
                foreach ($q->result_array() as $r) {
                    $this->_existing_indexes[$r['Key_name']] = true;
                }
            }
        }
        return isset($this->_existing_indexes[$index_name]);
    }

    private function distinct_values($safe_table, $col, $extra_where = '', $extra_binds = array(), $limit = 500, $force_index = '')
    {
        if ($col === '') {
            return array();
        }
        $c = str_replace('`', '``', $col);
        $force_sql = ($force_index !== '' && $this->index_exists($force_index))
            ? ' FORCE INDEX (`' . str_replace('`', '``', $force_index) . '`)' : '';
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

    /**
     * Distinct Ring Type/Collection values — the top-level segment of the
     * (comma-joined, multi-path) categoryvalue column. See RING_TYPE_EXPR.
     */
    private function distinct_ring_types($safe_table, $extra_where = '', $extra_binds = array())
    {
        $expr = self::RING_TYPE_EXPR;
        $sql = "SELECT DISTINCT {$expr} AS v FROM `{$safe_table}` WHERE `categoryvalue` IS NOT NULL AND TRIM(`categoryvalue`) <> ''{$extra_where} ORDER BY v ASC LIMIT 500";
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

    /**
     * Distinct Gemstone Type values — the live table has no single
     * GemstoneType column, it's flattened into up to 10 slots per row
     * (GemstoneType1..GemstoneType10, confirmed against the live schema),
     * so this unions whichever slot columns actually exist.
     */
    private function distinct_gemstone_types($safe_table, $cols, $extra_where = '', $extra_binds = array())
    {
        if (empty($cols)) {
            return array();
        }
        $branches = array();
        $binds = array();
        foreach ($cols as $col) {
            $c = str_replace('`', '``', $col);
            $branches[] = "SELECT `{$c}` AS v FROM `{$safe_table}` WHERE 1=1{$extra_where}";
            $binds = array_merge($binds, $extra_binds);
        }
        $sql = 'SELECT DISTINCT v FROM (' . implode(' UNION ALL ', $branches) . ') t'
             . " WHERE v IS NOT NULL AND TRIM(v) <> '' ORDER BY v ASC LIMIT 500";
        $q = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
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
