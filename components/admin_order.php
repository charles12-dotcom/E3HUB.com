<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

//Update order status
if (isset($_POST['update_order'])) {
    $order_id = clean_input($_POST['order_id']);
    $update_status = clean_input($_POST['update_status']);

    $update_order_status = $conn->prepare("UPDATE orders SET status = ? WHERE id = ? AND seller_id = ?");
    $update_order_status->execute([$update_status, $order_id, $seller_id]);

    $success_msg[] = 'Order status updated successfully';
}

//delete order
if (isset($_POST['delete_order'])) {
    $delete_id = clean_input($_POST['order_id']);

    $verify_delete = $conn->prepare("SELECT * FROM orders WHERE id = ? AND seller_id = ?");
    $verify_delete->execute([$delete_id, $seller_id]);

    if ($verify_delete->rowCount() > 0) {
        $delete_order = $conn->prepare("DELETE FROM orders WHERE id = ? AND seller_id = ?");
        $delete_order->execute([$delete_id, $seller_id]);
        $success_msg[] = 'Order deleted';
    } else {
        $warning_msg[] = 'Order already deleted';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Manage Orders</title>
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

        <section class="order-container">
            <div class="heading">
                <h1>Total Orders Placed</h1>
            </div>

            <div class="box-container">
                <?php
                $select_order = $conn->prepare("SELECT * FROM orders WHERE seller_id = ?");
                $select_order->execute([$seller_id]);

                if ($select_order->rowCount() > 0) {
                    while ($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)) {
                        $status_class = 'status-other';
                        if ($fetch_order['status'] == 'in progress') $status_class = 'status-progress';
                        elseif ($fetch_order['status'] == 'confirmed') $status_class = 'status-confirmed';
                        elseif ($fetch_order['status'] == 'delivered') $status_class = 'status-delivered';
                        elseif ($fetch_order['status'] == 'cancelled') $status_class = 'status-cancelled';
                        ?>
                        <div class="box">
                            <div class="status <?= $status_class; ?>">
                                <?= e($fetch_order['status']); ?>
                            </div>
                            <div class="details">
                                <p>Customer: <span><?= e($fetch_order['name']); ?></span></p>
                                <p>User ID: <span><?= e($fetch_order['user_id']); ?></span></p>
                                <p>Placed on: <span><?= e($fetch_order['date']); ?></span></p>
                                <p>Phone: <span><?= e($fetch_order['number']); ?></span></p>
                                <p>Email: <span><?= e($fetch_order['email']); ?></span></p>
                                <p>Total: <span>$<?= number_format((float) $fetch_order['price'], 2); ?></span></p>
                                <p>Payment: <span><?= e($fetch_order['method']); ?></span></p>
                                <p>Address: <span><?= e($fetch_order['address']); ?></span></p>
                            </div>
                            <form action="" method="post">
                                <input type="hidden" name="order_id" value="<?= e($fetch_order['id']); ?>">
                                <select name="update_status" class="box">
                                    <option value="in progress" <?= $fetch_order['status'] === 'in progress' ? 'selected' : ''; ?>>IN PROGRESS</option>
                                    <option value="confirmed" <?= $fetch_order['status'] === 'confirmed' ? 'selected' : ''; ?>>CONFIRMED</option>
                                    <option value="delivered" <?= $fetch_order['status'] === 'delivered' ? 'selected' : ''; ?>>DELIVERED</option>
                                    <option value="cancelled" <?= $fetch_order['status'] === 'cancelled' ? 'selected' : ''; ?>>CANCELLED</option>
                                </select>
                                <div class="flex-btn">
                                    <input type="submit" value="Update Status" name="update_order" class="btn">
                                    <input type="submit" value="Delete Order" name="delete_order" class="btn btn-danger" onclick="return confirm('Delete this order?');">
                                </div>
                            </form>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="empty"><p>No orders placed yet</p></div>';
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