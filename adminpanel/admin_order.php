<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $order_id = filter_var($order_id, FILTER_SANITIZE_STRING);
    $update_status = $_POST['update_status'];
    $update_status = filter_var($update_status, FILTER_SANITIZE_STRING);

    $update_order_status = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update_order_status->execute([$update_status, $order_id]);

    $success_msg[] = 'Order status updated successfully';
}

if (isset($_POST['delete_order'])) {
    $delete_id = $_POST['order_id'];
    $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);

    $verify_delete = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $verify_delete->execute([$delete_id]);

    if ($verify_delete->rowCount() > 0) {
        $delete_order = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $delete_order->execute([$delete_id]);
        $success_msg[] = 'order deleted';
    } else {
        $warning_msg[] = 'order already deleted';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Manage Orders</title>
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

            <section class="order-container">
                    <div class="heading">
                        <h1>Total Orders Placed</h1>
                        <img src="../image/divider-swirls.png" alt="">
                    </div>

                    <div class="box-container">
                           <?php
                           $select_order = $conn->prepare("SELECT * FROM orders WHERE seller_id = ?");
                           $select_order->execute([$seller_id]);

                           if ($select_order->rowCount() > 0) {
                            while ($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)) {
                               ?>
                                <div class="box">
                                    <div class="status status-<?= strtolower(str_replace(' ', '-', $fetch_order['status'])); ?>">
                                        <?= htmlspecialchars($fetch_order['status']); ?>
                                    </div>
                                    <div class="details">
                                        <p>user name: <span><?= $fetch_order['name']; ?></span></p>
                                        <p>User ID: <span><?= $fetch_order['user_id']; ?></span></p>
                                        <p>placed on: <span><?= $fetch_order['date']; ?></span></p>
                                        <p>User number: <span><?= $fetch_order['number']; ?></span></p>
                                        <p>User email: <span><?= $fetch_order['email']; ?></span></p>
                                        <p>Total Price: <span>$<?= $fetch_order['price']; ?></span></p>
                                        <p>payment method : <span><?= $fetch_order['method']; ?></span></p>
                                        <p>User address: <span><?= $fetch_order['address']; ?></span></p>
                                    </div>
                                    <form action="" method="post">
                                        <input type="hidden" name="order_id" value="<?= $fetch_order['id']; ?>">
                                        <select name="update_status" id="" class="box">
                                        <option disabled selected><?= $fetch_order['status']; ?></option>    
                                        <option value="in progress">IN PROGRESS</option>
                                        <option value="confirmed">CONFIRMED</option>
                                        <option value="delivered">DELIVERED</option>
                                        <option value="cancelled">CANCELLED</option>
                                        </select>
                                        <div class="flex-btn">
                                            <input type="submit" value="Update Status" name="update_order" class="btn">
                                            <input type="submit" value="Delete Order" name="delete_order" class="btn" onclick="return confirm('Delete this order');">
                                        </div>
                                    </form>
                                </div>
                               <?php
                            }
                           } else {
                            echo '<div class="empty">
                            <p>No order placed yet</p>
                            </div>';
                           }
                           ?>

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