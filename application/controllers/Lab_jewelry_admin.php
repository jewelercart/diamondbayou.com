<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Lab Jewelry Admin — lab_jewelry_products
 *
 * Generic listing (search + pagination + auto-detected columns), same
 * pattern as Urban Jewelry but without its schema-specific category/gender/
 * price filters, since lab_jwelery's column set isn't fixed here.
 *
 * URL: lab_jewelry_admin/listing?pc=tpj&cp=tpj23
 */
class Lab_jewelry_admin extends CI_Controller
{
    private $table = 'lab_jewelry_products';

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

        $columns = $this->get_table_columns($this->table);
        if (empty($columns)) {
            show_error('Table not found or has no columns: ' . $this->table);
            return;
        }

        $safe = str_replace('`', '``', $this->table);
        $where = '1=1';
        $binds = array();

        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $prefer = array('id', 'sku', 'SKU', 'name', 'Name', 'title', 'product_name', 'style_no', 'sub_type', 'category', 'description');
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

        $count_sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
        $count_q = empty($binds) ? $this->db->query($count_sql) : $this->db->query($count_sql, $binds);
        $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

        $order_col = in_array('id', $columns, true) ? 'id' : $columns[0];
        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY `" . str_replace('`', '``', $order_col) . "` ASC LIMIT " . (int) $offset . ', ' . (int) $limit;
        $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        $rows = ($query) ? $query->result_array() : array();

        $image_cols = array();
        foreach ($columns as $col) {
            $cl = strtolower($col);
            if (strpos($cl, 'image') !== false || strpos($cl, 'photo') !== false || strpos($cl, 'img') !== false) {
                $image_cols[] = $col;
            }
        }

        $video_cols = array();
        foreach ($columns as $col) {
            if (strpos(strtolower($col), 'video') !== false) {
                $video_cols[] = $col;
            }
        }

        $data['page_name']    = 'Lab Jewelry';
        $data['table_name']   = $this->table;
        $data['has_enabled']  = in_array('is_enabled', $columns, true);
        $data['columns']      = $columns;
        $data['rows']         = $rows;
        $data['total']        = $total;
        $data['page']         = $page;
        $data['limit']        = $limit;
        $data['total_pages']  = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['q']            = $q;
        $data['image_cols']   = $image_cols;
        $data['video_cols']   = $video_cols;
        $data['link_cols']    = array('product_url');

        $output = $this->load->view('admin/lab_jewelry_listing', $data, true);
        output_page($output, $data);
    }

    /** Enable/Disable toggle — only used when the table has an is_enabled column. */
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

        $safe = str_replace('`', '``', $this->table);
        $row = $this->db->query("SELECT is_enabled FROM `{$safe}` WHERE id = ?", array($id))->row_array();
        if (!$row) {
            show_error('Product not found: ' . $id);
            return;
        }

        $new_state = ((int) $row['is_enabled'] === 1) ? 0 : 1;
        $this->db->update($this->table, array('is_enabled' => $new_state), array('id' => $id));

        $return = (string) $this->input->get('return');
        if ($return === '' || preg_match('#^(?:https?:)?//#i', $return)) {
            $return = 'lab_jewelry_admin/listing?pc=tpj&cp=tpj23';
        }
        redirect($return);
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
