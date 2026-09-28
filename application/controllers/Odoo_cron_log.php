<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Odoo Cron Run History — shows client whether cron ran.
 * Table: odoo_cron_run_log
 *
 * URL: odoo_cron_log/listing?pc=tpj&cp=tpj21
 */
class Odoo_cron_log extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'admin_common_func', 'admin_mainmenu'));
        $this->load->database();
        $this->ensure_table();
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
        $vendor = trim((string) $this->input->get('vendor'));
        $status = trim((string) $this->input->get('status'));

        $where = '1=1';
        if ($vendor !== '') {
            $where .= ' AND `vendor_key` = ' . $this->db->escape($vendor);
        }
        if ($status !== '') {
            $where .= ' AND `status` = ' . $this->db->escape($status);
        }

        $count_q = $this->db->query("SELECT COUNT(*) AS cnt FROM `odoo_cron_run_log` WHERE {$where}");
        $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

        $sql = "SELECT * FROM `odoo_cron_run_log` WHERE {$where} ORDER BY `id` DESC LIMIT " . (int) $offset . ', ' . (int) $limit;
        $q = $this->db->query($sql);
        $rows = ($q) ? $q->result_array() : array();

        // Latest per vendor summary
        $latest = array();
        $lq = $this->db->query("
            SELECT t.*
            FROM `odoo_cron_run_log` t
            INNER JOIN (
                SELECT `vendor_key`, MAX(`id`) AS max_id
                FROM `odoo_cron_run_log`
                GROUP BY `vendor_key`
            ) x ON x.max_id = t.id
            ORDER BY t.vendor_name ASC
        ");
        if ($lq && $lq->num_rows() > 0) {
            $latest = $lq->result_array();
        }

        $data['rows']        = $rows;
        $data['latest']      = $latest;
        $data['total']       = $total;
        $data['page']        = $page;
        $data['limit']       = $limit;
        $data['total_pages'] = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['filter_vendor'] = $vendor;
        $data['filter_status'] = $status;
        $data['vendors'] = array(
            'diamond-jewelry' => 'Lab Jewelry',
            'overnight' => 'Overnight',
            'urban-jewelry' => 'Urban Jewelry',
            'richard-cannon' => 'Richard Cannon',
            'overnight-china' => 'Overnight China / Lab',
        );

        $output = $this->load->view('admin/odoo_cron_log_listing', $data, true);
        output_page($output, $data);
    }

    private function ensure_table()
    {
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
}
