<?php
class Shoppingbasketmodel extends CI_Model {
	function __construct(){
		parent::__construct();
		$this->load->model('adminmodel');
 	}

	function saveCustomerinfo($fname = '',$lname = '',$email = '',$phone = '',$address = '',$tablename='customerinfo'){
		$qry = "SELECT id FROM ".$this->config->item('table_perfix').$tablename." WHERE email = '".$email."'"; 
		$return = 	$this->db->query($qry);
		$result = $return->result_array();	
		$cudtomer =  isset($result[0]) ? $result[0] : false;
		if($cudtomer == false){
			$isinsert = $this->db->insert($this->config->item('table_perfix').$tablename,
			array(
			'fname'		=> $fname,
			'lname'		=> $lname,
			'email'		=> $email,
			'phone'		=> $phone,
			'address'	=> $address
			));
			$cudtomer['id'] = $this->db->insert_id();
		}
		return $cudtomer;
	}

	function saveOrder($customerid = '', $totalprice = '',$paymentmethod= '', $orderdate = '',$deliverydate = '', $order_type='R', $data = []){
		if($customerid == ''){
			return;
		}
		$qry = "SELECT id FROM ".$this->config->item('table_perfix')."order WHERE customerid = '".$customerid."' AND session = '".$this->session->session_data['session_id']."'"; 
		$return = 	$this->db->query($qry);
		$result = $return->result_array();
		$orderexist =  isset($result[0]) ? $result[0] : false;

		/* get maximum order id */
		$sql_oid = "SELECT max(id)+1 maxorder_id FROM `dev_order` ORDER BY id DESC LIMIT 1";
		$query_oid = $this->db->query($sql_oid);
		$result    = $query_oid->result_array();
		$seqorder_id = generate_order_id($result[0]['maxorder_id']);
		$inovice_numb = $result[0]['maxorder_id']+100;
		$ponumb = uniqueRandomeNumber();
		$order_table = $this->config->item('table_perfix').'order';
		$cause_data = array();
		$allowed_causes = array('clean-water', 'clean-air', 'education', 'poverty', 'hunger');
		$checkout_cause = (string) $this->session->userdata('checkout_cause');
		if (!in_array($checkout_cause, $allowed_causes, true)) {
			$checkout_cause = 'clean-water';
		}
		if ($this->db->field_exists('cause', $order_table)) {
			$cause_data['cause'] = $checkout_cause;
		}
		if ($this->db->field_exists('cause_amount', $order_table)) {
			$cause_data['cause_amount'] = max(0, round((float) $this->session->userdata('checkout_cause_amount'), 2));
		}

		if($orderexist == false){
			$order_data = array_merge(array(
					'orders_id'		=> $seqorder_id,
					'customerid'	=> $customerid,
					'totalprice'	=> $totalprice,
					'paymentmethod'	=> $paymentmethod,
					'orderdate'		=> $orderdate,
					'order_type'	=> $order_type,
					'deliverydate'	=> $deliverydate,
					'po_number'		=> $ponumb,
					'invoice_no'	=> $inovice_numb,
					'engraving_note' => isset($data['engraving_note']) ? $data['engraving_note'] : null,
					'gift_note' => !empty($this->session->userdata('checkout_gift_notes') && !is_null($this->session->userdata('checkout_gift_notes'))) ? $this->session->userdata('checkout_gift_notes') : null,
					'session'	=> $this->session->session_data['session_id']
				), $cause_data);
			$isinsert = $this->db->insert($order_table, $order_data);
			$orderexist['id'] = $this->db->insert_id();
		}else{
			$where = "customerid = ".$customerid." AND session = '".$this->session->session_data['session_id']."'";
			$value = array_merge(array('totalprice' => $totalprice), $cause_data);
			$isinsert = $this->db->update($order_table,$value,$where);
		}

		if ($isinsert && (int) $this->session->userdata('affiliate_tenant_id') > 0) {
			$this->load->model('AffiliateSaasModel');
			$this->AffiliateSaasModel->recordOrder($seqorder_id, $totalprice);
		}
		if($isinsert){ return $orderexist; } 
		else 'No order found';
	}

	function get_order_pk_id($o_id=0) {
        $sql = "SELECT id FROM dev_order WHERE orders_id = '{$o_id}'";
        $query = $this->db->query($sql);
        $result = $query->result_array();
        $set_ship_method = $this->session->userdata('set_ship_method');
        $ship_options = shipping_option_price($set_ship_method); // ringsection helper
        //// update shipping mehtod and shipping price        
        $this->db->query("UPDATE dev_order set `shiping_method` = '{$ship_options['ship_method']}', `shiping_price` = '{$ship_options['ship_price']}' WHERE id = '{$result[0]['id']}' ");  

        return $result[0]['id'];
    }

	function CustomerByID($customerid){ 
		$sql = 'SELECT  * FROM  '. $this->config->item('table_perfix').'customerinfo where 1=1 and id='.$customerid;
		$result = $this->db->query($sql);

		return $result->result_array();
	}

	function saveShippinginfo($orderid = '',$customerid = '',$paymentmethod = '',$creditcardname = '',$creditcardno = '',$cvvcode = '',$cardexpirydate = '',$toname = '',$tophone = '',$tophonecodecountry = '',$toext = '',$tocompany ='',$toaddress = '',$tocity = '', $tostate = '', $tocountry = '',$topostcode = '',$referenceno = '',$giftcertificate = '',$howdidyouknow = '', $fname = '', $lname = '', $company = '', $adress = '', $city = '',  $state ='', $country = '', $postcode = '', $phonecodecountry = '', $phone = '',  $ext = '', $shippingmethod, $shippingamount,$issamedestination = 0,$isdeliverd = 0){
		// Guest checkout never has a session userid, so callers pass null/'' here.
		// customerid has no default and rejects NULL, which broke every guest
		// checkout (all payment methods hit this same insert). 0 = guest order,
		// matched by getShippingInfo() below so the confirmation page still finds it.
		$customerid = (!empty($customerid)) ? $customerid : 0;
		$qry2 = "SELECT * FROM ".$this->config->item('table_perfix')."shippinginfo WHERE orderid = '".$orderid."'";
		$result2 = $this->db->query($qry2);
		$orderexist = $result2->result_array();

		if($orderexist > 0){
			$sql = "DELETE FROM ".$this->config->item('table_perfix')."shippinginfo WHERE orderid = '".$orderid."'";
			$result = $this->db->query($sql);
		}
		$isinsert = $this->db->insert($this->config->item('table_perfix').'shippinginfo',
			array(
				'orderid' 			=> $orderid,
				'customerid'		=> $customerid,
				'paymentmethod'		=> $paymentmethod,
				'creditcardname'	=> $creditcardname,
				'creditcardno'		=> $creditcardno,
				'cvvcode'			=> $cvvcode,
				'cardexpirydate'	=> $cardexpirydate,
				'shippingmethod'	=> $shippingmethod,
				'shipping_amount'	=> $shippingamount,
				'issamedestination'	=> $issamedestination,
				'toname'			=> $toname,
				'tophone'			=> $tophone,
				'tocountryphncode'	=> $tophonecodecountry,
				'tophnext'			=> $toext,
				'tocompany'			=> $tocompany,
				'toaddress'			=> $toaddress,
				'tocity'			=> $tocity, 
				'tostate'			=> $tostate, 
				'tocountry'			=> $tocountry, 
				'topostcode'		=> $topostcode, 
				'isdelivered'		=> $isdeliverd,
				'referencecode'		=> $referenceno,
				'giftcertificateno'	=> $giftcertificate,
				'howdidyouknow'		=> $howdidyouknow,
				'billfname' 		=> $fname,
				'billlname'			=> $lname,
				'billcompany'		=> $company,
				'billaddress'		=> $adress,
				'billcity'			=> $city,
				'billstate'			=> $state,
				'billcountry'		=> $country,
				'billpostcode'		=> $postcode,
				'billphone'			=> $phone,
				'billcountryphncode'=> $phonecodecountry,
				'billphnext'		=>  $ext
			)
		);
	}

	function saveOrderdetails($orderid = '', $isconfirmed = 0, $salestax=0){
		$qry2 = "SELECT * FROM ".$this->config->item('table_perfix')."orderdetails WHERE orderid = '".$orderid."'";
		$result2 = $this->db->query($qry2);
		$orderexist = $result2->result_array();

		if($orderexist > 0){
			$sql = "DELETE FROM ".$this->config->item('table_perfix')."orderdetails WHERE orderid = '".$orderid."'";
			$result = $this->db->query($sql);
		}

		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE sessionid = '".$this->session->session_data['session_id']."'";
		$result = $this->db->query($qry);
		$carts = $result->result_array();
		$paymentMethod = $this->session->userdata('payment_method');
		$procesing_fees = ( $paymentMethod == 'payment_bankwire' ? PROCESSING_FEE : 0 ); //// constants in constant.php
		$this->db->query("UPDATE dev_order SET processingfee = '{$procesing_fees}', salestax_percent = '{$salestax}' WHERE orders_id = '{$orderid}'"); 

		/* update order processing fee in order table */
		if(isset($cart['image_url']) && $cart['image_url']){
			$item_picture_url = $cart['image_url'];
		}else{
			$item_picture_url = 'N/A';
		}

		if(sizeof($carts)>0){
			foreach ($carts as $cart){
				// Each item keeps its own picture (it was computed once before the loop, so every line saved 'N/A').
				$item_picture_url = (isset($cart['image_url']) && $cart['image_url']) ? $cart['image_url'] : 'N/A';
				$dm_size = ( is_null($cart['dsize']) ? 0 : $cart['dsize'] );
				$this->db->insert($this->config->item('table_perfix').'orderdetails',
					array(
						'card_id' 		=> $cart['id'],
						'stock_number' 	=> $cart['stock_number'],
						'table_name' 	=> $cart['table_name'],
						'item_title' 	=> $cart['item_title'],
						'item_url' 	    => $cart['item_url'],
						'item_picture_url' 	    => $item_picture_url,
						'vendor_number' => $cart['vendor_number'],
						'orderid' 		=> $orderid,
						'venderinfo'	=> $cart['venderinfo'],
						'ezpay'			=> $cart['ezpay'],
						'lot'			=> $cart['lot'],
						'sidestone1'	=> $cart['sidestone1'],
						'sidestone2'	=> $cart['sidestone2'],
						'ringsetting'	=> $cart['ringsetting'],
						'earringsetting'=> $cart['earringsetting'],
						'pendantsetting'=> $cart['pendantsetting'],
						'studearring'	=> $cart['studearring'],
						'watchid'	    => $cart['watchid'],
						'price'			=> $cart['price'],
						'orderdate'		=> date("Y-m-d"),
						'quantity'		=> $cart['quantity'],
						'totalprice'	=> $cart['totalprice'],
						'addoption'		=> $cart['addoption'],
						'dsize'		    => $dm_size,
						'isconfirmed'	=> $isconfirmed,
						'stone_type'	=> $cart['stone_type'],
						'default_metal'		=> $cart['default_metal'],
						'default_ringsize'	=> $cart['default_ringsize'],
						'engraved_text'		=> $cart['engraved_text'],
						'engraved_font'		=> $cart['engraved_font'],
						'vendorname'		=> $cart['vendorname'],
						'item_metal'		=> $cart['item_metal'],
						'item_type'		    => $cart['item_type'],
						'finish_level'		=> $cart['finish_level'],
						'metal_weight'		=> $cart['metal_weight'],
						'earing_type'	    => $cart['earing_type']
					)
				);
			}
		}
	}

	/**
	 * Record a successful card payment on the order so the admin shows it as Paid, with the amount and Stripe charge id.
	 * $orderid is the public order number (orders_id).
	 */
	function markOrderPaid($orderid, $amount, $txnId, $method = 'Stripe (card)'){
		$fields = array(
			'payment_status' => 'PD',
			'amount_paid' => round((float) $amount, 2),
			'paid_amount' => substr((string) number_format((float) $amount, 2, '.', ''), 0, 10),
			'paid_amount_currency' => 'USD',
			'txn_id' => substr((string) $txnId, 0, 50),
			'paidby' => substr((string) $method, 0, 50)
		);
		$updated = $this->db->update($this->config->item('table_perfix').'order', $fields, array('orders_id' => $orderid));
		if ($updated) {
			$this->load->model('AffiliateSaasModel');
			$this->AffiliateSaasModel->approveOrder($orderid);
		}
		return $updated;
	}

	function confirmOrder($orderid, $value){
 		$where = "orderid = '".$orderid."'";
		$tablevalue = array('isconfirmed'=>$value);
		$t = $this->db->update($this->config->item('table_perfix').'orderdetails',$tablevalue,$where);		
		if($t){
			$where2 = "id = '".$orderid."'";
			$tablevalue2 = array('isconfirmed' => $value);
			$this->db->update($this->config->item('table_perfix').'order', $tablevalue2, $where2);
			if ($value) {
				// $orderid here is the public order number (orders_id). Mark the order confirmed and detach it from
				// the browser session: saveOrder() looks an order up by customer + session, so without this a customer's
				// next purchase in the same session would overwrite this already paid order.
				$this->db->update(
					$this->config->item('table_perfix').'order',
					array('isconfirmed' => 1, 'session' => substr('done-' . $orderid . '-' . md5(uniqid('', true)), 0, 40)),
					array('orders_id' => $orderid)
				);
			}
			return true;
		}else {
			return false;
		}
	}

	function sendConfirmEmail($orderid = '') {
		if($orderid!='') {
			$this->CI =& get_instance();
			$adminmodel = new Adminmodel();

			$data['order'] = $adminmodel->orderinfo($orderid); 
			$data['orderdetails'] = $adminmodel->orderdetails($orderid);
			$customerid = (isset($data['order']['0']['customerid'])) ? $data['order']['0']['customerid'] : '';
			$lot = (isset($data['order']['0']['lot'])) ? $data['order']['0']['lot'] : '';
			if($customerid!='') {
				$data['customer'] = $adminmodel->getCustomerByID($customerid);
				$customeremail = $data['customer'][0]['email'];
			}else{
				$data['customer']=array();
			}
			
			if($lot!=''){
				$data['product'] = $adminmodel->getProductByLot($lot);
			}else{
				$data['product']=array();
			}

			$data['shipping'] = $adminmodel->getShippingByID($orderid);
		    $output = $this->load->view('shoppingbasket/emailorder' , $data , true);
			$message='<meta http-equiv="Content-Type" content="text/html; charset="utf-8">
			<style>
			.w950px{width: 950px;}
			.w600px{width: 600px;}
			.w700px{width: 700px; }
			.w400px{width: 400px; }
			.w195px{width: 195px;}
			.pad10{padding: 10px 10px 0px 10px;}
			.pad5{padding:5px;}
			.pad05{padding:0px 5px 5px 5px;}
			.m10,.footer img{ margin: 10px 10px 0px 10px; }
			.mcontent{ min-height: 750px; }
			.floatr{float:right;}
			.floatl{float: left;}
			.clear{clear: both;}
			*{font-family:Verdana, Arial, Helvetica, sans-serif;color:#555555;font-size:12px;}
			.bodytop{background: url(http://www.intercarats.com/images/bodytop.jpg) no-repeat;width: 720px; height: 12px;}
			.bodymid{background: url(http://www.intercarats.com/images/bodymid.jpg) repeat-y; width: 710px; padding: 0px 5px;}
			.bodymid a{color:#006600;}
			.bodybottom{background:url(http://www.intercarats.com/images/bodybottom.jpg) no-repeat;width: 720px; height: 12px;}
			.dbr{height: 20px;}
			.txtcenter{text-align: center;} 
			.txtleft{text-align: left;} 
			.txtright{text-align: right;} 
			.w20px{width:20px;}
			.w25px{width:25px;}
			.w35px{width:35px;}
			.w50px{width:50px;}
			.w60px{width:60px;margin-left:5px;}
			.w80px{width:80px;}
			.w85px{width:85px;}
			.w100px{width:100px;}
			.w125px{width:125px;}
			.w150px{width:150px;}
			.w200px{width:200px;}
			.w350px{width:350px;}
			.inboxcolumn{width:240px;}
			.column{width:255px;}
			.center{margin: 0px auto; padding: 0px; }
			.m2{margin: 2px 2px 0px;}
			.m5{margin: 5px 5px 0px;}
			.m7{margin:7px 7px 0px;}
			.m10{margin:10px 10px 0px 10px;}
			.ml4{margin-left:4px;}
			.commonheader{background-color:#81ae33; font-weight:bold; height:20px; padding-left:5px; padding-top:6px;margin-top:5px;}
			</style>'.$output;
			$message = str_replace('<form method="POST" action="#">','',$message);
			$message = str_replace('</form>','',$message);

			$this->load->library('email');
			$config['protocol'] = 'mail';
			$config['wordwrap'] = false;
			$config['mailtype'] = 'html';
			$config['charset'] = 'utf-8';
			$config['crlf'] = "\r\n";
			$config['newline'] = "\r\n";

			$this->email->initialize($config);
			$this->email->from('orders@godstonediamonds.com', 'Godstone Diamonds');
			$this->email->to('jewelercart@gmail.com');
			$this->email->cc($customeremail);
			$this->email->subject('New Order Information');
			$this->email->message($message);
			$this->email->send();
		}
	}

	function sendConfirmEmail2($orderid = '',$output2) {
		if($orderid!='') {
			$this->CI =& get_instance();
			$adminmodel = new Adminmodel();

			$data['order'] = $adminmodel->orderinfo($orderid); 
			$data['orderdetails'] = $adminmodel->orderdetails($orderid);
			$customerid = (isset($data['order']['0']['customerid'])) ? $data['order']['0']['customerid'] : '';
			$lot = (isset($data['order']['0']['lot'])) ? $data['order']['0']['lot'] : '';
			if($customerid!='') {
				$data['customer'] = $adminmodel->getCustomerByID($customerid);
				$customeremail = $data['customer'][0]['email'];
			}
			else
				$data['customer']=array();

			if($lot!='')
				$data['product'] = $adminmodel->getProductByLot($lot);
			else
				$data['product']=array();

			$data['shipping'] = $adminmodel->getShippingByID($orderid);
			$this->load->library('email');
			$config['protocol'] = 'mail';
			$config['wordwrap'] = false;
			$config['mailtype'] = 'html';
			$config['charset'] = 'utf-8';
			$config['crlf'] = "\r\n";
			$config['newline'] = "\r\n";

			$this->email->initialize($config);
			$this->email->from('orders@godstonediamonds.com', 'Godstone Diamonds');
			$this->email->to('jewelercart@gmail.com');
			$this->email->cc($customeremail);
			$this->email->subject('New Order Information');
			$this->email->message($output2);
			$this->email->send();
		}
	}  

	function output($layout=''){
		$data['loginlink'] = $this->user->loginhtml();
		$output = $this->load->view($this->config->item('template').'header' , $data , true);
		$output .= $layout;
		$output .= $this->load->view($this->config->item('template').'footer', $data , true);

		return $output;
	}	

	function getShippingInfo($orderid, $customerid) {
		// Match the same guest normalization used in saveShippinginfo().
		$customerid = (!empty($customerid)) ? $customerid : 0;
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."shippinginfo WHERE orderid = '".$orderid."' AND customerid = '".$customerid."' order by id desc LIMIT 0, 1";
		$result = $this->db->query($qry);
		$shippinginfo = $result->result_array();

		return isset($shippinginfo[0]) ? $shippinginfo[0] : false;
	}

	function getDetailsByLot($lotid,$orderid) {
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."orderdetails WHERE orderid = '".$orderid."' AND lot = '".$lotid."'"; 
		$result = $this->db->query($qry);
		$shippinginfo = $result->result_array();

		return isset($shippinginfo[0]) ? $shippinginfo[0] : false;
	}

	function transactionmode(){
		$qry = "SELECT * FROM ".$this->config->item('table_perfix') . "transaction_mode";
		$result = $this->db->query($qry);
		$shippinginfo = $result->result_array();

		return isset($shippinginfo[0]) ? $shippinginfo[0]['webmode'] : false;
	}
	
	function update_gift_notes($id, $gift_notes) {
        $data = array(
            'gift_note' => $gift_notes,
        );
        $this->db->where('orders_id', $id);
        $this->db->update($this->config->item('table_perfix') . "order", $data);
        return $this->db->affected_rows();
    }
    
	function update_engraving_notes($id, $engraving_notes) {
        $data = array(
            'engraving_note' => $engraving_notes,
        );
        $this->db->where('orders_id', $id);
        $this->db->update($this->config->item('table_perfix') . "order", $data);
        return $this->db->affected_rows();
    }

    /* ------------------------------------------------------------------
     * Card fraud protection: expected total, payment-intent bookkeeping, ID-check hold
     * ------------------------------------------------------------------ */

    /** True once scripts/add_fraud_hold_columns.sql has been run. */
    function fraudColumnsReady()
    {
        static $ready = null;
        if ($ready === null) {
            $ready = $this->db->field_exists('fraud_hold', $this->config->item('table_perfix') . 'order');
        }
        return $ready;
    }

    /**
     * What this order should cost by card, worked out on the server from the saved order lines
     * (the same way the receipt and admin order page do it): items + sales tax + shipping.
     * Used so a changed browser form can never lower the amount charged.
     */
    function expectedCardTotal($orderid)
    {
        $this->load->model('Commonmodel');
        $this->load->helper('ringsection');
        $lines = $this->Commonmodel->getOrderItemDetail($orderid);
        if (empty($lines) || !is_array($lines)) {
            return 0.0;
        }
        $items = 0.0;
        foreach ($lines as $line) {
            $price = (isset($line['ezpay']) && $line['ezpay'] > 0) ? $line['ezpay'] : $line['totalprice'];
            $items += (float) $line['quantity'] * (float) $price;
        }
        $taxPercent = (float) $this->session->userdata('sales_tax_percent');
        $ship = shipping_option_price($this->session->userdata('sets_ship_method'));
        $shipping = isset($ship['ship_price']) ? (float) $ship['ship_price'] : 0.0;
        return round($items + ($items * $taxPercent / 100) + $shipping, 2);
    }

    /** Remember which Stripe payment belongs to the order (and whether it was a test or live payment). */
    function attachPaymentIntent($orderid, $intentId, $mode)
    {
        if (!$this->fraudColumnsReady()) {
            return false;
        }
        return $this->db->update($this->config->item('table_perfix') . 'order',
            array('stripe_payment_intent_id' => $intentId, 'stripe_mode' => $mode),
            array('orders_id' => $orderid));
    }

    /**
     * The card is authorized but not charged: park the order until our team verifies the buyer's ID.
     */
    function markOrderOnHold($orderid, $amount, $intentId, $mode)
    {
        $fields = array(
            'payment_status' => 'NP',
            'amount_paid' => 0,
            'paid_amount' => '0.00',
            'paid_amount_currency' => 'USD',
            'txn_id' => substr((string) $intentId, 0, 50),
            'paidby' => 'Stripe (authorized - ID check pending)',
        );
        if ($this->fraudColumnsReady()) {
            $fields['stripe_payment_intent_id'] = $intentId;
            $fields['stripe_mode'] = $mode;
            $fields['fraud_hold'] = 1;
            $fields['id_verification_status'] = 'PENDING';
            $fields['internal_fraud_notes'] = '[' . date('Y-m-d H:i') . '] Card authorized for $' . number_format((float) $amount, 2)
                . '. Held until ID is verified.';
        }
        if ($this->fraudColumnsReady()) {
            $this->db->set('hold_started', 'NOW()', false); // database clock, same one the daily script reads
        }
        return $this->db->update($this->config->item('table_perfix') . 'order', $fields, array('orders_id' => $orderid));
    }

    /** Hold details for an order, or null when the order is not on hold / columns are missing. */
    function getFraudOrder($orderid)
    {
        if (!$this->fraudColumnsReady()) {
            return null;
        }
        $row = $this->db->get_where($this->config->item('table_perfix') . 'order', array('orders_id' => $orderid), 1)->row_array();
        return $row ?: null;
    }

    /** Add a dated line to the order's internal notes (staff only). */
    function addFraudNote($orderid, $note)
    {
        if (!$this->fraudColumnsReady()) {
            return false;
        }
        $row = $this->getFraudOrder($orderid);
        $old = $row && !empty($row['internal_fraud_notes']) ? $row['internal_fraud_notes'] . "\n" : '';
        return $this->db->update($this->config->item('table_perfix') . 'order',
            array('internal_fraud_notes' => $old . '[' . date('Y-m-d H:i') . '] ' . $note),
            array('orders_id' => $orderid));
    }

    /* ------------------------------------------------------------------
     * Held orders: charge / cancel / start the ID check. Used by the admin buttons,
     * the Plaid webhook and the daily script, so all three behave identically.
     * ------------------------------------------------------------------ */

    /** Put the Stripe keys for this order's mode in place. Returns the keys, or null (test order but no test keys file). */
    private function stripeForOrder($order)
    {
        $keys = stripe_keys_for_mode(isset($order['stripe_mode']) ? $order['stripe_mode'] : 'live');
        if ($keys) {
            require_once APPPATH . 'third_party/stripe/init.php';
            \Stripe\Stripe::setApiKey($keys['secret']);
        }
        return $keys;
    }

    private function customerForOrder($order)
    {
        $row = $this->db->get_where($this->config->item('table_perfix') . 'customerinfo', array('id' => $order['customerid']), 1)->row_array();
        return $row ?: array();
    }

    /**
     * ID verified: charge the card and release the order for shipping.
     * Returns array(bool ok, string message).
     */
    function captureHeldOrder($order, $who)
    {
        $table = $this->config->item('table_perfix') . 'order';
        if (empty($order['stripe_payment_intent_id'])) {
            return array(false, 'This order has no Stripe payment to charge.');
        }
        if (!$this->stripeForOrder($order)) {
            return array(false, 'This was a test-mode payment, but the test keys file is not on the server.');
        }
        try {
            $pi = \Stripe\PaymentIntent::retrieve($order['stripe_payment_intent_id']);
            if ($pi->status === 'requires_capture') {
                $pi = $pi->capture();
            }
            if ($pi->status !== 'succeeded') {
                return array(false, 'The card authorization is no longer valid (status: ' . $pi->status . '). The hold may have expired; ask the buyer to place the order again.');
            }
        } catch (\Exception $e) {
            log_message('error', 'CAPTURE_HELD_FAILED: Order ' . $order['orders_id'] . ' - ' . $e->getMessage());
            return array(false, 'Stripe error: ' . $e->getMessage());
        }
        $amount = $pi->amount_received / 100;
        $this->markOrderPaid($order['orders_id'], $amount, $pi->id);
        $this->db->update($table, array('fraud_hold' => 0, 'id_verification_status' => 'PASSED'), array('id' => (int) $order['id']));
        $this->addFraudNote($order['orders_id'], 'ID VERIFIED by ' . $who . '. Card charged $' . number_format($amount, 2) . '. Released for shipping.');
        $cust = $this->customerForOrder($order);
        if (!empty($cust['email'])) {
            fraud_send_mail($cust['email'], 'Your Diamond Bayou order #' . $order['orders_id'] . ' is verified',
                '<p>Thank you. Your identity has been verified and your payment has been processed.</p>'
                . '<p>Your order #' . (int) $order['orders_id'] . ' will ship via USPS Registered Mail to your nearest post office. '
                . 'Please bring a government photo ID that matches the name on your order to pick it up.</p>');
        }
        return array(true, 'Verified. The card was charged and the order is released for shipping.');
    }

    /**
     * Release the hold: the card authorization is cancelled and nothing is charged.
     * $status is the ID-check status to record (FAILED, EXPIRED ...).
     */
    function cancelHeldOrder($order, $who, $status = 'FAILED', $paidby = 'Cancelled - ID check not passed', $noteText = '')
    {
        $table = $this->config->item('table_perfix') . 'order';
        if (!empty($order['stripe_payment_intent_id'])) {
            if (!$this->stripeForOrder($order)) {
                return array(false, 'This was a test-mode payment, but the test keys file is not on the server.');
            }
            try {
                $pi = \Stripe\PaymentIntent::retrieve($order['stripe_payment_intent_id']);
                if (in_array($pi->status, array('requires_capture', 'requires_payment_method', 'requires_action', 'requires_confirmation'), true)) {
                    $pi->cancel();
                } elseif ($pi->status === 'succeeded') {
                    return array(false, 'This payment was already charged, so it cannot be released here. Refund it in Stripe if needed.');
                }
            } catch (\Exception $e) {
                log_message('error', 'CANCEL_HELD_FAILED: Order ' . $order['orders_id'] . ' - ' . $e->getMessage());
                return array(false, 'Stripe error: ' . $e->getMessage());
            }
        }
        $this->db->update($table, array('fraud_hold' => 0, 'id_verification_status' => $status, 'payment_status' => 'NP', 'paidby' => $paidby), array('id' => (int) $order['id']));
        $this->addFraudNote($order['orders_id'], ($noteText !== '' ? $noteText : 'HOLD RELEASED / ORDER CANCELLED by ' . $who) . ' Card authorization cancelled, nothing was charged.');
        $cust = $this->customerForOrder($order);
        if (!empty($cust['email'])) {
            fraud_send_mail($cust['email'], 'Your Diamond Bayou order #' . $order['orders_id'] . ' was cancelled',
                '<p>We were unable to complete the identity check for order #' . (int) $order['orders_id'] . ', so the order has been cancelled. '
                . 'Your card was <strong>not charged</strong> and the hold on your card has been released.</p>'
                . '<p>If you believe this is a mistake, please reply to this email or call us.</p>');
        }
        return array(true, 'Hold released. The order is cancelled and nothing was charged.');
    }

    /**
     * Start (or restart) the Plaid ID + selfie check for a held order and email the buyer the link.
     * Does nothing unless Plaid is switched on (application/config/plaid_keys.php).
     */
    function startIdCheck($orderid)
    {
        $CI =& get_instance();
        $CI->load->library('plaid_idv');
        if (!$CI->plaid_idv->enabled()) {
            return array(false, 'Plaid ID check is not switched on yet.');
        }
        $order = $this->getFraudOrder($orderid);
        if (!$order || (int) $order['fraud_hold'] !== 1) {
            return array(false, 'This order is not waiting for an ID check.');
        }
        $cust = $this->customerForOrder($order);
        $email = !empty($cust['billing_email']) ? $cust['billing_email'] : (isset($cust['email']) ? $cust['email'] : '');
        try {
            $s = $CI->plaid_idv->link_for_buyer('order-' . $order['orders_id'] . '-' . $order['customerid'], array(
                'first' => !empty($cust['billing_fname']) ? $cust['billing_fname'] : (isset($cust['fname']) ? $cust['fname'] : ''),
                'last' => !empty($cust['billing_lname']) ? $cust['billing_lname'] : (isset($cust['lname']) ? $cust['lname'] : ''),
                'email' => $email,
                'phone' => !empty($cust['billing_phone']) ? $cust['billing_phone'] : (isset($cust['phone']) ? $cust['phone'] : ''),
            ), (string) $order['plaid_idv_session_id']);
        } catch (\Exception $e) {
            log_message('error', 'PLAID_CREATE_FAILED: Order ' . $orderid . ' - ' . $e->getMessage());
            $this->addFraudNote($orderid, 'Could not create the Plaid ID check: ' . $e->getMessage());
            return array(false, $e->getMessage());
        }
        if (empty($s['url'])) {
            return array(false, 'No new link is needed: Plaid shows this check as ' . $s['status'] . '.');
        }
        $this->db->update($this->config->item('table_perfix') . 'order',
            array('plaid_idv_session_id' => $s['id'], 'id_verification_status' => 'PENDING'), array('orders_id' => $orderid));
        $this->addFraudNote($orderid, 'ID check link sent to ' . $email . ' (Plaid ' . $CI->plaid_idv->env() . ' session ' . $s['id'] . ').');
        fraud_send_mail($email, 'Action Required: Verify your identity for Order #' . $order['orders_id'],
            '<p>Thank you for your purchase with us. To protect your high-value fine jewelry shipment, all orders over $' . number_format(FRAUD_HOLD_MIN_USD)
            . ' undergo secure identity verification before processing.</p>'
            . '<p>Please complete your quick identity verification here:<br><a href="' . htmlspecialchars($s['url'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($s['url'], ENT_QUOTES, 'UTF-8') . '</a></p>'
            . '<p><strong>Why is this required?</strong><br>Your order will be shipped via USPS Registered Mail to your nearest post office. '
            . 'You must present a physical government ID matching this verification profile at the postal window to sign for and claim your package.</p>'
            . '<p>Your order will remain safely on hold until this step is completed. If you have any questions, please reply directly to this email.</p>');
        return array(true, 'Verification link emailed to ' . $email . '.');
    }

    /**
     * The card was declined (or the bank's 3D Secure check failed). The order stays in the admin list,
     * marked Declined with the reason, so staff can follow up. Nothing was charged.
     */
    function markOrderDeclined($orderid, $reason)
    {
        $fields = array(
            'payment_status' => 'DC',
            'amount_paid' => 0,
            'paid_amount' => '0.00',
            'paidby' => 'Stripe (card declined)',
        );
        $this->db->update($this->config->item('table_perfix') . 'order', $fields, array('orders_id' => $orderid, 'payment_status <>' => 'PD'));
        $this->addFraudNote($orderid, 'PAYMENT DECLINED: ' . $reason);
        return true;
    }
}
?>
