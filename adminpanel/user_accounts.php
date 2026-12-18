<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Registered users page</title>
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

            <section class="user-container">
                    <div class="heading">
                        <h1>registered users</h1>
                        <img src="../image/divider-swirls.png" alt="">
                    </div>

                    <div class="box-container">
                            <?php
                                $select_users = $conn->prepare("SELECT * FROM users");
                                $select_users->execute();

                                if ($select_users->rowCount() > 0) {
                                    while ($fetch_users = $select_users->fetch(PDO::FETCH_ASSOC)) {
                                        $user_id = $fetch_users['user_id'];
                                        ?>
                                        <div class="box">
                                            <img src="../uploaded_files/<?= htmlspecialchars($fetch_users['image']); ?>" alt="Users Image">
                                            <p>User ID: <span><?= htmlspecialchars($user_id); ?></span></p>
                                            <p>User Name:<span><?= htmlspecialchars($fetch_users['name']); ?></span></p>
                                            <p>User Email:<span><?= htmlspecialchars($fetch_users['email']); ?></span></p>
                                        </div>

                                        <?php
                                    }
                                } else {
                                    echo '<div class="empty">
                                            <p>No users registered yet</p>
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