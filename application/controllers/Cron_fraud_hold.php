<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Cron_fraud_hold
 *
 * Daily housekeeping for card orders waiting for the ID check (fraud_hold = 1):
 *   - day 3: friendly reminder to the buyer
 *   - day 5: final warning to the buyer
 *   - day FRAUD_HOLD_DAYS (6): the card authorization is cancelled (nothing is charged) and the order is closed,
 *     because card authorizations expire after about 7 days
 *   - emails a summary to the store every run
 *
 * Run from the app root (cPanel > Cron Jobs, once a day, e.g. 1:00 AM):
 *   php /home/diabayou/public_html/index.php cron_fraud_hold run
 *
 * Safety net, every 30 minutes (finds buyers who paid but closed the browser before the order was saved):
 *   php /home/diabayou/public_html/index.php cron_fraud_hold reconcile
 */
class Cron_fraud_hold extends CI_Controller
{
    public function index()
    {
        $this->run();
    }

    public function run()
    {
        if (!is_cli()) {
            show_404();
            return;
        }
        $this->load->model('Shoppingbasketmodel');
        if (!$this->Shoppingbasketmodel->fraudColumnsReady()) {
            echo "fraud-protection columns missing - run scripts/add_fraud_hold_columns.sql first\n";
            return;
        }
        require_once APPPATH . 'third_party/stripe/init.php';

        $prefix = $this->config->item('table_perfix');
        $orders = $this->db->query(
            "SELECT o.*, TIMESTAMPDIFF(HOUR, o.hold_started, NOW()) / 24 AS age_days, c.email AS cust_email, c.fname AS cust_fname, c.lname AS cust_lname
               FROM {$prefix}order o LEFT JOIN {$prefix}customerinfo c ON c.id = o.customerid
              WHERE o.fraud_hold = 1 ORDER BY o.hold_started ASC"
        )->result_array();

        $contact = defined('CONTACT_NO') ? CONTACT_NO : '';
        $cancelled = array();
        $stillHeld = array();
        $reminded = 0;

        foreach ($orders as $o) {
            $age = (float) $o['age_days']; // measured by the database clock, so PHP/MySQL time-zone differences cannot matter
            $orderNo = $o['orders_id'];
            $name = trim($o['cust_fname'] . ' ' . $o['cust_lname']);

            if ($age >= FRAUD_HOLD_DAYS) {
                list($ok, $msg) = $this->Shoppingbasketmodel->cancelHeldOrder($o, 'daily script', 'EXPIRED', 'Cancelled - ID check timed out',
                    'AUTO-CANCELLED: ID check not completed within ' . FRAUD_HOLD_DAYS . ' days.');
                if ($ok) {
                    $cancelled[] = $o;
                } else {
                    $stillHeld[] = $o + array('_note' => 'AUTO-CANCEL FAILED - ' . $msg);
                }
                continue;
            }

            if ($age >= 5 && (int) $o['hold_reminders'] < 2) {
                fraud_send_mail($o['cust_email'], 'Final notice: Diamond Bayou order #' . $orderNo,
                    '<p>Hello ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ',</p>'
                    . '<p>Your order #' . (int) $orderNo . ' is still waiting for identity verification and will be <strong>automatically cancelled within 24 hours</strong> '
                    . '(your card will not be charged). Please reply to this email' . ($contact ? ' or call ' . htmlspecialchars($contact, ENT_QUOTES, 'UTF-8') : '') . ' so we can complete the check.</p>');
                $this->db->update($prefix . 'order', array('hold_reminders' => 2), array('id' => $o['id']));
                $reminded++;
            } elseif ($age >= 3 && (int) $o['hold_reminders'] < 1) {
                fraud_send_mail($o['cust_email'], 'Reminder: Diamond Bayou order #' . $orderNo,
                    '<p>Hello ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ',</p>'
                    . '<p>Your order #' . (int) $orderNo . ' is reserved for you but still needs a quick identity check before your card is charged and the order ships. '
                    . 'Please reply to this email' . ($contact ? ' or call ' . htmlspecialchars($contact, ENT_QUOTES, 'UTF-8') : '') . '.</p>'
                    . '<p>Your order will ship via USPS Registered Mail to your nearest post office; bring a government photo ID that matches the name on the order.</p>');
                $this->db->update($prefix . 'order', array('hold_reminders' => 1), array('id' => $o['id']));
                $reminded++;
            }
            $stillHeld[] = $o;
        }

        $this->send_summary($stillHeld, $cancelled, $reminded);
        echo 'Done. Still held: ' . count($stillHeld) . ', auto-cancelled: ' . count($cancelled) . ', reminders sent: ' . $reminded . "\n";
    }

    /**
     * Safety net. A buyer can pay (and pass 3D Secure) and then close the browser before the site records the order.
     * This finds card payments that Stripe has but the order does not, records them, and emails the store so a
     * person follows up with the buyer. Payments younger than 20 minutes are skipped: the buyer may still be
     * finishing the normal checkout.
     */
    public function reconcile()
    {
        if (!is_cli()) {
            show_404();
            return;
        }
        $this->load->model('Shoppingbasketmodel');
        if (!$this->Shoppingbasketmodel->fraudColumnsReady()) {
            echo "fraud-protection columns missing - run scripts/add_fraud_hold_columns.sql first\n";
            return;
        }
        require_once APPPATH . 'third_party/stripe/init.php';
        $prefix = $this->config->item('table_perfix');
        $orders = $this->db->query(
            "SELECT * FROM {$prefix}order
              WHERE stripe_payment_intent_id IS NOT NULL AND stripe_payment_intent_id <> ''
                AND payment_status <> 'PD' AND fraud_hold = 0 AND id_verification_status = 'NONE'
                AND orderdate >= (CURDATE() - INTERVAL 3 DAY)"
        )->result_array();

        $fixed = array();
        foreach ($orders as $o) {
            $keys = stripe_keys_for_mode($o['stripe_mode']);
            if (!$keys) {
                continue;
            }
            try {
                \Stripe\Stripe::setApiKey($keys['secret']);
                $pi = \Stripe\PaymentIntent::retrieve($o['stripe_payment_intent_id']);
            } catch (\Exception $e) {
                continue;
            }
            if (time() - (int) $pi->created < 20 * 60) {
                continue;
            }
            $amount = $pi->amount / 100;
            if ($pi->status === 'succeeded') {
                $this->Shoppingbasketmodel->markOrderPaid($o['orders_id'], $amount, $pi->id);
                $this->Shoppingbasketmodel->addFraudNote($o['orders_id'], 'RECONCILED: card payment of $' . number_format($amount, 2) . ' was found in Stripe but the order was never completed on the site (buyer probably closed the browser). Marked paid; no customer email was sent.');
                $fixed[] = array($o, 'charged $' . number_format($amount, 2) . ' - marked Paid');
            } elseif ($pi->status === 'requires_capture' && fraud_hold_required($amount)) {
                $this->Shoppingbasketmodel->markOrderOnHold($o['orders_id'], $amount, $pi->id, $keys['test'] ? 'test' : 'live');
                $this->Shoppingbasketmodel->addFraudNote($o['orders_id'], 'RECONCILED: card authorized in Stripe but the order was never completed on the site. Put on ID-check hold; no customer email was sent.');
                $fixed[] = array($o, 'authorized $' . number_format($amount, 2) . ' - put on ID-check hold');
            }
        }
        if ($fixed) {
            $h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
            $body = '<p>These orders were paid in Stripe but not completed on the website (the buyer probably closed the browser). '
                . 'The customer did <strong>not</strong> get a confirmation email. Please contact each buyer.</p><ul>';
            foreach ($fixed as $f) {
                $body .= '<li>Order #' . (int) $f[0]['orders_id'] . ': ' . $h($f[1]) . ' &ndash; <a href="' . $h(SITE_URL . 'admin/getorderdetail_view/' . (int) $f[0]['id']) . '">open</a></li>';
            }
            fraud_send_mail(FRAUD_ADMIN_EMAIL, 'Diamond Bayou: ' . count($fixed) . ' paid order(s) were not completed on the site', $body . '</ul>');
        }
        echo 'Reconcile done. Orders fixed: ' . count($fixed) . "\n";
    }

    private function send_summary($held, $cancelled, $reminded)
    {
        $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
        $body = '<h3>Daily ID-check summary &ndash; ' . date('Y-m-d') . '</h3>';
        $body .= '<p><strong>Auto-cancelled today (' . FRAUD_HOLD_DAYS . '-day timeout):</strong> ' . count($cancelled) . '<br>'
            . '<strong>Reminders sent to buyers:</strong> ' . (int) $reminded . '</p>';
        $body .= '<h4>Orders waiting for ID verification (action needed)</h4>';
        if (!$held) {
            $body .= '<p>None. All clear.</p>';
        } else {
            $body .= '<table cellpadding="6" style="border-collapse:collapse;border:1px solid #ccc;"><tr><th>Order</th><th>Buyer</th><th>Amount</th><th>Day</th><th>Open</th></tr>';
            foreach ($held as $o) {
                $day = floor((float) $o['age_days']);
                $body .= '<tr><td>#' . (int) $o['orders_id'] . '</td><td>' . $h(trim($o['cust_fname'] . ' ' . $o['cust_lname'])) . '<br>' . $h($o['cust_email']) . '</td>'
                    . '<td>$' . number_format((float) $o['totalprice'], 2) . '</td><td>' . (int) $day . ' of ' . FRAUD_HOLD_DAYS . '</td>'
                    . '<td><a href="' . $h(SITE_URL . 'admin/getorderdetail_view/' . (int) $o['id']) . '">Order page</a>'
                    . (isset($o['_note']) ? '<br><strong>' . $h($o['_note']) . '</strong>' : '') . '</td></tr>';
            }
            $body .= '</table>';
        }
        fraud_send_mail(FRAUD_ADMIN_EMAIL, 'Diamond Bayou: daily ID-check summary (' . count($held) . ' waiting)', $body);
    }
}
