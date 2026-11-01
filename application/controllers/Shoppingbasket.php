<?php
class Shoppingbasket extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        // Guests can review their session cart before signing in; checkout and
        // other basket actions still require sign-in.
        if (!in_array($this->router->fetch_method(), array('mybasket', 'mybasket2', 'delete_item'), true)) {
            check_ulogin();
        }
        // The cart and checkout pages look these models up by lower-case name for each
        // product type in the cart. Without them a cart holding, for example, a Stuller
        // wedding band crashes the checkout page (blank styling, no header).
        foreach (array('stulleringsmodel', 'braceletmodel', 'davidsternmodel', 'findingsmodel', 'jewelrymodel', 'qualitymodel', 'tvjohny_watchesmodel', 'cartmodel', 'catemodel') as $legacyModel) {
            if (!isset($this->{$legacyModel}) && is_file(APPPATH . 'models/' . ucfirst($legacyModel) . '.php')) {
                $this->load->model($legacyModel);
            }
        }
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
    function Shoppingbasket()
    {
        parent::__construct();
    }
    function index()
    {
        $data = $this->getCommonData();
        $data['title'] = 'Engagement';
        $output = $this->load->view('engagement/index', $data, true);
        $this->output($output, $data);
    }
    private function getCommonData($banner = '')
    {
        $data = array();
        $data = $this->Commonmodel->getPageCommonData();
        return $data;
    }
    function output($layout = null, $data = array(), $isleft = true, $isright = true)
    {
       
        $data['loginlink'] = $this->User->loginhtml();
        $output = $this->load->view($this->config->item('template') . 'header', $data, true);
        if ($isleft) $output .= $this->load->view($this->config->item('template') . 'left', $data, true);
        $output .= $layout;
        if ($isright) $output .= $this->load->view($this->config->item('template') . 'right', $data, true);
        $output .= $this->load->view($this->config->item('template') . 'footer', $data, true);
        $this->output->set_output($output);
    }
    function updated_output($layout = null, $data = array(), $isleft = false, $isright = true) {

        $data ['loginlink'] = $this->User->loginhtml();

        $output = $this->load->view('cover_pages/include/head', $data, true);

        $output .= $this->load->view('cover_pages/include/header', $data, true);

        if ($isleft)

            $output .= $this->load->view($this->config->item('template') . 'left', $data, true);

        $output .= $layout;

        if ($isright)

            $output .= $this->load->view($this->config->item('template') . 'right', $data, true);

        $output .= $this->load->view('cover_pages/include/footer', $data, true);

        $this->output->set_output($output);

		//$this->output->cache(120);

    }

    function mybasket($isajax = false)
    {
        $this->load->helper('custome');
        $this->load->model('cartmodel');
        $data = $this->getCommonData();
        
        $allitems = $this->Cartmodel->getitemsbysessionid();
        if (!empty($allitems)) {
            foreach ($allitems as $index => $cartItem) {
                if (empty($cartItem['table_name'])) {
                    $allitems[$index]['builder_details'] = $this->Cartmodel->describeBuilderItem($cartItem);
                }
            }
        }
        $data['mycartitems'] = $allitems;
        $data['contr_name'] = $this->router->fetch_class();
    
        if (!empty($allitems)) {
            $this->session->set_userdata('myallitmes', $allitems);
        }
    
        $this->session->unset_userdata('unique_finding');
        $this->session->unset_userdata('build_3stone');
    
        $data['onloadextraheader'] = "getcarthtml('" . $data['contr_name'] . "');";
        $data['sign_upform'] = signup_form();
        $data['imgurl_path'] = config_item('base_url') . 'img/page_img/';
        $data['ajax'] = $isajax;
        $data['title'] = "solitaire diamond rings|gemstone engagement rings|irish engagement rings|marquise engagement rings";
        $data['meta_tags'] = '<meta http-equiv="Content-Type" content="text/html; iso-8859-1">';
    
        // Cek apakah user menekan tombol checkout
        if (isset($_POST['checkout'])) {
            $this->capture_checkout_cause($_POST);
            $this->orderinformation($_POST);
            // Add Gift Notes
            if(isset($_POST['gift_notes']) && !is_null($_POST['gift_notes'])){
                $_SESSION['checkout_gift_notes'] = $data['checkout_gift_notes']= $_POST['gift_notes'];
                $affected_rows = $this->Shoppingbasketmodel->update_gift_notes($this->session->userdata('svar_orderid'),$_POST['gift_notes']);
            }
            // Add Engraving Notes
            if(isset($_POST['engraving_notes']) && !is_null($_POST['engraving_notes'])){
                $_SESSION['checkout_engraving_notes'] = $data['checkout_engraving_notes']= $_POST['engraving_notes'];
                $affected_rows = $this->Shoppingbasketmodel->update_engraving_notes($this->session->userdata('svar_orderid'),$_POST['engraving_notes']);
            }
            // Load layout isi saja
            $layout = $this->load->view('shoppingbasket/orderinformation', $data, true);
            // echo $layout;exit;
            // Gunakan output() → karena view ini cocok dengan layout klasik
            if ($isajax) {
                echo $layout;
            } else {
                // $this->output($layout, $data); // ← Layout lama (compatible)
                $this->output($layout, $data); // ← Layout lama (compatible)
            }
        } else {
            // Load layout isi basket
            $layout = $this->load->view('shoppingbasket/basket', $data, true);
    
            // Gunakan updated_output() → layout baru
            if ($isajax) {
                echo $layout;
            } else {
                $this->updated_output($layout, $data); // ← Layout modern
            }
        }
    }

    function mybasket2($isajax = false)
    {
        $this->load->helper('custome');
        $this->load->model('cartmodel');
        $data = $this->getCommonData();
        
        $allitems = $this->Cartmodel->getitemsbysessionid();
        if (!empty($allitems)) {
            foreach ($allitems as $index => $cartItem) {
                if (empty($cartItem['table_name'])) {
                    $allitems[$index]['builder_details'] = $this->Cartmodel->describeBuilderItem($cartItem);
                }
            }
        }
        $data['mycartitems'] = $allitems;
        $data['contr_name'] = $this->router->fetch_class();
    
        if (!empty($allitems)) {
            $this->session->set_userdata('myallitmes', $allitems);
        }
    
        $this->session->unset_userdata('unique_finding');
        $this->session->unset_userdata('build_3stone');
    
        $data['onloadextraheader'] = "getcarthtml('" . $data['contr_name'] . "');";
        $data['sign_upform'] = signup_form();
        $data['imgurl_path'] = config_item('base_url') . 'img/page_img/';
        $data['ajax'] = $isajax;
        $data['title'] = "solitaire diamond rings|gemstone engagement rings|irish engagement rings|marquise engagement rings";
        $data['meta_tags'] = '<meta http-equiv="Content-Type" content="text/html; iso-8859-1">';
        // $data['meta_tags'] = '<meta http-equiv="Content-Type" content="text/html; iso-8859-1"> ...';
    
        // Cek apakah user menekan tombol checkout
        if (isset($_POST['checkout'])) {
            $this->capture_checkout_cause($_POST);
            $this->orderinformation($_POST);
            // Add Gift Notes
            if(isset($_POST['gift_notes']) && !is_null($_POST['gift_notes'])){
                $_SESSION['checkout_gift_notes'] = $data['checkout_gift_notes']= $_POST['gift_notes'];
                $affected_rows = $this->Shoppingbasketmodel->update_gift_notes($this->session->userdata('svar_orderid'),$_POST['gift_notes']);
            }
            // Add Engraving Notes
            if(isset($_POST['engraving_notes']) && !is_null($_POST['engraving_notes'])){
                $_SESSION['checkout_engraving_notes'] = $data['checkout_engraving_notes']= $_POST['engraving_notes'];
                $affected_rows = $this->Shoppingbasketmodel->update_engraving_notes($this->session->userdata('svar_orderid'),$_POST['engraving_notes']);
            }
            // print_r($data);exit;
            // Load layout isi saja
            $layout = $this->load->view('shoppingbasket/orderinformation2', $data, true);
    
            // Gunakan output() → karena view ini cocok dengan layout klasik
            if ($isajax) {
                echo $layout;
            } else {
                $this->output($layout, $data); // ← Layout lama (compatible)
            }
        } else {
            // Load layout isi basket
            $layout = $this->load->view('shoppingbasket/basket2', $data, true);
    
            // Gunakan updated_output() → layout baru
            if ($isajax) {
                echo $layout;
            } else {
                $this->updated_output($layout, $data); // ← Layout modern
            }
        }
    }

    function updateCouponCodeInCart($addOption = '', $itemID = 0, $cartID = 0, $cateID = 0, $couponCode = '')
    {
        $update_coupon = $this->Shoppingbasketmodel->updateCouponCodeInShopingCart($addOption, $itemID, $cartID, $cateID, $couponCode);
        echo $update_coupon;
    }
    
        public function apply_coupon() {
        // Get the coupon code from the POST data
        $couponCode = $this->input->post('coupon_code');

        // Check if the coupon code is not empty
        if (empty($couponCode)) {
            echo json_encode(['success' => false, 'message' => 'Please enter a coupon code.']);
            return;
        }

        // Query the database for the coupon code
        $this->db->select('discount');
        $this->db->from('coupons');
        $this->db->where('code', $couponCode);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            // Coupon found, return the discount
            $discount = $query->row()->discount;
            echo json_encode(['success' => true, 'discount' => $discount]);
        } else {
            // Coupon not found, return failure
            echo json_encode(['success' => false, 'message' => 'Invalid coupon code.']);
        }
    }
    
    function calc_shipping_charges($ship_method = 'usps_ground', $cart_price = 0)
    {
        $ship_options = shipping_option_price($ship_method);
        $total_cart_price = $cart_price + $ship_options['ship_price'];
        $view_content = '<div class="shiping_row">
			<span>' . $ship_options['ship_method'] . ' </span>
			<span>$' . $ship_options['ship_price'] . '</span>
		</div>
		<div class="shiping_row">
			<span>Sales Tax* </span>
			<span>$0.00</span>
		</div><br>
		<div class="shiping_row">
			<span>Total Amount</span>
			<span>$' . _nf($total_cart_price) . '</span>
		</div>';
        if (!empty($ship_method)) {
            $this->session->set_userdata('sets_ship_method', $ship_method);
        }
        echo $view_content;
    }
    function orderinformation($bilview = '')
    {
        if (!empty($_POST)) {
            $this->capture_checkout_cause($_POST);
        }
        $data = $this->getCommonData();
        $data['title'] = 'Order Information';
        $data['totalprice'] = isset($_POST['totalprice']) ? $_POST['totalprice'] : 0;
        $allitems = $this->session->userdata('myallitmes');
        $data['myallitems'] = $allitems;
        $data['paymt_method'] = $this->session->userdata('payment_method');
        $allitems = $this->Cartmodel->getitemsbysessionid();
        $data['mycartitems'] = $allitems;
        $row_cust = $this->User->getCustomerInfo();
        $data['row_cust'] = $row_cust;
        $data['salesTaxPercnt'] = getSalesTeaxPercent($row_cust->country);
        $data['salesTaxPercntFDB'] = 6.25;
        if ($_POST) {
            $this->load->helper(array('form', 'url'));
            $this->load->library('form_validation');
            if (isset($_POST['continueorder'])) {
                $this->form_validation->set_rules('fname', 'First Name', 'required');
                $this->form_validation->set_rules('lname', 'Last Name', 'required');
                $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                $this->form_validation->set_rules('phone', 'Phone number', 'required');
				$this->form_validation->set_rules('address1', 'Address', 'required');
				$this->form_validation->set_rules('city', 'Country', 'required');
				$this->form_validation->set_rules('cmb_country', 'Country', 'required');
				$this->form_validation->set_rules('zipcode', 'Country', 'required');
				$this->form_validation->set_rules('reemail', 'Country', 'required');
				
                $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
            }
            $fname         = $this->input->post('fname', TRUE);
            $lname         = $this->input->post('lname', TRUE);
            $address1     = $this->input->post('address1', TRUE);
            $address2     = $this->input->post('address2', TRUE);
            $cmb_country = $this->input->post('cmb_country', TRUE);
            $city         = $this->input->post('city', TRUE);
            $dastateta  = $this->input->post('state', TRUE);
            $zipcode     = $this->input->post('zipcode', TRUE);
            $phone         = $this->input->post('phone', TRUE);
            $email         = $this->input->post('email', TRUE);
            $reemail    = $this->input->post('reemail', TRUE);
            $data['fname']     = check_empty($fname, $row_cust->fname);
            $data['lname']     = check_empty($lname, $row_cust->lname);
            $data['address1'] = check_empty($address1, $row_cust->address);
            $data['address2'] = check_empty($address2, $row_cust->address2);
            $data['country'] = check_empty($cmb_country, $row_cust->country);
            $data['city']      = check_empty($city, $row_cust->city);
            $data['province'] = check_empty($dastateta, $row_cust->province);
            $data['postcode']  = check_empty($zipcode, $row_cust->postcode);
            $data['phone']    = check_empty($phone, $row_cust->phone);
            $data['email']    = check_empty($email, $row_cust->email);
            $data['reemail']  = check_empty($reemail, '');
            $data['biling_fname']     = check_empty($this->input->post('biling_fname', TRUE), $row_cust->billing_fname);
            $data['biling_lname']     = check_empty($this->input->post('biling_lname', TRUE), $row_cust->billing_lname);
            $data['biling_address1'] = check_empty($this->input->post('biling_address1', TRUE), $row_cust->billing_adres1);
            $data['biling_address2'] = check_empty($this->input->post('biling_address2', TRUE), $row_cust->billing_adres2);
            $data['biling_country'] = check_empty($this->input->post('biling_country', TRUE), $row_cust->billing_country);
            $data['biling_city']      = check_empty($this->input->post('biling_city', TRUE), $row_cust->billing_city);
            $data['biling_state'] = check_empty($this->input->post('biling_state', TRUE), $row_cust->billing_province);
            $data['biling_zipcode']  = check_empty($this->input->post('biling_zipcode', TRUE), $row_cust->billing_postcode);
            $data['biling_phone']    = check_empty($this->input->post('biling_phone', TRUE), $row_cust->billing_phone);
            $data['biling_email']    = check_empty($this->input->post('biling_email', TRUE), $row_cust->billing_email);
            $data['salesTaxCount'] = getSalesTaxCount();
            $salesTaxCount = getSalesTaxCount();
            $country_listar = array($salesTaxCount);
            $option_ctlist = '';
            $optoins_bilcont = '';
            foreach ($country_listar as $coun_name) {
                $option_ctlist .= '<option ' . selectedOption($coun_name, $data['country']) . '>' . $coun_name . '</option>';
            }
            foreach ($country_listar as $coun_name) {
                $optoins_bilcont .= '<option ' . selectedOption($coun_name, $data['biling_country']) . '>' . $coun_name . '</option>';
            }
            $data['option_ctlist'] = $option_ctlist;
            $data['optoins_bilcont'] = $optoins_bilcont;
            if ($this->form_validation->run() == FALSE) {
                $output = $this->load->view('shoppingbasket/orderinformation', $data, true);
                $this->output($output, $data);
            } else {
                $_SESSION['useremail'] = $data['email'];
                if(isset($_POST['gift_notes']) && !is_null($_POST['gift_notes']) && !empty($_POST['gift_notes'])){
                    $_SESSION['checkout_gift_notes'] = $_POST['gift_notes'];
                    $affected_rows = $this->Shoppingbasketmodel->update_gift_notes($this->session->userdata('svar_orderid'),$_POST['gift_notes']);
                }
                if(isset($_POST['engraving_notes']) && !is_null($_POST['engraving_notes']) && !empty($_POST['engraving_notes'])){
                    $_SESSION['checkout_engraving_notes'] = $_POST['engraving_notes'];
                    $affected_rows = $this->Shoppingbasketmodel->update_engraving_notes($this->session->userdata('svar_orderid'),$_POST['engraving_notes']);
                }
                if ((isset($_POST) && sizeof($_POST) > 0)) {
                    $data['totalprice'] = $_POST['totalprice'];
                    //$data = $this->security->xss_clean($data);
                    if (isset($_POST['paymentmethod'])) {
                        switch ($_POST['paymentmethod']) {
                            case 'creditcard':
                                $this->billingandshipping($_POST);
                                break;
                            case 'phone':
                            case 'moneyorder':
                                $this->billingandshipping($_POST);
                                break;
                            case 'paypal':
                                $this->billingandshipping($_POST);
                                $output = $this->load->view('shoppingbasket/paypal', $data, true);
                                $this->output($output, $data);
                                break;
                            case 'furtherprocess':
                                $this->paymentmethod($_POST);
                                header('location:' . config_item('base_url') . 'shoppingbasket/selectpaymentmethod');
                                break;
                            default:
                                $output = $this->load->view('shoppingbasket/orderinformation', $data, true);
                                $this->output($output, $data);
                                break;
                        }
                    } else {
                        $output = $this->load->view('shoppingbasket/orderinformation', $data, true);
                    }
                } else {
                    header('location:' . config_item('base_url') . 'diamonds');
                }
            }
        } else {
            header('location:' . config_item('base_url') . 'diamonds');
        }
    }

    /**
     * Keep Giving Back metadata isolated from prices and payment totals.
     * The displayed donation is informational and never changes checkout.
     */
    private function capture_checkout_cause($post)
    {
        $allowed = array('clean-water', 'clean-air', 'education', 'poverty', 'hunger');
        $cause = isset($post['cause']) ? strtolower(trim((string) $post['cause'])) : '';
        if (!in_array($cause, $allowed, true)) {
            $cause = 'clean-water';
        }
        $amount = isset($post['cause_amount']) && is_numeric($post['cause_amount'])
            ? max(0, round((float) $post['cause_amount'], 2))
            : 0;
        $this->session->set_userdata('checkout_cause', $cause);
        $this->session->set_userdata('checkout_cause_amount', $amount);
    }

    function orderinformation2($bilview = '')
    {
        $data = $this->getCommonData();
        $data['title'] = 'Order Information';
        $data['totalprice'] = isset($_POST['totalprice']) ? $_POST['totalprice'] : 0;
        $allitems = $this->session->userdata('myallitmes');
        $data['myallitems'] = $allitems;
        $data['paymt_method'] = $this->session->userdata('payment_method');
        $allitems = $this->Cartmodel->getitemsbysessionid();
        $data['mycartitems'] = $allitems;
        $row_cust = $this->User->getCustomerInfo();
        $data['row_cust'] = $row_cust;
        $data['salesTaxPercnt'] = getSalesTeaxPercent($row_cust->country);
        $data['salesTaxPercntFDB'] = 6.25;
        if ($_POST) {
            $this->load->helper(array('form', 'url'));
            $this->load->library('form_validation');
            if (isset($_POST['continueorder'])) {
                $this->form_validation->set_rules('fname', 'First Name', 'required');
                $this->form_validation->set_rules('lname', 'Last Name', 'required');
                $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                $this->form_validation->set_rules('phone', 'Phone number', 'required');
				$this->form_validation->set_rules('address1', 'Address', 'required');
				$this->form_validation->set_rules('city', 'Country', 'required');
				$this->form_validation->set_rules('cmb_country', 'Country', 'required');
				$this->form_validation->set_rules('zipcode', 'Country', 'required');
				$this->form_validation->set_rules('reemail', 'Country', 'required');
				
                $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
            }
            $fname         = $this->input->post('fname', TRUE);
            $lname         = $this->input->post('lname', TRUE);
            $address1     = $this->input->post('address1', TRUE);
            $address2     = $this->input->post('address2', TRUE);
            $cmb_country = $this->input->post('cmb_country', TRUE);
            $city         = $this->input->post('city', TRUE);
            $dastateta  = $this->input->post('state', TRUE);
            $zipcode     = $this->input->post('zipcode', TRUE);
            $phone         = $this->input->post('phone', TRUE);
            $email         = $this->input->post('email', TRUE);
            $reemail    = $this->input->post('reemail', TRUE);
            $data['fname']     = check_empty($fname, $row_cust->fname);
            $data['lname']     = check_empty($lname, $row_cust->lname);
            $data['address1'] = check_empty($address1, $row_cust->address);
            $data['address2'] = check_empty($address2, $row_cust->address2);
            $data['country'] = check_empty($cmb_country, $row_cust->country);
            $data['city']      = check_empty($city, $row_cust->city);
            $data['province'] = check_empty($dastateta, $row_cust->province);
            $data['postcode']  = check_empty($zipcode, $row_cust->postcode);
            $data['phone']    = check_empty($phone, $row_cust->phone);
            $data['email']    = check_empty($email, $row_cust->email);
            $data['reemail']  = check_empty($reemail, '');
            $data['biling_fname']     = check_empty($this->input->post('biling_fname', TRUE), $row_cust->billing_fname);
            $data['biling_lname']     = check_empty($this->input->post('biling_lname', TRUE), $row_cust->billing_lname);
            $data['biling_address1'] = check_empty($this->input->post('biling_address1', TRUE), $row_cust->billing_adres1);
            $data['biling_address2'] = check_empty($this->input->post('biling_address2', TRUE), $row_cust->billing_adres2);
            $data['biling_country'] = check_empty($this->input->post('biling_country', TRUE), $row_cust->billing_country);
            $data['biling_city']      = check_empty($this->input->post('biling_city', TRUE), $row_cust->billing_city);
            $data['biling_state'] = check_empty($this->input->post('biling_state', TRUE), $row_cust->billing_province);
            $data['biling_zipcode']  = check_empty($this->input->post('biling_zipcode', TRUE), $row_cust->billing_postcode);
            $data['biling_phone']    = check_empty($this->input->post('biling_phone', TRUE), $row_cust->billing_phone);
            $data['biling_email']    = check_empty($this->input->post('biling_email', TRUE), $row_cust->billing_email);
            $data['salesTaxCount'] = getSalesTaxCount();
            $salesTaxCount = getSalesTaxCount();
            $country_listar = array($salesTaxCount);
            $option_ctlist = '';
            $optoins_bilcont = '';
            foreach ($country_listar as $coun_name) {
                $option_ctlist .= '<option ' . selectedOption($coun_name, $data['country']) . '>' . $coun_name . '</option>';
            }
            foreach ($country_listar as $coun_name) {
                $optoins_bilcont .= '<option ' . selectedOption($coun_name, $data['biling_country']) . '>' . $coun_name . '</option>';
            }
            $data['option_ctlist'] = $option_ctlist;
            $data['optoins_bilcont'] = $optoins_bilcont;
            if ($this->form_validation->run() == FALSE) {
                $output = $this->load->view('shoppingbasket/orderinformation2', $data, true);
                $this->output($output, $data);
            } else {
                $_SESSION['useremail'] = $data['email'];
                if(isset($_POST['gift_notes']) && !is_null($_POST['gift_notes']) && !empty($_POST['gift_notes'])){
                    $_SESSION['checkout_gift_notes'] = $_POST['gift_notes'];
                    $affected_rows = $this->Shoppingbasketmodel->update_gift_notes($this->session->userdata('svar_orderid'),$_POST['gift_notes']);
                }
                if(isset($_POST['engraving_notes']) && !is_null($_POST['engraving_notes']) && !empty($_POST['engraving_notes'])){
                    $_SESSION['checkout_engraving_notes'] = $_POST['engraving_notes'];
                    $affected_rows = $this->Shoppingbasketmodel->update_engraving_notes($this->session->userdata('svar_orderid'),$_POST['engraving_notes']);
                }
                if ((isset($_POST) && sizeof($_POST) > 0)) {
                    $data['totalprice'] = $_POST['totalprice'];
                    //$data = $this->security->xss_clean($data);
                    if (isset($_POST['paymentmethod'])) {
                        switch ($_POST['paymentmethod']) {
                            case 'creditcard':
                                $this->billingandshipping($_POST);
                                break;
                            case 'phone':
                            case 'moneyorder':
                                $this->billingandshipping($_POST);
                                break;
                            case 'paypal':
                                $this->billingandshipping($_POST);
                                $output = $this->load->view('shoppingbasket/paypal', $data, true);
                                $this->output($output, $data);
                                break;
                            case 'furtherprocess':
                                $this->paymentmethod($_POST);
                                header('location:' . config_item('base_url') . 'shoppingbasket/selectpaymentmethod2');
                                break;
                            default:
                                $output = $this->load->view('shoppingbasket/orderinformation2', $data, true);
                                $this->output($output, $data);
                                break;
                        }
                    } else {
                        $output = $this->load->view('shoppingbasket/orderinformation2', $data, true);
                    }
                } else {
                    header('location:' . config_item('base_url') . 'diamonds');
                }
            }
        } else {
            header('location:' . config_item('base_url') . 'diamonds');
        }
    }
    /* select payment method for order */
    function paymentmethod($post)
    {
        $data['cardtype'] = $this->input->post('cardtype');
        $data['creditcardno'] = $this->input->post('creditcardno');
        $data['expmonth'] = $this->input->post('expmonth');
        $data['expyear'] = $this->input->post('expyear');
        $data['cvvcode'] = $this->input->post('cvvcode');
        $data['fname'] = $this->input->post('fname');
        $data['lname'] = $this->input->post('lname');
        $data['address1'] = $this->input->post('address1');
        $data['address2'] = $this->input->post('address2');
        $data['city'] = $this->input->post('city');
    }
    
    function selectpaymentmethod()
    {
        $data = $this->getCommonData();
        $data['title'] = 'Choose Your Payment';
        $allitems = $this->Cartmodel->getitemsbysessionid();
        $data['mycartitems'] = $allitems;
        $totalprice = $this->input->post('totalprice', TRUE);
        $customerid = $this->session->userdata('userid');
        /* shipping method */
        $paymentmethod = $this->input->post('payment_method', TRUE);
        $data['payment_method'] = $paymentmethod;
        $orderdate = date("Y-m-d");
        $deliverydate = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 2, date("Y")));
        $ship_arlist = array('payment_card', 'paypal', 'payment_bankwire', 'payment_byphone');
        $cust_info = $this->User->getCustomerInfo('view');
        $data['rowcust_info'] = $cust_info;
        /* get sales tax percentage */
        $data['salesTaxPercnt'] = getSalesTeaxPercent($cust_info->country);
        $netOrderPrice = $this->input->post('totalprice', TRUE);
        $totalprice = ($paymentmethod === 'payment_bankwire' ? PROCESSING_FEE : 0);
        $finalOrderPrice = $netOrderPrice + $totalprice;
        $data['finalOrderPrice'] = $totalprice;
        if (in_array($data['payment_method'], $ship_arlist)) {
            $this->session->set_userdata('payment_method', $data['payment_method']);
            $s_order = array(
                'customerid'     => $customerid,
                'totalprice'     => $totalprice,
                'paymentmethod' => $data['payment_method'],
                'orderdate'     => $orderdate,
                'deliverydate'     => $deliverydate
            );
            $creditcardname    = 'Card Name';
            $creditcardno        = isset($_POST['creditcardno']) ? $_POST['creditcardno'] : '';
            $expdate             = date("Y-m-d", mktime(0, 0, 0, isset($_POST['expmonth']) ? $_POST['expmonth'] : 0, '01', isset($_POST['expyear']) ? $_POST['expyear'] : 0));
            $this->session->set_userdata('svar_order', $s_order);
            /* save order information */
            $order = $this->Shoppingbasketmodel->saveOrder($customerid, $finalOrderPrice, $paymentmethod, $orderdate, $deliverydate);
            $data['orderid'] = generate_order_id($order['id']);
            $data['totalprice'] = (int) $totalprice;
            $this->session->set_userdata('svar_orderid', $data['orderid']);
            $orderid      = $this->session->userdata('svar_orderid');
            $customerid = $cust_info->id;
            $data['orderid'] = $orderid;
            $data['customerid'] = $customerid;
            $order = $this->session->userdata('svar_order');
            $paymentmethod = $data['payment_method'];
            $creditcardname    = isset($_POST['cardtype']) ? $_POST['cardtype'] : '';
            $creditcardno    = isset($_POST['creditcardno']) ? $_POST['creditcardno'] : '';
            $expdate    = date("Y-m-d", mktime(0, 0, 0, isset($_POST['expmonth']) ? $_POST['expmonth'] : 0, '01', isset($_POST['expyear']) ? $_POST['expyear'] : 0));
            $cvvcode            = isset($_POST['cvvcode']) ? $_POST['cvvcode'] : '';
            $fname             = $cust_info->fname;
            $lname             = $cust_info->lname;
            $company             = '';
            $adress             = $cust_info->address . ' ' . $cust_info->address2;
            $city                 = $cust_info->city;
            $state             = $cust_info->province;
            $country             = $cust_info->country;
            $postcode             = $cust_info->postcode;
            $phonecodecountry    = '';
            $phone             = '';
            $ext                 = '';
            $issamedestination = ($cust_info->billing_address == 'Y') ? 1 : 0;
            $rcvname             = '';
            $rcvcompany        = '';
            $rcvaddress         = $adress;
            $rcvcity             = $cust_info->city;
            $rcvstate             = $cust_info->province;
            $rcvcountry         = $cust_info->country;
            $rcvpostcode         = $cust_info->postcode;
            $rcvphonecodecountry = '';
            $rcvphone             = $cust_info->phone;
            $rcvext             = '';
            $referencecode     = '';
            $giftcertificate     = '';
            $howdidyouknow     = '';
            $shippingmethod     = 'Fedex';
            $shippingamoount             = 0.00;
            $oinfo['creditcardname'] = $creditcardname;
            $oinfo['creditcardno']     = $creditcardno;
            $oinfo['expdate']         = $expdate;
            $this->session->set_userdata('ccinfo', $_POST);
            $this->Shoppingbasketmodel->saveOrderdetails($orderid, 0, $data['salesTaxPercnt']);
            $this->Shoppingbasketmodel->saveShippinginfo($orderid, $customerid, $paymentmethod, $creditcardname, $creditcardno, $cvvcode, $expdate, $rcvname, $rcvphone, $rcvphonecodecountry, $rcvext, $rcvcompany, $rcvaddress, $rcvcity, $rcvstate, $rcvcountry, $rcvpostcode, $referencecode, $giftcertificate, $howdidyouknow, $fname, $lname, $company, $adress, $city, $state, $country, $postcode, $phonecodecountry, $phone, $ext, $shippingmethod, $shippingamoount, $issamedestination);
            header('location:' . config_item('base_url') . 'shoppingbasket/order_confirmation');
        }
        $output = $this->load->view('shoppingbasket/paymentmethod_view', $data, true);
        $this->output($output, $data);
    }
    
    function selectpaymentmethod2()
    {
        $data = $this->getCommonData();
        $data['title'] = 'Choose Your Payment';
        $allitems = $this->Cartmodel->getitemsbysessionid();
        $data['mycartitems'] = $allitems;
        $totalprice = $this->input->post('totalprice', TRUE);
        $customerid = $this->session->userdata('userid');
        /* shipping method */
        $paymentmethod = $this->input->post('payment_method', TRUE);
        $data['payment_method'] = $paymentmethod;
        $orderdate = date("Y-m-d");
        $deliverydate = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 2, date("Y")));
        $ship_arlist = array('payment_card', 'paypal', 'payment_bankwire', 'payment_byphone');
        $cust_info = $this->User->getCustomerInfo('view');
        $data['rowcust_info'] = $cust_info;
        /* get sales tax percentage */
        $data['salesTaxPercnt'] = getSalesTeaxPercent($cust_info->country);
        $netOrderPrice = $this->input->post('totalprice', TRUE);
        $totalprice = ($paymentmethod === 'payment_bankwire' ? PROCESSING_FEE : 0);
        $finalOrderPrice = $netOrderPrice + $totalprice;
        $data['finalOrderPrice'] = $totalprice;
        if (in_array($data['payment_method'], $ship_arlist)) {
            $this->session->set_userdata('payment_method', $data['payment_method']);
            $s_order = array(
                'customerid'     => $customerid,
                'totalprice'     => $totalprice,
                'paymentmethod' => $data['payment_method'],
                'orderdate'     => $orderdate,
                'deliverydate'     => $deliverydate
            );
            $creditcardname    = 'Card Name';
            $creditcardno        = isset($_POST['creditcardno']) ? $_POST['creditcardno'] : '';
            $expdate             = date("Y-m-d", mktime(0, 0, 0, isset($_POST['expmonth']) ? $_POST['expmonth'] : 0, '01', isset($_POST['expyear']) ? $_POST['expyear'] : 0));
            $this->session->set_userdata('svar_order', $s_order);
            /* save order information */
            $order = $this->Shoppingbasketmodel->saveOrder($customerid, $finalOrderPrice, $paymentmethod, $orderdate, $deliverydate);
            $data['orderid'] = generate_order_id($order['id']);
            $data['totalprice'] = (int) $totalprice;
            $this->session->set_userdata('svar_orderid', $data['orderid']);
            $orderid      = $this->session->userdata('svar_orderid');
            $customerid = $cust_info->id;
            $data['orderid'] = $orderid;
            $data['customerid'] = $customerid;
            $order = $this->session->userdata('svar_order');
            $paymentmethod = $data['payment_method'];
            $creditcardname    = isset($_POST['cardtype']) ? $_POST['cardtype'] : '';
            $creditcardno    = isset($_POST['creditcardno']) ? $_POST['creditcardno'] : '';
            $expdate    = date("Y-m-d", mktime(0, 0, 0, isset($_POST['expmonth']) ? $_POST['expmonth'] : 0, '01', isset($_POST['expyear']) ? $_POST['expyear'] : 0));
            $cvvcode            = isset($_POST['cvvcode']) ? $_POST['cvvcode'] : '';
            $fname             = $cust_info->fname;
            $lname             = $cust_info->lname;
            $company             = '';
            $adress             = $cust_info->address . ' ' . $cust_info->address2;
            $city                 = $cust_info->city;
            $state             = $cust_info->province;
            $country             = $cust_info->country;
            $postcode             = $cust_info->postcode;
            $phonecodecountry    = '';
            $phone             = '';
            $ext                 = '';
            $issamedestination = ($cust_info->billing_address == 'Y') ? 1 : 0;
            $rcvname             = '';
            $rcvcompany        = '';
            $rcvaddress         = $adress;
            $rcvcity             = $cust_info->city;
            $rcvstate             = $cust_info->province;
            $rcvcountry         = $cust_info->country;
            $rcvpostcode         = $cust_info->postcode;
            $rcvphonecodecountry = '';
            $rcvphone             = $cust_info->phone;
            $rcvext             = '';
            $referencecode     = '';
            $giftcertificate     = '';
            $howdidyouknow     = '';
            $shippingmethod     = 'Fedex';
            $shippingamoount             = 0.00;
            $oinfo['creditcardname'] = $creditcardname;
            $oinfo['creditcardno']     = $creditcardno;
            $oinfo['expdate']         = $expdate;
            $this->session->set_userdata('ccinfo', $_POST);
            $this->Shoppingbasketmodel->saveOrderdetails($orderid, 0, $data['salesTaxPercnt']);
            $this->Shoppingbasketmodel->saveShippinginfo($orderid, $customerid, $paymentmethod, $creditcardname, $creditcardno, $cvvcode, $expdate, $rcvname, $rcvphone, $rcvphonecodecountry, $rcvext, $rcvcompany, $rcvaddress, $rcvcity, $rcvstate, $rcvcountry, $rcvpostcode, $referencecode, $giftcertificate, $howdidyouknow, $fname, $lname, $company, $adress, $city, $state, $country, $postcode, $phonecodecountry, $phone, $ext, $shippingmethod, $shippingamoount, $issamedestination);
            header('location:' . config_item('base_url') . 'shoppingbasket/order_confirmation2');
        }
        $output = $this->load->view('shoppingbasket/paymentmethod_view2', $data, true);
        $this->output($output, $data);
    }

    function order_confirmation($confirm = false)
    {
        $data = $this->getCommonData();
        $data['title'] = 'Confirm and Submit Order';
        $allitems = $this->Cartmodel->getitemsbysessionid();
        $data['mycartitems'] = $allitems;
        $data['salesTaxPercnt'] = $this->session->userdata('sales_tax_percent');
        $data['payment_mthod'] = $this->session->userdata('payment_method');
        $data['payment_method'] = view_payment_method($data['payment_mthod']);
        // echo '<pre>';
        // print_r($allitems);
        // echo '</pre>';
        // exit;
        $data['cust_info'] = $this->User->getCustomerInfo();
        $full_name = $data['cust_info']->fname . ' ' . $data['cust_info']->lname;
        $data['billing_fullname'] = $data['cust_info']->billing_fname . ' ' . $data['cust_info']->billing_lname;
        $data['full_name'] = (!empty($full_name) ? $full_name : $data['cust_info']->name);
        $province = (!empty($data['cust_info']->province) ? $data['cust_info']->province . ', ' : '');
        $data['postal_adress'] = $data['cust_info']->postcode . ' ' . $data['cust_info']->city . ' ' . $province . $data['cust_info']->country;
        $data['billing_postal'] = $data['cust_info']->billing_postcode . ' ' . $data['cust_info']->billing_city . ' ' . $province . $data['cust_info']->billing_country;
        $data['confirm_order'] = config_item('base_url') . 'shoppingbasket/order_confirmation/true';
        $data['orderid'] = $this->session->userdata('svar_orderid');
        $data['procesing_fees'] = ($data['payment_mthod'] == 'payment_bankwire' ? PROCESSING_FEE : 0);
        
        $output = $this->load->view('shoppingbasket/orderconfirm_view', $data, TRUE);
        if ((isset($_POST['paymentIntentId']) || isset($_POST['stripeToken'])) && $data['payment_mthod'] === 'payment_card') {
            $output = $this->finish_card_payment($data, $confirm, 'orderconfirmation');
        }
        else if($data['payment_mthod'] === 'payment_byphone'){
            // print_r($data);exit;
            if(!empty($confirm)){
                $orderid = $this->session->userdata('svar_orderid');
                $this->Cartmodel->clearCartBySession();
                unset($_SESSION['checkout_gift_notes']);
                unset($_SESSION['checkout_engraving_notes']);
                $this->orderconfirmation($orderid);
                $data['cart_message'] = $confirm;
                $output = $this->load->view('shoppingbasket/orderconfirm_view2', $data, TRUE);
            }
        }else if($data['payment_mthod'] === 'payment_bankwire'){
            // print_r($data);exit;
            if(!empty($confirm)){
                $orderid = $this->session->userdata('svar_orderid');
                $this->Cartmodel->clearCartBySession();
                unset($_SESSION['checkout_gift_notes']);
                unset($_SESSION['checkout_engraving_notes']);
                $this->orderconfirmation($orderid);
                $data['cart_message'] = $confirm;
                $output = $this->load->view('shoppingbasket/orderconfirm_view2', $data, TRUE);
            }
        }
        // print_r($data);exit;
        $this->output($output, $data);
    }

    /**
     * AJAX: create (or refresh) the Stripe payment for the current order. The amount is checked against
     * the order saved on the server, so changing the price in the browser cannot lower what is charged.
     * Orders at or above FRAUD_3DS_MIN_USD make the bank confirm the purchase (3D Secure); orders at or
     * above FRAUD_HOLD_MIN_USD are authorized only and wait for our ID check before the card is charged.
     */
    public function stripe_create_intent()
    {
        $reply = function ($arr) {
            $this->output->set_content_type('application/json')->set_output(json_encode($arr));
        };
        $orderid = $this->session->userdata('svar_orderid');
        if (!$orderid || $this->session->userdata('payment_method') !== 'payment_card') {
            return $reply(array('ok' => false, 'message' => 'Your session expired. Please go back to your cart and check out again.'));
        }
        $expected = $this->Shoppingbasketmodel->expectedCardTotal($orderid);
        $posted = (float) $this->input->post('payableAmount');
        if ($expected <= 0 || abs($posted - $expected) > 1.50) {
            log_message('error', 'STRIPE_AMOUNT_MISMATCH: Order ID ' . $orderid . ' posted=' . $posted . ' expected=' . $expected);
            return $reply(array('ok' => false, 'message' => 'Your cart total changed. Please go back to your cart and check out again.'));
        }
        $cents = (int) round($posted * 100);
        $hold = fraud_hold_required($posted);

        require_once APPPATH . 'third_party/stripe/init.php';
        $keys = stripe_keys();
        \Stripe\Stripe::setApiKey($keys['secret']);

        $cust = $this->User->getCustomerInfo();
        $name = trim($cust->fname . ' ' . $cust->lname);
        $items = $this->Cartmodel->getitemsbysessionid();
        $title = !empty($items[0]['item_title']) ? $items[0]['item_title'] : 'Jewelry order';
        $params = array(
            'amount' => $cents,
            'currency' => 'usd',
            'payment_method_types' => array('card'),
            'capture_method' => $hold ? 'manual' : 'automatic',
            'description' => 'Diamond Bayou order #' . $orderid . ' - ' . $title,
            'metadata' => array(
                'order_id' => (string) $orderid,
                'customer_id' => (string) $this->session->userdata('userid'),
                'customer_email' => (string) $cust->email,
                'id_check_hold' => $hold ? 'yes' : 'no',
            ),
            'payment_method_options' => array('card' => array(
                'request_three_d_secure' => ($posted >= FRAUD_3DS_MIN_USD) ? 'any' : 'automatic',
            )),
        );
        if ($name !== '' && trim((string) $cust->address) !== '') {
            $params['shipping'] = array(
                'name' => $name,
                'address' => array(
                    'line1' => (string) $cust->address,
                    'city' => (string) $cust->city,
                    'postal_code' => (string) $cust->postcode,
                    'country' => 'US',
                ),
            );
        }

        try {
            $pi = null;
            $existing = (string) $this->session->userdata('stripe_pi_' . $orderid);
            if ($existing !== '') {
                try {
                    $old = \Stripe\PaymentIntent::retrieve($existing);
                    if (in_array($old->status, array('succeeded', 'requires_capture', 'processing'), true)) {
                        return $reply(array('ok' => false, 'message' => 'This order was already paid. Please check your email for the confirmation.'));
                    }
                    if ($old->status === 'requires_payment_method') {
                        $update = $params;
                        unset($update['payment_method_types'], $update['currency']);
                        $pi = \Stripe\PaymentIntent::update($old->id, $update);
                    } else {
                        $old->cancel();
                    }
                } catch (\Exception $e) {
                    $pi = null;
                }
            }
            if ($pi === null) {
                $pi = \Stripe\PaymentIntent::create($params);
            }
        } catch (\Exception $e) {
            log_message('error', 'STRIPE_INTENT_ERROR: Order ID ' . $orderid . ' - ' . $e->getMessage());
            return $reply(array('ok' => false, 'message' => 'We could not start the payment. Please try again in a moment.'));
        }
        $this->session->set_userdata('stripe_pi_' . $orderid, $pi->id);
        $this->Shoppingbasketmodel->attachPaymentIntent($orderid, $pi->id, $keys['test'] ? 'test' : 'live');
        return $reply(array('ok' => true, 'client_secret' => $pi->client_secret, 'id' => $pi->id));
    }

    /**
     * Called by the checkout page when Stripe reports a declined card (or a failed 3D Secure check).
     * The reason is read from Stripe itself, never from the browser. The order is marked Declined and the
     * store is emailed, so a declined attempt never disappears silently.
     */
    public function stripe_payment_failed()
    {
        $reply = function ($arr) {
            $this->output->set_content_type('application/json')->set_output(json_encode($arr));
        };
        $orderid = $this->session->userdata('svar_orderid');
        $piId = $orderid ? (string) $this->session->userdata('stripe_pi_' . $orderid) : '';
        if (!$orderid || $piId === '') {
            return $reply(array('ok' => false));
        }
        $sent = (int) $this->session->userdata('decline_mails_' . $orderid);
        if ($sent >= 5) {
            return $reply(array('ok' => true, 'skipped' => 'limit'));
        }
        require_once APPPATH . 'third_party/stripe/init.php';
        $keys = stripe_keys();
        \Stripe\Stripe::setApiKey($keys['secret']);
        try {
            $pi = \Stripe\PaymentIntent::retrieve($piId);
        } catch (\Exception $e) {
            return $reply(array('ok' => false));
        }
        if (in_array($pi->status, array('succeeded', 'requires_capture', 'processing'), true) || empty($pi->last_payment_error)) {
            return $reply(array('ok' => true, 'skipped' => 'not declined'));
        }
        $err = $pi->last_payment_error;
        $code = !empty($err->decline_code) ? $err->decline_code : (!empty($err->code) ? $err->code : 'declined');
        $reason = trim($code . ' - ' . (isset($err->message) ? $err->message : ''), ' -');
        $this->Shoppingbasketmodel->markOrderDeclined($orderid, $reason . ' (Stripe ' . $pi->id . ')');
        $this->session->set_userdata('decline_mails_' . $orderid, $sent + 1);

        $cust = $this->User->getCustomerInfo();
        $items = $this->Cartmodel->getitemsbysessionid();
        $titles = array();
        foreach ((array) $items as $it) {
            if (!empty($it['item_title'])) { $titles[] = $it['item_title']; }
        }
        $pk = $this->Shoppingbasketmodel->get_order_pk_id($orderid);
        $h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
        $body = '<h2 style="color:#b00020;">ORDER DECLINED #' . (int) $orderid . '</h2>'
            . '<p>The card was <strong>declined</strong>. Nothing was charged. The order is saved in admin with status <strong>Declined</strong>.</p>'
            . '<table cellpadding="6" style="border-collapse:collapse;">'
            . '<tr><td><strong>Amount</strong></td><td>$' . number_format($pi->amount / 100, 2) . '</td></tr>'
            . '<tr><td><strong>Reason</strong></td><td>' . $h($reason) . '</td></tr>'
            . '<tr><td><strong>Customer</strong></td><td>' . $h(trim($cust->fname . ' ' . $cust->lname)) . ' &lt;' . $h($cust->email) . '&gt; ' . $h($cust->phone) . '</td></tr>'
            . '<tr><td><strong>Items</strong></td><td>' . $h(implode('; ', $titles)) . '</td></tr>'
            . '<tr><td><strong>Attempt</strong></td><td>' . (int) ($sent + 1) . '</td></tr>'
            . '</table>'
            . '<p><a href="' . $h(SITE_URL . 'admin/getorderdetail_view/' . (int) $pk) . '">Open the order in admin</a></p>';
        foreach (array('orders@diamondbayou.com', 'jewelercart@gmail.com') as $to) {
            fraud_send_mail($to, 'ORDER DECLINED #' . (int) $orderid . ' - card declined', $body);
        }
        return $reply(array('ok' => true));
    }

    /**
     * Last step of a card payment: the browser has confirmed the payment with Stripe (and the bank, for
     * 3D Secure). Check everything again on the server, then record the order as paid, or as waiting
     * for the ID check when the card was only authorized.
     * Returns the page to show.
     */
    private function finish_card_payment($data, $confirm, $confirmFn)
    {
        $orderid = $this->session->userdata('svar_orderid');
        $showError = function ($message) use (&$data, $orderid) {
            $data['api_success'] = false;
            $data['api_message'] = $message;
            log_message('error', 'STRIPE_PAYMENT_ERROR: Order ID ' . $orderid . ' - ' . $message);
            return $this->load->view('shoppingbasket/orderconfirm_view2', $data, true);
        };

        $intentId = trim((string) $this->input->post('paymentIntentId'));
        if ($intentId === '') {
            return $showError('Please enter your card details again and press Pay Now.');
        }
        require_once APPPATH . 'third_party/stripe/init.php';
        $keys = stripe_keys();
        \Stripe\Stripe::setApiKey($keys['secret']);

        try {
            $pi = \Stripe\PaymentIntent::retrieve($intentId);
        } catch (\Exception $e) {
            return $showError('We could not confirm your payment. You have not been charged twice; please contact us if this continues.');
        }
        $amount = $pi->amount / 100;
        $expected = $this->Shoppingbasketmodel->expectedCardTotal($orderid);
        if ((string) $pi->metadata['order_id'] !== (string) $orderid
            || (string) $this->session->userdata('stripe_pi_' . $orderid) !== (string) $pi->id
            || abs($amount - $expected) > 1.50) {
            log_message('error', 'STRIPE_INTENT_CHECK_FAILED: Order ID ' . $orderid . ' intent=' . $pi->id . ' amount=' . $amount . ' expected=' . $expected);
            return $showError('We could not verify this payment. Please contact us before trying again.');
        }

        $existingOrder = $this->Shoppingbasketmodel->getFraudOrder($orderid);
        $alreadyRecorded = $existingOrder && (string) $existingOrder['txn_id'] === substr((string) $pi->id, 0, 50)
            && ($existingOrder['payment_status'] === 'PD' || (int) $existingOrder['fraud_hold'] === 1);

        $onHold = false;
        if ($pi->status === 'succeeded') {
            if (!$alreadyRecorded) {
                $this->Shoppingbasketmodel->markOrderPaid($orderid, $amount, $pi->id);
            }
        } elseif ($pi->status === 'requires_capture') {
            if (fraud_hold_required($amount)) {
                $onHold = true;
                if (!$alreadyRecorded) {
                    $this->Shoppingbasketmodel->markOrderOnHold($orderid, $amount, $pi->id, $keys['test'] ? 'test' : 'live');
                }
            } else {
                try {
                    $pi = $pi->capture();
                } catch (\Exception $e) {
                    return $showError('We could not complete the payment. Please contact us.');
                }
                if (!$alreadyRecorded) {
                    $this->Shoppingbasketmodel->markOrderPaid($orderid, $amount, $pi->id);
                }
            }
        } else {
            return $showError('Payment was not completed. Please try again.');
        }

        if (!$alreadyRecorded) {
            $this->{$confirmFn}($orderid);
        }
        if ($onHold && !$alreadyRecorded) {
            try {
                $this->Shoppingbasketmodel->startIdCheck($orderid); // no-op until Plaid is switched on
            } catch (\Exception $e) {
                log_message('error', 'START_ID_CHECK_FAILED: Order ID ' . $orderid . ' - ' . $e->getMessage());
            }
        }
        $data['cart_message'] = $confirm;
        $data['order_pkid'] = $this->Shoppingbasketmodel->get_order_pk_id($orderid);
        $data['api_success'] = true;
        $data['fraud_hold'] = $onHold;
        $data['api_message'] = $onHold ? 'Your order is received and waiting for ID verification.' : 'Your payment is processing.';
        log_message('error', ($onHold ? 'STRIPE_PAYMENT_HELD: Order ID ' : 'STRIPE_PAYMENT_SUCCESS: Order ID ') . $orderid);
        $this->Cartmodel->clearCartBySession();
        unset($_SESSION['checkout_gift_notes']);
        unset($_SESSION['checkout_engraving_notes']);
        return $this->load->view('shoppingbasket/orderconfirmation2', $data, true);
    }

    function order_confirmation2($confirm = false)
    {
        $data = $this->getCommonData();
        $data['title'] = 'Confirm and Submit Order';
        $allitems = $this->Cartmodel->getitemsbysessionid();
        $data['mycartitems'] = $allitems;
        $data['salesTaxPercnt'] = $this->session->userdata('sales_tax_percent');
        $data['payment_mthod'] = $this->session->userdata('payment_method');
        $data['payment_method'] = view_payment_method($data['payment_mthod']);
        // echo '<pre>';
        // print_r($allitems);
        // echo '</pre>';
        // exit;
        $data['cust_info'] = $this->User->getCustomerInfo();
        $full_name = $data['cust_info']->fname . ' ' . $data['cust_info']->lname;
        $data['billing_fullname'] = $data['cust_info']->billing_fname . ' ' . $data['cust_info']->billing_lname;
        $data['full_name'] = (!empty($full_name) ? $full_name : $data['cust_info']->name);
        $province = (!empty($data['cust_info']->province) ? $data['cust_info']->province . ', ' : '');
        $data['postal_adress'] = $data['cust_info']->postcode . ' ' . $data['cust_info']->city . ' ' . $province . $data['cust_info']->country;
        $data['billing_postal'] = $data['cust_info']->billing_postcode . ' ' . $data['cust_info']->billing_city . ' ' . $province . $data['cust_info']->billing_country;
        $data['confirm_order'] = config_item('base_url') . 'shoppingbasket/order_confirmation2/true';
        $data['orderid'] = $this->session->userdata('svar_orderid');
        $data['procesing_fees'] = ($data['payment_mthod'] == 'payment_bankwire' ? PROCESSING_FEE : 0);
        
        $output = $this->load->view('shoppingbasket/orderconfirm_view2', $data, TRUE);
        if ((isset($_POST['paymentIntentId']) || isset($_POST['stripeToken'])) && $data['payment_mthod'] === 'payment_card') {
            $output = $this->finish_card_payment($data, $confirm, 'orderconfirmation2');
        }
        else if($data['payment_mthod'] === 'payment_byphone'){
            // print_r($data);exit;
            if(!empty($confirm)){
                $orderid = $this->session->userdata('svar_orderid');
                $this->Cartmodel->clearCartBySession();
                unset($_SESSION['checkout_gift_notes']);
                unset($_SESSION['checkout_engraving_notes']);
                $this->orderconfirmation2($orderid);
                $data['cart_message'] = $confirm;
                $output = $this->load->view('shoppingbasket/orderconfirm_view2', $data, TRUE);
            }
        }else if($data['payment_mthod'] === 'payment_bankwire'){
            // print_r($data);exit;
            if(!empty($confirm)){
                $orderid = $this->session->userdata('svar_orderid');
                $this->Cartmodel->clearCartBySession();
                unset($_SESSION['checkout_gift_notes']);
                unset($_SESSION['checkout_engraving_notes']);
                $this->orderconfirmation2($orderid);
                $data['cart_message'] = $confirm;
                $output = $this->load->view('shoppingbasket/orderconfirm_view2', $data, TRUE);
            }
        }
        // print_r($data);exit;
        $this->output($output, $data);
    }

    public function payment_success()
    {
        $this->load->view('payment_success');
    }
    public function payment_error()
    {
        $this->load->view('payment_error');
    }
    /* authorized payment API gatway */
    function usaepay()
    {
        require_once('authorize_payment/sdk-php-master/lib/AuthorizeNetAIM.php');
        $sale           = new AuthorizeNetAIM;
        $cust_info = $this->User->getCustomerInfo('view');
        $order_id = $this->session->userdata('svar_orderid');
        $totalprice     = $this->input->post('totalprice', TRUE);
        $c_name         = '';
        $creditcardno   = $this->input->post('creditcardno', TRUE);
        $cvvcode        = $this->input->post('cvvcode', TRUE);
        $exp_date       = $_POST['expmonth'] . '/' . $_POST['expyear'];
        $sale->amount   = $_POST['totalprice'];
        $sale->card_num = $_POST['creditcardno'];
        $sale->auth_code = $_POST['cvvcode'];
        $sale->exp_date = $_POST['expmonth'] . '/' . $_POST['expyear'];
        $sale->customer_id = time();
        $sale->invoice_num = time();
        $sale->first_name = $cust_info->billing_fname;
        $sale->last_name  = $cust_info->billing_lname;
        $sale->company  = '';
        $sale->address  = $cust_info->billing_adres1;
        $sale->city  = $cust_info->billing_city;
        $sale->state  = $cust_info->billing_province;
        $sale->zip_code  = $cust_info->billing_postcode;
        $sale->country  = $cust_info->billing_country;
        $sale->phone  = $cust_info->billing_phone;
        $sale->fax  = '';
        $sale->email_address  = $cust_info->email;
        $sale->ship_to_first_name  = $cust_info->fname;
        $sale->ship_to_last_name  = $cust_info->lname;
        $sale->ship_to_company  = '';
        $sale->ship_to_address  = $cust_info->address;
        $sale->ship_to_city  = $cust_info->city;
        $sale->ship_to_state  = $cust_info->province;
        $sale->ship_to_zip_code  = $cust_info->postcode;
        $sale->ship_to_country  = $cust_info->country;
        $sale->tax  = $cust_info->fname;
        $sale->duty  = 0;
        $sale->freight  = 0;
        $sale->tax_exempt  = $cust_info->fname;
        $sale->purchase_order_number  = time();
        $allitems = $this->Cartmodel->getitemsbysessionid();
        if (count($allitems)) {
            foreach ($allitems as $rowitems) {
                $sale->addLineItem($rowitems['name'], $rowitems['name'], $rowitems['name'], $rowitems['quantity'], $rowitems['price'], 'N');
            }
        }
        $response = $sale->authorizeAndCapture();
        if ($response->approved) {
            echo "approved";
            $this->Shoppingbasketmodel->update_card_info($order_id, $c_name, $creditcardno, $cvvcode, $exp_date);
        } else {
            echo 'Decline Response';
        }
    }
    function billingandshipping($post = '')
    {
        $data = $this->getCommonData();
        $data['title'] = 'Billing & Shipping';
        $data['post'] = '';
        $data['totalprice'] = 0;
        $data['orderid'] = '<small><i>(not exist)</i></small>';
        $s_order = $this->session->userdata('svar_order');
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        if (isset($_POST['continueorder'])) {
            $this->session->set_userdata('ccinfo', $_POST);
            $data['cardtype'] = $this->input->post('cardtype');
            $data['creditcardno'] = $this->input->post('creditcardno');
            $data['expmonth'] = $this->input->post('expmonth');
            $data['expyear'] = $this->input->post('expyear');
            $data['cvvcode'] = $this->input->post('cvvcode');
            $data['fname'] = $this->input->post('fname');
            $data['lname'] = $this->input->post('lname');
            $data['address1'] = $this->input->post('address1');
            $data['address2'] = $this->input->post('address2');
            $data['city'] = $this->input->post('city');
            $data['state'] = $this->input->post('state');
            $data['statex'] = ($this->input->post('country') == 'US') ? $this->input->post('state') : $this->input->post('statetxt');
            $data['countryx'] = $this->input->post('country');
            $data['postcode'] = $this->input->post('postcode');
            $data['postcode2'] = $this->input->post('zipcode');
            $data['phonecode'] = $this->input->post('phonecode');
            $data['phone'] = $this->input->post('phone');
            $data['extension'] = $this->input->post('extension');
            $data['rcvname'] = $this->input->post('rcvname');
            $data['rcvaddress1'] = $this->input->post('rcvaddress1');
            $data['rcvaddress2'] = $this->input->post('rcvaddress2');
            $data['rcvcity'] = $this->input->post('rcvcity');
            $data['rcvstatex'] = ($this->input->post('rcvcountry') == 'US') ? $this->input->post('rcvstate') : $this->input->post('rcvstatetxt');
            $data['rcvcountry'] = $this->input->post('rcvcountry');
            $data['rcvphone'] = $this->input->post('rcvphone');
            $data['rcvphonecode'] = $this->input->post('rcvphonecode');
            $data['rcvextension'] = $this->input->post('rcvextension');
        }
        $allitems = $this->session->userdata('myallitmes');
        $data['myallitems'] = $allitems;
        if (isset($post) && sizeof($post) > 0) {
            if (isset($post['paymentmethod'])) {
                $fname = $post['fname'];
                $lname = $post['lname'];
                $email = $post['email'];
                $_SESSION['ccinfo']['email'] = $email;
                $phone = $post['phone'];
                $address = $post['address1'] . ', ' . $post['address2'] . ',' . $post['city'] . ', ' . $post['state'] . ',' . $post['zipcode'];
                $totalprice =  (int) $post['totalprice'];
                $paymentmethod = $post['paymentmethod'];
                if (strcmp($post['paymentmethod'], 'creditcard') === 0)
                    $totalprice = round(($totalprice + (($totalprice * 3) / 100)), '0');
                $orderdate = date("Y-m-d");
                $deliverydate = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 2, date("Y")));
                $customer = $this->Shoppingbasketmodel->saveCustomerinfo($fname, $lname, $email, $phone, $address);
                $customerid = $customer['id'];
                $this->session->set_userdata('svar_customerid', $customerid);
                if ($customerid) {
                    $s_order = array(
                        'customerid'     => $customerid,
                        'totalprice'     => $totalprice,
                        'paymentmethod' => $paymentmethod,
                        'orderdate'     => $orderdate,
                        'deliverydate'     => $deliverydate
                    );
                    $this->session->set_userdata('svar_order', $s_order);
                }
                $order = $this->Shoppingbasketmodel->saveOrder($customerid, $totalprice, $paymentmethod, $orderdate, $deliverydate);
                $data['orderid'] = generate_order_id($order['id']);
                $data['totalprice'] = (int) $totalprice;
                $this->session->set_userdata('svar_orderid', $data['orderid']);
                $data = $this->security->xss_clean($data);
                switch ($post['paymentmethod']) {
                    case 'payment_card':
                        $orderid      = $this->session->userdata('svar_orderid');
                        $this->Shoppingbasketmodel->saveOrderdetails($orderid);
                        $this->Shoppingbasketmodel->confirmOrder($orderid, true);
                        $output = $this->load->view('shoppingbasket/billingandshipping', $data, true);
                        $this->output($output, $data);
                        break;
                    case 'payment_bankwire':
                    case 'payment_byphone':
                        $orderid      = $this->session->userdata('svar_orderid');
                        $this->Shoppingbasketmodel->saveOrderdetails($orderid);
                        $this->Shoppingbasketmodel->confirmOrder($orderid, true);
                        $data['orderid'] = $orderid;
                        $output = $this->load->view('shoppingbasket/phoneorder', $data, true);
                        $this->output($output, $data);
                        break;
                    case 'moneyorder':
                        $orderid      = $this->session->userdata('svar_orderid');
                        $this->Shoppingbasketmodel->saveOrderdetails($orderid);
                        $this->Shoppingbasketmodel->confirmOrder($orderid, true);
                        $data['orderid'] = $orderid;
                        $output = $this->load->view('shoppingbasket/phoneorder', $data, true);
                        $this->output($output, $data);
                        break;
                    case 'paypal':
                        $output = $this->load->view('shoppingbasket/paypal', $data, true);
                        $this->output($output, $data);
                        break;
                    default:
                        $output = $this->load->view('shoppingbasket/orderinformation', $data, true);
                        $this->output($output, $data);
                        break;
                }
            } elseif (isset($_POST['continuebillingandshipping'])) {
                $this->form_validation->set_rules('cardtype', 'Crdit card', 'required');
                $this->form_validation->set_rules('creditcardno', 'Crdit card no', 'required');
                $this->form_validation->set_rules('expmonth', 'Expiry month', 'required');
                $this->form_validation->set_rules('expyear', 'Expiry year', 'required');
                $this->form_validation->set_rules('cvvcode', 'CVV code', 'required');
                $this->form_validation->set_rules('fname', 'First Name', 'required');
                $this->form_validation->set_rules('lname', 'Last Name', 'required');
                $this->form_validation->set_rules('address1', 'Address', 'required');
                $this->form_validation->set_rules('country', 'Country', 'required');
                $this->form_validation->set_rules('postcode', 'Post code', 'required');
                $this->form_validation->set_rules('phone', 'Phone number', 'required');
                $this->form_validation->set_rules('city', 'City', 'required');
                if ($_POST['country'] != 'US') {
                    $this->form_validation->set_rules('statetxt', 'State', 'required');
                }
                if ($_POST['shipaddress'] == 'no') {
                    $this->form_validation->set_rules('rcvname', 'Receiver name', 'required');
                    $this->form_validation->set_rules('rcvaddress1', 'Receiver address', 'required');
                    $this->form_validation->set_rules('rcvcity', 'Receiver city', 'required');
                    if ($_POST['rcvcountry'] == 'US') {
                        $this->form_validation->set_rules('rcvstatetxt', 'Receiver State', 'required');
                    }
                    $this->form_validation->set_rules('rcvcountry', 'Receiver country', 'required');
                    $this->form_validation->set_rules('rcvphone', 'Reciever phone', 'required');
                }
                if ($_POST['country'] != 'US') {
                    $this->form_validation->set_rules('intshipping', 'Shipping policy', 'required');
                }
                $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
                if ($this->form_validation->run() == FALSE) {
                    $output = $this->load->view('shoppingbasket/billingandshipping', $data, true);
                    $this->output($output, $data);
                } else {
                    $orderid      = $this->session->userdata('svar_orderid');
                    $customerid = $this->session->userdata('svar_customerid');
                    $data['orderid'] = $orderid;
                    $data['customerid'] = $customerid;
                    $order = $this->session->userdata('svar_order');
                    $paymentmethod    = $order['paymentmethod'];
                    $creditcardname    = isset($_POST['cardtype']) ? $_POST['cardtype'] : '';
                    $creditcardno    = $_POST['creditcardno'];
                    $expdate        = date("Y-m-d", mktime(0, 0, 0, $_POST['expmonth'], '01', $_POST['expyear']));
                    $cvvcode        = $_POST['cvvcode'];
                    $fname             = $_POST['fname'];
                    $lname             = $_POST['lname'];
                    $company        = $_POST['company'];
                    $adress            = $_POST['address1'] . ' ' . $_POST['address2'];
                    $city            = $_POST['city'];
                    $state             = ($_POST['country'] == 'US') ? $_POST['state'] : $_POST['statetxt'];
                    $country        = $_POST['country'];
                    $postcode        = $_POST['postcode'];
                    $phonecodecountry    = $_POST['phonecode'];
                    $phone            = $_POST['phone'];
                    $ext            = $_POST['extension'];
                    $issamedestination    = ($_POST['shipaddress'] == 'yes') ? 1 : 0;
                    $rcvname        = $_POST['rcvname'];
                    $rcvcompany        = $_POST['rcvcompany'];
                    $rcvaddress        = $_POST['rcvaddress1'] . ' ' . $_POST['rcvaddress2'];
                    $rcvcity        = $_POST['rcvcity'];
                    $rcvstate        = ($_POST['rcvcountry'] == 'US') ? $_POST['rcvstate'] : $_POST['rcvstatetxt'];
                    $rcvcountry        = $_POST['rcvcountry'];
                    $rcvpostcode    = $_POST['rcvpostcode'];
                    $rcvphonecodecountry = $_POST['rcvphonecode'];
                    $rcvphone        = $_POST['rcvphone'];
                    $rcvext            = $_POST['rcvextension'];
                    $referencecode    = $_POST['referencecode'];
                    $giftcertificate = $_POST['giftcertificate'];
                    $howdidyouknow    = $_POST['howdidyouknow'];
                    $shippingmethod    = $_POST['shippingmethod'];
                    $shippingamoount = $_POST['shipping_amoount'];
                    $oinfo['creditcardname'] = $creditcardname;
                    $oinfo['creditcardno']    = $creditcardno;
                    $oinfo['expdate']        = $expdate;
                    $this->session->set_userdata('ccinfo', $_POST);
                    $this->Shoppingbasketmodel->saveOrderdetails($orderid);
                    $this->Shoppingbasketmodel->saveShippinginfo($orderid, $customerid, $paymentmethod, $creditcardname, $creditcardno, $cvvcode, $expdate, $rcvname, $rcvphone, $rcvphonecodecountry, $rcvext, $rcvcompany, $rcvaddress, $rcvcity, $rcvstate, $rcvcountry, $rcvpostcode, $referencecode, $giftcertificate, $howdidyouknow, $fname, $lname, $company, $adress, $city, $state, $country, $postcode, $phonecodecountry, $phone,  $ext, $shippingmethod, $shippingamoount, $issamedestination);
                    $data = $this->security->xss_clean($data);
                    $output = $this->load->view('shoppingbasket/revieworder', $data, true);
                    $this->output($output, $data);
                }
            } elseif ($_POST['confirmorder']) {
                $orderid = $this->session->userdata('svar_orderid');
                $this->orderconfirmation($orderid);
            } else {
                $output = $this->load->view('shoppingbasket/orderinformation', $data, true);
                $this->output($output, $data);
            }
        } else {
            header('location:' . config_item('base_url') . 'diamonds');
        }
    }
    
    function orderconfirmation($orderid = '', $mail = '')
    {
        $data = $this->getCommonData();
        $data['title'] = 'Order Confirmation';
        $allitems = $this->session->userdata('myallitmes');
        $ccinfo = $this->session->userdata('ccinfo');
        $data['myallitems'] = $allitems;
        $data['ccinfo'] = $ccinfo;
        $orderid = $this->session->userdata('svar_orderid');
        $data['orderid'] = $orderid;
        $customerid = $this->session->userdata('userid');
        $data['customerid'] = $customerid;
        $this->Shoppingbasketmodel->confirmOrder($orderid, true);
        // Save the shipping method and price on the order BEFORE the receipt emails are built, so they include shipping.
        $this->Shoppingbasketmodel->get_order_pk_id($orderid);
        $mode = $this->Shoppingbasketmodel->Transactionmode();
        $data = $this->security->xss_clean($data);
        $customerid = $this->session->userdata('userid');
        $row_cust = $this->User->getCustomerInfo();
        $customr_name = $row_cust->fname . ' ' . $row_cust->lname;
        $emailstyle = "";
        $mailsub = $this->orderConfirmedEmail($orderid, $row_cust, $customr_name, $customerid);
        $customermesage = $this->orderConfirmedEmailCustomer($orderid, $row_cust, $customr_name, $customerid, 'customer');
        $this->sendOrderReceiptEmails($orderid, $customerid, $row_cust, $customermesage, $mailsub);
    }

    function orderconfirmation2($orderid = '', $mail = '')
    {
        $data = $this->getCommonData();
        $data['title'] = 'Order Confirmation';
        $allitems = $this->session->userdata('myallitmes');
        $ccinfo = $this->session->userdata('ccinfo');
        $data['myallitems'] = $allitems;
        $data['ccinfo'] = $ccinfo;
        $orderid = $this->session->userdata('svar_orderid');
        $data['orderid'] = $orderid;
        $customerid = $this->session->userdata('userid');
        $data['customerid'] = $customerid;
        $this->Shoppingbasketmodel->confirmOrder($orderid, true);
        // Save the shipping method and price on the order BEFORE the receipt emails are built, so they include shipping.
        $this->Shoppingbasketmodel->get_order_pk_id($orderid);
        $mode = $this->Shoppingbasketmodel->Transactionmode();
        $data = $this->security->xss_clean($data);
        $customerid = $this->session->userdata('userid');
        $row_cust = $this->User->getCustomerInfo();
        $customr_name = $row_cust->fname . ' ' . $row_cust->lname;
        $emailstyle = "";
        $mailsub = $this->orderConfirmedEmail($orderid, $row_cust, $customr_name, $customerid);
        // print_r($mailsub);exit;
        $customermesage = $this->orderConfirmedEmailCustomer($orderid, $row_cust, $customr_name, $customerid, 'customer');
        $this->sendOrderReceiptEmails($orderid, $customerid, $row_cust, $customermesage, $mailsub);
    }

    /**
     * Send and audit the customer receipt and internal order notification.
     * Mail failures are logged but never turn a successful payment into an error.
     */
    private function sendOrderReceiptEmails($orderid, $customerid, $row_cust, $customerMessage, $adminMessage)
    {
        $customerEmail = '';
        if (is_object($row_cust) && !empty($row_cust->email)) {
            $customerEmail = trim($row_cust->email);
        } elseif ($this->session->userdata('useremail')) {
            $customerEmail = trim((string) $this->session->userdata('useremail'));
        } elseif (!empty($_SESSION['useremail'])) {
            $customerEmail = trim((string) $_SESSION['useremail']);
        }

        // Use an address on the sending domain for both the visible From and
        // SMTP envelope sender so SPF/DMARC alignment is preserved.
        $fromEmail = 'orders@diamondbayou.com';
        $subject = 'Diamond Bayou Order Confirmation #' . $orderid;
        $headers = "Reply-To: Diamond Bayou <" . $fromEmail . ">\r\n";
        $headers .= "From: Diamond Bayou <" . $fromEmail . ">\r\n";
        $headers .= "Return-Path: <" . $fromEmail . ">\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

        $causeLabels = array(
            'clean-water' => 'Clean Water',
            'clean-air' => 'Clean Air',
            'education' => 'Education',
            'poverty' => 'Poverty',
            'hunger' => 'Hunger',
        );
        $cause = (string) $this->session->userdata('checkout_cause');
        if (isset($causeLabels[$cause])) {
            $amount = number_format(max(0, (float) $this->session->userdata('checkout_cause_amount')), 2);
            $givingBack = '<div style="margin:20px 0;padding:15px;background:#f3f7fa;border-left:4px solid #0C4C7F;">'
                . '<strong>Giving Back selection:</strong> ' . htmlspecialchars($causeLabels[$cause], ENT_QUOTES, 'UTF-8')
                . ' &mdash; Diamond Bayou contribution: $' . $amount . '</div>';
            $customerMessage = str_replace('</body>', $givingBack . '</body>', $customerMessage);
            $adminMessage = str_replace('</body>', $givingBack . '</body>', $adminMessage);
        }

        // High-value card orders are authorized only; tell the buyer (and staff) that an ID check comes first.
        $holdRow = $this->Shoppingbasketmodel->getFraudOrder($orderid);
        if ($holdRow && (int) $holdRow['fraud_hold'] === 1) {
            $customerHold = '<div style="margin:20px 0;padding:15px;background:#fff8e1;border-left:4px solid #e0a800;">'
                . '<strong>Your order is on a short security hold.</strong> Your card has been authorized but <strong>not charged yet</strong>. '
                . 'Because this order is over $' . number_format(FRAUD_HOLD_MIN_USD) . ', we verify your identity before charging your card. Our team will contact you shortly. '
                . 'If the check is not completed within 7 days, the hold on your card is released and the order is cancelled.<br><br>'
                . 'Your order will ship via USPS Registered Mail to your nearest post office. Please bring a government photo ID that matches the name on this order.</div>';
            $staffHold = '<div style="margin:20px 0;padding:15px;background:#fdecea;border-left:4px solid #dc3545;">'
                . '<strong>ID CHECK REQUIRED - card authorized, NOT charged.</strong> Verify the buyer, then use Verify &amp; Capture in the admin order page: '
                . htmlspecialchars(SITE_URL . 'admin/getorderdetail_view/' . (int) $holdRow['id'], ENT_QUOTES, 'UTF-8') . '</div>';
            $customerMessage = (strpos($customerMessage, '</body>') !== false) ? str_replace('</body>', $customerHold . '</body>', $customerMessage) : $customerMessage . $customerHold;
            $adminMessage = (strpos($adminMessage, '</body>') !== false) ? str_replace('</body>', $staffHold . '</body>', $adminMessage) : $adminMessage . $staffHold;
        }

        // Local testing only: save the receipts as files because XAMPP cannot send mail.
        if (strpos((string) SITE_URL, '.local') !== false) { // only on a computer using diamondbayou.local, never on the live site
            $outbox = APPPATH . 'logs/outbox/';
            if (!is_dir($outbox)) {
                @mkdir($outbox, 0777, true);
            }
            @file_put_contents($outbox . 'order-' . (int) $orderid . '-customer.html', '<!-- To: ' . $customerEmail . ' | Subject: ' . $subject . ' -->' . "
" . $customerMessage);
            @file_put_contents($outbox . 'order-' . (int) $orderid . '-admin.html', '<!-- To: admin | Subject: ' . $subject . ' -->' . "
" . $adminMessage);
        }

        $customerSent = false;
        if (filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
            $customerSent = @mail($customerEmail, $subject, $customerMessage, $headers, '-f' . $fromEmail);
        } else {
            log_message('error', 'ORDER_RECEIPT_INVALID_CUSTOMER_EMAIL: Order ID ' . $orderid);
        }

        $adminRecipients = array_unique(array_filter(array(
            filter_var($fromEmail, FILTER_VALIDATE_EMAIL) ? $fromEmail : '',
            'jewelercart@gmail.com',
        )));
        $adminSent = true;
        foreach ($adminRecipients as $adminEmail) {
            if (!@mail($adminEmail, $subject, $adminMessage, $headers, '-f' . $fromEmail)) {
                $adminSent = false;
                log_message('error', 'ORDER_RECEIPT_ADMIN_SEND_FAILED: Order ID ' . $orderid . ' recipient=' . $adminEmail);
            }
        }

        $logLevel = ($customerSent && $adminSent) ? 'info' : 'error';
        log_message($logLevel, 'ORDER_RECEIPT_SEND: Order ID ' . $orderid
            . ' customer=' . ($customerSent ? 'accepted' : 'failed')
            . ' admin=' . ($adminSent ? 'accepted' : 'failed'));

        // Keep an auditable copy even if the hosting mail transport rejects delivery.
        $this->Commonmodel->managedEmails($customerid, $orderid, 'orders', $subject, $customerMessage);
        return $customerSent && $adminSent;
    }

    /* Sent an email to customer and admin when order is confirmed */
    function orderConfirmedEmail($orderid, $row_cust, $customr_name, $customerid, $manufacturer = '')
    {
        $newcustid = 2355 + $customerid;
        $output = '';
        $output .= "<div style='font:14px Arial, Helvetica, sans-serif;'>
			<div style='background:#444; color:#fff; padding-top:40px;'>
				<table style=\"width:90%; margin:0px auto; border-collapse:collapse; padding-top:30px;\">
					<tr>
						<td width=\"56%\">" . get_trial_user_logo(280) . "</td>
						<td width=\"44%\" class='contact_info'>
							<div style='font-size:18px; text-decoration:underline; padding-bottom:5px;'>24 / 7 Support: " . getadmin_contact_info('contact_info') . "</div>
							<div>" . $customr_name . " &ndash; Customer Number: " . $newcustid . " </div>
						</td>
					</tr>
				</table><br>
			</div><br>
			<div style='width:100%; height:20px; background: #444;'></div><br><br><br>
			<div style='text-transform:uppercase;font-size: 3em; line-height: 1.2em; margin-left: 40px; font-weight: bold; padding-left:40px;'>THANK YOU FOR YOUR BUSINESS.<br> Lets get started.</div><br><br>
			<div style=\"margin-left:5.5em;\">
				<div style=\"font-size:24px; text-transform:uppercase;\"><a href=\"" . SITE_URL . "account/myaccount\">My Account</a></div><br><br>
				<div>
					<table border=\"0\" cellspacing=\"0\" cellpadding=\"10\" style=\"width:30%; font-size:16px;\">
						<tr>
							<td width=\"25%\"><b>Username:</b> </td>
							<td width=\"75%\">" . $row_cust->username . "</td>
						</tr>
					</table>
				</div>
			</div>
			<br><br>
			<div style='background: #0C0; padding:20px;'><br>
				<div style='width:95%; margin:0px auto;'>
					<div style='background:#fff;'><br><br>
						<div style='font-size:24px; font-weight:bold; line-height:26px; padding-bottom: 8px; padding-left: 1em;'>Your Order Confirmation</div>
					</div><br>
					<div style='background:#fff;'>
						<div style='font-weight:bold;  padding: 8px 10px 7px 2em;'>Order Number: " . $orderid . "</div>
					</div><br>
					<div style='background:#fff;padding:20px 20px 10px 20px;'>
						" . view_order_details_content($orderid, 'email', $manufacturer) . "
					</div><br>
				</div>
			</div>
		</div>";
        $mailmessage = "<html><head></head><body>" . $output . "</body></html>";
        //file_put_contents('emailorderTemplte.php', $mailmessage);
        return $mailmessage;
    }
    /* sent an email to customer and admin when order is confirmed */
    function orderConfirmedEmailCustomer($orderid, $row_cust, $customr_name, $customerid, $manufacturer = '')
    {
        $newcustid = 2355 + $customerid;
        $output = '';
        $output .= "<div style='font:14px Arial, Helvetica, sans-serif;'>
			<div style='background:#444; color:#fff; padding-top:40px;'>
				<table style=\"width:90%; margin:0px auto; border-collapse:collapse; padding-top:30px;\">
					<tr>
						<td width=\"56%\">" . get_trial_user_logo(280) . "</td>
						<td width=\"44%\" class='contact_info'>
							<div style='font-size:18px; text-decoration:underline; padding-bottom:5px;'>24 / 7 Support: " . getadmin_contact_info('contact_info') . "</div>
							<div>" . $customr_name . " &ndash; Customer Number: " . $newcustid . " </div>
						</td>
					</tr>
				</table><br>
			</div><br>
			<div style='width:100%; height:20px; background: #444;'></div><br><br><br>
			<div style='text-transform:uppercase;font-size: 3em; line-height: 1.2em; margin-left: 40px; font-weight: bold; padding-left:40px;'>THANK YOU FOR YOUR BUSINESS.<br> Lets get started.</div><br><br>
			<div style=\"margin-left:5.5em;\">
				<div style=\"font-size:24px; text-transform:uppercase;\"><a href=\"" . SITE_URL . "account/myaccount\">My Account</a></div><br><br>
				<div>
					<table border=\"0\" cellspacing=\"0\" cellpadding=\"10\" style=\"width:30%; font-size:16px;\">
						<tr>
							<td width=\"25%\"><b>Username:</b> </td>
							<td width=\"75%\">" . $row_cust->username . "</td>
						</tr>
					</table>
				</div>
			</div>
			<br><br>
			<div style='background: #0C0; padding:20px;'><br>
				<div style='width:95%; margin:0px auto;'>
					<div style='background:#fff;'><br><br>
						<div style='font-size:24px; font-weight:bold; line-height:26px; padding-bottom: 8px; padding-left: 1em;'>Your Order Confirmation</div>
					</div><br>
					<div style='background:#fff;'>
						<div style='font-weight:bold;  padding: 8px 10px 7px 2em;'>Order Number: " . $orderid . "</div>
					</div><br>
					<div style='background:#fff;padding:20px 20px 10px 20px;'>
						" . view_order_details_customer_content($orderid, 'email', $manufacturer) . "
					</div><br>
				</div>
			</div>
		</div>";
        $mailmessage = "<html><head></head><body>" . $output . "</body></html>";
        //file_put_contents('emailorderTemplteCustomer.php', $mailmessage);
        return $mailmessage;
    }
    function orderconfirmed()
    {
        $data = $this->getCommonData();
        $data['title'] = 'Order Confirmation';
        $allitems = $this->session->userdata('myallitmes');
        $ccinfo = $this->session->userdata('ccinfo');
        $data['myallitems'] = $allitems;
        $data['ccinfo'] = $ccinfo;
        $orderid = $this->session->userdata('svar_orderid');
        $data['orderid'] = $orderid;
        $customerid = $this->session->userdata('svar_customerid');
        $data['customerid'] = $customerid;
        $data = $this->security->xss_clean($data);
        $output = $this->load->view('shoppingbasket/conf', $data, true);
        $this->output($output, $data);
    }
    function getOrderInfoByID($orderid = '')
    {
        if ($orderid != '') {
            $data['order'] = $this->Adminmodel->orderinfo($orderid);
            $data['orderdetails'] = $this->Adminmodel->orderdetails($orderid);
            $customerid = (isset($data['order']['0']['customerid'])) ? $data['order']['0']['customerid'] : '';
            $lot = (isset($data['order']['0']['lot'])) ? $data['order']['0']['lot'] : '';
            if ($customerid != '')
                $data['customer'] = $this->Adminmodel->getCustomerByID($customerid);
            else
                $data['customer'] = array();
            if ($lot != '')
                $data['product'] = $this->Adminmodel->getProductByLot($lot);
            else
                $data['product'] = array();
            $data['shipping'] = $this->Adminmodel->getShippingByID($orderid);
            $output = $this->load->view('shoppingbasket/vieworder', $data, true);
            $this->Shoppingbasketmodel->sendConfirmEmail($orderid);
            echo $output;
        }
    }
    function estimateShipping($service = '', $country = '', $zipcode = '', $state = '', $city = '', $street_address = '')
    {
        // EasyPost replaces the retired FedEx SOAP rate service below. Keep the
        // response format (message~amount) for the legacy checkout JavaScript.
        $this->load->library('Easypost_service');
        if (!$this->easypost_service->isConfigured()) {
            log_message('error', 'EasyPost rate request skipped: EASYPOST_API_KEY is not configured.');
            echo '<b><font color="red">Shipping rates are temporarily unavailable.</font></b>~0';
            return;
        }

        try {
            $address = array(
                'street1' => rawurldecode($street_address),
                'city' => rawurldecode($city),
                'state' => strtoupper(rawurldecode($state)),
                'zip' => rawurldecode($zipcode),
                'country' => strtoupper(rawurldecode($country ?: 'US')),
            );
            $result = $this->easypost_service->getRates($address);
            $rates = $result['rates'];
            $selected = null;
            $requestedService = strtoupper(str_replace(array('-', ' '), '_', rawurldecode($service)));

            foreach ($rates as $rate) {
                $rateService = isset($rate['service']) ? strtoupper(str_replace(array('-', ' '), '_', $rate['service'])) : '';
                if ($requestedService !== '' && $rateService === $requestedService) {
                    $selected = $rate;
                    break;
                }
            }
            if ($selected === null && !empty($rates)) {
                $selected = $rates[0];
            }
            if ($selected === null || !isset($selected['rate'])) {
                throw new RuntimeException('No shipping services are available for this address.');
            }

            $amount = number_format((float) $selected['rate'], 2, '.', '');
            $carrier = isset($selected['carrier']) ? $selected['carrier'] : 'Carrier';
            $serviceName = isset($selected['service']) ? $selected['service'] : 'shipping';
            echo '<b><font color="red">Estimated ' . html_escape($carrier . ' ' . $serviceName) . ' shipping cost is $' . $amount . '.</font></b>~' . $amount;
        } catch (Exception $exception) {
            log_message('error', 'EasyPost rate request failed: ' . $exception->getMessage());
            echo '<b><font color="red">We could not calculate shipping for this address. Please verify it and try again.</font></b>~0';
        }
        return;

        require_once(config_item('base_path') . 'system/application/libraries/library/fedex-common.php5');
        $newline = "<br />";
        $path_to_wsdl = config_item('base_path') . 'system/application/libraries/wsdl/RateService_v7.wsdl';
        ini_set("soap.wsdl_cache_enabled", "0");
        $allitems = $this->Cartmodel->getitemsbysessionid();
        $client = new SoapClient($path_to_wsdl, array('trace' => 1));
        $request['WebAuthenticationDetail'] = array('UserCredential' =>
        array('Key' => 'AVdBxcwx47pVsZe9', 'Password' => 'koNvuiSexsIxgevPnu4nwYnm9'));
        $request['ClientDetail'] = array('AccountNumber' => '114790990', 'MeterNumber' => '101727405');
        $request['TransactionDetail'] = array('CustomerTransactionId' => ' *** Rate Request v7 using PHP ***');
        $request['Version'] = array('ServiceId' => 'crs', 'Major' => '7', 'Intermediate' => '0', 'Minor' => '0');
        $request['ReturnTransitAndCommit'] = true;
        $request['RequestedShipment']['DropoffType'] = 'REGULAR_PICKUP';
        $request['RequestedShipment']['ShipTimestamp'] = date('c');
        $request['RequestedShipment']['ServiceType'] = $service;
        $request['RequestedShipment']['PackagingType'] = 'YOUR_PACKAGING';
        $request['RequestedShipment']['Shipper'] = array(
            'Address' => array(
                'StreetLines' => array('10 Fed Ex Pkwy'),
                'City' => 'Los Angeles',
                'StateOrProvinceCode' => 'TN',
                'PostalCode' => '38115',
                'CountryCode' => 'US'
            )
        );
        if ($country == 'US') {
            $request['RequestedShipment']['Recipient'] = array(
                'Address' => array(
                    'StreetLines' => array($street_address),
                    'City' => $city,
                    'StateOrProvinceCode' => $state,
                    'PostalCode' => $zipcode,
                    'CountryCode' => $country
                )
            );
        } else {
            $request['RequestedShipment']['Recipient'] = array(
                'Address' => array(
                    'StreetLines' => array($street_address),
                    'City' => $city,
                    'PostalCode' => $zipcode,
                    'CountryCode' => $country
                )
            );
        }
        $request['RequestedShipment']['ShippingChargesPayment'] = array(
            'PaymentType' => 'SENDER',
            'Payor' => array(
                'AccountNumber' => '114790990',
                'CountryCode' => 'US'
            )
        );
        $request['RequestedShipment']['RateRequestTypes'] = 'ACCOUNT';
        $request['RequestedShipment']['RateRequestTypes'] = 'LIST';
        $request['RequestedShipment']['PackageCount'] = '2';
        $request['RequestedShipment']['PackageDetail'] = 'INDIVIDUAL_PACKAGES';
        $i = 0;
        foreach ($allitems as $index => $value) {
            if ($value['addoption'] == 'addwatch') {
                $weight = '3.0';
                $length = 11;
                $width = 9;
                $height = 6;
            } else {
                $weight = '1.0';
                $length = 14;
                $width = 12;
                $height = 6;
            }
            $request['RequestedShipment']['RequestedPackageLineItems'][$i]['Weight'] =  array('Value' => 2.0, 'Units' => 'LB');
            $request['RequestedShipment']['RequestedPackageLineItems'][$i]['Dimensions'] =     array('Length' => 10, 'Width' => 10, 'Height' => 3, 'Units' => 'IN');
            $i++;
        }
        try {
            $response = $client->getRates($request);
            $severity = (string)$response->HighestSeverity;
            if ($severity != 'FAILURE' && $severity != 'ERROR') {
                $amount = (string)$response->RateReplyDetails->RatedShipmentDetails[0]->ShipmentRateDetail->TotalNetCharge->Amount;
                echo '<B><font color ="red">Estimated Shipping cost would be $' . $amount . '.</font></B>~' . $amount;
            } else {
                echo '<B><font color ="red">Error in processing Transaction.' . $newline;
                foreach ($response->Notifications as $notification) {
                    if (is_array($response->Notifications)) {
                        echo $notification->Severity;
                        echo ': ';
                        echo $notification->Message;
                    } else {
                        echo $notification;
                    }
                }
                echo '</font></b>';
            }
        } catch (SoapFault $exception) {
            printFault($exception, $client);
        }
    }
    function estimateCurlShipping($country = '', $zipcode = '', $state = '', $city = '')
    {
        $allitems = $this->Cartmodel->getitemsbysessionid();
        if ($country == '') {
            $destination = '<StateOrProvinceCode>' . $state . '</StateOrProvinceCode>
			<PostalCode>' . $zipcode . '</PostalCode>
			<CountryCode>' . $country . '</CountryCode>';
        } else {
            $destination = '<PostalCode>' . $zipcode . '</PostalCode>
			<CountryCode>' . $country . '</CountryCode>';
        }
        $request = '<?xml version="1.0" encoding="UTF-8" ?>
<FDXRateAvailableServicesRequest xmlns:api="http://www.fedex.com/fsmapi"
		xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
		xsi:noNamespaceSchemaLocation="FDXRateRequest.xsd">
  <RequestHeader>
    <CustomerTransactionIdentifier>1</CustomerTransactionIdentifier>
    <AccountNumber>510087160</AccountNumber>
    <MeterNumber>118507130</MeterNumber>
    <CarrierCode>FDXE</CarrierCode>
  </RequestHeader>
  <ShipDate>2010-03-27</ShipDate>
  <DropoffType>REGULARPICKUP</DropoffType>
  <Service>INTERNATIONALECONOMY</Service>
  <Packaging>YOURPACKAGING</Packaging>
  ';
  
  foreach ($allitems as $index => $value) {
  
  $request .=  '
  <WeightUnits>LBS</WeightUnits>
  ';
  
  if ($value['addoption'] == 'addwatch') {
  
  $weight = '3.0';
  
  $length = 11;
  
  $width = 9;
  
  $height = 6;
  
  } else {
  
  $weight = '1.0';
  
  $length = 14;
  
  $width = 12;
  
  $height = 6;
  
  }
  
  $request .= '
  <Weight>' . $weight . '</Weight>
  ';
  
  $request .= '
  <Dimensions>
    <Length>' . $length . '</Length>
    <Width>' . $width . '</Width>
    <Height>' . $height . '</Height>
    <Units>IN</Units>
  </Dimensions>
  ';
  
  }
  
  $request .= '
  <OriginAddress>
    <StateOrProvinceCode>TN</StateOrProvinceCode>
    <PostalCode>37115</PostalCode>
    <CountryCode>US</CountryCode>
  </OriginAddress>
  <DestinationAddress>' . $destination . '</DestinationAddress>
  <Payment>
    <PayorType>SENDER</PayorType>
  </Payment>
  <PackageCount>1</PackageCount>
</FDXRateAvailableServicesRequest>
';
        echo "
<h3>Request</h3>
\n";
        echo "
<pre>\n";
        print_r(simplexml_load_string($request));
        echo "</pre>
\n";
        echo "
<h3>Response</h3>
\n";
        $response = $this->callFedEx($request);
        foreach ($response->Entry as $service) {
            echo "It would cost \${$service->EstimatedCharges->DiscountedCharges->NetCharge}
			to mail the package with " . $serviceOptions["{$service->Service}"] . ' ';
            echo "Which has an estimated delivery date of " . date(
                'l dS \of F',
                strtotime($service->DeliveryDate)
            ) . "<br>
";
        }
        echo "
<pre>";
        print_r($response);
        echo "</pre>
";
    }
    function callFedEx($request)
    {
        $endpoint = "https://gatewaybeta.fedex.com:443/GatewayDC";
        $agent = "Mozilla/5.0 (Windows; U; Windows NT 5.0; en-US; rv:1.4) Gecko/20030624 Netscape/7.1 (ax)";
        $reffer = "https://gatewaybeta.fedex.com";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_USERAGENT, $agent);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_REFERER, $reffer);
        $response = curl_exec($ch);
        if (curl_error($ch)) {
            echo "<br>
\n";
            echo "Errors were encountered:";
            echo curl_errno($ch);
            echo curl_error($ch);
            curl_close($ch);
            return NULL;
        } else {
            curl_close($ch);
            $xml = simplexml_load_string($response);
            return $xml;
        }
    }
    function usepaymentProcessing($allitems, $ccinfo)
    {
        $icard = $ccinfo['creditcardno'];
        $iexpmonth = $ccinfo['expmonth'];
        $iexpyear = $ccinfo['expyear'];
        $icvv2 = $ccinfo['cvvcode'];
        $ifname = $ccinfo['fname'];
        $ilname = $ccinfo['lname'];
        $istreet = $ccinfo['address1'];
        $izip = $ccinfo['address1'];
        foreach ($allitems as $item) {
            $this->$tran->key = "897asdfjha98ds6f76324hbmnBZc9769374ybndfs876";
            $this->$tran->usesandbox = true;
            $this->$tran->card = "4005562233445564";
            $this->$tran->exp = "0312";
            $this->$tran->amount = "1.00";
            $this->$tran->invoice = "1234";
            $this->$tran->cardholder = "Test T Jones";
            $this->$tran->street = "1234 Main Street";
            $this->$tran->zip = "90036";
            $this->$tran->description = "Online Order";
            $this->$tran->cvv2 = "435";
            echo "
<h1>
Please Wait One Moment While We process your card.<br>
\n";
            flush();
            if ($this->$tran->Process()) {
                echo "<b>Card approved</b><br>
";
                echo "<b>Authcode:</b> " . $this->$tran->authcode . "<br>
";
                echo "<b>AVS Result:</b> " . $this->$tran->avs_result . "<br>
";
                echo "<b>Cvv2 Result:</b> " . $this->$tran->cvv2_result . "<br>
";
            } else {
                echo "<b>Card Declined</b> (" . $this->$tran->result . ")<br>
";
                echo "<b>Reason:</b> " . $this->$tran->error . "<br>
";
                if ($this->$tran->curlerror) echo "<b>Curl Error:</b> " . $this->$tran->curlerror . "<br>
";
            }
        }
    }
    
    
    public function delete_item()
    {
        $this->output->set_content_type('application/json');
        $id = (int) $this->input->post('id');

        if ($id <= 0) {
            $this->output->set_status_header(400)->set_output(json_encode(array('success' => false, 'message' => 'Invalid ID')));
            return;
        }
    
        $this->load->model('cartmodel');
        $deleted = $this->cartmodel->deletcartitembyid($id);
    
        $this->output->set_output(json_encode(array('success' => (bool) $deleted)));
    }
} 
