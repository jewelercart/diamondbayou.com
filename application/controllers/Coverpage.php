<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Coverpage extends CI_Controller {
	function __construct() {
		parent::__construct();
		$this->load->model('Coverpagemodel');
	}

	function home_cover() {
		$data['content'] = $this->Coverpagemodel->make_content_page_return('home');

        $output	= $this->load->view($this->config->item('template') .'header_demo', $data, true);
        $output	.= $this->load->view('cover_pages/home_cover', $data, true);
        $output	.= $this->load->view($this->config->item('template') .'footer_demo', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }

	function loose_diamonds() {
		$data['content'] = $this->Coverpagemodel->make_content_page_return_learn('diamonds');
        $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output	.= $this->load->view('cover_pages/loose-diamonds', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }

	function engagement_ring() {
		$data['content'] = $this->Coverpagemodel->make_content_page_return_learn('engagement');
        
        $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $this->load->view('cover_pages/engagement-ring', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);
        
        $this->output->set_output($output);
		$this->output->cache(5);
    }
    
    function about_us() {
        $data = array(
            'title' => 'About Diamond Bayou',
            'meta_description' => 'Meet Diamond Bayou founder Fred the Jeweler and discover the experience, craftsmanship and purpose behind the brand.'
        );
        $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $this->load->view('cover_pages/about-us', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);
        
        $this->output->set_output($output);
		$this->output->cache(5);
    }

	function wedding_rings() {
		$data['content'] = $this->Coverpagemodel->make_content_page_return_learn('wedding');

        $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $this->load->view('cover_pages/wedding-rings', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);

        $this->output->set_output($output);
		$this->output->cache(5);
    }

	function fine_jewelry() {
		$data['content'] = $this->Coverpagemodel->make_content_page_return_learn('jewelry');

        $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $this->load->view('cover_pages/fine-jewelry', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }

	function learn() {
		$data['content'] = $this->Coverpagemodel->make_content_page_return_learn('learn');

        
        $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $this->load->view('cover_pages/learn', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }

	function faq() {
	    $data['content'] = $this->Coverpagemodel->make_content_page_return_learn('faq');

	    $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $this->load->view('cover_pages/faq', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);

        $this->output->set_output($output);
		$this->output->cache(5);
    }

}
