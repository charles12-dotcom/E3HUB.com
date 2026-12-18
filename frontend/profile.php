<?php
require_once '../components/connect.php';

if (!isset($_COOKIE['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_COOKIE['user_id'];
$select_profile = $conn->prepare("SELECT * FROM users WHERE UserId = ? LIMIT 1");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

if (!$fetch_profile) {
    header('Location: login.php');
    exit();
}

$count_cart = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
$count_cart->execute([$user_id]);
$total_cart = (int) $count_cart->fetchColumn();

$count_wishlist = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
$count_wishlist->execute([$user_id]);
$total_wishlist = (int) $count_wishlist->fetchColumn();

$count_orders = $conn->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$count_orders->execute([$user_id]);
$total_orders = (int) $count_orders->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - My Profile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/user-style.css?v=2">
    <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
    <style>
        .profile-page { padding: clamp(2rem, 5vw, 4rem) 5vw; }
        .profile-shell { max-width: 960px; margin: 0 auto; display: grid; grid-template-columns: 320px 1fr; gap: 2rem; }
        .profile-card, .stats-grid .stat-box { background: rgba(21, 23, 31, 0.9); border: 1px solid var(--border); border-radius: 18px; padding: 1.5rem; }
        .profile-card { text-align: center; }
        .profile-card img { width: 140px; height: 140px; object-fit: cover; border-radius: 50%; margin: 0 auto 1rem; border: 3px solid var(--gold); }
        .profile-card h2 { margin: 0.5rem 0; font-family: var(--font-display); }
        .profile-card .email { color: var(--mute); margin-bottom: 1rem; }
        .profile-card .btn { display: inline-block; margin-top: 0.5rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, minmax(140px, 1fr)); gap: 1rem; }
        .stat-box { text-align: center; }
        .stat-box strong { display: block; font-size: 2rem; color: var(--gold); font-family: var(--font-mono); }
        .stat-box span { color: var(--mute); text-transform: uppercase; letter-spacing: 0.08em; font-size: 0.7rem; }
        .profile-details { margin-top: 1rem; }
        .profile-details .detail-row { display: flex; justify-content: space-between; padding: 0.9rem 0; border-bottom: 1px solid var(--border); }
        .profile-details .detail-row span:first-child { color: var(--mute); }
        @media (max-width: 720px) { .profile-shell { grid-template-columns: 1fr; } .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include_once '../components/user_header.php'; ?>

    <div class="banner" style="--banner-image: url('../image/airpod.jfif');">
        <div class="detail">
            <h1>My Profile</h1>
            <p>Manage your account, orders, wishlist and basic details.</p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>PROFILE
            </span>
        </div>
    </div>

    <div class="profile-page">
        <div class="profile-shell">
            <aside class="profile-card">
                <?php if (!empty($fetch_profile['image'])) : ?>
                    <img src="../uploaded_files/<?= e($fetch_profile['image']); ?>" alt="Profile image">
                <?php else : ?>
                    <div class="no-image" style="width:140px;height:140px;border-radius:50%;margin:0 auto 1rem;background:var(--panel-2);display:grid;place-items:center;border:3px solid var(--gold);"><i class="fa-solid fa-user" style="font-size:3rem;color:var(--gold);"></i></div>
                <?php endif; ?>
                <h2><?= e($fetch_profile['name'] ?? 'Customer'); ?></h2>
                <p class="email"><?= e($fetch_profile['email'] ?? ''); ?></p>
                <a href="home.php" class="btn">Continue Shopping</a>
            </aside>

            <section>
                <div class="stats-grid">
                    <div class="stat-box">
                        <strong><?= $total_orders; ?></strong>
                        <span>Orders</span>
                    </div>
                    <div class="stat-box">
                        <strong><?= $total_cart; ?></strong>
                        <span>Cart</span>
                    </div>
                    <div class="stat-box">
                        <strong><?= $total_wishlist; ?></strong>
                        <span>Wishlist</span>
                    </div>
                </div>

                <div class="profile-details profile-card" style="margin-top:1rem; text-align:left;">
                    <h3 style="margin-top:0;">Account Details</h3>
                    <div class="detail-row">
                        <span>Name</span>
                        <strong><?= e($fetch_profile['name'] ?? ''); ?></strong>
                    </div>
                    <div class="detail-row">
                        <span>Email</span>
                        <strong><?= e($fetch_profile['email'] ?? ''); ?></strong>
                    </div>
                    <div class="detail-row">
                        <span>User ID</span>
                        <strong><?= e($fetch_profile['UserId'] ?? $fetch_profile['user_id'] ?? ''); ?></strong>
                    </div>
                    <div class="detail-row">
                        <span>Wishlist</span>
                        <strong><?= $total_wishlist; ?> items</strong>
                    </div>
                    <div class="detail-row">
                        <span>Cart</span>
                        <strong><?= $total_cart; ?> items</strong>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
    <?php include '../components/alert.php'; ?>
    <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
</body>
</html>
