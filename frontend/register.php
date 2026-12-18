<?php 
require_once '../components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

if (isset($_POST['submit'])) {
    $id = unique_id();
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $warning_msg[] = 'Please upload a valid profile image';
    } else {
        $image = clean_input($_FILES['image']['name']);
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $rename = unique_id() . '.' . $ext;
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $rename;

        $select_users = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $select_users->execute([$email]);

        if ($select_users->rowCount() > 0) {
            $warning_msg[] = 'Email already exists';
        } elseif ($pass !== $cpass) {
            $warning_msg[] = 'Confirm password does not match';
        } elseif (strlen($pass) < 8) {
            $warning_msg[] = 'Password must be at least 8 characters';
        } else {
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            $insert_users = $conn->prepare("INSERT INTO users (UserId, name, email, password, image) VALUES (?, ?, ?, ?, ?)");
            $insert_users->execute([$id, $name, $email, $hashed_pass, $rename]);

            if ($insert_users->rowCount() > 0) {
                move_uploaded_file($image_tmp_name, $image_folder);
                $success_msg[] = 'Registered successfully, Please login now';
                header('refresh:2; url=login.php');
            } else {
                $error_msg[] = 'Registration Failed';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3-HUB - Users registration page</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
      <link href="../css/user-style.css?v=3" rel="stylesheet" type="text/css">
	  <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
</head>
<body>
    <div class="site-logo">
        <img src="../image/E3HUB_logo_final.png" alt="E3-HUB logo" class="logo-image" >
    </div>
    <div class="form-container">
        <form action="" method="post" enctype="multipart/form-data" class="register">
            <h1>Register Now</h1>
            <div class="flex">
                <div class="col">
                     <div class="input-field">
                        <p>Your Name<span>*</span></p>
                        <input type="text" name="name" placeholder="Enter your name" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Your Email<span>*</span></p>
                        <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
                    </div>
                </div>
                <div class="col">
                     <div class="input-field">
                        <p>Your Password<span>*</span></p>
                        <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
                    </div>
                     <div class="input-field">
                        <p>Confirm Password<span>*</span></p>
                        <input type="password" name="cpass" placeholder="Confirm your password" maxlength="50" required class="box">
                    </div>
                </div>
            </div>
            <div class="input-field">
                <p>Your Profile<span>*</span></p>
                <input type="file" name="image" accept="image/*" required class="box">
            </div>
            <p class="link">Already have an account? <a href="login.php">Login Now</a></p>
            <input type="submit" value="register now" class="btn" name="submit">
        </form>
    </div>
     <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
      <?php include '../components/alert.php'; ?>
</body>
</html>