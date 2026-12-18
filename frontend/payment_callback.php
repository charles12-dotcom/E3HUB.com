<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../components/connect.php';
require_once '../components/payment_helpers.php';

if (!isset($_COOKIE['user_id']) || empty($_COOKIE['user_id'])) {
    header('Location: login.php');
    exit();
}

$gateway = strtolower(trim($_GET['gateway'] ?? ''));

if ($gateway === 'paystack') {
    $reference = trim($_GET['reference'] ?? $_GET['trxref'] ?? '');
    if ($reference === '') {
        $_SESSION['payment_error'] = 'Missing Paystack transaction reference.';
        header('Location: checkout.php');
        exit();
    }

    if (!empty($_SESSION['processed_refs'][$reference])) {
        header('Location: orders.php');
        exit();
    }

    $pending = $_SESSION['pending_checkout'][$reference] ?? null;
    if (!$pending || ($pending['gateway'] ?? '') !== 'paystack') {
        $_SESSION['payment_error'] = 'Checkout session expired or invalid for reference: ' . $reference;
        header('Location: checkout.php');
        exit();
    }

    $verified = paystack_verify_transaction($reference);
    if (!$verified['ok']) {
        $_SESSION['payment_error'] = $verified['error'];
        header('Location: checkout.php');
        exit();
    }

    $expectedMinor = (int)round(((float)$pending['total']) * 100);
    if ($verified['amount_minor'] < $expectedMinor) {
        $_SESSION['payment_error'] = 'Paystack payment amount mismatch. Please contact support.';
        header('Location: checkout.php');
        exit();
    }

    $result = create_orders_from_checkout(
        $conn,
        $pending['user_id'],
        $pending['customer'],
        $pending['items'],
        'paystack',
        $verified['reference'],
        'paid',
        (bool)$pending['clear_cart']
    );

    if (!$result['ok']) {
        $_SESSION['payment_error'] = $result['error'];
        header('Location: checkout.php');
        exit();
    }

    $_SESSION['processed_refs'][$reference] = true;
    unset($_SESSION['pending_checkout'][$reference]);
    $_SESSION['payment_success'] = 'Paystack payment verified! Your order has been confirmed.';
    header('Location: orders.php');
    exit();
}

if ($gateway === 'stripe') {
    $sessionId = trim($_GET['session_id'] ?? '');
    if ($sessionId === '') {
        $_SESSION['payment_error'] = 'Missing Stripe Checkout session ID.';
        header('Location: checkout.php');
        exit();
    }

    $verified = stripe_retrieve_checkout_session($sessionId);
    if (!$verified['ok']) {
        $_SESSION['payment_error'] = $verified['error'];
        header('Location: checkout.php');
        exit();
    }

    $reference = $verified['client_reference_id'];
    if ($reference === '') {
        $_SESSION['payment_error'] = 'Missing order reference on Stripe session.';
        header('Location: checkout.php');
        exit();
    }

    if (!empty($_SESSION['processed_refs'][$reference])) {
        header('Location: orders.php');
        exit();
    }

    $pending = $_SESSION['pending_checkout'][$reference] ?? null;
    if (!$pending || ($pending['gateway'] ?? '') !== 'stripe') {
        $_SESSION['payment_error'] = 'Checkout session expired or invalid for Stripe payment.';
        header('Location: checkout.php');
        exit();
    }

    $expectedMinor = (int)round(((float)$pending['total']) * 100);
    if ($verified['amount_total'] < $expectedMinor) {
        $_SESSION['payment_error'] = 'Stripe payment amount mismatch. Please contact support.';
        header('Location: checkout.php');
        exit();
    }

    $result = create_orders_from_checkout(
        $conn,
        $pending['user_id'],
        $pending['customer'],
        $pending['items'],
        'stripe',
        $verified['payment_intent'],
        'paid',
        (bool)$pending['clear_cart']
    );

    if (!$result['ok']) {
        $_SESSION['payment_error'] = $result['error'];
        header('Location: checkout.php');
        exit();
    }

    $_SESSION['processed_refs'][$reference] = true;
    unset($_SESSION['pending_checkout'][$reference]);
    $_SESSION['payment_success'] = 'Stripe payment verified! Your order has been confirmed.';
    header('Location: orders.php');
    exit();
}

$_SESSION['payment_error'] = 'Unknown payment gateway callback.';
header('Location: checkout.php');
exit();
