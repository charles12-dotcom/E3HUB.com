<?php

require_once '../components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else{
    $user_id = '';
}

include_once '../components/add_wishlist.php';
include_once '../components/add_cart.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E3HUB - Products Page</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="../css/user-style.css?v=4">



</head>

<body>
    <?php include_once '../components/user_header.php'; ?>
    <div class="banner" style="--banner-image: url('../image/airpod.jfif');">
        <div class="detail">
            <h1>Our Shop</h1>
            <p>Connecting buyers with verified sellers of authentic gadgets, backed by
    security-first infrastructure.</p>
    <span>
        <a href="home.php">HOME</a>
        <i class="fa-solid fa-right-long"></i>Our Shop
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
            <h1>Our Latest Products</h1>
            <img src="../image/divider-swirls.png" alt="">
        </div>
        
        <div class="box-container">
            <?php
                $select_products = $conn->prepare("SELECT * FROM products WHERE status = ?");
                $select_products->execute(['active']);

                if ($select_products->rowCount() > 0) {
                    while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
                        $stock = (int) $fetch_product['stock'];
                        $stock_label = $stock > 0 ? "In Stock: {$stock}" : 'Out of Stock';
                        $stock_color = $stock > 0 ? 'green' : 'red';
            ?>
            <form action="" method="post" class="box product-card<?php echo $stock == 0 ? ' disabled' : ''; ?>">
                <div class="product-card__media">
                    <?php if (!empty($fetch_product['image'])) { ?>
                        <img src="../uploaded_files/<?= e($fetch_product['image']); ?>" alt="<?= e($fetch_product['name']); ?>" class="image">
                    <?php } else { ?>
                        <div class="image no-image"><i class="fa-solid fa-image"></i></div>
                    <?php } ?>
                </div>
                <div class="product-card__content">
                    <div>
                        <span class="stock" style="background-color: <?= $stock_color; ?>;"><?= e($stock_label); ?></span>
                        <h3 class="title"><?= e($fetch_product['name']); ?></h3>
                        <div class="price">$<?= number_format((float)$fetch_product['price'], 2); ?></div>
                        <p class="product-card__desc">Fast shipping · Trusted sellers · Secure checkout</p>
                    </div>
                    <div class="product-card__actions">
                        <button type="submit" name="add_to_cart" class="icon-btn" title="Add to cart"><i class="fa-solid fa-cart-shopping"></i></button>
                        <button type="submit" name="add_to_wishlist" class="icon-btn" title="Add to wishlist"><i class="fa-solid fa-heart"></i></button>
                        <a href="view_page.php?pid=<?= e($fetch_product['id']); ?>" class="icon-btn" title="View product"><i class="fa-solid fa-eye"></i></a>
                    </div>
                    <div class="flex-btn product-card__footer">
                        <a href="checkout.php?get_id=<?= e($fetch_product['id']); ?>" class="btn">Buy Now</a>
                        <input type="number" name="qty" required min="1" value="1" max="99" maxlength="2" class="qty">
                    </div>
                    <input type="hidden" name="product_id" value="<?= e($fetch_product['id']); ?>">
                </div>
            </form>
            <?php
                    }
                } else {
            ?>
            <div class="empty">
                <p>NO products YET</p>
            </div>
            <?php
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
