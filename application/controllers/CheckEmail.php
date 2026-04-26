<?php
class CheckEmail extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('stullering');
        $this->load->helper('security');
        $this->load->helper('ringsection');
        $this->load->helper('item_jewelry_section');
        $this->load->helper('ordrs_detail');
        $this->load->helper('ordrs_detail_customer');
        $this->load->model('Shoppingbasketmodel');
        $this->load->model('Transaction');
        $this->load->model('User');
        $this->load->model('Commonmodel');
        $this->load->model('Adminmodel');
    }
    
    function index(){
        $toEmail="diabayou@diamondbayou.com";
        $headers = "Reply-To: diabayou@diamondbayou.com <" . $toEmail . ">\r\n";
        $headers .= "Return-Path: diabayou@diamondbayou.com <" . $toEmail . ">\r\n";
        $headers .= "From: diabayou@diamondbayou.com <" . $toEmail . ">\r\n";
        $headers .= "Organization: diabayou@diamondbayou.com\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
        $headers .= "X-Priority: 3\r\n";
        $headers .= "X-Mailer: PHP" . phpversion() . "\r\n";
        $mailSubject = 'New Order Information';
        
        @mail("cordiacetracker@gmail.com", $mailSubject, 'this is a test mail', $headers);
    }
}