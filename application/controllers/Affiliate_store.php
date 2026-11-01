<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Affiliate_store extends CI_Controller
{
    public function index($tenantId = 0)
    {
        $this->load->model('AffiliateSaasModel', 'saas');
        if (!$this->saas->ready()) show_404();
        $tenant = $this->saas->tenantById((int) $tenantId);
        if (!$tenant) show_404();
        $isOwnerPreview = (int) $this->session->userdata('wh_user_id') === (int) $tenant['retailer_id'];
        if ($tenant['status'] !== 'active' && !$isOwnerPreview) show_404();
        if ($tenant['status'] === 'active') {
            $this->session->set_userdata('affiliate_tenant_id', (int) $tenant['id']);
            $this->session->set_userdata('affiliate_referred_at', time());
            $this->saas->trackEvent('affiliate_link_opened', array('tenant_id' => (int) $tenant['id']));
            $value = $tenant['id'] . '.' . hash_hmac('sha256', (string) $tenant['id'], (string) $this->config->item('encryption_key'));
            setcookie('db_affiliate', $value, time() + (30 * 86400), '/', '', !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', true);
        } else {
            $this->session->set_flashdata('affiliate_preview_notice', 'Preview only — subscribe to activate this storefront for customers.');
        }
        redirect('/', 'location', 302);
    }
}

