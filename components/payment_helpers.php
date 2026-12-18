<?php
/**
 * Paystack & Stripe Payment Gateway Helpers for E3HUB
 */

$paymentConfigPath = __DIR__ . '/payment_config.php';
if (file_exists($paymentConfigPath)) {
    require_once $paymentConfigPath;
} else {
    require_once __DIR__ . '/payment_config.example.php';
}

/**
 * Build the current site base URL (e.g., http://localhost/E3HUB.com/frontend).
 */
function payment_base_url(): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/frontend/checkout.php')), '/');
    return $scheme . '://' . $host . $dir;
}

/**
 * Execute an HTTP request using cURL and decode JSON response.
 *
 * @return array{ok: bool, status: int, data: array, error: string}
 */
function payment_http_request(string $url, string $method = 'GET', array $headers = [], ?string $body = null): array
{
    if (!function_exists('curl_init')) {
        return [
            'ok' => false,
            'status' => 0,
            'data' => [],
            'error' => 'PHP cURL extension is not enabled on this server.',
        ];
    }

    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_HTTPHEADER => $headers,
    ];

    if (strtoupper($method) === 'POST') {
        $opts[CURLOPT_POST] = true;
        if ($body !== null) {
            $opts[CURLOPT_POSTFIELDS] = $body;
        }
    }

    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $curlErr = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false) {
        return [
            'ok' => false,
            'status' => $httpCode,
            'data' => [],
            'error' => $curlErr ?: 'Network error while contacting payment gateway.',
        ];
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        $decoded = ['raw' => $raw];
    }

    return [
        'ok' => $httpCode >= 200 && $httpCode < 300,
        'status' => $httpCode,
        'data' => $decoded,
        'error' => $decoded['message'] ?? $decoded['error']['message'] ?? '',
    ];
}

/**
 * Check whether a gateway secret key looks configured (not a placeholder).
 */
function payment_is_key_configured(string $key): bool
{
    return $key !== '' && strpos($key, 'replace_with_your') === false;
}

/**
 * Initialize a Paystack transaction and return authorization URL + reference.
 */
function paystack_initialize_transaction(string $email, float $amountMajor, string $reference, string $callbackUrl, array $metadata = []): array
{
    if (!payment_is_key_configured(PAYSTACK_SECRET_KEY)) {
        return ['ok' => false, 'error' => 'Paystack API keys are not configured in components/payment_config.php.'];
    }

    $payload = [
        'email' => $email,
        'amount' => (int)round($amountMajor * 100), // minor units (kobo / cents)
        'currency' => PAYSTACK_CURRENCY,
        'reference' => $reference,
        'callback_url' => $callbackUrl,
        'metadata' => $metadata,
    ];

    $res = payment_http_request(
        'https://api.paystack.co/transaction/initialize',
        'POST',
        [
            'Authorization: Bearer ' . PAYSTACK_SECRET_KEY,
            'Content-Type: application/json',
        ],
        json_encode($payload)
    );

    if (!$res['ok'] || empty($res['data']['status']) || empty($res['data']['data']['authorization_url'])) {
        return [
            'ok' => false,
            'error' => $res['error'] ?: 'Unable to initialize Paystack payment.',
        ];
    }

    return [
        'ok' => true,
        'authorization_url' => $res['data']['data']['authorization_url'],
        'reference' => $res['data']['data']['reference'] ?? $reference,
    ];
}

/**
 * Verify a Paystack transaction server-side by reference.
 */
function paystack_verify_transaction(string $reference): array
{
    if (!payment_is_key_configured(PAYSTACK_SECRET_KEY)) {
        return ['ok' => false, 'error' => 'Paystack API keys are not configured.'];
    }

    $res = payment_http_request(
        'https://api.paystack.co/transaction/verify/' . rawurlencode($reference),
        'GET',
        ['Authorization: Bearer ' . PAYSTACK_SECRET_KEY]
    );

    if (!$res['ok'] || empty($res['data']['status']) || empty($res['data']['data'])) {
        return ['ok' => false, 'error' => $res['error'] ?: 'Paystack verification failed.'];
    }

    $tx = $res['data']['data'];
    if (($tx['status'] ?? '') !== 'success') {
        return ['ok' => false, 'error' => 'Paystack payment was not successful (status: ' . ($tx['status'] ?? 'unknown') . ').'];
    }

    return [
        'ok' => true,
        'amount_minor' => (int)($tx['amount'] ?? 0),
        'currency' => strtoupper((string)($tx['currency'] ?? '')),
        'reference' => (string)($tx['reference'] ?? $reference),
    ];
}

/**
 * Create a Stripe Hosted Checkout Session using form-encoded POST (no Composer SDK needed).
 */
function stripe_create_checkout_session(string $email, array $items, string $successUrl, string $cancelUrl, string $clientRefId): array
{
    if (!payment_is_key_configured(STRIPE_SECRET_KEY)) {
        return ['ok' => false, 'error' => 'Stripe API keys are not configured in components/payment_config.php.'];
    }

    $params = [
        'mode' => 'payment',
        'customer_email' => $email,
        'client_reference_id' => $clientRefId,
        'success_url' => $successUrl,
        'cancel_url' => $cancelUrl,
    ];

    foreach ($items as $idx => $item) {
        $unitAmount = (int)round(((float)$item['price']) * 100);
        $qty = max(1, (int)$item['qty']);
        $params["line_items[$idx][price_data][currency]"] = STRIPE_CURRENCY;
        $params["line_items[$idx][price_data][product_data][name]"] = (string)$item['name'];
        $params["line_items[$idx][price_data][unit_amount]"] = max(50, $unitAmount);
        $params["line_items[$idx][quantity]"] = $qty;
    }

    $res = payment_http_request(
        'https://api.stripe.com/v1/checkout/sessions',
        'POST',
        [
            'Authorization: Bearer ' . STRIPE_SECRET_KEY,
            'Content-Type: application/x-www-form-urlencoded',
        ],
        http_build_query($params)
    );

    if (!$res['ok'] || empty($res['data']['url']) || empty($res['data']['id'])) {
        return [
            'ok' => false,
            'error' => $res['error'] ?: 'Unable to create Stripe Checkout session.',
        ];
    }

    return [
        'ok' => true,
        'session_id' => $res['data']['id'],
        'checkout_url' => $res['data']['url'],
    ];
}

/**
 * Retrieve and verify a Stripe Checkout Session server-side.
 */
function stripe_retrieve_checkout_session(string $sessionId): array
{
    if (!payment_is_key_configured(STRIPE_SECRET_KEY)) {
        return ['ok' => false, 'error' => 'Stripe API keys are not configured.'];
    }

    $res = payment_http_request(
        'https://api.stripe.com/v1/checkout/sessions/' . rawurlencode($sessionId),
        'GET',
        ['Authorization: Bearer ' . STRIPE_SECRET_KEY]
    );

    if (!$res['ok'] || empty($res['data']['id'])) {
        return ['ok' => false, 'error' => $res['error'] ?: 'Stripe session verification failed.'];
    }

    $session = $res['data'];
    if (($session['payment_status'] ?? '') !== 'paid') {
        return ['ok' => false, 'error' => 'Stripe payment is not marked as paid.'];
    }

    return [
        'ok' => true,
        'session_id' => (string)$session['id'],
        'client_reference_id' => (string)($session['client_reference_id'] ?? ''),
        'amount_total' => (int)($session['amount_total'] ?? 0),
        'payment_intent' => (string)($session['payment_intent'] ?? $session['id']),
    ];
}

/**
 * Persist orders into the `orders` table (adapting to existing columns) and update stock/cart.
 *
 * @param PDO $conn
 * @param string $userId
 * @param array $customer ['name','number','email','address','address_type']
 * @param array $items list of ['product_id','seller_id','name','image','price','qty']
 * @param string $method 'paystack' | 'stripe' | 'cod'
 * @param string $paymentRef
 * @param string $paymentStatus 'paid' | 'pending'
 * @param bool $clearCart
 */
function create_orders_from_checkout(
    PDO $conn,
    string $userId,
    array $customer,
    array $items,
    string $method,
    string $paymentRef = '',
    string $paymentStatus = 'pending',
    bool $clearCart = true
): array {
    $columns = [];
    $colStmt = $conn->query("SHOW COLUMNS FROM `orders`");
    foreach ($colStmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
        $columns[$col['Field']] = $col;
    }

    $orderStatus = $paymentStatus === 'paid' ? 'confirmed' : 'in progress';
    $nowDate = date('Y-m-d H:i:s');
    $createdOrderIds = [];

    $conn->beginTransaction();
    try {
        foreach ($items as $item) {
            $orderId = function_exists('unique_id') ? unique_id() : bin2hex(random_bytes(10));
            $lineTotal = (float)$item['price'] * (int)$item['qty'];

            $row = [
                'user_id' => $userId,
                'seller_id' => $item['seller_id'] ?? '',
                'name' => $customer['name'],
                'number' => $customer['number'],
                'email' => $customer['email'],
                'address' => $customer['address'],
                'address_type' => $customer['address_type'] ?? 'home',
                'method' => $method,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'product_image' => $item['image'] ?? '',
                'price' => $lineTotal,
                'total_price' => $lineTotal,
                'qty' => (int)$item['qty'],
                'date' => $nowDate,
                'created_at' => $nowDate,
                'status' => $orderStatus,
                'payment_status' => $paymentStatus,
                'transaction_ref' => $paymentRef,
            ];

            // Include `id` unless `id` is auto_increment
            if (isset($columns['id']) && stripos((string)$columns['id']['Extra'], 'auto_increment') === false) {
                $row['id'] = $orderId;
            }

            $insertData = [];
            foreach ($row as $colName => $val) {
                if (isset($columns[$colName])) {
                    $insertData[$colName] = $val;
                }
            }

            $colSql = implode(', ', array_map(function ($c) { return "`$c`"; }, array_keys($insertData)));
            $placeholders = implode(', ', array_fill(0, count($insertData), '?'));
            $stmt = $conn->prepare("INSERT INTO `orders` ($colSql) VALUES ($placeholders)");
            $stmt->execute(array_values($insertData));

            $createdOrderIds[] = $insertData['id'] ?? $conn->lastInsertId();

            // Safely decrement product stock
            $stockStmt = $conn->prepare("UPDATE `products` SET stock = GREATEST(0, stock - ?) WHERE id = ?");
            $stockStmt->execute([(int)$item['qty'], $item['product_id']]);
        }

        if ($clearCart) {
            $clearStmt = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
            $clearStmt->execute([$userId]);
        }

        $conn->commit();
        return ['ok' => true, 'order_ids' => $createdOrderIds];
    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return ['ok' => false, 'error' => 'Failed to save order: ' . $e->getMessage()];
    }
}
