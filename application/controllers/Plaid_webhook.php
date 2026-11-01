<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Plaid_webhook - receives the result of a buyer's ID + selfie check.
 *
 * Webhook address to give Plaid:  https://www.diamondbayou.com/plaid_webhook/receive
 *
 * Every message is checked to really come from Plaid (signed, fresh, body unchanged) before anything happens.
 *   success  + name on the ID matches the name on the card/order  -> the card is charged, order released
 *   success  + name does NOT match                                -> stays on hold, staff are emailed to decide
 *   failed / expired / cancelled                                  -> new link emailed (up to 3 tries), then locked for staff
 *   pending_review                                                -> stays on hold, staff are emailed
 * Does nothing (404) until application/config/plaid_keys.php exists and is enabled.
 */
class Plaid_webhook extends CI_Controller
{
    const MAX_ATTEMPTS = 3;

    public function receive()
    {
        $this->load->library('plaid_idv');
        if (!$this->plaid_idv->enabled()) {
            show_404();
            return;
        }
        $raw = file_get_contents('php://input');
        $jwt = isset($_SERVER['HTTP_PLAID_VERIFICATION']) ? $_SERVER['HTTP_PLAID_VERIFICATION'] : '';
        if (!$this->plaid_idv->verify_webhook($raw, $jwt)) {
            log_message('error', 'PLAID_WEBHOOK_REJECTED: signature check failed');
            $this->respond(401, 'invalid signature');
            return;
        }
        $payload = json_decode($raw, true);
        if (!is_array($payload) || ($payload['webhook_type'] ?? '') !== 'IDENTITY_VERIFICATION'
            || ($payload['webhook_code'] ?? '') !== 'STATUS_UPDATED' || empty($payload['identity_verification_id'])) {
            $this->respond(200, 'ignored');
            return;
        }
        try {
            $this->process_session($payload['identity_verification_id']);
        } catch (\Exception $e) {
            log_message('error', 'PLAID_WEBHOOK_FAILED: ' . $e->getMessage());
            $this->respond(500, 'error'); // Plaid retries
            return;
        }
        $this->respond(200, 'ok');
    }

    private function respond($code, $text)
    {
        $this->output->set_status_header($code)->set_content_type('application/json')->set_output(json_encode(array('status' => $text)));
    }

    private function process_session($sessionId)
    {
        $this->load->model('Shoppingbasketmodel');
        $table = $this->config->item('table_perfix') . 'order';
        $order = $this->db->get_where($table, array('plaid_idv_session_id' => $sessionId), 1)->row_array();
        if (!$order || (int) $order['fraud_hold'] !== 1) {
            return; // unknown session, or the order was already decided by staff
        }
        $orderNo = $order['orders_id'];
        $s = $this->plaid_idv->get_session($sessionId);
        $idName = trim($s['first'] . ' ' . $s['last']);

        if ($s['status'] === 'success') {
            if ($this->plaid_idv->names_match($s['first'], $s['last'], $this->expected_names($order))) {
                $this->db->update($table, array('verified_legal_name' => $idName), array('id' => $order['id']));
                $order['verified_legal_name'] = $idName;
                list($ok, $msg) = $this->Shoppingbasketmodel->captureHeldOrder($order, 'Plaid ID check (name on ID: ' . $idName . ')');
                if (!$ok) {
                    $this->Shoppingbasketmodel->addFraudNote($orderNo, 'ID passed but the card could not be charged automatically: ' . $msg);
                    $this->alert_staff($order, 'ID passed but the charge failed: ' . $msg);
                }
            } else {
                $this->db->update($table, array('id_verification_status' => 'MISMATCH', 'verified_legal_name' => $idName), array('id' => $order['id']));
                $this->Shoppingbasketmodel->addFraudNote($orderNo, 'ID passed but the NAME DOES NOT MATCH. Name on ID: "' . $idName . '". Expected one of: ' . implode(' | ', $this->expected_names($order)) . '. Staff decision needed.');
                $this->alert_staff($order, 'ID check passed but the name on the ID ("' . $idName . '") does not match the name on the order or card. Please review and decide (Verify & Capture, or Release).');
            }
        } elseif (in_array($s['status'], array('failed', 'expired', 'canceled'), true)) {
            $attempts = (int) $order['verification_attempts'] + 1;
            $this->db->update($table, array('verification_attempts' => $attempts, 'id_verification_status' => 'FAILED'), array('id' => $order['id']));
            $this->Shoppingbasketmodel->addFraudNote($orderNo, 'Plaid ID check ' . $s['status'] . ' (attempt ' . $attempts . ' of ' . self::MAX_ATTEMPTS . ').');
            if ($attempts < self::MAX_ATTEMPTS) {
                $this->Shoppingbasketmodel->startIdCheck($orderNo); // fresh link by email
            } else {
                $this->db->update($table, array('id_verification_status' => 'LOCKED'), array('id' => $order['id']));
                $this->Shoppingbasketmodel->addFraudNote($orderNo, 'MAX ATTEMPTS REACHED - locked for staff review.');
                $this->alert_staff($order, 'The buyer failed the ID check ' . self::MAX_ATTEMPTS . ' times. The order is locked: please call the buyer, then Verify & Capture or Release.');
                $cust = $this->db->get_where($this->config->item('table_perfix') . 'customerinfo', array('id' => $order['customerid']), 1)->row_array();
                if (!empty($cust['email'])) {
                    fraud_send_mail($cust['email'], 'Diamond Bayou order #' . $orderNo . ': we need to speak with you',
                        '<p>We were unable to complete the automatic identity check for your order #' . (int) $orderNo . '. Your card has <strong>not</strong> been charged. '
                        . 'Please reply to this email or call us so a team member can help you finish the verification.</p>');
                }
            }
        } elseif ($s['status'] === 'pending_review') {
            $this->Shoppingbasketmodel->addFraudNote($orderNo, 'Plaid flagged this ID check for manual review.');
            $this->alert_staff($order, 'Plaid flagged this buyer\'s ID check for manual review. Please look at it in the Plaid dashboard before charging.');
        }
    }

    /** The names the ID may match: the name typed on the card, and the billing name on the order. */
    private function expected_names($order)
    {
        $names = array();
        $cust = $this->db->get_where($this->config->item('table_perfix') . 'customerinfo', array('id' => $order['customerid']), 1)->row_array();
        if ($cust) {
            $names[] = trim($cust['billing_fname'] . ' ' . $cust['billing_lname']);
            $names[] = trim($cust['fname'] . ' ' . $cust['lname']);
        }
        try {
            if (!empty($order['stripe_payment_intent_id'])) {
                $keys = stripe_keys_for_mode($order['stripe_mode']);
                if ($keys) {
                    require_once APPPATH . 'third_party/stripe/init.php';
                    \Stripe\Stripe::setApiKey($keys['secret']);
                    $pi = \Stripe\PaymentIntent::retrieve(array('id' => $order['stripe_payment_intent_id'], 'expand' => array('latest_charge')));
                    if (is_object($pi->latest_charge) && !empty($pi->latest_charge->billing_details->name)) {
                        $names[] = $pi->latest_charge->billing_details->name;
                    }
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'PLAID_EXPECTED_NAMES_STRIPE: ' . $e->getMessage());
        }
        return array_values(array_filter(array_map('trim', $names)));
    }

    private function alert_staff($order, $text)
    {
        fraud_send_mail(FRAUD_ADMIN_EMAIL, 'ID check needs a decision: order #' . $order['orders_id'],
            '<p>' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</p><p><a href="' . htmlspecialchars(SITE_URL . 'admin/getorderdetail_view/' . (int) $order['id'], ENT_QUOTES, 'UTF-8') . '">Open the order</a></p>');
    }
}
