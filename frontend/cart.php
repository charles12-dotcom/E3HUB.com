<?php
require_once '../components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

if (empty($user_id)) {
    $warning_msg[] = 'Please login first!';
} else {
    // Delete item from cart
    if (isset($_POST['delete_item'])) {
        $cart_id = filter_var($_POST['cart_id'] ?? '', FILTER_SANITIZE_STRING);
        $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE id = ? AND user_id = ?");
        $verify_cart->execute([$cart_id, $user_id]);
        if ($verify_cart->rowCount() > 0) {
            $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ? AND user_id = ?");
            $delete_cart_item->execute([$cart_id, $user_id]);
            $success_msg[] = 'Cart item removed!';
        }
    }

    // Empty entire cart
    if (isset($_POST['empty_cart'])) {
        $empty_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
        $empty_cart->execute([$user_id]);
        $success_msg[] = 'Cart emptied!';
    }

    // Fetch updated cart items
    $select_cart = $conn->prepare("SELECT c.*, p.name AS product_name, p.image AS product_image, p.price AS product_price, p.stock AS product_stock FROM `cart` c JOIN `products` p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.id DESC");
    $select_cart->execute([$user_id]);
    $cart_items = $select_cart->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Shopping Cart</title>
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
            <h1>Your Cart</h1>
            <p>Review your selected products and checkout securely.</p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>CART
            </span>
        </div>
    </div>

    <?php if (!empty($warning_msg) || !empty($success_msg) || !empty($info_msg) || !empty($error_msg)) : ?>
        <div class="site-message <?php
            if (!empty($warning_msg)) echo 'site-message--warning';
            elseif (!empty($success_msg)) echo 'site-message--success';
            elseif (!empty($info_msg)) echo 'site-message--info';
            elseif (!empty($error_msg)) echo 'site-message--error';
        ?>">
            <?php
                if (!empty($warning_msg)) {
                    echo e(implode(' ', $warning_msg));
                } elseif (!empty($success_msg)) {
                    echo e(implode(' ', $success_msg));
                } elseif (!empty($info_msg)) {
                    echo e(implode(' ', $info_msg));
                } elseif (!empty($error_msg)) {
                    echo e(implode(' ', $error_msg));
                }
            ?>
        </div>
    <?php endif; ?>

    <div class="products">
        <div class="heading">
            <h1>Cart Items</h1>
            <img src="../image/divider-swirls.png" alt="divider">
        </div>
        <div class="box-container">
            <?php if (empty($user_id)) : ?>
                <div class="empty">
                    <p>Please login to view and manage your cart.</p>
                    <div style="margin-top: 1.5rem;">
                        <a href="login.php" class="btn">Login Now</a>
                    </div>
                </div>
            <?php elseif (empty($cart_items)) : ?>
                <div class="empty">
                    <p>Your shopping cart is currently empty.</p>
                    <div style="margin-top: 1.5rem;">
                        <a href="menu.php" class="btn">Explore Gadgets</a>
                    </div>
                </div>
            <?php else : 
                $grand_total = 0;
            ?>
                <?php foreach ($cart_items as $item) : 
                    $item_subtotal = (float)$item['product_price'] * (int)$item['quantity'];
                    $grand_total += $item_subtotal;
                ?>
                    <form action="" method="post" class="box product-card">
                        <div class="product-card__media">
                            <?php if (!empty($item['product_image'])) : ?>
                                <img src="../uploaded_files/<?= e($item['product_image']); ?>" alt="<?= e($item['product_name']); ?>" class="image">
                            <?php else : ?>
                                <div class="image no-image"><i class="fa-solid fa-image"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="product-card__content">
                            <h3 class="title"><?= e($item['product_name']); ?></h3>
                            <div class="price">$<?= number_format((float)$item['product_price'], 2); ?></div>
                            <p style="color: var(--mute); font-size: 0.88rem; margin: 0;">
                                Quantity: <strong><?= e($item['quantity']); ?></strong> · Subtotal: <strong>$<?= number_format($item_subtotal, 2); ?></strong>
                            </p>
                            <div class="product-card__actions" style="margin-top: 0.5rem;">
                                <a href="view_page.php?pid=<?= e($item['product_id']); ?>" class="btn btn-ghost" style="background: var(--panel-2); color: var(--paper); border: 1px solid var(--border); flex: 1; text-align: center;">View</a>
                                <input type="hidden" name="cart_id" value="<?= e($item['id']); ?>">
                                <button type="submit" name="delete_item" class="btn" style="background: rgba(239, 68, 68, 0.15); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.3);" onclick="return confirm('Remove this item from cart?');">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($cart_items)) : ?>
            <div class="cart-total">
                <p>Grand Total: <span>$<?= number_format($grand_total, 2); ?></span></p>
                <div class="button">
                    <a href="checkout.php" class="btn">Proceed to Checkout</a>
                    <form action="" method="post" style="display: inline-block;">
                        <button type="submit" name="empty_cart" class="btn" style="background: var(--panel-2); color: var(--paper); border: 1px solid var(--border);" onclick="return confirm('Empty your entire cart?');">Empty Cart</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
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
