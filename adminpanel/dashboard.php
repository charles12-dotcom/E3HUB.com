<?php 
include '../components/connect.php';

if (!isset($_COOKIE['seller_id'])) {
    header("location: login.php");
    exit();
} else {
    $seller_id = $_COOKIE['seller_id'];
}

// Fetch the seller's profile to make it available for the dashboard and the header.
$select_profile = $conn->prepare("SELECT * FROM sellers WHERE UserId = ? LIMIT 1");
$select_profile->execute([$seller_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

$number_of_msg = count_rows($conn, "SELECT COUNT(*) FROM message WHERE seller_id = ?", [$seller_id]);
$number_of_products = count_rows($conn, "SELECT COUNT(*) FROM products WHERE seller_id = ?", [$seller_id]);
$number_of_active_products = count_rows($conn, "SELECT COUNT(*) FROM products WHERE seller_id = ? AND status = 'active'", [$seller_id]);
$number_of_deactive_products = count_rows($conn, "SELECT COUNT(*) FROM products WHERE seller_id = ? AND status = 'deactive'", [$seller_id]);
$number_of_users = count_rows($conn, "SELECT COUNT(*) FROM users");
$number_of_sellers = count_rows($conn, "SELECT COUNT(*) FROM sellers");
$number_of_orders = count_rows($conn, "SELECT COUNT(*) FROM orders WHERE seller_id = ?", [$seller_id]);
$number_of_confirm_orders = count_rows($conn, "SELECT COUNT(*) FROM orders WHERE seller_id = ? AND status = ?", [$seller_id, 'confirmed']);
$number_of_canceled_orders = count_rows($conn, "SELECT COUNT(*) FROM orders WHERE seller_id = ? AND status = ?", [$seller_id, 'cancelled']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Admin Dashboard</title>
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
<body class="dashboard-page">
    <div class="main-container">
         <?php include '../components/admin_header.php'; ?>

         <section class="dashboard">
            <div class="heading">
                <h1>Dashboard</h1>
            </div>

            <div class="box-container">
                 <div class="box">
                    <h3>Welcome!</h3>
                    <p><?= e($fetch_profile['name'] ?? ''); ?></p>
                    <a href="update.php" class="btn">update profile</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_msg; ?></h3>
                    <p>unread message</p>
                    <a href="admin_message.php" class="btn">see message</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_products; ?></h3>
                    <p>products added</p>
                    <a href="add_products.php" class="btn">add products</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_active_products; ?></h3>
                    <p>total active products added</p>
                    <a href="view_products.php" class="btn">active products</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_deactive_products; ?></h3>
                    <p>total inactive products added</p>
                    <a href="view_products.php" class="btn">inactive products</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_users; ?></h3>
                    <p>Users Account</p>
                    <a href="user_accounts.php" class="btn">see users</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_sellers; ?></h3>
                    <p>sellers Account</p>
                    <a href="view_sellers.php" class="btn">see sellers</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_orders; ?></h3>
                    <p>total orders placed</p>
                    <a href="admin_order.php" class="btn">total orders</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_confirm_orders; ?></h3>
                    <p>total confirmed orders</p>
                    <a href="admin_order.php" class="btn">confirmed orders</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_canceled_orders; ?></h3>
                    <p>total canceled orders</p>
                    <a href="admin_order.php" class="btn">canceled orders</a>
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