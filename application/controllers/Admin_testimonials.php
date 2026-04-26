<?php  
class Admin_testimonials extends CI_Controller {
	function __construct(){
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->model('Testimonialmodel');
		$this->load->library('form_validation');
	}
	
	private function output($layout = null, $data = array()) 
	{
		$user = $this->session->userdata('user');
		$data['user'] = $user;
		$data['loginlink'] = $this->User->loginhtml('admin');
		$output = $this->load->view('admin/header', $data, true);
		if ($this->session->isLoggedin() && ($this->session->userdata('usertype') == 'admin')) {
			$output .= $layout;
		} else {
			$output .= $this->load->view('admin/login', $data, true);
		}
		$output .= $this->load->view('admin/footer', $data, true);
		$this->output->set_output($output);
	}
	
	public function listing()
	{
		$data['title'] = 'Testimonials';
		$output = $this->load->view('admin/testimonials/listings', $data, true);
		$this->output($output, $data);
	}
}