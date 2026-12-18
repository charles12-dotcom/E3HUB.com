<?php 
require_once '../components/connect.php';

if (isset($_POST['submit'])) {
    $email = clean_input($_POST['email']);
    $pass = $_POST['pass'];

    $select_users = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $select_users->execute([$email]);
    $row = $select_users->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($pass, $row['password'])) {
        $user_id = $row['UserId'] ?? $row['user_id'] ?? null;
        if ($user_id) {
            setcookie('user_id', $user_id, time() + 60 * 60 * 24 * 30, '/');
            header('Location: home.php');
            exit();
        }
    }

    $warning_msg[] = 'Incorrect email or password';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3-HUB - Users login page</title>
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
        <form action="" method="post" class="login">
            <h1>Login Now</h1>

            <div class="input-field">
                <p>Your Email<span>*</span></p>
                <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
            </div>

            <div class="input-field">
                <p>Your Password<span>*</span></p>
                <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
            </div>

            <p class="link">Do not have an account? <a href="register.php">Register Now</a></p>
            <input type="submit" value="login now" class="btn" name="submit">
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