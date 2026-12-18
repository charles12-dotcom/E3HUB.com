<?php
if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

$selected_user = null;
if (!empty($user_id)) {
    $select_profile = $conn->prepare("SELECT * FROM users WHERE UserId = ? LIMIT 1");
    $select_profile->execute([$user_id]);
    if ($select_profile->rowCount() > 0) {
        $selected_user = $select_profile->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<link rel="stylesheet" href="../fontawesome-free-7.2.0-web/css/all.min.css">

<header class="header">
    <section class="flex">
        <a href="home.php" class="logo">
            <img src="../image/E3HUB_logo_navbar.jpg" alt="logo">
        </a>

        <nav class="navbar" id="main-nav">
            <a href="home.php">Home</a>
            <a href="about-us.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="orders.php">Order</a>
            <a href="contact.php">Contact Us</a>
        </nav>

        <form action="search-product.php" method="post" class="search-form" id="main-search">
           <input type="text" name="search-product" placeholder="search product...." required maxlength="100">
           <button type="submit" class="fa-solid fa-search submit-icon" id="search_product_btn"></button>
        </form>

        <div class="icons">
            <?php
            $total_wishlist_items = 0;
            $total_cart_items = 0;
            if (!empty($user_id)) {
                $count_wishlist_items = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
                $count_wishlist_items->execute([$user_id]);
                $total_wishlist_items = (int) $count_wishlist_items->fetchColumn();

                $count_cart_items = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
                $count_cart_items->execute([$user_id]);
                $total_cart_items = (int) $count_cart_items->fetchColumn();
            }
            ?>
            <a href="wishlist.php" aria-label="Wishlist">
                <i class="fa-solid fa-heart font-icon"></i>
                <sup><?= $total_wishlist_items; ?></sup>
            </a>

            <a href="cart.php" aria-label="Cart">
                <i class="fa-solid fa-shopping-cart font-icon"></i>
                <sup><?= $total_cart_items; ?></sup>
            </a>

            <i class="fa-solid fa-user font-icon" id="user-btn" aria-label="User account"></i>

            <div class="profile-detail <?= !empty($selected_user) ? 'logged-in' : ''; ?>" id="user-profile-dropdown">
                <?php if (!empty($selected_user)) :
                    $profile_avatar = $selected_user['image'] ?? '';
                    $profile_name = $selected_user['name'] ?? 'User';
                ?>
                    <img src="../uploaded_files/<?= e($profile_avatar); ?>" alt="Profile Image">
                    <h3 style="margin-bottom: 1rem;"><?= e($profile_name); ?></h3>
                    <div class="flex-btn">
                        <a href="profile.php" class="btn">view profile</a>
                        <a href="../components/user_logout.php" onclick="return confirm('logout from this website');" class="btn">logout</a>
                    </div>
                <?php else : ?>
                    <h3 style="margin-bottom: 1rem;">please login or register</h3>
                    <div class="flex-btn">
                        <a href="login.php" class="btn">login</a>
                        <a href="register.php" class="btn">register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</header>



<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$total_cart_items = 0;
if (!empty($user_id)) {
    $count_cart_items = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
    $count_cart_items->execute([$user_id]);
    $total_cart_items = (int) $count_cart_items->fetchColumn();
}
?>
<nav class="bottom-nav" aria-label="Mobile navigation">
    <a href="home.php" class="<?= $currentPage === 'home.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i>
        Home
    </a>
    <a href="menu.php" class="<?= $currentPage === 'menu.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-grip"></i>
        Menu
    </a>
    <a href="cart.php" class="<?= $currentPage === 'cart.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-cart-shopping"></i>
        Cart
        <?php if ($total_cart_items > 0) : ?><sup><?= $total_cart_items; ?></sup><?php endif; ?>
    </a>
    <a href="profile.php" class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-user"></i>
        Account
    </a>
    <a href="#" id="more-tab" class="<?= $currentPage === 'about-us.php' || $currentPage === 'orders.php' || $currentPage === 'contact.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-ellipsis"></i>
        More
    </a>
</nav>

<div class="bottom-nav-more-menu" id="bottom-more-menu">
    <a href="about-us.php"><span>About</span> <i class="fa-solid fa-circle-info"></i></a>
    <a href="orders.php"><span>Orders</span> <i class="fa-solid fa-box"></i></a>
    <a href="contact.php"><span>Contact</span> <i class="fa-solid fa-envelope"></i></a>
</div>