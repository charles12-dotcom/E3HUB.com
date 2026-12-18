<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

// delete message from database
if (isset($_POST['delete_msg'])) {
    $delete_id = $_POST['delete_id'];
    $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);
    $verify_delete = $conn->prepare("SELECT * FROM message WHERE id= ?");
    $verify_delete->execute([$delete_id]);

    if ($verify_delete->rowCount() > 0) {
        $delete_msg = $conn->prepare("DELETE FROM message where id = ?");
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

            <section class="message-container">
                    <div class="heading">
                        <h1>unread messages</h1>
                        <img src="../image/divider-swirls.png" alt="">
                    </div>

                    <div class="box-container">
                            <?php
                                $select_message = $conn->prepare("SELECT * FROM  message");
                                $select_message->execute();

                                if ($select_message->rowCount() > 0) {
                                    while ($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)) {    
                                        ?>
                                        <div class="box">
                                           <h3 class="name"><?= $fetch_message['name']; ?></h3>
                                           <h4><?= $fetch_message['subject']; ?></h4>
                                           <p><?= $fetch_message['message']; ?></p>
                                           <form action="" method="post">
                                                <input type="hidden" name="delete_id" value="<?= $fetch_message['id']; ?>">
                                                <input type="submit" name="delete_msg" value="Delete Message" class="btn" onclick="return confirm('Delete this message');">
                                           </form>
                                    </div>

                                        <?php
                                    }
                                } else {
                                    echo '<div class="empty">
                                            <p>No unread messages yet</p>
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