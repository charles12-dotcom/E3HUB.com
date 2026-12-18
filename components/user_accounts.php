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
    <title>E3HUB - Registered Users</title>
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

        <section class="user-container">
            <div class="heading">
                <h1>Registered Users</h1>
            </div>

            <div class="box-container">
                <?php
                $select_users = $conn->prepare("SELECT * FROM users");
                $select_users->execute();

                if ($select_users->rowCount() > 0) {
                    while ($fetch_users = $select_users->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <div class="box">
                            <?php if (!empty($fetch_users['image'])) { ?>
                                <img src="../uploaded_files/<?= e($fetch_users['image']); ?>" alt="<?= e($fetch_users['name']); ?>">
                            <?php } else { ?>
                                <div class="no-image"><i class="fa-solid fa-user"></i></div>
                            <?php } ?>
                            <p class="user-name"><?= e($fetch_users['name']); ?></p>
                            <p class="user-email"><?= e($fetch_users['email']); ?></p>
                            <p class="user-id">ID: <?= e($fetch_users['user_id']); ?></p>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="empty"><p>No users registered yet</p></div>';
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