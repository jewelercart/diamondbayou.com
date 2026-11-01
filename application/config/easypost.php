<?php defined('BASEPATH') OR exit('No direct script access allowed');

/*
| EasyPost credentials must be configured in the server environment.
| Start with a Test API key and change to a Production key only after testing.
*/
$easypostApiKey = getenv('EASYPOST_API_KEY') ?: '';

// Shared-hosting fallback: keep the secret outside public_html in
// /home/ACCOUNT/easypost_key.php. The file should return the key as a string.
if ($easypostApiKey === '' && defined('FCPATH')) {
    $easypostKeyFile = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR . 'easypost_key.php';
    if (is_readable($easypostKeyFile)) {
        $loadedEasyPostKey = include $easypostKeyFile;
        if (is_string($loadedEasyPostKey)) {
            $easypostApiKey = trim($loadedEasyPostKey);
        }
    }
}

$config['easypost_api_key'] = $easypostApiKey;
$config['easypost_api_url'] = 'https://api.easypost.com/v2';
$config['easypost_timeout'] = 20;

// Diamond Bayou shipping origin. Update here if the fulfillment address changes.
$config['easypost_from_address'] = array(
    'company' => 'Diamond Bayou',
    'street1' => '260 Peachtree St NW',
    'street2' => 'Suite 2200',
    'city' => 'Atlanta',
    'state' => 'GA',
    'zip' => '30303',
    'country' => 'US',
    'phone' => '4044424876',
);

// Safe default for jewelry shipments. These values can be overridden per request.
$config['easypost_default_parcel'] = array(
    'length' => 10,
    'width' => 10,
    'height' => 3,
    'weight' => 32, // EasyPost parcel weight is in ounces.
);

