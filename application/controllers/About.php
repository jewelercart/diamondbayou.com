<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** /about - founder story page */
class About extends CI_Controller {
    public function __construct() { parent::__construct(); $this->load->helper('url'); }
    public function index()
    {
        $data = array('title' => 'About Diamond Bayou', 'active' => 'about');
        $this->load->view('templates/header', $data);
        $this->load->view('about/index', $data);
        $this->load->view('templates/footer', $data);
    }
}
