<?php
require_once '../components/connect.php';

$search_term = '';
$products = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search-product'])) {
    $search_term = trim($_POST['search-product']);
}

if ($search_term !== '') {
    $select_products = $conn->prepare("SELECT * FROM products WHERE status = ? AND (name LIKE ? OR product_detail LIKE ?)");
    $like_term = '%' . $search_term . '%';
    $select_products->execute(['active', $like_term, $like_term]);
    $products = $select_products->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <h1>Search Results</h1>
            <p><?= !empty($search_term) ? 'Results for: ' . e($search_term) : 'Search for a gadget to find products.'; ?></p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>SEARCH
            </span>
        </div>
    </div>

    <div class="products">
        <div class="heading">
            <h1>Products Matching Your Search</h1>
            <img src="../image/divider-swirls.png" alt="divider">
        </div>
        <div class="box-container">
            <?php if ($search_term === '') : ?>
                <div class="empty"><p>Please enter a search term.</p></div>
            <?php elseif (empty($products)) : ?>
                <div class="empty"><p>No products found for "<?= e($search_term); ?>".</p></div>
            <?php else : ?>
                <?php foreach ($products as $product) : ?>
                    <div class="box product-card">
                        <div class="product-card__media">
                            <?php if (!empty($product['image'])) : ?>
                                <img src="../uploaded_files/<?= e($product['image']); ?>" alt="<?= e($product['name']); ?>" class="image">
                            <?php else : ?>
                                <div class="image no-image"><i class="fa-solid fa-image"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="product-card__content">
                            <h3 class="title"><?= e($product['name']); ?></h3>
                            <div class="price">$<?= number_format((float)($product['price'] ?? 0), 2); ?></div>
                            <p class="product-card__desc"><?= e($product['product_detail'] ?? ''); ?></p>
                            <div class="product-card__actions">
                                <a href="view_page.php?pid=<?= e($product['id']); ?>" class="icon-btn" title="View product"><i class="fa-solid fa-eye"></i></a>
                                <a href="cart.php" class="icon-btn" title="Go to cart"><i class="fa-solid fa-cart-shopping"></i></a>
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
