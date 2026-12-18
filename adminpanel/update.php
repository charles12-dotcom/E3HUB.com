<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $select_sellers = $conn->prepare("SELECT * FROM sellers WHERE UserId = ? LIMIT 1");
    $select_sellers->execute([$seller_id]);
    $fetch_seller = $select_sellers->fetch(PDO::FETCH_ASSOC);

    $prev_pass = $fetch_seller['password'];
    $prev_image = $fetch_seller['image'];
    $fetch_profile = $fetch_seller;

    $name = sanitize_text($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');

    if (!empty($name)) {
        $update_name = $conn->prepare("UPDATE sellers SET name = ? WHERE UserId = ?");
        $update_name->execute([$name, $seller_id]);
    }

    if (!empty($email)) {
        $select_email = $conn->prepare("SELECT * FROM sellers WHERE UserId != ? AND email = ?");
        $select_email->execute([$seller_id, $email]);
        if ($select_email->rowCount() > 0) {
            $warning_msg[] = 'email already exists';
        } else {
            $update_email = $conn->prepare("UPDATE sellers SET email = ? WHERE UserId = ?");
            $update_email->execute([$email, $seller_id]);
            $success_msg[] = 'Email updated successfully';
        }
    }

    if (!empty($_FILES['image']['name'])) {
        $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $rename = unique_id() . '.' . $ext;
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $rename;

        $select_image = $conn->prepare("SELECT * FROM sellers WHERE UserId != ? AND image = ?");
        $select_image->execute([$seller_id, $image]);

        if ($image_size > 2000000) {
            $warning_msg[] = 'image size is too large';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
            $update_image = $conn->prepare("UPDATE sellers SET image = ? WHERE UserId = ?");
            $update_image->execute([$rename, $seller_id]);
            if ($prev_image != '' && $prev_image != $rename) {
                unlink('../uploaded_files/' . $prev_image);
            }
            $success_msg[] = 'Profile image updated successfully';
        }
    }

    $old_pass = trim((string) ($_POST['old_pass'] ?? ''));
    $new_pass = trim((string) ($_POST['new_pass'] ?? ''));
    $confirm_pass = trim((string) ($_POST['confirm_pass'] ?? ''));

    if ($old_pass !== '' || $new_pass !== '' || $confirm_pass !== '') {
        if (!password_matches($old_pass, $prev_pass)) {
            $warning_msg[] = 'old password does not match';
        } elseif ($new_pass !== $confirm_pass) {
            $warning_msg[] = 'confirm password does not match';
        } elseif (strlen($new_pass) < 6) {
            $warning_msg[] = 'password must be at least 6 characters';
        } else {
            $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_pass = $conn->prepare("UPDATE sellers SET password = ? WHERE UserId = ?");
            $update_pass->execute([$hashed_new_pass, $seller_id]);
            $success_msg[] = 'Password updated successfully';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Update Profile Page</title>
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

            <section class="form-container">
                    <div class="heading">
                        <h1>Update Profile</h1>
                        <img src="../image/divider-swirls.png" alt="">
                    </div>

                    <?php
                        if(isset($warning_msg)){
                            foreach($warning_msg as $warning){
                                echo '<div class="alert alert-warning">'.$warning.'</div>';
                            }
                        }
                        if(isset($success_msg)){
                            foreach($success_msg as $success){
                                echo '<div class="alert alert-success">'.$success.'</div>';
                            }
                        }
                    ?>

                    <form action="" method="post" enctype="multipart/form-data" class="register">
                        <div class="img-box">
                            <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" alt="">
                        </div>
                        <div class="flex">
                            <div class="col">
                                <div class="input-field">
                                    <p>Your Name<span>*</span></p>
                                    <input type="text" name="name" id="" placeholder="<?php echo $fetch_profile['name']; ?>" class="box">
                                </div>
                                <div class="input-field">
                                    <p>Your Email<span>*</span></p>
                                    <input type="email" name="email" id="" placeholder="<?php echo $fetch_profile['email']; ?>" class="box">
                                </div>
                                <div class="input-field">
                                    <p>Select Picture <span>*</span></p>
                                    <input type="file" name="image" id="" accept="image/*" class="box">
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-field">
                                    <p>Old Password<span>*</span></p>
                                    <input type="password" name="old_pass" id="" placeholder="Enter Old Password" maxlength="50" class="box">
                                </div>
                                <div class="input-field">
                                    <p>New Password<span>*</span></p>
                                    <input type="password" name="new_pass" id="" placeholder="Enter New Password" maxlength="50" class="box">
                                </div>
                                <div class="input-field">
                                    <p>Confirm Password<span>*</span></p>
                                    <input type="password" name="confirm_pass" id="password" placeholder="Confirm New Password" maxlength="50" class="box">
                                </div>
                            </div>    
                        </div>
                        
                        <input type="submit" value="update profile" class="btn" name="submit">
                    </form>
            </section>






 <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
    <script src="../js/admin_script.js"></script>
</body>
</html>