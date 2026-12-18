<?php
/**
 * Payment Gateway Configuration (Example)
 * Copy this file to components/payment_config.php and add your real test/live keys.
 * Do NOT commit components/payment_config.php to version control.
 */

if (!defined('PAYSTACK_PUBLIC_KEY')) {
    define('PAYSTACK_PUBLIC_KEY', getenv('PAYSTACK_PUBLIC_KEY') ?: 'pk_test_replace_with_your_paystack_public_key');
}
if (!defined('PAYSTACK_SECRET_KEY')) {
    define('PAYSTACK_SECRET_KEY', getenv('PAYSTACK_SECRET_KEY') ?: 'sk_test_replace_with_your_paystack_secret_key');
}
if (!defined('PAYSTACK_CURRENCY')) {
    // Supported by Paystack: NGN, GHS, ZAR, KES, USD (if enabled on your Paystack account)
    define('PAYSTACK_CURRENCY', getenv('PAYSTACK_CURRENCY') ?: 'NGN');
}

if (!defined('STRIPE_PUBLISHABLE_KEY')) {
    define('STRIPE_PUBLISHABLE_KEY', getenv('STRIPE_PUBLISHABLE_KEY') ?: 'pk_test_replace_with_your_stripe_publishable_key');
}
if (!defined('STRIPE_SECRET_KEY')) {
    define('STRIPE_SECRET_KEY', getenv('STRIPE_SECRET_KEY') ?: 'sk_test_replace_with_your_stripe_secret_key');
}
if (!defined('STRIPE_CURRENCY')) {
    define('STRIPE_CURRENCY', getenv('STRIPE_CURRENCY') ?: 'usd');
}
