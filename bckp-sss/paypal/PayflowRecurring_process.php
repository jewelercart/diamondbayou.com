<?php 
error_reporting(E_ALL);
ini_set('display_errors', '1');
session_start();

include_once 'dbConnect.php';

/* SANDBOX PPFP Details */
/* $config = array(
	'Sandbox'		=> 'TRUE',
	'APIUsername'	=> 'saturday2020',
	'APIPassword'	=> 'Payments79!',
	'APIVendor'		=> 'jewelercart2020',
	'APIPartner'	=> 'PayPal'
); */

/* Live PPFP Details */
$config = array(
	'Sandbox'		=> 'FALSE',
	'APIUsername'	=> 'saturday2020',
	'APIPassword'	=> 'Payments79!',
	'APIVendor'		=> 'jewelercart2020',
	'APIPartner'	=> 'PayPal'
);

require_once 'Paypalflow.class.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$name = $_POST['name_on_card'];
	$nameArr = explode(' ', $name);
    $firstName = !empty($nameArr[0])?$nameArr[0]:'';
    $lastName = !empty($nameArr[1])?$nameArr[1]:'';
    $city = $_POST['city'];
    $zipcode = $_POST['postCode'];
    $state = $_POST['state'];
	$countryCode = $_POST['affiliate_country'];
	$itemName   = "Diamondbayou Affiliate Program";
	$itemNumber = "DBAP987456321";
	$payableAmount = $_POST['payableAmount'];
	$currency   = "USD";
	$oderid = 'DB'.rand(100,999).'AP';

	$creditCardNumber = trim(str_replace(" ","",$_POST['card_number']));
	$creditCardType = $_POST['card_type'];
	$expYear = $_POST['expiry_year'];
	$expMonth = $_POST['expiry_month'];
	$cvv = $_POST['cvv'];
	$expdate = $expMonth.substr($expYear, -2);
	$address1 = isset($_POST['street'])?$_POST['street']:'';
	$address2 = isset($_POST['street2'])?$_POST['street2']:'';
	$address = $address1.''.$address2;

	$billtoemail = isset($_POST['emailAddress1'])?$_POST['emailAddress1']:'';
	$billtophonenum = isset($_POST['companyPhone'])?$_POST['companyPhone']:'';
	$billtofirstname = isset($_POST['firstName'])?$_POST['firstName']:'';
	$billtomiddlename = '';
	$billtolastname = isset($_POST['lastName'])?$_POST['lastName']:'';
	$billtostreet = isset($address)?$address:'';
	$billtocity = isset($_POST['city'])?$_POST['city']:'';
	$billtostate = isset($_POST['state'])?$_POST['state']:'';
	$billtozip = isset($_POST['postCode'])?$_POST['postCode']:'';
	$billtocountry = isset($_POST['affiliate_country'])?$_POST['affiliate_country']:'';
	$shiptofirstname = isset($_POST['firstName'])?$_POST['firstName']:'';
	$shiptomiddlename = '';
	$shiptolastname = isset($_POST['lastName'])?$_POST['lastName']:'';
	$shiptostreet = isset($address)?$address:'';
	$shiptostate = isset($_POST['state'])?$_POST['state']:'';
	$shiptozip = isset($_POST['postCode'])?$_POST['postCode']:'';
	$shiptocountry = isset($_POST['affiliate_country'])?$_POST['affiliate_country']:'';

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
		'comment1'			=> 'Affiliate Program Payment of '.$oderid.'',
		'comment2'			=> 'Affiliate Program processing ID: '.$oderid.'',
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
		$sql = "INSERT INTO dev_retailerlist(fname,lname,email,phone,address,user_name,username,password,password_text,lang,affiliate_name,websiteUrl,country,bankLocation,currency,timeZone,street1,street2,city,countrySubdivision,postcode,country_code,phoneNumber,shortPromo,primaryPromotionalMethod,secondaryPromotionalMethod,promoting_countries,property_type,property_name,property_url,property_description,ipaddress,affiliate_url,cc_number,exp_month,exp_year,cvv_code,cc_notes,card_holder_name,paid_amount,txn_id,payment_status,raw_response,save_date) VALUES('".$billtofirstname."','".$billtolastname."','".$billtoemail."','".$billtophonenum."','".$address."','".$_POST['userName']."','".$_POST['userName']."','".md5($_POST['password1'])."','".$_POST['password1']."','".$_POST['affiliate_language']."','".$_POST['account_name']."','".$_POST['website_protocol'].$_POST['website_url']."','".$_POST['affiliate_country']."','".$_POST['bankLocation']."','".$_POST['currency']."','".$_POST['timeZone']."','".$_POST['street']."','".$_POST['street2']."','".$_POST['city']."','".$_POST['state']."','".$_POST['postCode']."','".$_POST['companyPhone_country']."','".$_POST['companyPhone']."','".$_POST['description']."','".$_POST['primaryPromotionalMethod']."','".implode(",",$_POST['secondaryPromotionalMethod'])."','".implode(",",$_POST['publisherParams_countries'])."','','','','','".$_SERVER['REMOTE_ADDR']."','affiliate/ref/".strtolower($_POST['userName'])."','".$creditCardNumber."','".$expMonth."','".$expYear."','".$cvv."','".$creditCardType."','".$name."','".$paidAmount."','".$transactionID."','".$rawresponse."','".$paymentStatus."','".date('Y-m-d')."')";
		$insert = $db->query($sql);
		$last_insert_id = $db->insert_id;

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