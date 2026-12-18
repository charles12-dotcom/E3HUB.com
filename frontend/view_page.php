<?php
require_once '../components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

$pid = filter_var($_GET['pid'] ?? '', FILTER_SANITIZE_STRING);

include_once '../components/add_wishlist.php';
include_once '../components/add_cart.php';

$fetch_product = null;
if (!empty($pid)) {
    $select_product = $conn->prepare("SELECT * FROM `products` WHERE id = ? AND status = ? LIMIT 1");
    $select_product->execute([$pid, 'active']);
    if ($select_product->rowCount() > 0) {
        $fetch_product = $select_product->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E3HUB - <?= $fetch_product ? e($fetch_product['name']) : 'Product Details'; ?></title>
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
            <h1>Product Details</h1>
            <p>Authentic gadgets with verified quality and instant order dispatch.</p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>
                <a href="menu.php">SHOP</a>
                <?php if ($fetch_product) : ?>
                    <i class="fa-solid fa-right-long"></i><?= e($fetch_product['name']); ?>
                <?php endif; ?>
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

    <div class="view-product-container">
        <?php if ($fetch_product) : 
            $stock = (int) $fetch_product['stock'];
            $stock_label = $stock > 0 ? "In Stock: {$stock} units" : 'Out of Stock';
            $stock_bg = $stock > 0 ? '#15803D' : '#DC2626';
        ?>
            <form action="" method="post" class="view-product-shell">
                <div class="view-product__media">
                    <?php if (!empty($fetch_product['image'])) : ?>
                        <img src="../uploaded_files/<?= e($fetch_product['image']); ?>" alt="<?= e($fetch_product['name']); ?>">
                    <?php else : ?>
                        <div class="no-image" style="color: var(--mute); font-size: 3rem;"><i class="fa-solid fa-image"></i></div>
                    <?php endif; ?>
                </div>

                <div class="view-product__content">
                    <span class="stock" style="background-color: <?= $stock_bg; ?>;"><?= e($stock_label); ?></span>
                    <h2 class="title"><?= e($fetch_product['name']); ?></h2>
                    <div class="price">$<?= number_format((float)$fetch_product['price'], 2); ?></div>

                    <div class="description">
                        <?= !empty($fetch_product['product_detail']) ? nl2br(e($fetch_product['product_detail'])) : 'No additional description provided for this product.'; ?>
                    </div>

                    <div class="view-product__actions">
                        <input type="number" name="qty" required min="1" value="1" max="<?= max(1, $stock); ?>" class="qty">
                        <button type="submit" name="add_to_cart" class="btn" <?= $stock === 0 ? 'disabled' : ''; ?>>
                            <i class="fa-solid fa-cart-shopping" style="margin-right: 0.4rem;"></i> Add to Cart
                        </button>
                        <button type="submit" name="add_to_wishlist" class="btn btn-ghost" style="background: var(--panel-2); color: var(--paper); border: 1px solid var(--border);">
                            <i class="fa-solid fa-heart" style="margin-right: 0.4rem; color: #E08983;"></i> Wishlist
                        </button>
                    </div>

                    <div style="margin-top: 0.5rem;">
                        <a href="checkout.php?get_id=<?= e($fetch_product['id']); ?>" class="btn" style="display: block; text-align: center; width: 100%;">
                            Buy Now with Instant Checkout
                        </a>
                    </div>

                    <input type="hidden" name="product_id" value="<?= e($fetch_product['id']); ?>">
                </div>
            </form>
        <?php else : ?>
            <div class="empty" style="max-width: 600px; margin: 2rem auto;">
                <p>Product not found or is currently unavailable.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="menu.php" class="btn">Explore All Products</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Related Products -->
    <div class="products" style="padding-top: 0;">
        <div class="heading">
            <h1>You May Also Like</h1>
            <img src="../image/divider-swirls.png" alt="divider">
        </div>
        <div class="box-container">
            <?php
                $select_related = $conn->prepare("SELECT * FROM products WHERE status = ? AND id != ? ORDER BY id DESC LIMIT 3");
                $select_related->execute(['active', $pid]);
                if ($select_related->rowCount() > 0) {
                    while ($related = $select_related->fetch(PDO::FETCH_ASSOC)) {
            ?>
                <div class="box product-card">
                    <div class="product-card__media">
                        <?php if (!empty($related['image'])) : ?>
                            <img src="../uploaded_files/<?= e($related['image']); ?>" alt="<?= e($related['name']); ?>" class="image">
                        <?php else : ?>
                            <div class="image no-image"><i class="fa-solid fa-image"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="product-card__content">
                        <h3 class="title"><?= e($related['name']); ?></h3>
                        <div class="price">$<?= number_format((float)$related['price'], 2); ?></div>
                        <div class="product-card__actions">
                            <a href="view_page.php?pid=<?= e($related['id']); ?>" class="btn" style="width: 100%; text-align: center;">View Details</a>
                        </div>
                    </div>
                </div>
            <?php
                    }
                }
            ?>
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
