<?php defined('BASEPATH') OR exit('No direct script access allowed');

class AffiliateTenantHook
{
    public function resolve()
    {
        $CI =& get_instance();
        if (!isset($CI->db) || !isset($CI->session) || !$CI->db->table_exists('dev_affiliate_tenants')) return;
        $host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
        $host = preg_replace('/^www\./', '', $host);
        $tenant = null;
        if ($host !== '' && !in_array($host, array('diamondbayou.com', 'localhost'), true)) {
            $CI->db->where('LOWER(custom_domain) =', $host);
            $tenant = $CI->db->get('dev_affiliate_tenants', 1)->row_array();
        }
        if (!$tenant && !empty($_COOKIE['db_affiliate'])) {
            $parts = explode('.', $_COOKIE['db_affiliate'], 2);
            if (count($parts) === 2 && ctype_digit($parts[0])) {
                $valid = hash_hmac('sha256', $parts[0], (string) $CI->config->item('encryption_key'));
                if (hash_equals($valid, $parts[1])) $tenant = $CI->db->get_where('dev_affiliate_tenants', array('id' => (int) $parts[0]), 1)->row_array();
            }
        }
        if ($tenant && $tenant['status'] === 'active') {
            $CI->session->set_userdata('affiliate_tenant_id', (int) $tenant['id']);
            $CI->session->set_userdata('affiliate_referred_at', time());
            $value = $tenant['id'] . '.' . hash_hmac('sha256', (string) $tenant['id'], (string) $CI->config->item('encryption_key'));
            setcookie('db_affiliate', $value, time() + (30 * 86400), '/', '', !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', true);
            $path = trim((string) $CI->uri->uri_string(), '/');
            if (strpos($path, 'admin') !== 0 && strpos($path, 'affiliate/subscription/webhook') !== 0) {
                $builderPaths = array('engagement/search', 'jewelry/build_earings', 'jewelry/buildthree_stonesring', 'jewelry/buildiamond_pendant');
                $eventType = in_array($path, $builderPaths, true) ? 'builder_view' : 'page_view';
                $CI->load->model('AffiliateSaasModel', 'affiliateTracker');
                $CI->affiliateTracker->trackEvent($eventType, array('tenant_id' => (int) $tenant['id'], 'path' => '/' . $path));
            }
        }
    }
}

