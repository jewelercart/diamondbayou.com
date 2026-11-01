<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');


function getAanalytiCodeDyanmicaly($analyticCode='', $heart_cate_id='') {
    $CI = & get_instance();
    $CI->load->model("adminsection_newmodel");
    
    $analytiCode = $CI->adminsection_newmodel->getAnalyticodeViaId($heart_cate_id);
    
    if( !empty($analytiCode) ) {
        $analytic_code = $analytiCode;
    } else if( isset($analyticCode) && !empty($analyticCode) ) {
        $analytic_code = $analyticCode;  /// content pages analytic code
    } else {
        $analytic_code = "(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                    (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
                    m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
                    })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

                    ga('create', 'UA-97246540-1', 'auto');
                    ga('send', 'pageview');";
    }
    return $analytic_code;
    
}

    function get_earing_measurement($measurement='') {
        $meas = explode('x', $measurement);
        $min_width = $meas[0] - 0.10;
        $max_width = $meas[0] + 0.10;
        $min_length = $meas[1] - 0.10;
        $max_length = $meas[1] + 0.10;

        $return['min_meas'] = $min_width . 'x' . $min_length . 'x' . $meas[2];
        $return['max_meas'] = $max_width . 'x' . $max_length . 'x' . $meas[2];
        
        return $return;
    }
    
    
    function footer_col_1(){
   
        $CI = & get_instance();
        $CI->load->model("Diamondmodel");
        $query = "SELECT `title`, `page_slug`, `footer_column`, `status`, `page_order`, `entry_date` FROM `content_man_page` WHERE `status` = 'Active' AND `footer_column` = 1";
        $footerDatas = $CI->Diamondmodel->query($query);
        
        $html_data = '';
        
        foreach($footerDatas as $footerData){
   
            
            echo ' <li><a href="/page/'.$footerData['page_slug'].'">'.$footerData['title'] .' </a></li>';
        }
    
    }
    
    
    function footer_col_2(){
        
        
        $CI = & get_instance();
        $CI->load->model("Diamondmodel");
        $query = "SELECT `title`, `page_slug`, `footer_column`, `status`, `page_order`, `entry_date` FROM `content_man_page` WHERE `status` = 'Active' AND `footer_column` = 2";
        $footerDatas = $CI->Diamondmodel->query($query);
        
        $html_data = '';
        
        foreach($footerDatas as $footerData){
   
            
            echo ' <li><a href="/page/'.$footerData['page_slug'].'">'.$footerData['title'] .' </a></li>';
        }
        
    }

if (!function_exists('stripe_keys')) {
    /**
     * Stripe keys for the current visitor.
     *
     * Everyone gets the live keys from constants.php. Only a logged-in customer whose email is
     * listed in application/config/stripe_test_keys.php (a file that exists only when someone
     * creates it on the server) gets Stripe TEST keys, so sandbox orders can be placed on the
     * live site without affecting real customers. Keys must start with pk_test_ / sk_test_.
     */
    function stripe_keys()
    {
        $keys = array('publishable' => STRIPE_PUBLISH_KEY, 'secret' => STRIPE_SECRET_KEY, 'test' => false);
        $file = APPPATH . 'config/stripe_test_keys.php';
        if (!is_file($file)) {
            return $keys;
        }
        $cfg = include $file;
        if (!is_array($cfg) || empty($cfg['publishable']) || empty($cfg['secret']) || empty($cfg['emails'])) {
            return $keys;
        }
        if (strpos($cfg['publishable'], 'pk_test_') !== 0 || strpos($cfg['secret'], 'sk_test_') !== 0) {
            return $keys;
        }
        $CI =& get_instance();
        $email = strtolower(trim((string) $CI->session->userdata('useremail')));
        $allowed = array_map('strtolower', array_map('trim', (array) $cfg['emails']));
        if ($email !== '' && in_array($email, $allowed, true)) {
            return array('publishable' => $cfg['publishable'], 'secret' => $cfg['secret'], 'test' => true);
        }
        return $keys;
    }
}

// ---------------------------------------------------------------------------------------------
// Fraud protection settings (card orders).
//   FRAUD_3DS_MIN_USD  - the card's bank must confirm the purchase (3D Secure) at or above this amount.
//   FRAUD_HOLD_MIN_USD - the card is only authorized (not charged) until our team verifies the buyer's ID.
//   FRAUD_HOLD_DAYS    - an unverified held order is released and cancelled after this many days
//                        (card authorizations expire after about 7 days).
// ---------------------------------------------------------------------------------------------
if (!defined('FRAUD_3DS_MIN_USD'))  { define('FRAUD_3DS_MIN_USD', 500); }
if (!defined('FRAUD_HOLD_MIN_USD')) { define('FRAUD_HOLD_MIN_USD', 2500); }
if (!defined('FRAUD_HOLD_DAYS'))    { define('FRAUD_HOLD_DAYS', 6); }
if (!defined('FRAUD_ADMIN_EMAIL'))  { define('FRAUD_ADMIN_EMAIL', 'jewelercart@gmail.com'); }

if (!function_exists('fraud_hold_required')) {
    /** True when a card order of this amount must wait for an ID check before the card is charged. */
    function fraud_hold_required($amount)
    {
        return (float) $amount >= (float) FRAUD_HOLD_MIN_USD;
    }
}

if (!function_exists('stripe_keys_for_mode')) {
    /**
     * Stripe keys for an order that was paid in 'live' or 'test' mode. Used by the admin and the
     * daily script, which have no customer session.
     */
    function stripe_keys_for_mode($mode)
    {
        if ($mode === 'test') {
            $file = APPPATH . 'config/stripe_test_keys.php';
            $cfg = is_file($file) ? include $file : array();
            if (is_array($cfg) && !empty($cfg['secret']) && strpos($cfg['secret'], 'sk_test_') === 0) {
                return array('publishable' => $cfg['publishable'], 'secret' => $cfg['secret'], 'test' => true);
            }
            return null;
        }
        return array('publishable' => STRIPE_PUBLISH_KEY, 'secret' => STRIPE_SECRET_KEY, 'test' => false);
    }
}

if (!function_exists('fraud_send_mail')) {
    /** Plain HTML email from the store's order address (used by the ID-check admin actions and the daily script). */
    function fraud_send_mail($to, $subject, $bodyHtml, $replyTo = '')
    {
        $to = trim((string) $to);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        $from = 'orders@diamondbayou.com';
        $replyHeader = filter_var($replyTo, FILTER_VALIDATE_EMAIL) ? $replyTo : 'Diamond Bayou <' . $from . '>';
        $headers = "Reply-To: " . $replyHeader . "\r\n"
            . "From: Diamond Bayou <" . $from . ">\r\n"
            . "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n";
        $html = '<html><body style="font-family:Arial,sans-serif;font-size:14px;color:#222;">' . $bodyHtml
            . '<p style="color:#777;font-size:12px;">Diamond Bayou &middot; 260 Peachtree St NW, Suite 2200, Atlanta, GA 30303</p></body></html>';
        if (strpos((string) SITE_URL, '.local') !== false) { // local testing only: save instead of sending
            $dir = APPPATH . 'logs/outbox/';
            if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
            @file_put_contents($dir . 'fraud-' . date('Ymd-His') . '-' . substr(md5($to . $subject), 0, 6) . '.html', '<!-- To: ' . $to . ' | Subject: ' . $subject . ' -->' . "\n" . $html);
        }
        return @mail($to, $subject, $html, $headers, '-f' . $from);
    }
}

if (!function_exists('store_form_mail')) {
    /**
     * Sends a website form to the store (or a customer copy) from the store's own address, with the
     * customer's address as Reply-To, so the mail is not rejected as spoofed. Same arguments as mail().
     * The old support@godstonediamonds.com copy address is dropped.
     */
    function store_form_mail($to, $subject, $message, $headers = '')
    {
        $headers = (string) $headers;
        $replyTo = '';
        if (preg_match('/Reply-To:\s*<?([A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+)/i', $headers, $m)) {
            $replyTo = $m[1];
        } elseif (preg_match('/From:[^<' . "\r\n" . ']*<?([A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+)/i', $headers, $m)) {
            $replyTo = $m[1];
        }
        $sent = false;
        foreach (preg_split('/[,;]+/', (string) $to) as $addr) {
            $addr = trim($addr);
            if ($addr === '' || stripos($addr, 'godstonediamonds.com') !== false) { continue; }
            if (fraud_send_mail($addr, $subject, $message, $replyTo)) { $sent = true; }
        }
        if (!$sent && trim((string) $to) === '') {
            $sent = fraud_send_mail('orders@diamondbayou.com', $subject, $message, $replyTo);
        }
        return $sent;
    }
}

if (!function_exists('delivery_window_range')) {
    /** Just the dates: 3 weeks from today - 4 weeks from today (US Eastern), e.g. 10/28/2026 - 11/4/2026. */
    function delivery_window_range()
    {
        $tz = new DateTimeZone('America/New_York');
        return (new DateTime('now', $tz))->modify('+21 days')->format('n/j/Y') . ' - ' . (new DateTime('now', $tz))->modify('+28 days')->format('n/j/Y');
    }
}

if (!function_exists('delivery_window_text')) {
    /**
     * "Order by 5pm EST today and receive between X - Y": X is 3 weeks from today, Y is 4 weeks from today
     * (every piece is made to order). Dates are US Eastern so they do not shift around midnight.
     */
    function delivery_window_text()
    {
        $tz = new DateTimeZone('America/New_York');
        $from = (new DateTime('now', $tz))->modify('+21 days')->format('n/j/Y');
        $to = (new DateTime('now', $tz))->modify('+28 days')->format('n/j/Y');
        return 'Order by 5pm EST today and receive between ' . $from . ' - ' . $to . ' (We are custom jewelers, all items are made to order)';
    }
}
