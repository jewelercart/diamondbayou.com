<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Stuller Admin — filtered_stuller_products_fixed
 *
 * Category-driven filter panel, per the Overview + Filter Glossary sheets:
 * picking a Category shows only the filters relevant to that category.
 *
 * URL: stuller_admin/listing?pc=tpj&cp=tpj12
 */
class Stuller_admin extends CI_Controller
{
    private $table = 'filtered_stuller_products_fixed';

    /** Metal phrases parsed from product name — no dedicated metal column exists. */
    private $metal_patterns = array(
        '10K Rose Gold', '10K White Gold', '10K Yellow Gold',
        '14K Rose Gold', '14K White Gold', '14K Yellow Gold',
        '18K Rose Gold', '18K White Gold', '18K Yellow Gold',
        '22K Gold', '24K Gold',
        'Platinum', 'Palladium',
        'Sterling Silver', 'Silver',
        'Two-Tone', 'Tri-Tone',
    );

    /** Simplified style tags matched inside stuller_group_description */
    private $style_tags = array(
        'Solitaire', 'Halo', 'Accented', 'Channel', 'Pavé', 'Pave',
        'Vintage', 'Twisted', 'Shank', 'Peg', 'Baguette', 'Three Stone',
        'Anniversary', 'Wedding', 'Engagement', 'Band', 'Eternity',
        'Cathedral', 'Bypass', 'Split', 'Bezel', 'Prong',
    );

    // Category (Website Nav Name) → raw stuller_category DB value(s).
    // "Jewelry" is folded into Wedding Bands per the Overview sheet's notes
    // (its sub-types are all Eternity/Anniversary Band styles). The raw
    // "Gemstones" category and blank-category rows aren't part of the
    // site's 5 nav categories and are excluded entirely.
    private $category_map = array(
        'Engagement Rings'   => array('Engagements-Rings'),
        'Wedding Bands'      => array('Wedding-Bands', 'Jewelry'),
        'Chains'             => array('Chains'),
        'Diamonds (Stuller)' => array('Diamonds'),
        'Lab-Grown Diamonds' => array('Lab-grown-diamonds'),
    );

    // Perf: composite (stuller_category, X) indexes exist for these
    // columns, but MySQL's optimizer doesn't always pick them over the
    // single-column index it already had — FORCE INDEX makes it use the
    // composite, cutting these DISTINCT-per-category queries from ~5-13s to
    // ~1-6s on the largest categories (1.2-2.5M rows).
    private $force_index_map = array(
        'center_shape' => 'idx_stcat_shape',
        'description'  => 'idx_stcat_desc',
        'product_type' => 'idx_stcat_prodtype',
    );

    // Price is range-bucketed rather than a raw distinct-value dropdown —
    // same reasoning and pattern as Carat Weight on the Diamonds page: not
    // just faster (avoids an expensive DISTINCT scan on a huge category),
    // but a plain distinct-price dropdown with hundreds of exact values
    // isn't a usable filter to begin with. Range is [min, max) except the
    // first (< max) and last (>= min).
    private $price_buckets = array(
        'Under $250'          => array(null, 250),
        '$250 - $499'         => array(250, 500),
        '$500 - $999'         => array(500, 1000),
        '$1,000 - $1,999'     => array(1000, 2000),
        '$2,000 - $3,999'     => array(2000, 4000),
        '$4,000 - $7,999'     => array(4000, 8000),
        '$8,000 - $15,999'    => array(8000, 16000),
        '$16,000 & Up'        => array(16000, null),
    );

    // Category → Recommended Filters, per the Overview sheet. Band/Ring
    // Style (raw) and Description/Sub-Type are the same underlying column
    // (stuller_group_description) — just labeled per category, per the
    // Filter Glossary. Style Tag (the simplified/derived keyword match)
    // only applies to the three ring-shaped categories.
    private $category_filter_map = array(
        'Engagement Rings' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',              'type' => 'select'),
            array('key' => 'center_shape', 'label' => 'Center Stone Shape',      'type' => 'select'),
            array('key' => 'description',  'label' => 'Band / Ring Style (raw)', 'type' => 'select'),
            array('key' => 'style_tag',    'label' => 'Style Tag',               'type' => 'multi'),
            array('key' => 'product_type', 'label' => 'Component Type',          'type' => 'select'),
            array('key' => 'price',        'label' => 'Price',                   'type' => 'select'),
        ),
        'Wedding Bands' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',              'type' => 'select'),
            array('key' => 'center_shape', 'label' => 'Center Stone Shape',      'type' => 'select'),
            array('key' => 'description',  'label' => 'Band / Ring Style (raw)', 'type' => 'select'),
            array('key' => 'style_tag',    'label' => 'Style Tag',               'type' => 'multi'),
            array('key' => 'product_type', 'label' => 'Component Type',          'type' => 'select'),
            array('key' => 'price',        'label' => 'Price',                   'type' => 'select'),
        ),
        'Chains' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',             'type' => 'select'),
            array('key' => 'center_shape', 'label' => 'Center Stone Shape',     'type' => 'select'),
            array('key' => 'description',  'label' => 'Description / Sub-Type', 'type' => 'select'),
            array('key' => 'product_type', 'label' => 'Chain / Component Type', 'type' => 'select'),
            array('key' => 'price',        'label' => 'Price',                  'type' => 'select'),
        ),
        'Diamonds (Stuller)' => array(
            array('key' => 'center_shape', 'label' => 'Shape',                  'type' => 'select'),
            array('key' => 'description',  'label' => 'Description / Sub-Type', 'type' => 'select'),
            array('key' => 'product_type', 'label' => 'Product Type',           'type' => 'select'),
            array('key' => 'price',        'label' => 'Price',                  'type' => 'select'),
        ),
        'Lab-Grown Diamonds' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',              'type' => 'select'),
            array('key' => 'center_shape', 'label' => 'Center Stone Shape',      'type' => 'select'),
            array('key' => 'description',  'label' => 'Band / Ring Style (raw)', 'type' => 'select'),
            array('key' => 'style_tag',    'label' => 'Style Tag',               'type' => 'multi'),
            array('key' => 'price',        'label' => 'Price',                   'type' => 'select'),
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

        $col_category     = $this->resolve_col($columns, array('stuller_category', 'Category'));
        $col_description  = $this->resolve_col($columns, array('stuller_group_description'));
        $col_product_type = $this->resolve_col($columns, array('stuller_product_type'));
        $col_name         = $this->resolve_col($columns, array('name', 'Name'));
        $col_center_shape = $this->resolve_col($columns, array('stuller_center_stone_shape'));
        $col_price        = $this->resolve_col($columns, array('list_price', 'stuller_showcase_price', 'Sale Price'));

        // The production import's category values change with the source
        // feed (currently Rings, Pendants, Earrings, etc.). Build the menu
        // from the table instead of filtering with obsolete hard-coded
        // values such as Engagements-Rings, which returned zero products.
        if ($col_category !== '') {
            $safe_table = str_replace('`', '``', $this->table);
            $safe_category = str_replace('`', '``', $col_category);
            $category_q = $this->db->query("SELECT DISTINCT `{$safe_category}` AS category FROM `{$safe_table}` WHERE `{$safe_category}` IS NOT NULL AND TRIM(`{$safe_category}`) <> '' ORDER BY `{$safe_category}` ASC LIMIT 100");
            if ($category_q && $category_q->num_rows()) {
                $dynamic_map = array();
                foreach ($category_q->result_array() as $category_row) {
                    $category_name = trim((string) $category_row['category']);
                    if ($category_name === '') { continue; }
                    $dynamic_map[$category_name] = array($category_name);
                    if (!isset($this->category_filter_map[$category_name])) {
                        $category_lower = strtolower($category_name);
                        if (strpos($category_lower, 'ring') !== false || strpos($category_lower, 'band') !== false) {
                            $this->category_filter_map[$category_name] = $this->category_filter_map['Engagement Rings'];
                        } elseif (strpos($category_lower, 'diamond') !== false && strpos($category_lower, 'lab') !== false) {
                            $this->category_filter_map[$category_name] = $this->category_filter_map['Lab-Grown Diamonds'];
                        } elseif (strpos($category_lower, 'diamond') !== false) {
                            $this->category_filter_map[$category_name] = $this->category_filter_map['Diamonds (Stuller)'];
                        } else {
                            $this->category_filter_map[$category_name] = $this->category_filter_map['Chains'];
                        }
                    }
                }
                if ($dynamic_map) { $this->category_map = $dynamic_map; }
            }
        }
        if ($f_category !== '' && !isset($this->category_map[$f_category])) {
            $f_category = '';
        }

        // Only the filters relevant to the selected category are active.
        $active_defs = isset($this->category_filter_map[$f_category])
            ? $this->category_filter_map[$f_category]
            : array();
        $active_keys = array();
        foreach ($active_defs as $def) {
            $active_keys[$def['key']] = true;
        }

        $filters = array();
        foreach (array('metal_type', 'center_shape', 'description', 'product_type', 'price') as $key) {
            $filters[$key] = isset($active_keys[$key]) ? trim((string) $this->input->get($key)) : '';
        }

        $style_tags_sel = array();
        if (isset($active_keys['style_tag'])) {
            $raw = $this->input->get('style_tag');
            if (!is_array($raw)) {
                $raw = ($raw !== null && $raw !== '') ? array($raw) : array();
            }
            $style_tags_sel = array_values(array_filter(array_map('trim', $raw)));
        }

        $safe = str_replace('`', '``', $this->table);
        $where = '1=1';
        $binds = array();

        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $search_cols = array('id', 'sku', 'SKU', 'stuller_sku', 'name', 'Name', 'stuller_category', 'stuller_group_description');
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

        $where .= $this->category_where($col_category, $f_category, $binds);

        if (isset($active_keys['center_shape'])) {
            $where .= $this->append_eq_filter($col_center_shape, $filters['center_shape'], $binds);
        }
        if (isset($active_keys['description'])) {
            $where .= $this->append_eq_filter($col_description, $filters['description'], $binds);
        }
        if (isset($active_keys['product_type'])) {
            $where .= $this->append_eq_filter($col_product_type, $filters['product_type'], $binds);
        }
        if (isset($active_keys['price'])) {
            $where .= $this->price_bucket_where($col_price, $filters['price'], $binds);
        }
        if (isset($active_keys['metal_type']) && $filters['metal_type'] !== '' && $col_name !== '') {
            $esc = $this->db->escape_like_str($filters['metal_type']);
            // Stuller names begin with their metal description. A prefix
            // match can use an index; the old leading wildcard forced a
            // multi-million-row scan and regularly hit Cloudflare's 504.
            $where .= ' AND `' . str_replace('`', '``', $col_name) . "` LIKE '{$esc}%'";
        }
        if (isset($active_keys['style_tag']) && !empty($style_tags_sel) && $col_description !== '') {
            $tag_parts = array();
            foreach ($style_tags_sel as $tag) {
                $esc = $this->db->escape_like_str($tag);
                $tag_parts[] = '`' . str_replace('`', '``', $col_description) . "` LIKE '%{$esc}%'";
            }
            $where .= ' AND (' . implode(' OR ', $tag_parts) . ')';
        }

        $has_active_filter = $q !== '' || array_filter($filters, 'strlen') || !empty($style_tags_sel);
        if ($has_active_filter) {
            // Fetch one extra row instead of counting every match. Exact
            // COUNT(*) is the dominant cost on filtered Stuller requests
            // and is unnecessary for rendering the current admin page.
            $query_limit = $limit + 1;
            $total = 0;
        } else {
            $count_sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
            $count_q = empty($binds) ? $this->db->query($count_sql) : $this->db->query($count_sql, $binds);
            $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;
            $query_limit = $limit;
        }

        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY `id` ASC LIMIT " . (int) $offset . ', ' . (int) $query_limit;
        $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        $rows = ($query) ? $query->result_array() : array();
        if ($has_active_filter) {
            $has_more = count($rows) > $limit;
            if ($has_more) { $rows = array_slice($rows, 0, $limit); }
            $total = $offset + count($rows) + ($has_more ? 1 : 0);
        }

        $data['page_name']   = 'Stuller';
        $data['table_name']  = $this->table;
        $data['columns']     = $columns;
        $data['rows']        = $rows;
        $data['total']       = $total;
        $data['page']        = $page;
        $data['limit']       = $limit;
        $data['total_pages'] = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']           = $q;
        $data['image_cols']  = array(
            'stuller_group_images_url', 'stuller_fully_set_images_url',
            'stuller_stone_map_image', 'stuller_image_url', 'image_url',
            'main_image_url', 'Image URL', 'StoneMapImage', 'Image_URL',
        );
        $data['link_cols']   = array('video_url');

        $data['filter_category'] = $f_category;
        $data['filter_defs']     = $active_defs;
        $data['filters']         = $filters;
        $data['style_tags_sel']  = $style_tags_sel;

        // Category dropdown: static list of the 5 real nav categories, in
        // the Overview sheet's order. "Jewelry"/"Gemstones"/blank rows in
        // the raw data aren't real nav categories and are excluded.
        $data['options_category'] = array_keys($this->category_map);

        $ctx = array(
            'f_category' => $f_category, 'filters' => $filters, 'style_tags_sel' => $style_tags_sel,
            'active_keys' => $active_keys,
            'col_category' => $col_category, 'col_center_shape' => $col_center_shape,
            'col_description' => $col_description, 'col_product_type' => $col_product_type,
            'col_name' => $col_name, 'col_price' => $col_price,
        );

        $col_by_key = array(
            'center_shape' => $col_center_shape,
            'description'  => $col_description,
            'product_type' => $col_product_type,
            'price'        => $col_price,
        );

        $data['filter_options'] = array();
        foreach ($active_defs as $def) {
            $key = $def['key'];
            if ($key === 'metal_type') {
                $data['filter_options'][$key] = $this->metal_patterns;
                continue;
            }
            if ($key === 'style_tag') {
                $data['filter_options'][$key] = $this->style_tags;
                continue;
            }
            if ($key === 'price') {
                // Perf: skip the per-bucket existence check — always offer
                // the full fixed bucket list, same as Carat on Diamonds.
                $data['filter_options'][$key] = array_keys($this->price_buckets);
                continue;
            }
            // Keep option lists category-scoped. Reapplying every selected
            // filter to each DISTINCT query caused several large scans per
            // request and offered little value in an admin listing.
            $b = array();
            $w = $this->category_where($col_category, $f_category, $b);
            $force_idx = isset($this->force_index_map[$key]) ? $this->force_index_map[$key] : '';
            $data['filter_options'][$key] = $this->distinct_values($safe, $col_by_key[$key], $w, $b, 500, $force_idx);
        }

        $output = $this->load->view('admin/stuller_api_listing', $data, true);
        output_page($output, $data);
    }

    /**
     * Category filter: matches any of the raw stuller_category values
     * mapped for this nav category (e.g. Wedding Bands = Wedding-Bands OR
     * Jewelry).
     */
    private function category_where($col, $f_category, &$binds)
    {
        if ($col === '' || $f_category === '' || !isset($this->category_map[$f_category])) {
            return '';
        }
        $raw_vals = $this->category_map[$f_category];
        $placeholders = implode(',', array_fill(0, count($raw_vals), '?'));
        foreach ($raw_vals as $rv) {
            $binds[] = $rv;
        }
        return ' AND `' . str_replace('`', '``', $col) . '` IN (' . $placeholders . ')';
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
        $col_map = array(
            'center_shape' => $ctx['col_center_shape'],
            'description'  => $ctx['col_description'],
            'product_type' => $ctx['col_product_type'],
        );
        foreach ($col_map as $key => $col) {
            if ($key === $exclude_key || !isset($ctx['active_keys'][$key])) {
                continue;
            }
            $val = isset($filters[$key]) ? $filters[$key] : '';
            if ($val === '' || $col === '') {
                continue;
            }
            $where .= ' AND `' . str_replace('`', '``', $col) . '` = ?';
            $binds[] = $val;
        }

        if ($exclude_key !== 'price' && isset($ctx['active_keys']['price'])) {
            $price_val = isset($filters['price']) ? $filters['price'] : '';
            $where .= $this->price_bucket_where($ctx['col_price'], $price_val, $binds);
        }

        if ($exclude_key !== 'metal_type' && isset($ctx['active_keys']['metal_type'])
            && $filters['metal_type'] !== '' && $ctx['col_name'] !== ''
        ) {
            $esc = $this->db->escape_like_str($filters['metal_type']);
            $where .= ' AND `' . str_replace('`', '``', $ctx['col_name']) . "` LIKE '%{$esc}%'";
        }

        if ($exclude_key !== 'style_tag' && isset($ctx['active_keys']['style_tag'])
            && !empty($ctx['style_tags_sel']) && $ctx['col_description'] !== ''
        ) {
            $tag_parts = array();
            foreach ($ctx['style_tags_sel'] as $tag) {
                $esc = $this->db->escape_like_str($tag);
                $tag_parts[] = '`' . str_replace('`', '``', $ctx['col_description']) . "` LIKE '%{$esc}%'";
            }
            $where .= ' AND (' . implode(' OR ', $tag_parts) . ')';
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

    /**
     * Builds a range WHERE fragment for a selected Price bucket (e.g.
     * "$1,000 - $1,999"), per $price_buckets. list_price is stored as
     * varchar but contains clean numeric strings, so it's cast for the
     * comparison — same pattern as Carat Weight on the Diamonds page.
     */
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
