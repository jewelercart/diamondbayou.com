<?php
/**
 * This file contains config info for the sample app.
 */

// Adjust this to point to the Authorize.Net PHP SDK
require_once 'anet_php_sdk/AuthorizeNet.php';


//$METHOD_TO_USE = "AIM";
$METHOD_TO_USE = "DIRECT_POST";         // Uncomment this line to test DPM


//define("AUTHORIZENET_API_LOGIN_ID","atlasdiamond");    // Add your API LOGIN ID
//define("AUTHORIZENET_TRANSACTION_KEY","857MDkz92Gc3b9Ky"); // Add your API transaction key
define("AUTHORIZENET_API_LOGIN_ID","8ztH87AV");    // Add your API LOGIN ID
define("AUTHORIZENET_TRANSACTION_KEY","3Gc68s7J7XRV8Rbh"); // Add your API transaction key
define("AUTHORIZENET_SANDBOX",true);       // Set to false to test against production
define("TEST_REQUEST", "FALSE");           // You may want to set to true if testing against production


// You only need to adjust the two variables below if testing DPM
define("AUTHORIZENET_MD5_SETTING","");                // Add your MD5 Setting.
$site_root = "http://davidfinejewelry6.jewelercart.com/authorize_payment/your_store/"; // Add the URL to your site


if (AUTHORIZENET_API_LOGIN_ID == "") {
    die('Enter your merchant credentials in config.php before running the sample app.');
}
