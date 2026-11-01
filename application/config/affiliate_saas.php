<?php defined('BASEPATH') OR exit('No direct script access allowed');

$config['affiliate_saas_monthly_cents'] = 4999;
$config['affiliate_saas_currency'] = 'usd';
$config['affiliate_saas_cookie_days'] = 30;
$config['affiliate_saas_default_commission_percent'] = 10.00;
$config['affiliate_saas_webhook_secret'] = getenv('STRIPE_AFFILIATE_WEBHOOK_SECRET') ?: '';

