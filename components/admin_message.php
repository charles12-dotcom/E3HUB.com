<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

if (isset($_POST['delete_msg'])) {
    $delete_id = clean_input($_POST['delete_id']);
    $verify_delete = $conn->prepare("SELECT * FROM message WHERE id = ?");
    $verify_delete->execute([$delete_id]);

    if ($verify_delete->rowCount() > 0) {
        $delete_msg = $conn->prepare("DELETE FROM message WHERE id = ?");
        $delete_msg->execute([$delete_id]);
        $success_msg[] = 'Message deleted successfully';
    } else {
        $warning_msg[] = 'Message already deleted';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Admin Messages</title>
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

        <section class="message-container">
            <div class="heading">
                <h1>Unread Messages</h1>
            </div>

            <div class="box-container">
                <?php
                $select_message = $conn->prepare("SELECT * FROM message");
                $select_message->execute();

                if ($select_message->rowCount() > 0) {
                    while ($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <div class="box">
                            <div class="msg-head">
                                <h3 class="name"><?= e($fetch_message['name']); ?></h3>
                                <h4><?= e($fetch_message['subject']); ?></h4>
                            </div>
                            <p><?= nl2br(e($fetch_message['message'])); ?></p>
                            <form action="" method="post">
                                <input type="hidden" name="delete_id" value="<?= e($fetch_message['id']); ?>">
                                <input type="submit" name="delete_msg" value="Delete Message" class="btn btn-danger" onclick="return confirm('Delete this message?');">
                            </form>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="empty"><p>No unread messages yet</p></div>';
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