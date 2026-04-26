<?php
/**
 * Custom SPL autoloader for the AuthorizeNet SDK
 *
 * @package AuthorizeNet
 */

//phpinfo();

//require_once('lib/shared/AuthorizeNetRequest.php');
//require_once('lib/shared/AuthorizeNetResponse.php');
require_once('lib/shared/AuthorizeNetException.php');
require_once('lib/AuthorizeNetAIM.php');

//define("AUTHORIZENET_API_LOGIN_ID", "27D7gj64GY");
//define("AUTHORIZENET_TRANSACTION_KEY", "48T36Ek83bZqE7rp");
//define("AUTHORIZENET_API_LOGIN_ID", "5uz463AMd");
//define("AUTHORIZENET_TRANSACTION_KEY", "8hmJ2W647y73r3KD");
//define("AUTHORIZENET_SANDBOX", false); //// Enable sandbox environment
$sale           = new AuthorizeNetAIM;
$sale->amount   = "5.99";
echo time();
// Use eCheck:
/*$sale->setECheck(
    '121042882',
    '123456789123',
    'CHECKING',
    'Bank of Earth',
    'Jane Doe',
    'WEB'
);*/

//$sale->card_num = '6011000000000012';
$sale->card_num = '4007000000027';
$sale->auth_code = '123';
$sale->exp_date = '04/18';
$sale->customer_id = time();
$sale->invoice_num = time();
$sale->first_name = 'First Name';
$sale->last_name  = 'Last Name';
$sale->company  = 'ABC Company';
$sale->address  = 'ABC Address';
$sale->city  = 'ABC City';
$sale->state  = 'California';
$sale->zip_code  = '123456';
$sale->country  = 'USA';
$sale->phone  = '0123456789';
$sale->fax  = '0123456789';
$sale->email_address  = 'demo@mail.com';
$sale->ship_to_first_name  = 'Ship First Name';
$sale->ship_to_last_name  = 'Ship Last Name';
$sale->ship_to_company  = 'Ship Comp';
$sale->ship_to_address  = 'Ship Address';
$sale->ship_to_city  = 'Ship City';
$sale->ship_to_state  = 'Ship State';
$sale->ship_to_zip_code  = 'Ship Zip Code';
$sale->ship_to_country  = 'Ship Country';
$sale->tax  = 'Ship Tax';
$sale->duty  = 'Ship Duty';
$sale->freight  = 'Ship Freight';
$sale->tax_exempt  = 'Ship Tax';
$sale->purchase_order_number  = time();

$sale->addLineItem('item1', 'Golf tees', 'Blue tees', '2', '5.00', 'N');
$sale->addLineItem('item2', 'Golf shirt', 'XL', '1', '40.00', 'N');

// Set a Merchant Defined Field:
//$sale->setCustomField("entrance_source", "Search Engine");

$response = $sale->authorizeAndCapture();

echo '<pre>';
print_r($response);
echo '</pre>';

if ($response->approved) {
   echo $transaction_id = $response->transaction_id;
}

echo 'Approved';

?>