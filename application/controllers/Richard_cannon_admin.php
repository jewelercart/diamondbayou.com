<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Richard Cannon Admin
 * Table: filtered_richard_cannon_products_fixed
 *
 * Category-driven filter panel, per the Overview + Filter Glossary sheets:
 * picking a Category shows only the filters relevant to that category,
 * each pulling from the real DB column documented in the Glossary tab.
 *
 * URL: richard_cannon_admin/listing?pc=tpj&cp=tpd4
 */
class Richard_cannon_admin extends CI_Controller
{
    private $table = 'filtered_richard_cannon_products_fixed';

    // Category (Website Nav Name) → Recommended Filters, per the Overview
    // sheet. Column candidates per filter label, per the Filter Glossary
    // sheet's Richard Cannon block.
    private $category_filter_map = array(
        'Rings' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',    'col' => array('x_metal_content')),
            array('key' => 'shape',        'label' => 'Diamond Shape', 'col' => array('x_shape')),
            array('key' => 'color',        'label' => 'Diamond Color', 'col' => array('x_color')),
            array('key' => 'setting_type', 'label' => 'Setting Type',  'col' => array('x_setting_type')),
            array('key' => 'gemstone',     'label' => 'Gemstone',      'col' => array('x_stone_type')),
            array('key' => 'size',         'label' => 'Ring Size',     'col' => array('x_size')),
            array('key' => 'price',        'label' => 'Price',         'col' => array('list_price')),
        ),
        'Chains' => array(
            array('key' => 'metal_type',  'label' => 'Metal Type',   'col' => array('x_metal_content')),
            array('key' => 'chain_style', 'label' => 'Chain Style',  'col' => array('x_chain_type')),
            array('key' => 'clasp_type',  'label' => 'Clasp Type',   'col' => array('x_clasp')),
            array('key' => 'size',        'label' => 'Chain Length', 'col' => array('x_size')),
            array('key' => 'price',       'label' => 'Price',        'col' => array('list_price')),
        ),
        'Bracelets' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',       'col' => array('x_metal_content')),
            array('key' => 'chain_style',  'label' => 'Bracelet Style',   'col' => array('x_chain_type')),
            array('key' => 'clasp_type',   'label' => 'Clasp Type',       'col' => array('x_clasp')),
            array('key' => 'setting_type', 'label' => 'Setting Type',     'col' => array('x_setting_type')),
            array('key' => 'gemstone',     'label' => 'Gemstone',         'col' => array('x_stone_type')),
            array('key' => 'size',         'label' => 'Bracelet Length',  'col' => array('x_size')),
            array('key' => 'price',        'label' => 'Price',            'col' => array('list_price')),
        ),
        'Earrings' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',    'col' => array('x_metal_content')),
            array('key' => 'shape',        'label' => 'Diamond Shape', 'col' => array('x_shape')),
            array('key' => 'color',        'label' => 'Diamond Color', 'col' => array('x_color')),
            array('key' => 'setting_type', 'label' => 'Setting Type',  'col' => array('x_setting_type')),
            array('key' => 'back_type',    'label' => 'Back Type',     'col' => array('x_backing')),
            array('key' => 'gemstone',     'label' => 'Gemstone',      'col' => array('x_stone_type')),
            array('key' => 'price',        'label' => 'Price',         'col' => array('list_price')),
        ),
        'Necklaces' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',      'col' => array('x_metal_content')),
            array('key' => 'chain_style',  'label' => 'Chain Style',     'col' => array('x_chain_type')),
            array('key' => 'clasp_type',   'label' => 'Clasp Type',      'col' => array('x_clasp')),
            array('key' => 'setting_type', 'label' => 'Setting Type',    'col' => array('x_setting_type')),
            array('key' => 'shape',        'label' => 'Diamond Shape',   'col' => array('x_shape')),
            array('key' => 'gemstone',     'label' => 'Gemstone',        'col' => array('x_stone_type')),
            array('key' => 'size',         'label' => 'Necklace Length', 'col' => array('x_size')),
            array('key' => 'price',        'label' => 'Price',           'col' => array('list_price')),
        ),
        'Bangles' => array(
            array('key' => 'metal_type', 'label' => 'Metal Type',  'col' => array('x_metal_content')),
            array('key' => 'clasp_type', 'label' => 'Clasp Type',  'col' => array('x_clasp')),
            array('key' => 'size',       'label' => 'Bangle Size', 'col' => array('x_size')),
            array('key' => 'price',      'label' => 'Price',       'col' => array('list_price')),
        ),
        'Anklets' => array(
            array('key' => 'metal_type',  'label' => 'Metal Type',    'col' => array('x_metal_content')),
            array('key' => 'chain_style', 'label' => 'Chain Style',   'col' => array('x_chain_type')),
            array('key' => 'clasp_type',  'label' => 'Clasp Type',    'col' => array('x_clasp')),
            array('key' => 'size',        'label' => 'Anklet Length', 'col' => array('x_size')),
            array('key' => 'price',       'label' => 'Price',         'col' => array('list_price')),
        ),
        'Pendants' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',              'col' => array('x_metal_content')),
            array('key' => 'shape',        'label' => 'Diamond Shape',           'col' => array('x_shape')),
            array('key' => 'chain_style',  'label' => 'Chain Style (if incl.)',  'col' => array('x_chain_type')),
            array('key' => 'setting_type', 'label' => 'Setting Type',            'col' => array('x_setting_type')),
            array('key' => 'gemstone',     'label' => 'Gemstone',                'col' => array('x_stone_type')),
            array('key' => 'price',        'label' => 'Price',                   'col' => array('list_price')),
        ),
        'Toe Rings' => array(
            array('key' => 'metal_type',   'label' => 'Metal Type',    'col' => array('x_metal_content')),
            array('key' => 'shape',        'label' => 'Diamond Shape', 'col' => array('x_shape')),
            array('key' => 'setting_type', 'label' => 'Setting Type',  'col' => array('x_setting_type')),
            array('key' => 'price',        'label' => 'Price',         'col' => array('list_price')),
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

        $col_category = $this->resolve_col($columns, array('category_name', 'Category', 'x_category'));

        // Only the filters relevant to the selected category are active.
        // Values from a previously-selected category's filters (different
        // meaning, e.g. Ring Size vs Chain Length both stored in x_size)
        // are intentionally NOT read here, since they don't apply once the
        // category changes.
        $active_defs = isset($this->category_filter_map[$f_category])
            ? $this->category_filter_map[$f_category]
            : array();

        $resolved = array();
        $filters  = array();
        foreach ($active_defs as $def) {
            $resolved[$def['key']] = $this->resolve_col($columns, $def['col']);
            $filters[$def['key']]  = trim((string) $this->input->get($def['key']));
        }

        $safe = str_replace('`', '``', $this->table);
        $where = '1=1';
        $binds = array();

        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $search_cols = array('id', 'sku', 'Internal_Reference', 'Name', 'default_code', 'category_name', 'Category');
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

        $where .= $this->append_eq_filter($col_category, $f_category, $binds);
        foreach ($filters as $key => $val) {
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

        $data['page_name']   = 'Richard Cannon';
        $data['table_name']  = $this->table;
        $data['columns']     = $columns;
        $data['rows']        = $rows;
        $data['total']       = $total;
        $data['page']        = $page;
        $data['limit']       = $limit;
        $data['total_pages'] = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']           = $q;
        $data['image_cols']  = array('Image_URL', 'Image URL', 'image_url', 'x_image_url');

        $data['filter_category'] = $f_category;
        $data['filter_defs']     = $active_defs;
        $data['filters']         = $filters;

        // Category dropdown: static whitelist of the 9 real categories from
        // the Overview sheet, in that sheet's order — category_name has
        // stray non-category rows (Baguette, Charms, MultiRow, Princess,
        // Prong Set, Remounts) mixed in that don't belong here.
        $valid_categories = array(
            'Rings', 'Chains', 'Bracelets', 'Earrings', 'Necklaces',
            'Bangles', 'Anklets', 'Pendants', 'Toe Rings',
        );
        $options_category = $this->distinct_values($safe, $col_category);
        $data['options_category'] = array_values(array_intersect($valid_categories, $options_category));

        // Each active filter's own option list is narrowed by Category plus
        // every OTHER currently-active filter (but not itself).
        $data['filter_options'] = array();
        foreach ($active_defs as $def) {
            $key = $def['key'];
            list($w, $b) = $this->build_where_excluding($key, $filters, $resolved, $col_category, $f_category);
            $data['filter_options'][$key] = $this->distinct_values($safe, $resolved[$key], $w, $b);
        }

        $output = $this->load->view('admin/richard_cannon_api_listing', $data, true);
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
     * Builds a WHERE clause from Category plus every active filter EXCEPT
     * $exclude_key, for computing that one dropdown's own option list.
     */
    private function build_where_excluding($exclude_key, $filters, $resolved, $col_category, $f_category)
    {
        $where = '';
        $binds = array();
        if ($col_category !== '' && $f_category !== '') {
            $where .= ' AND `' . str_replace('`', '``', $col_category) . '` = ?';
            $binds[] = $f_category;
        }
        foreach ($filters as $key => $val) {
            if ($key === $exclude_key || $val === '') {
                continue;
            }
            $col = isset($resolved[$key]) ? $resolved[$key] : '';
            if ($col === '') {
                continue;
            }
            $where .= ' AND `' . str_replace('`', '``', $col) . '` = ?';
            $binds[] = $val;
        }
        return array($where, $binds);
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
