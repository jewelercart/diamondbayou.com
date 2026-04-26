<?php  
defined('BASEPATH') OR exit('No direct script access allowed');
class JewelleriesController extends CI_Controller {
  public $sign_upform = '';

  function __construct() {
	     
	    
	parent::__construct();
	header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
	$this->sign_upform = signup_form();
	$this->load->helper('diamond_section');
	$this->load->model('Commonmodel');
	$this->load->model('Diamondmodel');
	$this->load->model('Catemodel');
	$this->load->model('Jewelleriesmodel');
	$this->load->model('Sitepaging');
	$this->load->model('Adminmodel');
	$this->load->model('Cartmodel');
	$this->load->model('Wishlistmodel');
	$this->load->model('Qualitymodel');
	$this->load->model('Catemodel');
	$this->load->model('Jewelrymodel');
	
	$this->load->library('pagination');
	$this->session->unset_userdata('whsale_section');
	
  }

  function detail() {
    	    
    $data['top_bar_option']             = 1;
    $data['bottom_bar_option']          = 1;
    $data['image_background_option']    = 1;
	$data['page'] = 'home';
	$this->load->model('Coverpagemodel');
	$data['get_overnight_categories']=$this->Coverpagemodel->get_overnight_categories();
	$data['content'] = $this->Coverpagemodel->make_content_page_return('home');
	
	$data ['loginlink'] = $this->User->loginhtml();
	
     // $output = $this->load->view($this->config->item('template') . 'header_demo', $data, true);
     $output	.= $this->load->view('jewellery/detail', $data, true);
     // $output .= $this->load->view($this->config->item('template') . 'footer_demo', $data, true);
     $this->output->set_output($output);
	 $this->output->cache(5);
  }
  
  function detail_oval() {
    	    
    $data['top_bar_option']             = 1;
    $data['bottom_bar_option']          = 1;
    $data['image_background_option']    = 1;
	$data['page'] = 'home';
	$this->load->model('Coverpagemodel');
	$data['get_overnight_categories']=$this->Coverpagemodel->get_overnight_categories();
	$data['content'] = $this->Coverpagemodel->make_content_page_return('home');
	
	$data ['loginlink'] = $this->User->loginhtml();
	
     // $output = $this->load->view($this->config->item('template') . 'header_demo', $data, true);
     $output	.= $this->load->view('jewellery/detail-oval', $data, true);
     // $output .= $this->load->view($this->config->item('template') . 'footer_demo', $data, true);
     $this->output->set_output($output);
	 $this->output->cache(5);
  }
} 

?>