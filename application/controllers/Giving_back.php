<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Giving Back / Bling for a Cause campaign pages supplied by the client. */
class Giving_back extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
    }

    public function page1()
    {
        $this->render('page1', 'Bling for a Cause');
    }

    public function page2()
    {
        $this->render('page2', 'Our Impact');
    }

    public function page3()
    {
        $this->render('page3', 'Pick Your Stand');
    }

    private function render($page, $title)
    {
        $data = array('title' => $title);
        $this->load->view('giving_back/layout_header', $data);
        $this->load->view('giving_back/' . $page, $data);
        $this->load->view('giving_back/layout_footer', $data);
    }
}
