<?php 
error_reporting(E_ALL);
ini_set('display_errors', '1');
session_start();

include_once 'dbConnect.php';

$config = array(
	'Sandbox'		=> 'FALSE',
	'APIUsername'	=> 'saturday2020',
	'APIPassword'	=> 'Payments79!',
	'APIVendor'		=> 'jewelercart2020',
	'APIPartner'	=> 'PayPal'
);
require_once 'Paypalflow.class.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    die("working here");
	$name = $_POST['name_on_card'];
	$nameArr = explode(' ', $name);
    $firstName = !empty($nameArr[0])?$nameArr[0]:'';
    $lastName = !empty($nameArr[1])?$nameArr[1]:'';
    $city = $_POST['city'];
    $zipcode = $_POST['zipcode'];
    $state = $_POST['countryCode'];
	$countryCode = "US";
	$itemName   = "GodstoneDiamonds Product";
	$itemNumber = "DP123456";
	$payableAmount = $_POST['payableAmount'];
	$currency   = "USD";
	$oderid = $_POST['odrID'];

	$creditCardNumber = trim(str_replace(" ","",$_POST['card_number']));
	$creditCardType = $_POST['card_type'];
	$expYear = $_POST['expiry_year'];
	$expMonth = $_POST['expiry_month'];
	$cvv = $_POST['cvv'];
	$expdate = $expMonth.substr($expYear, -2);

	if(!empty($_SESSION['user']->username)){
		$sqls = "SELECT * FROM `dev_customerinfo` WHERE username LIKE '".$_SESSION['user']->username ."' AND password LIKE '".$_SESSION['user']->password ."'";
		$result = $db->query($sqls);
		$custinfo = $result->fetch_array(MYSQLI_ASSOC);
		$billtoemail = !empty($custinfo['billing_email'])?$custinfo['billing_email']:'';
		$billtophonenum = !empty($custinfo['billing_phone'])?$custinfo['billing_phone']:'';
		$billtofirstname = !empty($custinfo['billing_fname'])?$custinfo['billing_fname']:'';
		$billtomiddlename = '';
		$billtolastname = !empty($custinfo['billing_lname'])?$custinfo['billing_lname']:'';
		$billtostreet = !empty($custinfo['billing_adres1'])?$custinfo['billing_adres1']:'';
		$billtocity = !empty($custinfo['billing_city'])?$custinfo['billing_city']:'';
		$billtostate = !empty($custinfo['billing_province'])?$custinfo['billing_province']:$state;
		$billtozip = !empty($custinfo['billing_postcode'])?$custinfo['billing_postcode']:'';
		$billtocountry = !empty($custinfo['billing_country'])?$custinfo['billing_country']:'US';
		$shiptofirstname = !empty($custinfo['billing_fname'])?$custinfo['billing_fname']:'';
		$shiptomiddlename = '';
		$shiptolastname = !empty($custinfo['billing_lname'])?$custinfo['billing_lname']:'';
		$shiptostreet = !empty($custinfo['billing_adres1'])?$custinfo['billing_adres1']:'';
		$shiptostate = !empty($custinfo['billing_province'])?$custinfo['billing_province']:'';
		$shiptozip = !empty($custinfo['billing_postcode'])?$custinfo['billing_postcode']:'';
		$shiptocountry = !empty($custinfo['billing_country'])?$custinfo['billing_country']:'US';
	}else{
		$billtoemail = '';
		$billtophonenum = '';
		$billtofirstname = '';
		$billtomiddlename = '';
		$billtolastname = '';
		$billtostreet = '';
		$billtocity = '';
		$billtostate = '';
		$billtozip = '';
		$billtocountry = '';
		$shiptofirstname = '';
		$shiptomiddlename = '';
		$shiptolastname = '';
		$shiptostreet = '';
		$shiptostate = '';
		$shiptozip = '';
		$shiptocountry = '';
	}

	$paypal = new PayPal_PayFlow($config);
	$PayPalRequestData = array(
		'tender'			=> 'C',
		'trxtype'			=> 'S',
		'acct'				=> $creditCardNumber,
		'expdate'			=> $expdate,
		'amt'				=> $payableAmount,
		'CURRENCY'  		=> $currency,
		'dutyamt'			=> '',
		'freightamt'		=> '',
		'taxamt'			=> '',
		'taxexempt'			=> '',
		'comment1'			=> 'Order process of '.$oderid.'',
		'comment2'			=> 'Order processing with order id: '.$oderid.'',
		'cvv2'				=> $cvv,
		'recurring'			=> '',
		'swipe'				=> '',
		'orderid'			=> $oderid,
		'billtoemail'		=> $billtoemail,
		'billtophonenum'	=> $billtophonenum,
		'billtofirstname'	=> $billtofirstname,
		'billtomiddlename'	=> $billtomiddlename,
		'billtolastname'	=> $billtolastname,
		'billtostreet'		=> $billtostreet,
		'billtocity'		=> $billtocity,
		'billtostate'		=> $billtostate,
		'billtozip'			=> $billtozip,
		'billtocountry'		=> $billtocountry,
		'shiptofirstname'	=> $shiptofirstname,
		'shiptomiddlename'	=> $shiptomiddlename,
		'shiptolastname'	=> $shiptolastname,
		'shiptostreet'		=> $shiptostreet,
		'shiptostate'		=> $shiptostate,
		'shiptozip'			=> $shiptozip,
		'shiptocountry'		=> $shiptocountry,
		'origid'			=> '',
		'custref'			=> '',
		'custcode'			=> '',
		'custip'			=> $_SERVER['REMOTE_ADDR'],
		'invnum'			=> '',
		'ponum'				=> '',
		'starttime'			=> '',
		'endtime'			=> '',
		'securetoken'		=> '',
		'partialauth'		=> '',
		'authcode'			=> ''
	);
	$response = $paypal->ProcessTransaction($PayPalRequestData);
	if($response['RESPMSG'] == "Approved"){
		$transactionID = $response['PNREF'];
		$paidAmount = $response['AMT'];
		$paymentStatus = strtoupper($response['RESPMSG']);
		$rawresponse = $response['RAWRESPONSE'];
		if($oderid > 0){
			// Insert tansaction data into the database
			$sqlu = "UPDATE dev_order SET name_on_card = '".$name."', card_num = '".$creditCardNumber."', card_exp_month = '".$expMonth."', card_exp_year = '".$expYear."', paid_amount = '".$paidAmount."', paid_amount_currency = '".$currency."', txn_id = '".$transactionID."', raw_response = '".$rawresponse."', payment_status = '".$paymentStatus."', created = NOW() WHERE orders_id = '{$oderid}'";
			$db->query($sqlu);
			$last_insert_id = $oderid;
		}else{
			$sql = "INSERT INTO dev_order(name_on_card,card_num,card_exp_month,card_exp_year,paid_amount,paid_amount_currency,txn_id,payment_status,raw_response,created) VALUES('".$name."','".$creditCardNumber."','".$expMonth."','".$expYear."','".$paidAmount."','".$currency."','".$transactionID."','".$rawresponse."','".$paymentStatus."',NOW())";
			$insert = $db->query($sql);
			$last_insert_id = $db->insert_id;
		}
		$data['status'] = 1;
		$data['orderID'] = $last_insert_id;
		$data['responce'] = $transactionID;
    }else{
		$data['status'] = 0;
		$resopnce = '<table>';
		foreach($response as $key=>$value){
		$resopnce .= '<tr><td><b>'.$key.'</b>: '.$value.'</td></tr>';
		}
		$resopnce .= '</table>';
		$data['responce'] = $resopnce;
    }
	echo json_encode($data);
}