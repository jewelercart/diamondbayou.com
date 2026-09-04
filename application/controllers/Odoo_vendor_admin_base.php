<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shared base for Stuller / Virtual Boutique / Richard Cannon / Overnight-style listings.
 * Child classes set $table_name, $page_title, $menu_cp, $search_columns, $image_cols.
 */
class Odoo_vendor_admin_base extends CI_Controller
{
    /** @var string DB table */
    protected $table_name = '';

    /** @var string Page heading */
    protected $page_title = '';

    /** @var string Menu pc param */
    protected $menu_pc = 'tpj';

    /** @var string Menu cp param */
    protected $menu_cp = '';

    /** @var string[] Columns used in LIKE search */
    protected $search_columns = array('id');

    /** @var string[] Columns rendered as images */
    protected $image_cols = array();

    /** @var string ORDER BY column */
    protected $order_by = 'id';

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

        $table = $this->table_name;
        $safe  = str_replace('`', '``', $table);

        $columns = $this->get_table_columns($table);
        if (empty($columns)) {
            show_error('Table not found or has no columns: ' . htmlspecialchars($table));
            return;
        }

        $where = '1=1';
        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $parts = array();
            foreach ($this->search_columns as $col) {
                if (in_array($col, $columns, true)) {
                    $parts[] = '`' . str_replace('`', '``', $col) . "` LIKE '%{$esc}%'";
                }
            }
            // Always try id if present
            if (in_array('id', $columns, true) && !in_array('id', $this->search_columns, true)) {
                $parts[] = "`id` LIKE '%{$esc}%'";
            }
            if (!empty($parts)) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        $count_q = $this->db->query("SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}");
        $total   = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

        $order_col = in_array($this->order_by, $columns, true) ? $this->order_by : $columns[0];
        $order_sql = '`' . str_replace('`', '``', $order_col) . '` ASC';

        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY {$order_sql} LIMIT " . (int) $offset . ', ' . (int) $limit;
        $query = $this->db->query($sql);
        $rows  = ($query) ? $query->result_array() : array();

        // Controller class name → URL segment (CodeIgniter lowercase)
        $ctrl = strtolower(get_class($this));

        $data['page_name']    = $this->page_title;
        $data['table_name']   = $table;
        $data['listing_base'] = SITE_URL . $ctrl . '/listing';
        $data['pc']           = $this->menu_pc;
        $data['cp']           = $this->menu_cp;
        $data['columns']      = $columns;
        $data['rows']         = $rows;
        $data['total']        = $total;
        $data['page']         = $page;
        $data['limit']        = $limit;
        $data['total_pages']  = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']            = $q;
        $data['image_cols']   = $this->image_cols;
        $data['search_hint']  = 'Search ' . implode(' / ', $this->search_columns) . '...';

        $output = $this->load->view('admin/odoo_vendor_api_listing', $data, true);
        output_page($output, $data);
    }

    protected function get_table_columns($table)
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
