<?php 
class Testimonials extends CI_Controller {
	function __construct(){
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->model('Testimonialmodel');
		$this->load->library('form_validation');
	}
	
	public function output($layout = null , $data = array() , $isleft = true , $isright = true){
		$data['loginlink'] = $this->User->loginhtml();
		$output = $this->load->view($this->config->item('template').'head' , $data , true);
			$output .= $this->load->view($this->config->item('template').'header' , $data , true);
	   	if($isleft)$output .= $this->load->view($this->config->item('template').'left' , $data , true);
		$output .= $layout;
	//	if($isright)$output .= $this->load->view($this->config->item('template').'right' , $data , true);
		$output .= $this->load->view($this->config->item('template').'footer', $data , true);
		$this->output->set_output($output);
	}
	
	public function testimonials()
	{
		$data['title'] = 'Client\'s Words';
	    $output = $this->load->view('testimonial' , $data , true);
		$this->output($output , $data);	
	}
}