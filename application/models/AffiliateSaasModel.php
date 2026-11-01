<?php defined('BASEPATH') OR exit('No direct script access allowed');

class AffiliateSaasModel extends CI_Model
{
    private $tenants = 'dev_affiliate_tenants';
    private $commissions = 'dev_affiliate_commissions';
    private $events = 'dev_affiliate_events';
    private $payouts = 'dev_affiliate_payouts';

    public function ready()
    {
        return $this->db->table_exists($this->tenants) && $this->db->table_exists($this->commissions);
    }

    public function tenantByRetailer($retailerId)
    {
        return $this->db->get_where($this->tenants, array('retailer_id' => (int) $retailerId), 1)->row_array();
    }

    public function tenantById($id)
    {
        return $this->db->get_where($this->tenants, array('id' => (int) $id), 1)->row_array();
    }

    public function tenantByDomain($host)
    {
        $host = strtolower(preg_replace('/:\d+$/', '', trim((string) $host)));
        $host = preg_replace('/^www\./', '', $host);
        if ($host === '') return null;
        $this->db->where('LOWER(custom_domain) =', $host);
        return $this->db->get($this->tenants, 1)->row_array();
    }

    public function ensureTenant($retailerId)
    {
        $existing = $this->tenantByRetailer($retailerId);
        if ($existing) return $existing;
        $retailer = $this->db->get_where('dev_retailerlist', array('id' => (int) $retailerId), 1)->row_array();
        if (!$retailer) return null;
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', !empty($retailer['user_name']) ? $retailer['user_name'] : 'store-' . $retailerId), '-'));
        if ($slug === '') $slug = 'store-' . $retailerId;
        $base = $slug; $n = 2;
        while ($this->db->where('store_slug', $slug)->count_all_results($this->tenants)) $slug = $base . '-' . $n++;
        $this->config->load('affiliate_saas');
        $this->db->insert($this->tenants, array(
            'retailer_id' => (int) $retailerId,
            'store_slug' => $slug,
            'status' => 'pending_payment',
            'commission_percent' => (float) $this->config->item('affiliate_saas_default_commission_percent'),
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')
        ));
        return $this->tenantById($this->db->insert_id());
    }

    public function updateById($id, $fields)
    {
        $fields['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update($this->tenants, $fields, array('id' => (int) $id));
    }

    public function updateByCustomer($customerId, $fields)
    {
        $fields['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update($this->tenants, $fields, array('stripe_customer_id' => (string) $customerId));
    }

    public function setDomain($tenantId, $domain)
    {
        $domain = strtolower(trim(preg_replace('#^https?://#i', '', (string) $domain)));
        $domain = preg_replace('#/.*$#', '', $domain);
        $domain = preg_replace('/:\d+$/', '', $domain);
        $domain = preg_replace('/^www\./', '', $domain);
        if ($domain !== '' && (!filter_var('http://' . $domain, FILTER_VALIDATE_URL) || strpos($domain, '.') === false)) {
            return array(false, 'Enter a valid domain, for example store.example.com.');
        }
        if ($domain !== '') {
            $duplicate = $this->db->where('custom_domain', $domain)->where('id !=', (int) $tenantId)->count_all_results($this->tenants);
            if ($duplicate) return array(false, 'That domain is already connected to another store.');
        }
        $this->updateById($tenantId, array('custom_domain' => $domain !== '' ? $domain : null));
        return array(true, 'Domain saved. Point its DNS to Diamond Bayou before launch.');
    }

    public function recordOrder($orderId, $orderTotal)
    {
        if (!$this->ready()) return false;
        $tenantId = (int) $this->session->userdata('affiliate_tenant_id');
        if (!$tenantId) return false;
        $tenant = $this->tenantById($tenantId);
        if (!$tenant || $tenant['status'] !== 'active') return false;
        $existing = $this->db->get_where($this->commissions, array('order_id' => (string) $orderId), 1)->row_array();
        $amount = round((float) $orderTotal * ((float) $tenant['commission_percent'] / 100), 2);
        $data = array('tenant_id' => $tenantId, 'order_id' => (string) $orderId,
            'order_total' => round((float) $orderTotal, 2), 'commission_percent' => (float) $tenant['commission_percent'],
            'commission_amount' => $amount, 'status' => 'pending', 'updated_at' => date('Y-m-d H:i:s'));
        if ($existing) return $this->db->update($this->commissions, $data, array('id' => $existing['id']));
        $data['created_at'] = date('Y-m-d H:i:s');
        $saved = $this->db->insert($this->commissions, $data);
        if ($saved) {
            $this->trackEvent('order_created', array('tenant_id' => $tenantId, 'order_id' => $orderId, 'amount' => $orderTotal));
        }
        return $saved;
    }

    public function commissions($tenantId)
    {
        return $this->db->order_by('id', 'DESC')->get_where($this->commissions, array('tenant_id' => (int) $tenantId))->result_array();
    }

    public function approveOrder($orderId)
    {
        if (!$this->ready()) return false;
        $commission = $this->db->get_where($this->commissions, array('order_id' => (string) $orderId), 1)->row_array();
        $updated = $this->db->update($this->commissions, array('status' => 'approved', 'updated_at' => date('Y-m-d H:i:s')),
            array('order_id' => (string) $orderId, 'status' => 'pending'));
        if ($updated && $commission) {
            $this->trackEvent('payment_confirmed', array('tenant_id' => $commission['tenant_id'], 'order_id' => $orderId,
                'amount' => $commission['order_total']));
        }
        return $updated;
    }

    public function trackEvent($eventType, $data = array())
    {
        if (!$this->db->table_exists($this->events)) return false;
        $tenantId = !empty($data['tenant_id']) ? (int) $data['tenant_id'] : (int) $this->session->userdata('affiliate_tenant_id');
        $tenant = $tenantId ? $this->tenantById($tenantId) : null;
        $path = isset($data['path']) ? (string) $data['path'] : (isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '');
        $metadata = isset($data['metadata']) && is_array($data['metadata']) ? $data['metadata'] : array();
        return $this->db->insert($this->events, array(
            'tenant_id' => $tenantId ?: null,
            'retailer_id' => !empty($data['retailer_id']) ? (int) $data['retailer_id'] : ($tenant ? (int) $tenant['retailer_id'] : null),
            'visitor_key' => substr(hash('sha256', session_id() . '|' . ($this->input->ip_address() ?: 'unknown')), 0, 64),
            'event_type' => substr((string) $eventType, 0, 50),
            'path' => substr($path, 0, 500),
            'order_id' => !empty($data['order_id']) ? substr((string) $data['order_id'], 0, 64) : null,
            'amount' => isset($data['amount']) ? round((float) $data['amount'], 2) : null,
            'metadata_json' => $metadata ? json_encode($metadata) : null,
            'ip_address' => substr((string) $this->input->ip_address(), 0, 45),
            'user_agent' => substr(isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '', 0, 255),
            'referrer' => substr(isset($_SERVER['HTTP_REFERER']) ? (string) $_SERVER['HTTP_REFERER'] : '', 0, 500),
            'created_at' => date('Y-m-d H:i:s')
        ));
    }

    public function adminOverview()
    {
        if (!$this->ready()) return array();
        $eventsJoin = $this->db->table_exists($this->events)
            ? ' LEFT JOIN (SELECT tenant_id, COUNT(*) activity_count, COUNT(DISTINCT visitor_key) unique_visitors, MAX(created_at) last_activity FROM dev_affiliate_events GROUP BY tenant_id) e ON e.tenant_id=t.id '
            : ' LEFT JOIN (SELECT NULL tenant_id, 0 activity_count, 0 unique_visitors, NULL last_activity) e ON 1=0 ';
        $sql = "SELECT r.id retailer_id, r.fname, r.lname, r.email, r.user_name, r.phone, r.save_date,
                t.id tenant_id, t.store_slug, t.custom_domain, t.status, t.commission_percent, t.current_period_end,
                COALESCE(c.orders_count,0) orders_count, COALESCE(c.sales_total,0) sales_total,
                COALESCE(c.pending_balance,0) pending_balance, COALESCE(c.approved_balance,0) approved_balance,
                COALESCE(c.paid_total,0) paid_total, COALESCE(e.activity_count,0) activity_count,
                COALESCE(e.unique_visitors,0) unique_visitors, e.last_activity
            FROM dev_retailerlist r
            LEFT JOIN dev_affiliate_tenants t ON t.retailer_id=r.id
            LEFT JOIN (SELECT tenant_id, COUNT(*) orders_count, SUM(order_total) sales_total,
                SUM(CASE WHEN status='pending' THEN commission_amount ELSE 0 END) pending_balance,
                SUM(CASE WHEN status='approved' THEN commission_amount ELSE 0 END) approved_balance,
                SUM(CASE WHEN status='paid' THEN commission_amount ELSE 0 END) paid_total
                FROM dev_affiliate_commissions GROUP BY tenant_id) c ON c.tenant_id=t.id" . $eventsJoin . "ORDER BY r.id DESC";
        return $this->db->query($sql)->result_array();
    }

    public function adminDetail($tenantId)
    {
        $tenantId = (int) $tenantId;
        $tenant = $this->db->query("SELECT t.*, r.fname, r.lname, r.email, r.user_name, r.phone, r.address, r.city, r.country, r.save_date
            FROM dev_affiliate_tenants t JOIN dev_retailerlist r ON r.id=t.retailer_id WHERE t.id=?", array($tenantId))->row_array();
        if (!$tenant) return null;
        $tenant['commissions'] = $this->db->order_by('id', 'DESC')->get_where($this->commissions, array('tenant_id' => $tenantId))->result_array();
        $tenant['events'] = $this->db->table_exists($this->events)
            ? $this->db->order_by('id', 'DESC')->limit(250)->get_where($this->events, array('tenant_id' => $tenantId))->result_array() : array();
        $tenant['payouts'] = $this->db->table_exists($this->payouts)
            ? $this->db->order_by('id', 'DESC')->get_where($this->payouts, array('tenant_id' => $tenantId))->result_array() : array();
        return $tenant;
    }

    public function payApprovedBalance($tenantId, $reference, $note, $adminId)
    {
        $tenantId = (int) $tenantId;
        if (!$tenantId || !$this->db->table_exists($this->payouts)) return array(false, 'Affiliate tracking tables are missing.');
        $row = $this->db->select_sum('commission_amount', 'amount')->get_where($this->commissions,
            array('tenant_id' => $tenantId, 'status' => 'approved'))->row_array();
        $amount = round((float) $row['amount'], 2);
        if ($amount <= 0) return array(false, 'No approved balance is available.');
        $this->db->trans_start();
        $this->db->insert($this->payouts, array('tenant_id' => $tenantId, 'amount' => $amount, 'currency' => 'USD',
            'reference' => substr(trim((string) $reference), 0, 190), 'note' => trim((string) $note), 'status' => 'paid',
            'paid_at' => date('Y-m-d H:i:s'), 'created_by' => (int) $adminId, 'created_at' => date('Y-m-d H:i:s')));
        $this->db->update($this->commissions, array('status' => 'paid', 'updated_at' => date('Y-m-d H:i:s')),
            array('tenant_id' => $tenantId, 'status' => 'approved'));
        $this->db->trans_complete();
        if (!$this->db->trans_status()) return array(false, 'Payout could not be saved.');
        $this->trackEvent('payout_paid', array('tenant_id' => $tenantId, 'amount' => $amount,
            'metadata' => array('reference' => substr(trim((string) $reference), 0, 190))));
        return array(true, 'Payout recorded: $' . number_format($amount, 2));
    }
}

