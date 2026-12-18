<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("Location: login.php");
    exit();
}

$select_sellers = $conn->prepare("SELECT * FROM sellers WHERE UserId = ? LIMIT 1");
$select_sellers->execute([$seller_id]);
$fetch_profile = $select_sellers->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $prev_pass = $fetch_profile['password'];
    $prev_image = $fetch_profile['image'];

    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);

    if (!empty($name)) {
        $update_name = $conn->prepare("UPDATE sellers SET name = ? WHERE UserId = ?");
        $update_name->execute([$name, $seller_id]);
        $success_msg[] = 'Name updated successfully';
    }

    if (!empty($email) && $email !== $fetch_profile['email']) {
        $select_email = $conn->prepare("SELECT * FROM sellers WHERE UserId != ? AND email = ?");
        $select_email->execute([$seller_id, $email]);
        if ($select_email->rowCount() > 0) {
            $warning_msg[] = 'Email already exists';
        } else {
            $update_email = $conn->prepare("UPDATE sellers SET email = ? WHERE UserId = ?");
            $update_email->execute([$email, $seller_id]);
            $success_msg[] = 'Email updated successfully';
        }
    }

    // Runs independently now — a photo change no longer requires also
    // typing a new email for it to actually save.
    if (!empty($_FILES['image']['name'])) {
        $image = clean_input($_FILES['image']['name']);
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $rename = unique_id() . '.' . $ext;
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $rename;

        if ($image_size > 2000000) {
            $warning_msg[] = 'Image size is too large (2MB max)';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
            $update_image = $conn->prepare("UPDATE sellers SET image = ? WHERE UserId = ?");
            $update_image->execute([$rename, $seller_id]);
            if (!empty($prev_image) && file_exists('../uploaded_files/' . $prev_image)) {
                @unlink('../uploaded_files/' . $prev_image);
            }
            $success_msg[] = 'Profile image updated successfully';
        }
    }

    // Update password — only attempted if at least one of the three fields was touched
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    if (!empty($old_pass) || !empty($new_pass) || !empty($confirm_pass)) {
        if (!password_verify($old_pass, $prev_pass)) {
            $warning_msg[] = 'Old password does not match';
        } elseif ($new_pass !== $confirm_pass) {
            $warning_msg[] = 'Confirm password does not match';
        } elseif (strlen($new_pass) < 8) {
            $warning_msg[] = 'New password must be at least 8 characters';
        } else {
            $update_pass = $conn->prepare("UPDATE sellers SET password = ? WHERE UserId = ?");
            $update_pass->execute([password_hash($new_pass, PASSWORD_DEFAULT), $seller_id]);
            $success_msg[] = 'Password updated successfully';
        }
    }

    // Re-fetch so the form reflects whatever actually just changed
    $select_sellers->execute([$seller_id]);
    $fetch_profile = $select_sellers->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Update Profile</title>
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

        <section class="update-profile">
            <div class="heading">
                <h1>Update Profile</h1>
            </div>

            <form action="" method="post" enctype="multipart/form-data" class="register">
                <div class="img-box">
                    <?php if (!empty($fetch_profile['image'])) { ?>
                        <img src="../uploaded_files/<?= e($fetch_profile['image']); ?>" alt="">
                    <?php } else { ?>
                        <div class="no-image"><i class="fa-solid fa-user"></i></div>
                    <?php } ?>
                </div>
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>Your Name<span>*</span></p>
                            <input type="text" name="name" value="<?= e($fetch_profile['name']); ?>" class="box">
                        </div>
                        <div class="input-field">
                            <p>Your Email<span>*</span></p>
                            <input type="email" name="email" value="<?= e($fetch_profile['email']); ?>" class="box">
                        </div>
                        <div class="input-field">
                            <p>Select Picture</p>
                            <input type="file" name="image" accept="image/*" class="box">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>Old Password</p>
                            <input type="password" name="old_pass" placeholder="Only needed if changing password" maxlength="50" class="box">
                        </div>
                        <div class="input-field">
                            <p>New Password</p>
                            <input type="password" name="new_pass" placeholder="Leave blank to keep current password" maxlength="50" class="box">
                        </div>
                        <div class="input-field">
                            <p>Confirm New Password</p>
                            <input type="password" name="confirm_pass" placeholder="Confirm new password" maxlength="50" class="box">
                        </div>
                    </div>
                </div>
                <input type="submit" value="update profile" class="btn" name="submit">
            </form>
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