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

$user_id = $_COOKIE['user_id'];
$warning_msg = [];
$success_msg = [];
$error_msg = [];
$info_msg = [];

if (isset($_GET['payment']) && $_GET['payment'] === 'cancelled') {
    $warning_msg[] = 'Payment was cancelled. You can choose another method or try again.';
}

if (!empty($_SESSION['payment_error'])) {
    $error_msg[] = $_SESSION['payment_error'];
    unset($_SESSION['payment_error']);
}

// Fetch user profile for pre-filling fields
$user_stmt = $conn->prepare("SELECT * FROM `users` WHERE id = ? LIMIT 1");
$user_stmt->execute([$user_id]);
$user_profile = $user_stmt->fetch(PDO::FETCH_ASSOC) ?: [];

$get_id = trim($_GET['get_id'] ?? '');
$checkout_items = [];
$is_cart_checkout = true;

if ($get_id !== '') {
    $is_cart_checkout = false;
    $prod_stmt = $conn->prepare("SELECT id AS product_id, seller_id, name, image, price, stock FROM `products` WHERE id = ? AND status = 'active' LIMIT 1");
    $prod_stmt->execute([$get_id]);
    $prod = $prod_stmt->fetch(PDO::FETCH_ASSOC);
    if ($prod) {
        $checkout_items[] = [
            'product_id' => $prod['product_id'],
            'seller_id' => $prod['seller_id'] ?? '',
            'name' => $prod['name'],
            'image' => $prod['image'] ?? '',
            'price' => (float)$prod['price'],
            'qty' => 1,
            'stock' => (int)($prod['stock'] ?? 0),
        ];
    }
} else {
    $cart_stmt = $conn->prepare("SELECT c.product_id, c.quantity AS qty, p.seller_id, p.name, p.image, p.price, p.stock FROM `cart` c JOIN `products` p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.id DESC");
    $cart_stmt->execute([$user_id]);
    foreach ($cart_stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $checkout_items[] = [
            'product_id' => $row['product_id'],
            'seller_id' => $row['seller_id'] ?? '',
            'name' => $row['name'],
            'image' => $row['image'] ?? '',
            'price' => (float)$row['price'],
            'qty' => max(1, (int)$row['qty']),
            'stock' => (int)($row['stock'] ?? 0),
        ];
    }
}

$grand_total = 0.0;
foreach ($checkout_items as $item) {
    $grand_total += $item['price'] * $item['qty'];
}

// Handle Checkout Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    if (empty($checkout_items)) {
        $error_msg[] = 'Your checkout has no items.';
    } else {
        $name = clean_input($_POST['name'] ?? '');
        $number = clean_input($_POST['number'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $flat = clean_input($_POST['flat'] ?? '');
        $street = clean_input($_POST['street'] ?? '');
        $city = clean_input($_POST['city'] ?? '');
        $country = clean_input($_POST['country'] ?? '');
        $address_type = clean_input($_POST['address_type'] ?? 'home');
        $method = strtolower(clean_input($_POST['method'] ?? ''));

        $address_parts = array_filter([$flat, $street, $city, $country], function ($v) { return $v !== ''; });
        $full_address = implode(', ', $address_parts);

        if ($name === '' || $number === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $full_address === '') {
            $error_msg[] = 'Please fill in all required shipping and contact fields.';
        } elseif (!in_array($method, ['paystack', 'stripe', 'cod'], true)) {
            $error_msg[] = 'Please select a valid payment method.';
        } else {
            $customer = [
                'name' => $name,
                'number' => $number,
                'email' => $email,
                'address' => $full_address,
                'address_type' => $address_type,
            ];

            if ($method === 'cod') {
                $ref = 'COD-' . strtoupper(bin2hex(random_bytes(5)));
                $result = create_orders_from_checkout($conn, $user_id, $customer, $checkout_items, 'cod', $ref, 'pending', $is_cart_checkout);
                if ($result['ok']) {
                    $_SESSION['payment_success'] = 'Order placed successfully with Cash on Delivery!';
                    header('Location: orders.php');
                    exit();
                } else {
                    $error_msg[] = $result['error'];
                }
            } elseif ($method === 'paystack') {
                $reference = 'E3HUB-PS-' . strtoupper(bin2hex(random_bytes(6)));
                $_SESSION['pending_checkout'][$reference] = [
                    'user_id' => $user_id,
                    'customer' => $customer,
                    'items' => $checkout_items,
                    'total' => $grand_total,
                    'clear_cart' => $is_cart_checkout,
                    'gateway' => 'paystack',
                ];

                $callbackUrl = payment_base_url() . '/payment_callback.php?gateway=paystack';
                $init = paystack_initialize_transaction($email, $grand_total, $reference, $callbackUrl, [
                    'user_id' => $user_id,
                    'customer_name' => $name,
                ]);

                if ($init['ok']) {
                    header('Location: ' . $init['authorization_url']);
                    exit();
                } else {
                    unset($_SESSION['pending_checkout'][$reference]);
                    $error_msg[] = $init['error'];
                }
            } elseif ($method === 'stripe') {
                $reference = 'E3HUB-ST-' . strtoupper(bin2hex(random_bytes(6)));
                $_SESSION['pending_checkout'][$reference] = [
                    'user_id' => $user_id,
                    'customer' => $customer,
                    'items' => $checkout_items,
                    'total' => $grand_total,
                    'clear_cart' => $is_cart_checkout,
                    'gateway' => 'stripe',
                ];

                $baseUrl = payment_base_url();
                $successUrl = $baseUrl . '/payment_callback.php?gateway=stripe&session_id={CHECKOUT_SESSION_ID}';
                $cancelUrl = $baseUrl . '/checkout.php' . ($get_id !== '' ? '?get_id=' . urlencode($get_id) . '&payment=cancelled' : '?payment=cancelled');

                $session = stripe_create_checkout_session($email, $checkout_items, $successUrl, $cancelUrl, $reference);
                if ($session['ok']) {
                    header('Location: ' . $session['checkout_url']);
                    exit();
                } else {
                    unset($_SESSION['pending_checkout'][$reference]);
                    $error_msg[] = $session['error'];
                }
            }
        }
    }
}

$paystackReady = payment_is_key_configured(PAYSTACK_SECRET_KEY);
$stripeReady = payment_is_key_configured(STRIPE_SECRET_KEY);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Secure Checkout</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/user-style.css?v=4">
    <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
    <style>
        .checkout-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 2rem;
            max-width: 1200px;
            margin: 2rem auto 4rem;
            padding: 0 1.5rem;
        }
        @media (max-width: 900px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }
        .checkout-panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2rem;
        }
        .checkout-panel h2 {
            font-family: 'Fraunces', serif;
            margin: 0 0 1.25rem;
            font-size: 1.45rem;
            color: var(--paper);
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
        .form-field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1rem;
        }
        .form-field label {
            font-size: 0.85rem;
            color: var(--mute);
            font-weight: 600;
        }
        .form-field input,
        .form-field select {
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.75rem 0.9rem;
            color: var(--paper);
            font-size: 0.95rem;
        }
        .gateway-options {
            display: grid;
            gap: 0.85rem;
            margin: 1rem 0 1.5rem;
        }
        .gateway-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.15rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }
        .gateway-card:hover {
            border-color: var(--accent, #d4a373);
        }
        .gateway-card input[type="radio"] {
            accent-color: var(--accent, #d4a373);
            transform: scale(1.15);
            margin-right: 0.6rem;
        }
        .gateway-card__left {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .gateway-card__title {
            font-weight: 700;
            color: var(--paper);
            display: block;
        }
        .gateway-card__desc {
            font-size: 0.8rem;
            color: var(--mute);
        }
        .gateway-badge {
            font-size: 0.72rem;
            padding: 0.25rem 0.55rem;
            border-radius: 999px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .gateway-badge--ready {
            background: rgba(16, 185, 129, 0.15);
            color: #10B981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .gateway-badge--setup {
            background: rgba(245, 158, 11, 0.15);
            color: #F59E0B;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        .summary-item {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.85rem 0;
            border-bottom: 1px solid var(--border);
        }
        .summary-item img {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 8px;
            background: var(--panel-2);
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--paper);
        }
    </style>
</head>
<body>
    <?php include_once '../components/user_header.php'; ?>

    <div class="banner" style="--banner-image: url('../image/airpod.jfif');">
        <div class="detail">
            <h1>Secure Checkout</h1>
            <p>Pay safely with Paystack, Stripe, or Cash on Delivery.</p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>CHECKOUT
            </span>
        </div>
    </div>

    <?php if (!empty($warning_msg) || !empty($success_msg) || !empty($info_msg) || !empty($error_msg)) : ?>
        <div class="site-message <?php
            if (!empty($error_msg)) echo 'site-message--error';
            elseif (!empty($warning_msg)) echo 'site-message--warning';
            elseif (!empty($success_msg)) echo 'site-message--success';
            else echo 'site-message--info';
        ?>">
            <?= e(implode(' ', array_merge($error_msg, $warning_msg, $success_msg, $info_msg))); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($checkout_items)) : ?>
        <div class="empty" style="max-width: 600px; margin: 3rem auto;">
            <p>No items found to checkout.</p>
            <div style="margin-top: 1.5rem;">
                <a href="menu.php" class="btn">Browse Products</a>
            </div>
        </div>
    <?php else : ?>
        <div class="checkout-grid">
            <form action="" method="post" class="checkout-panel">
                <h2>Billing &amp; Shipping Details</h2>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required maxlength="100" value="<?= e($_POST['name'] ?? ($user_profile['name'] ?? '')); ?>" placeholder="Enter your full name">
                    </div>
                    <div class="form-field">
                        <label for="number">Phone Number *</label>
                        <input type="text" id="number" name="number" required maxlength="25" value="<?= e($_POST['number'] ?? ''); ?>" placeholder="+234 800 000 0000">
                    </div>
                    <div class="form-field">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required maxlength="120" value="<?= e($_POST['email'] ?? ($user_profile['email'] ?? '')); ?>" placeholder="you@example.com">
                    </div>
                    <div class="form-field">
                        <label for="address_type">Address Type</label>
                        <select id="address_type" name="address_type">
                            <option value="home">Home</option>
                            <option value="office">Office</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="flat">Apartment / House No. *</label>
                        <input type="text" id="flat" name="flat" required maxlength="100" value="<?= e($_POST['flat'] ?? ''); ?>" placeholder="e.g. Apt 4B">
                    </div>
                    <div class="form-field">
                        <label for="street">Street Address *</label>
                        <input type="text" id="street" name="street" required maxlength="150" value="<?= e($_POST['street'] ?? ''); ?>" placeholder="Street name">
                    </div>
                    <div class="form-field">
                        <label for="city">City / State *</label>
                        <input type="text" id="city" name="city" required maxlength="100" value="<?= e($_POST['city'] ?? ''); ?>" placeholder="City &amp; State">
                    </div>
                    <div class="form-field">
                        <label for="country">Country *</label>
                        <input type="text" id="country" name="country" required maxlength="100" value="<?= e($_POST['country'] ?? ''); ?>" placeholder="Country">
                    </div>
                </div>

                <h2 style="margin-top: 1.5rem;">Payment Gateway</h2>
                <div class="gateway-options">
                    <label class="gateway-card">
                        <span class="gateway-card__left">
                            <input type="radio" name="method" value="paystack" checked>
                            <span>
                                <span class="gateway-card__title"><i class="fa-solid fa-credit-card" style="margin-right: 0.4rem;"></i>Paystack</span>
                                <span class="gateway-card__desc">Cards, Bank Transfer, USSD &amp; Mobile Money (<?= e(PAYSTACK_CURRENCY); ?>)</span>
                            </span>
                        </span>
                        <span class="gateway-badge <?= $paystackReady ? 'gateway-badge--ready' : 'gateway-badge--setup'; ?>">
                            <?= $paystackReady ? 'Ready' : 'Keys Needed'; ?>
                        </span>
                    </label>

                    <label class="gateway-card">
                        <span class="gateway-card__left">
                            <input type="radio" name="method" value="stripe">
                            <span>
                                <span class="gateway-card__title"><i class="fa-brands fa-stripe" style="margin-right: 0.4rem;"></i>Stripe</span>
                                <span class="gateway-card__desc">Visa, Mastercard, Amex, Apple Pay &amp; Google Pay (<?= e(strtoupper(STRIPE_CURRENCY)); ?>)</span>
                            </span>
                        </span>
                        <span class="gateway-badge <?= $stripeReady ? 'gateway-badge--ready' : 'gateway-badge--setup'; ?>">
                            <?= $stripeReady ? 'Ready' : 'Keys Needed'; ?>
                        </span>
                    </label>

                    <label class="gateway-card">
                        <span class="gateway-card__left">
                            <input type="radio" name="method" value="cod">
                            <span>
                                <span class="gateway-card__title"><i class="fa-solid fa-truck" style="margin-right: 0.4rem;"></i>Cash on Delivery</span>
                                <span class="gateway-card__desc">Pay with cash or POS upon delivery</span>
                            </span>
                        </span>
                        <span class="gateway-badge gateway-badge--ready">Available</span>
                    </label>
                </div>

                <button type="submit" name="place_order" class="btn" style="width: 100%; text-align: center; padding: 1rem; font-size: 1rem;">
                    Complete Order ($<?= number_format($grand_total, 2); ?>)
                </button>
            </form>

            <aside class="checkout-panel" style="align-self: start;">
                <h2>Order Summary</h2>
                <?php foreach ($checkout_items as $item) : ?>
                    <div class="summary-item">
                        <?php if (!empty($item['image'])) : ?>
                            <img src="../uploaded_files/<?= e($item['image']); ?>" alt="<?= e($item['name']); ?>">
                        <?php endif; ?>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: var(--paper);"><?= e($item['name']); ?></div>
                            <div style="font-size: 0.82rem; color: var(--mute);">
                                Qty: <?= (int)$item['qty']; ?> &times; $<?= number_format($item['price'], 2); ?>
                            </div>
                        </div>
                        <div style="font-weight: 700; color: var(--paper);">
                            $<?= number_format($item['price'] * $item['qty'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="summary-total">
                    <span>Grand Total</span>
                    <span>$<?= number_format($grand_total, 2); ?></span>
                </div>
                <p style="font-size: 0.8rem; color: var(--mute); margin-top: 1rem; line-height: 1.5;">
                    <i class="fa-solid fa-lock" style="margin-right: 0.35rem;"></i>
                    All online payments are verified server-side via Paystack or Stripe before your order is confirmed.
                </p>
            </aside>
        </div>
    <?php endif; ?>

    <?php include '../components/footer.php'; ?>
    <?php include '../components/alert.php'; ?>
    <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
</body>
</html>
