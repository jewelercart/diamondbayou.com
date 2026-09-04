<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Stuller Admin — filtered_stuller_products_fixed
 *
 * Filters:
 *   Category                  → stuller_category
 *   Description / Sub-Type    → stuller_group_description
 *   Product Type              → stuller_product_type
 *   Metal Type                → name (parsed, LIKE)
 *   Center Stone Shape        → stuller_center_stone_shape
 *   Band / Ring Style (raw)   → stuller_group_description
 *   Style Tag (multi-select)  → stuller_group_description (LIKE keywords)
 *   Price                     → list_price
 *
 * URL: stuller_admin/listing?pc=tpj&cp=tpj12
 */
class Stuller_admin extends CI_Controller
{
    private $table = 'filtered_stuller_products_fixed';

    /** Metal phrases parsed from product name */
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

        $filters = array(
            'category'     => trim((string) $this->input->get('category')),
            'description'  => trim((string) $this->input->get('description')),
            'product_type' => trim((string) $this->input->get('product_type')),
            'metal_type'   => trim((string) $this->input->get('metal_type')),
            'center_shape' => trim((string) $this->input->get('center_shape')),
            'band_style'   => trim((string) $this->input->get('band_style')),
            'price'        => trim((string) $this->input->get('price')),
        );

        // Multi-select style tags: style_tag[]=Halo&style_tag[]=Shank
        $style_tags_sel = $this->input->get('style_tag');
        if (!is_array($style_tags_sel)) {
            $style_tags_sel = ($style_tags_sel !== null && $style_tags_sel !== '')
                ? array($style_tags_sel) : array();
        }
        $style_tags_sel = array_values(array_filter(array_map('trim', $style_tags_sel)));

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

        $where .= $this->append_eq_filter($col_category, $filters['category'], $binds);
        $where .= $this->append_eq_filter($col_description, $filters['description'], $binds);
        $where .= $this->append_eq_filter($col_product_type, $filters['product_type'], $binds);
        $where .= $this->append_eq_filter($col_center_shape, $filters['center_shape'], $binds);
        $where .= $this->append_eq_filter($col_description, $filters['band_style'], $binds);
        $where .= $this->append_eq_filter($col_price, $filters['price'], $binds);

        // Metal Type: parsed from name → LIKE
        if ($filters['metal_type'] !== '' && $col_name !== '') {
            $esc = $this->db->escape_like_str($filters['metal_type']);
            $where .= ' AND `' . str_replace('`', '``', $col_name) . "` LIKE '%{$esc}%'";
        }

        // Style Tag multi-select: each tag OR-matched in description (OR within tags = match any)
        if (!empty($style_tags_sel) && $col_description !== '') {
            $tag_parts = array();
            foreach ($style_tags_sel as $tag) {
                $esc = $this->db->escape_like_str($tag);
                $tag_parts[] = '`' . str_replace('`', '``', $col_description) . "` LIKE '%{$esc}%'";
            }
            if (!empty($tag_parts)) {
                $where .= ' AND (' . implode(' OR ', $tag_parts) . ')';
            }
        }

        $count_sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
        $count_q = empty($binds) ? $this->db->query($count_sql) : $this->db->query($count_sql, $binds);
        $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY `id` ASC LIMIT " . (int) $offset . ', ' . (int) $limit;
        $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        $rows = ($query) ? $query->result_array() : array();

        $data['page_name']   = 'Stuller';
        $data['table_name']  = $this->table;
        $data['columns']     = $columns;
        $data['rows']        = $rows;
        $data['total']       = $total;
        $data['page']        = $page;
        $data['limit']       = $limit;
        $data['total_pages'] = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']           = $q;
        $data['filters']     = $filters;
        $data['style_tags_sel'] = $style_tags_sel;
        $data['image_cols']  = array(
            'stuller_group_images_url', 'stuller_fully_set_images_url',
            'stuller_stone_map_image', 'stuller_image_url', 'image_url',
            'Image URL', 'StoneMapImage', 'Image_URL',
        );

        $data['filter_defs'] = array(
            array('key' => 'category',     'label' => 'Category',               'all' => 'All Category',   'type' => 'select'),
            array('key' => 'description',  'label' => 'Description / Sub-Type', 'all' => 'All Descriptions','type' => 'select'),
            array('key' => 'product_type', 'label' => 'Product Type',           'all' => 'All Types',      'type' => 'select'),
            array('key' => 'metal_type',   'label' => 'Metal Type',             'all' => 'All Metals',     'type' => 'select'),
            array('key' => 'center_shape', 'label' => 'Center Stone Shape',     'all' => 'All Shapes',     'type' => 'select'),
            array('key' => 'band_style',   'label' => 'Band / Ring Style',      'all' => 'All Styles',     'type' => 'select'),
            array('key' => 'style_tag',    'label' => 'Style Tag',              'all' => '',               'type' => 'multi'),
            array('key' => 'price',        'label' => 'Price',                  'all' => 'All Prices',     'type' => 'select'),
        );

        $data['filter_options'] = array(
            'category'     => $this->distinct_values($safe, $col_category),
            'description'  => $this->distinct_values($safe, $col_description),
            'product_type' => $this->distinct_values($safe, $col_product_type),
            'metal_type'   => $this->metal_patterns,
            'center_shape' => $this->distinct_values($safe, $col_center_shape),
            'band_style'   => $this->distinct_values($safe, $col_description),
            'style_tag'    => $this->style_tags,
            'price'        => $this->distinct_values($safe, $col_price, 200),
        );

        $output = $this->load->view('admin/stuller_api_listing', $data, true);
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

    private function distinct_values($safe_table, $col, $limit = 500)
    {
        if ($col === '') {
            return array();
        }
        $c = str_replace('`', '``', $col);
        $sql = "SELECT DISTINCT `{$c}` AS v FROM `{$safe_table}` WHERE `{$c}` IS NOT NULL AND TRIM(`{$c}`) <> '' ORDER BY `{$c}` ASC LIMIT " . (int) $limit;
        $q = $this->db->query($sql);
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
