<?php
require_once '../components/connect.php';

if (!isset($_COOKIE['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_COOKIE['user_id'];

// Delete item from wishlist
if (isset($_POST['delete_wishlist'])) {
    $wishlist_id = filter_var($_POST['wishlist_id'] ?? '', FILTER_SANITIZE_STRING);
    $verify_wish = $conn->prepare("SELECT * FROM `wishlist` WHERE id = ? AND user_id = ?");
    $verify_wish->execute([$wishlist_id, $user_id]);
    if ($verify_wish->rowCount() > 0) {
        $delete_wish = $conn->prepare("DELETE FROM `wishlist` WHERE id = ? AND user_id = ?");
        $delete_wish->execute([$wishlist_id, $user_id]);
        $success_msg[] = 'Item removed from wishlist!';
    }
}

// Add to cart from wishlist
include_once '../components/add_cart.php';

$select_wishlist = $conn->prepare("SELECT w.*, p.name AS product_name, p.image AS product_image, p.price AS product_price, p.stock AS product_stock FROM wishlist w JOIN products p ON p.id = w.product_id WHERE w.user_id = ? ORDER BY w.id DESC");
$select_wishlist->execute([$user_id]);
$wishlist_items = $select_wishlist->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Wishlist</title>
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
            <h1>Your Wishlist</h1>
            <p>Saved items you want to come back to later.</p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>WISHLIST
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
            <h1>Saved Products</h1>
            <img src="../image/divider-swirls.png" alt="divider">
        </div>
        <div class="box-container">
            <?php if (empty($wishlist_items)) : ?>
                <div class="empty">
                    <p>Your wishlist is currently empty.</p>
                    <div style="margin-top: 1.5rem;">
                        <a href="menu.php" class="btn">Discover Gadgets</a>
                    </div>
                </div>
            <?php else : ?>
                <?php foreach ($wishlist_items as $item) : 
                    $stock = (int)($item['product_stock'] ?? 0);
                    $stock_label = $stock > 0 ? "In Stock ({$stock})" : "Out of Stock";
                    $stock_color = $stock > 0 ? '#15803D' : '#DC2626';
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
                            <span class="stock" style="background-color: <?= $stock_color; ?>;"><?= e($stock_label); ?></span>
                            <h3 class="title"><?= e($item['product_name']); ?></h3>
                            <p class="price">$<?= number_format((float)($item['product_price'] ?? 0), 2); ?></p>
                            
                            <input type="hidden" name="product_id" value="<?= e($item['product_id']); ?>">
                            <input type="hidden" name="wishlist_id" value="<?= e($item['id']); ?>">
                            <input type="hidden" name="qty" value="1">

                            <div class="product-card__actions" style="margin-top: 0.5rem;">
                                <a href="view_page.php?pid=<?= e($item['product_id']); ?>" class="icon-btn" title="View product"><i class="fa-solid fa-eye"></i></a>
                                <button type="submit" name="add_to_cart" class="btn" style="flex: 1; text-align: center;">Move to Cart</button>
                                <button type="submit" name="delete_wishlist" class="btn" style="background: rgba(239, 68, 68, 0.15); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.3);" onclick="return confirm('Remove from wishlist?');">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </form>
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
