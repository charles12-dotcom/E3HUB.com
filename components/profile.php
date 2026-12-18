<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

$total_products = count_rows($conn, "SELECT * FROM products WHERE seller_id = ?", [$seller_id]);
$total_orders = count_rows($conn, "SELECT * FROM orders WHERE seller_id = ?", [$seller_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Seller Profile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="../css/admin_style.css?v=2" rel="stylesheet" type="text/css">
	  <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
</head>
<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <section class="seller-profile">
            <div class="heading">
                <h1>Profile</h1>
            </div>

            <div class="details">
                <div class="seller">
                    <?php if (!empty($fetch_profile['image'])) { ?>
                        <img src="../uploaded_files/<?= e($fetch_profile['image']); ?>">
                    <?php } else { ?>
                        <div class="no-image"><i class="fa-solid fa-user"></i></div>
                    <?php } ?>
                    <h3 class="name"><?= e($fetch_profile['name']); ?></h3>
                    <span>Seller</span>
                    <p class="email"><?= e($fetch_profile['email']); ?></p>
                    <a href="update.php" class="btn">Update Profile</a>
                </div>
                <div class="flex">
                    <div class="box">
                        <span><?= $total_products; ?></span>
                        <p>Products Listed</p>
                        <a href="view_products.php" class="btn btn-ghost">View Products</a>
                    </div>
                    <div class="box">
                        <span><?= $total_orders; ?></span>
                        <p>Total Orders Placed</p>
                        <a href="admin_order.php" class="btn btn-ghost">View Orders</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
     <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
    <script src="../js/admin_script.js"></script>
</body>
</html>