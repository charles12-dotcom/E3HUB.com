<header>
    <div class="logo">
        <img src="../image/E3HUB_logo_final.png" width="200">
    </div>
    <div class="right">
        <div class="fa-solid fa-user" id="user-btn"></div>
        <div class="toggle-btn"><i class="fa-solid fa-bars"></i></div>
        <div class="profile-detail">
            <?php
                $select_profile = $conn->prepare("SELECT * FROM sellers WHERE UserId = ?");
                $select_profile->execute([$seller_id]);
                if ($select_profile->rowCount() > 0) {
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="profile">
                    <img src="../uploaded_files/<?= e($fetch_profile['image']); ?>" class="logo-img" width="150">
                    <p><?= e($fetch_profile['name']); ?></p>
                    <div class="flex-btn">
                        <a href="profile.php" class="btn">profile</a>
                        <a href="../components/admin_logout.php" onclick="return confirm('logout this website?');" class="btn">logout</a>
                    </div>
                </div>
                <?php } ?>
        </div>
    </div>
</header>
    <?php include '../components/alert.php'; ?>
<div class="sidebar-overlay" id="sidebar-overlay"></div>
<div class="sidebar-container">
    <div class="sidebar">
        <button type="button" class="sidebar-close" id="sidebar-close" aria-label="Close Sidebar"><i class="fa-solid fa-xmark"></i></button>
        <?php if ($select_profile->rowCount() > 0) { ?>
                <div class="profile">
                   <img src="../uploaded_files/<?= e($fetch_profile['image']); ?>" class="logo-img" width="100">
                    <p><?= e($fetch_profile['name']); ?></p>
                </div>
                <?php } ?>

                <h5>Menu</h5>
                <div class="navbar">
                    <ul>
                        <li><a href="dashboard.php"><i class="fa-solid fa-house"></i>Dashboard</a></li>
                        <li><a href="add_products.php"><i class="fa-solid fa-bag-shopping"></i>Add Products</a></li>
                        <li><a href="view_products.php"><i class="fa-solid fa-shop"></i>View Products</a></li>
                        <li><a href="user_accounts.php"><i class="fa-solid fa-user"></i>Accounts</a></li>
                        <li><a href="../components/admin_logout.php" onclick="return confirm('logout from this website?')"><i class="fa-solid fa-door-open"></i>Logout</a></li>
                    </ul>
                </div>

                <h5>Find Us</h5>
                <div class="social-links">
                    <i class="fa-brands fa-facebook"></i>
                    <i class="fa-brands fa-instagram"></i>
                    <i class="fa-brands fa-linkedin"></i>
                    <i class="fa-brands fa-x-twitter"></i>
                        <i class="fa-brands fa-pinterest"></i>
                </div>
    </div>
</div>