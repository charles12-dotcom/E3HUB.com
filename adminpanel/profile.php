<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

$select_products = $conn->prepare("SELECT * FROM products WHERE seller_id = ?");
$select_products->execute([$seller_id]);
$total_products = $select_products->rowCount();

$select_orders = $conn->prepare("SELECT * FROM orders WHERE seller_id = ?");
$select_orders->execute([$seller_id]);
$total_orders = $select_orders->rowCount();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - SELLERS PROFILE PAGE</title>
     <link href="../css/admin_style.css" rel="stylesheet" type="text/css">
	  <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
</head>
<body>
    <div class="main-container">
            <?php include '../components/admin_header.php';  ?>

            <section class="seller-profile">
                    <div class="heading">
                        <h1>PROFILE</h1>
                        <img src="../image/divider-swirls.png" alt="">
                    </div>

                    <div class="details">
                           <div class="seller">
                            <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" >
                            <h3 class="name"><?= $fetch_profile['name']; ?></h3> 
                            <span>Seller</span>
                            <a href="update.php" class="btn">Update Profile</a>
                           </div>
                           <div class="flex">
                            <div class="box">
                                <span><?= $total_orders; ?></span>
                                <p>Total Orders Placed</p>
                                <a href="admin_order.php" class="btn">View Orders</a>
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