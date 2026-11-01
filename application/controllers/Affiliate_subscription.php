<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Affiliate_subscription extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('AffiliateSaasModel', 'saas');
        $this->load->helper(array('url', 'site_common_func'));
        $this->config->load('affiliate_saas');
    }

    private function stripe()
    {
        // Keep affiliate subscriptions in Stripe test mode until launch QA is complete.
        // Main store payments are unaffected; switch this one value to 'live' at launch.
        $keys = stripe_keys_for_mode('test');
        if (!$keys) show_error('Stripe keys are not configured.', 503);
        require_once APPPATH . 'third_party/stripe/init.php';
        \Stripe\Stripe::setApiKey($keys['secret']);
        return $keys;
    }

    private function retailerId()
    {
        return (int) $this->session->userdata('wh_user_id');
    }

    public function checkout($retailerId = 0)
    {
        $retailerId = (int) $retailerId ?: $this->retailerId();
        if (!$retailerId) redirect('affiliate/account_signin');
        if (!$this->saas->ready()) show_error('Affiliate SaaS tables missing. Run scripts/affiliate_saas.sql.', 503);
        $tenant = $this->saas->ensureTenant($retailerId);
        if (!$tenant) show_404();
        $this->saas->trackEvent('subscription_checkout_started', array('tenant_id' => $tenant['id'], 'retailer_id' => $retailerId,
            'amount' => ((int) $this->config->item('affiliate_saas_monthly_cents')) / 100));
        $retailer = $this->db->get_where('dev_retailerlist', array('id' => $retailerId), 1)->row_array();
        $this->stripe();
        $params = array(
            'mode' => 'subscription',
            'line_items' => array(array('quantity' => 1, 'price_data' => array(
                'currency' => $this->config->item('affiliate_saas_currency'),
                'unit_amount' => (int) $this->config->item('affiliate_saas_monthly_cents'),
                'recurring' => array('interval' => 'month'),
                'product_data' => array('name' => 'Diamond Bayou White-Label Jewelry Store')
            ))),
            'success_url' => site_url('affiliate/subscription/success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => site_url('affiliate/subscription'),
            'client_reference_id' => (string) $tenant['id'],
            'metadata' => array('tenant_id' => (string) $tenant['id'], 'retailer_id' => (string) $retailerId),
            'subscription_data' => array('metadata' => array('tenant_id' => (string) $tenant['id']))
        );
        if (!empty($retailer['email']) && filter_var($retailer['email'], FILTER_VALIDATE_EMAIL)) {
            $params['customer_email'] = $retailer['email'];
        }
        try {
            $session = \Stripe\Checkout\Session::create($params);
        } catch (Exception $e) {
            log_message('error', 'AFFILIATE_STRIPE_CHECKOUT: ' . $e->getMessage());
            show_error('Stripe checkout could not start: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'), 503);
            return;
        }
        redirect($session->url, 'location', 303);
    }

    public function success()
    {
        $id = trim((string) $this->input->get('session_id', true));
        if ($id !== '') {
            $this->stripe();
            $session = \Stripe\Checkout\Session::retrieve($id);
            $tenantId = (int) $session->client_reference_id;
            if ($tenantId && $session->payment_status === 'paid') {
                $this->saas->updateById($tenantId, array('status' => 'active', 'stripe_customer_id' => (string) $session->customer,
                    'stripe_subscription_id' => (string) $session->subscription, 'current_period_end' => null));
                $this->saas->trackEvent('subscription_activated', array('tenant_id' => $tenantId));
            }
        }
        redirect('affiliate/subscription');
    }

    public function index()
    {
        if (!$this->retailerId()) redirect('affiliate/account_signin');
        if (!$this->saas->ready()) show_error('Affiliate SaaS tables missing. Run scripts/affiliate_saas.sql.', 503);
        $data['tenant'] = $this->saas->ensureTenant($this->retailerId());
        $data['commissions'] = $this->saas->commissions($data['tenant']['id']);
        $data['title'] = 'Affiliate Store Dashboard | Diamond Bayou';
        $output = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $this->load->view('affiliate/subscription_dashboard', $data, true);
        $output .= $this->load->view('cover_pages/include/footer', $data, true);
        $this->output->set_output($output);
    }

    public function portal()
    {
        if (!$this->retailerId()) redirect('affiliate/account_signin');
        $tenant = $this->saas->tenantByRetailer($this->retailerId());
        if (!$tenant || empty($tenant['stripe_customer_id'])) redirect('affiliate/subscription/checkout');
        $this->stripe();
        $portal = \Stripe\BillingPortal\Session::create(array('customer' => $tenant['stripe_customer_id'],
            'return_url' => site_url('affiliate/subscription')));
        redirect($portal->url, 'location', 303);
    }

    public function domain()
    {
        if (!$this->retailerId()) redirect('affiliate/account_signin');
        $tenant = $this->saas->tenantByRetailer($this->retailerId());
        if (!$tenant) show_404();
        list($ok, $message) = $this->saas->setDomain($tenant['id'], $this->input->post('custom_domain', true));
        $this->session->set_flashdata($ok ? 'success' : 'error', $message);
        redirect('affiliate/subscription');
    }

    public function webhook()
    {
        $secret = (string) $this->config->item('affiliate_saas_webhook_secret');
        if ($secret === '') { $this->output->set_status_header(503); return; }
        $this->stripe();
        try {
            $event = \Stripe\Webhook::constructEvent(file_get_contents('php://input'), $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '', $secret);
            $object = $event->data->object;
            if ($event->type === 'checkout.session.completed') {
                $tenantId = (int) $object->client_reference_id;
                $this->saas->updateById($tenantId, array('status' => 'active', 'stripe_customer_id' => (string) $object->customer,
                    'stripe_subscription_id' => (string) $object->subscription));
                $this->saas->trackEvent('subscription_activated', array('tenant_id' => $tenantId,
                    'metadata' => array('stripe_event' => (string) $event->id)));
            } elseif (in_array($event->type, array('customer.subscription.updated', 'customer.subscription.deleted'), true)) {
                $active = in_array((string) $object->status, array('active', 'trialing'), true);
                $this->saas->updateByCustomer((string) $object->customer, array('status' => $active ? 'active' : 'suspended',
                    'stripe_subscription_id' => (string) $object->id,
                    'current_period_end' => !empty($object->current_period_end) ? date('Y-m-d H:i:s', $object->current_period_end) : null));
                $tenant = $this->saas->tenantByRetailer((int) $this->retailerId());
                if (!$tenant) $tenant = $this->db->get_where('dev_affiliate_tenants', array('stripe_customer_id' => (string) $object->customer), 1)->row_array();
                if ($tenant) $this->saas->trackEvent('subscription_status_changed', array('tenant_id' => $tenant['id'],
                    'metadata' => array('status' => (string) $object->status, 'stripe_event' => (string) $event->id)));
            } elseif ($event->type === 'invoice.payment_failed') {
                $this->saas->updateByCustomer((string) $object->customer, array('status' => 'past_due'));
                $tenant = $this->db->get_where('dev_affiliate_tenants', array('stripe_customer_id' => (string) $object->customer), 1)->row_array();
                if ($tenant) $this->saas->trackEvent('subscription_payment_failed', array('tenant_id' => $tenant['id'],
                    'amount' => !empty($object->amount_due) ? ((int) $object->amount_due / 100) : null,
                    'metadata' => array('stripe_event' => (string) $event->id)));
            }
            $this->output->set_status_header(200);
        } catch (Exception $e) {
            log_message('error', 'AFFILIATE_STRIPE_WEBHOOK: ' . $e->getMessage());
            $this->output->set_status_header(400);
        }
    }
}

