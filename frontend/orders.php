<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../components/connect.php';

$payment_success = $_SESSION['payment_success'] ?? '';
unset($_SESSION['payment_success']);

if (!isset($_COOKIE['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_COOKIE['user_id'];
$select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$select_orders->execute([$user_id]);
$order_items = $select_orders->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - My Orders</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/user-style.css?v=4">
    <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
</head>
<body>
    <?php include_once '../components/user_header.php'; ?>
    <div class="banner" style="--banner-image: url('../image/airpod.jfif');">
        <div class="detail">
            <h1>My Orders</h1>
            <p>Track your purchases, status updates and delivery timestamps.</p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>ORDERS
            </span>
        </div>
    </div>

    <div class="products">
        <?php if ($payment_success !== '') : ?>
            <div class="site-message site-message--success" style="max-width: 1100px; margin: 1.5rem auto 0;">
                <?= e($payment_success); ?>
            </div>
        <?php endif; ?>
        <div class="heading">
            <h1>Order History</h1>
            <img src="../image/divider-swirls.png" alt="divider">
        </div>
        <div class="box-container">
            <?php if (empty($order_items)) : ?>
                <div class="empty">
                    <p>You have no orders yet.</p>
                    <div style="margin-top: 1.5rem;">
                        <a href="menu.php" class="btn">Start Shopping</a>
                    </div>
                </div>
            <?php else : ?>
                <?php foreach ($order_items as $order) : 
                    $status_clean = strtolower(trim($order['status'] ?? 'in progress'));
                    $status_class = 'status-' . str_replace(' ', '-', $status_clean);
                    $price = (float)($order['price'] ?? $order['total_price'] ?? 0);
                ?>
                    <div class="box product-card">
                        <?php if (!empty($order['product_image'])) : ?>
                            <div class="product-card__media">
                                <img src="../uploaded_files/<?= e($order['product_image']); ?>" alt="<?= e($order['product_name'] ?? 'Ordered Product'); ?>" class="image">
                            </div>
                        <?php endif; ?>
                        <div class="product-card__content">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                                <h3 class="title"><?= !empty($order['product_name']) ? e($order['product_name']) : 'Order #' . e($order['id']); ?></h3>
                                <span class="stock <?= e($status_class); ?>" style="font-size: 0.72rem; text-transform: uppercase;">
                                    <?= e($order['status'] ?? 'In Progress'); ?>
                                </span>
                            </div>
                            <div class="price">$<?= number_format($price, 2); ?></div>
                            <p style="color: var(--mute); font-size: 0.85rem; margin: 0;">
                                <strong>Date:</strong> <?= e($order['date'] ?? $order['created_at'] ?? 'N/A'); ?><br>
                                <strong>Payment:</strong> <?= e(strtoupper($order['method'] ?? 'COD')); ?><br>
                                <strong>Qty:</strong> <?= e($order['qty'] ?? 1); ?>
                            </p>
                            <div class="product-card__actions" style="margin-top: 0.5rem;">
                                <?php if (!empty($order['product_id'])) : ?>
                                    <a href="view_page.php?pid=<?= e($order['product_id']); ?>" class="btn" style="flex: 1; text-align: center;">View Product</a>
                                <?php endif; ?>
                                <a href="contact.php" class="btn btn-ghost" style="background: var(--panel-2); color: var(--paper); border: 1px solid var(--border); text-align: center;">Support</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
    <?php include '../components/alert.php'; ?>
    <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
</body>
</html>
