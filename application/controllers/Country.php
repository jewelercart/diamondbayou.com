<?php 
class Country extends CI_Controller {
    
    function __construct(){
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url'); 
        $this->load->helper('custom'); 
    }

    function change_country(){
        
        $selected_country = $this->input->get('country'); 
        if (!empty($selected_country)) {
            $this->session->set_userdata('country_code', $selected_country);
        }
        

        // Redirect to the previous page
        $referer = $this->input->server('HTTP_REFERER'); 
        if (!empty($referer)) {
            redirect($referer);
        } else {
            redirect(base_url()); // Fallback to homepage if no referer
        }
    }
}
