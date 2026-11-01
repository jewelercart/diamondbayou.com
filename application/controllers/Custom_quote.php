<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Design Your Dream Piece — custom jewelry 7-step request form
 *   GET  /design-your-dream-piece          -> index()   shows the form
 *   POST /design-your-dream-piece/submit   -> submit()  validates, saves uploads, emails the request (JSON reply)
 *
 * SETUP
 *  1. Set where requests are emailed in application/config/config.php:
 *        $config['custom_quote_to']   = 'customorders@diamondbayou.com';
 *        $config['custom_quote_from'] = 'orders@diamondbayou.com';
 *     and configure application/config/email.php (SMTP) for your host.
 *  2. Create a writable folder for inspiration uploads:  uploads/custom-quotes/  (next to index.php)
 */
class Custom_quote extends CI_Controller {

    const MAX_FILES = 5;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
    }

    /** /custom-jewelry — service landing page (explains the custom service, links to the form) */
    public function landing()
    {
        $data = array('title' => 'Custom Jewelry & Engagement Rings in Atlanta', 'active' => 'custom');
        $this->load->view('custom_quote/layout_header', $data);
        $this->load->view('custom_quote/landing', $data);
        $this->load->view('custom_quote/layout_footer', $data);
    }

    public function index()
    {
        $data = array('title' => 'Design Your Dream Piece', 'active' => 'custom');
        $this->load->view('custom_quote/layout_header', $data);
        $this->load->view('custom_quote/index', $data);
        $this->load->view('custom_quote/layout_footer', $data);
    }

    public function submit()
    {
        if ($this->input->method() !== 'post') { show_404(); }

        // Honeypot: bots fill hidden "website" field
        if ($this->input->post('website')) { return $this->json(array('ok' => true)); }

        $this->load->library('form_validation');
        $v = $this->form_validation;
        $v->set_rules('occasion',   'Occasion',      'required|max_length[60]');
        $v->set_rules('piece_type', 'Piece',         'required|max_length[60]');
        $v->set_rules('metal',      'Metal',         'required|max_length[40]');
        $v->set_rules('karat',      'Karat',         'max_length[20]');
        $v->set_rules('stone_type', 'Stones',        'required|max_length[40]');
        $v->set_rules('stone_shape','Stone shape',   'max_length[30]');
        $v->set_rules('carat',      'Carat',         'max_length[20]');
        $v->set_rules('description','Description',   'max_length[2000]');
        $v->set_rules('ring_size',  'Ring size',     'max_length[10]');
        $v->set_rules('engraving',  'Engraving',     'max_length[40]');
        $v->set_rules('budget',     'Budget',        'required|max_length[40]');
        $v->set_rules('timeline',   'Timeline',      'required|max_length[40]');
        $v->set_rules('needed_by',  'Needed by',     'max_length[20]');
        $v->set_rules('first_name', 'First name',    'required|max_length[60]');
        $v->set_rules('last_name',  'Last name',     'max_length[60]');
        $v->set_rules('email',      'Email',         'required|valid_email|max_length[120]');
        $v->set_rules('phone',      'Phone',         'max_length[30]');
        $v->set_rules('contact_method', 'Contact method', 'max_length[30]');
        $v->set_rules('cause',      'Cause',         'in_list[clean-water,clean-air,education,poverty,hunger]');
        $v->set_rules('heard_about','Heard about',   'max_length[40]');

        if ($v->run() === FALSE) {
            return $this->json(array('ok' => false, 'message' => strip_tags(validation_errors(' ', ' '))), 422);
        }

        // ---- Uploads (optional, up to 5) ----
        $saved = array();
        if (!empty($_FILES['inspiration']['name'][0])) {
            $dir = FCPATH . 'uploads/custom-quotes/';
            if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
            $this->load->library('upload');
            $count = min(count($_FILES['inspiration']['name']), self::MAX_FILES);
            $bag = $_FILES['inspiration'];
            for ($i = 0; $i < $count; $i++) {
                $_FILES['one'] = array(
                    'name' => $bag['name'][$i], 'type' => $bag['type'][$i], 'tmp_name' => $bag['tmp_name'][$i],
                    'error' => $bag['error'][$i], 'size' => $bag['size'][$i],
                );
                $this->upload->initialize(array(
                    'upload_path'   => $dir,
                    'allowed_types' => 'jpg|jpeg|png|webp|pdf',
                    'max_size'      => 10240,   // KB
                    'encrypt_name'  => TRUE,
                ));
                if ($this->upload->do_upload('one')) {
                    $d = $this->upload->data();
                    $saved[] = array('path' => $d['full_path'], 'url' => base_url('uploads/custom-quotes/' . $d['file_name']), 'name' => $bag['name'][$i]);
                } else {
                    return $this->json(array('ok' => false, 'message' => strip_tags($this->upload->display_errors('', ''))), 422);
                }
            }
        }

        // ---- Email the request ----
        $p = $this->input->post(NULL, TRUE);

        // ---- Save in admin (Admin > Custom Designs) so the request is never lost, even if email fails ----
        $request_id = $this->save_request($p, $saved);
        $causes = array('clean-water' => 'Clean Water', 'clean-air' => 'Clean Air', 'education' => 'Education', 'poverty' => 'Poverty', 'hunger' => 'Hunger');
        $rows = array(
            'Name'          => trim($p['first_name'] . ' ' . (isset($p['last_name']) ? $p['last_name'] : '')),
            'Email'         => $p['email'],
            'Phone'         => isset($p['phone']) ? $p['phone'] : '',
            'Contact by'    => isset($p['contact_method']) ? $p['contact_method'] : '',
            'Occasion'      => $p['occasion'],
            'Piece'         => $p['piece_type'],
            'Metal'         => trim((isset($p['karat']) ? $p['karat'] . ' ' : '') . $p['metal']),
            'Stones'        => implode(' · ', array_filter(array($p['stone_type'], isset($p['stone_shape']) ? $p['stone_shape'] : '', isset($p['carat']) ? $p['carat'] : ''))),
            'Ring size'     => isset($p['ring_size']) ? $p['ring_size'] : '',
            'Engraving'     => isset($p['engraving']) ? $p['engraving'] : '',
            'Budget'        => $p['budget'],
            'Timeline'      => $p['timeline'] . (!empty($p['needed_by']) ? ' (' . $p['needed_by'] . ')' : ''),
            'Cause'         => isset($p['cause'], $causes[$p['cause']]) ? $causes[$p['cause']] : '',
            'Heard about'   => isset($p['heard_about']) ? $p['heard_about'] : '',
            'Text updates'  => !empty($p['sms_optin']) ? 'Yes' : 'No',
        );
        $html = '<h2 style="font-family:Arial">New custom jewelry request</h2><table cellpadding="6" style="font-family:Arial;font-size:14px;border-collapse:collapse">';
        foreach ($rows as $k => $val) {
            if ($val === '') continue;
            $html .= '<tr><td style="border-bottom:1px solid #eee;color:#555"><b>' . html_escape($k) . '</b></td><td style="border-bottom:1px solid #eee">' . html_escape($val) . '</td></tr>';
        }
        $html .= '</table>';
        if ($request_id) {
            $html .= '<p style="font-family:Arial"><a href="' . html_escape(base_url('admin/customs_design/view_detail/' . $request_id)) . '">Open this request in admin (Custom Designs #' . (int) $request_id . ')</a></p>';
        }
        if (!empty($p['description'])) {
            $html .= '<h3 style="font-family:Arial">Their vision</h3><p style="font-family:Arial;white-space:pre-wrap">' . html_escape($p['description']) . '</p>';
        }
        if ($saved) {
            $html .= '<h3 style="font-family:Arial">Inspiration files</h3><ul>';
            foreach ($saved as $f) { $html .= '<li><a href="' . html_escape($f['url']) . '">' . html_escape($f['name']) . '</a></li>'; }
            $html .= '</ul>';
        }

        $subject = 'NEW CUSTOM ORDER: ' . $p['piece_type'] . ' for ' . $rows['Name'] . ' (' . $p['budget'] . ')';
        $to_main = $this->config->item('custom_quote_to') ?: 'customorders@diamondbayou.com';
        $to_list = array_values(array_unique(array($to_main, 'jewelercart@gmail.com')));

        $this->load->library('email');
        $this->email->set_mailtype('html');
        $this->email->from($this->config->item('custom_quote_from') ?: 'orders@diamondbayou.com', 'Diamond Bayou Custom');
        $this->email->to($to_list);
        $this->email->reply_to($p['email'], $rows['Name']);
        $this->email->subject($subject);
        $this->email->message($html);
        foreach ($saved as $f) { $this->email->attach($f['path']); }

        $mailed = $this->email->send(FALSE);
        if (!$mailed) {
            log_message('error', 'Custom quote email failed: ' . $this->email->print_debugger(array('headers')));
            // second try with the plain mailer (same one the order emails use)
            $mailed = false;
            foreach ($to_list as $addr) {
                if (fraud_send_mail($addr, $subject, $html)) { $mailed = true; }
            }
        }

        if (!$mailed && !$request_id) {
            return $this->json(array('ok' => false, 'message' => 'We couldn\'t send your request right now. Please call us or try again shortly.'), 500);
        }

        // Saved in admin and/or emailed: the customer sees success.
        return $this->json(array('ok' => true));
    }

    /**
     * Stores the request in dev_custom_designs (the admin "Custom Designs" list).
     * The first 3 uploaded photos are linked to the row; all of them are also attached to the email.
     * Returns the new row id, or 0 if the table could not be written.
     */
    private function save_request($p, $saved)
    {
        $one = function ($v, $max) {
            $v = trim(preg_replace('/\s+/', ' ', (string) $v));
            return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
        };
        $get = function ($k) use ($p) { return isset($p[$k]) ? $p[$k] : ''; };
        $metal = trim($get('karat') . ' ' . $get('metal'));
        $stones = implode(' / ', array_filter(array($get('stone_type'), $get('stone_shape'), $get('carat'))));
        $summary = 'Piece: ' . $get('piece_type') . ' | Occasion: ' . $get('occasion') . ' | Metal: ' . $metal
            . ' | Stones: ' . $stones . ' | Timeline: ' . $get('timeline')
            . ($get('description') !== '' ? ' | ' . $get('description') : '');
        $imgs = array('', '', '');
        foreach (array_slice($saved, 0, 3) as $i => $f) {
            $imgs[$i] = 'custom-quotes/' . basename($f['path']);
        }
        $row = array(
            'user_id'              => 0,
            'style_number'         => $one('Custom: ' . $get('piece_type'), 50),
            'metal_requested'      => $one($metal, 25),
            'finger_size'          => $one($get('ring_size'), 25),
            'custom_desc'          => $one($summary, 400),
            'contact_name'         => $one(trim($get('first_name') . ' ' . $get('last_name')), 200),
            'contact_email'        => $one($get('email'), 200),
            'contact_phone'        => $one($get('phone'), 20),
            'req_date'             => $one($get('needed_by') !== '' ? $get('needed_by') : $get('timeline'), 200),
            'mailing_address'      => '',
            'fax_number'           => '',
            'item_budget'          => $one($get('budget'), 200),
            'size_width'           => '',
            'size_height'          => '',
            'item_carat_kt'        => $one($get('carat'), 200),
            'metal_color'          => $one($metal, 200),
            'metal_weight'         => '',
            'diamond_stone'        => $one($stones, 200),
            'diamond_color'        => '',
            'saphire_stones_color' => '',
            'diamond_quality'      => '',
            'message_sumry'        => $one($get('description'), 200),
            'design_img1'          => $imgs[0],
            'design_img2'          => $imgs[1],
            'design_img3'          => $imgs[2],
            'request_date'         => date('Y-m-d'),
        );
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $ok = $this->db->insert($this->config->item('table_perfix') . 'custom_designs', $row);
        $id = $ok ? (int) $this->db->insert_id() : 0;
        $this->db->db_debug = $debug;
        if (!$ok) {
            log_message('error', 'Custom quote could not be saved in admin: ' . json_encode($this->db->error()));
        }
        return $id;
    }

    private function json($data, $status = 200)
    {
        $this->output->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
