<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Easypost_service
{
    private $ci;
    private $apiKey;
    private $apiUrl;
    private $timeout;
    private $fromAddress;
    private $defaultParcel;

    public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->config->load('easypost', true);
        $config = $this->ci->config->item('easypost');

        $this->apiKey = isset($config['easypost_api_key']) ? trim($config['easypost_api_key']) : '';
        $this->apiUrl = isset($config['easypost_api_url']) ? rtrim($config['easypost_api_url'], '/') : 'https://api.easypost.com/v2';
        $this->timeout = isset($config['easypost_timeout']) ? (int) $config['easypost_timeout'] : 20;
        $this->fromAddress = isset($config['easypost_from_address']) ? $config['easypost_from_address'] : array();
        $this->defaultParcel = isset($config['easypost_default_parcel']) ? $config['easypost_default_parcel'] : array();
    }

    public function isConfigured()
    {
        return $this->apiKey !== '';
    }

    public function isTestMode()
    {
        return strpos($this->apiKey, 'EZTK') === 0;
    }

    public function createShipment($toAddress, $parcel = array(), $options = array())
    {
        $this->requireConfiguration();
        $shipment = array(
            'to_address' => $this->cleanAddress($toAddress),
            'from_address' => $this->fromAddress,
            'parcel' => array_merge($this->defaultParcel, $parcel),
        );
        if (!empty($options)) {
            $shipment['options'] = $options;
        }
        $payload = array('shipment' => $shipment);

        return $this->request('POST', '/shipments', $payload);
    }

    public function getRates($toAddress, $parcel = array(), $options = array())
    {
        $shipment = $this->createShipment($toAddress, $parcel, $options);
        $rates = isset($shipment['rates']) && is_array($shipment['rates']) ? $shipment['rates'] : array();
        usort($rates, array($this, 'sortRatesByPrice'));
        return array('shipment' => $shipment, 'rates' => $rates);
    }

    public function buyShipment($shipmentId, $rateId, $insurance = null)
    {
        $this->requireObjectId($shipmentId, 'shp_');
        $this->requireObjectId($rateId, 'rate_');
        $payload = array('rate' => array('id' => $rateId));
        if ($insurance !== null && (float) $insurance > 0) {
            $payload['insurance'] = number_format((float) $insurance, 2, '.', '');
        }
        return $this->request('POST', '/shipments/' . rawurlencode($shipmentId) . '/buy', $payload);
    }

    public function createTracker($trackingCode, $carrier = '')
    {
        $tracker = array('tracking_code' => trim($trackingCode));
        if (trim($carrier) !== '') {
            $tracker['carrier'] = trim($carrier);
        }
        return $this->request('POST', '/trackers', array('tracker' => $tracker));
    }

    public function sortRatesByPrice($left, $right)
    {
        $leftRate = isset($left['rate']) ? (float) $left['rate'] : PHP_INT_MAX;
        $rightRate = isset($right['rate']) ? (float) $right['rate'] : PHP_INT_MAX;
        if ($leftRate == $rightRate) {
            return 0;
        }
        return ($leftRate < $rightRate) ? -1 : 1;
    }

    private function cleanAddress($address)
    {
        $allowed = array('name', 'company', 'street1', 'street2', 'city', 'state', 'zip', 'country', 'phone', 'email');
        $clean = array();
        foreach ($allowed as $key) {
            if (isset($address[$key]) && trim($address[$key]) !== '') {
                $clean[$key] = trim($address[$key]);
            }
        }
        if (!isset($clean['country'])) {
            $clean['country'] = 'US';
        }
        return $clean;
    }

    private function request($method, $path, $payload = null)
    {
        $this->requireConfiguration();
        if (!function_exists('curl_init')) {
            throw new RuntimeException('The PHP cURL extension is required for EasyPost.');
        }

        $handle = curl_init($this->apiUrl . $path);
        $headers = array('Accept: application/json', 'Content-Type: application/json');
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($handle, CURLOPT_USERPWD, $this->apiKey . ':');
        curl_setopt($handle, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($handle, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($handle, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($handle, CURLOPT_HTTPHEADER, $headers);
        if ($payload !== null) {
            curl_setopt($handle, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        $body = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $curlError = curl_error($handle);
        curl_close($handle);

        if ($body === false || $curlError !== '') {
            throw new RuntimeException('EasyPost connection failed: ' . $curlError);
        }

        $response = json_decode($body, true);
        if (!is_array($response)) {
            throw new RuntimeException('EasyPost returned an invalid response.');
        }
        if ($status < 200 || $status >= 300) {
            $message = isset($response['error']['message']) ? $response['error']['message'] : 'EasyPost request failed.';
            throw new RuntimeException($message, $status);
        }
        return $response;
    }

    private function requireConfiguration()
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('EasyPost is not configured. Set EASYPOST_API_KEY on the server.');
        }
    }

    private function requireObjectId($value, $prefix)
    {
        if (strpos($value, $prefix) !== 0) {
            throw new InvalidArgumentException('Invalid EasyPost object ID.');
        }
    }
}

