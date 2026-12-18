<?php
require_once '../components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $success_msg[] = 'Your message has been sent. We will get back to you shortly.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Contact Us</title>
    <link rel="stylesheet" type="text/css" href="../css/user-style.css?v=4">
    <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
    <style>
        .contact-page { padding: clamp(2rem, 5vw, 4rem) 5vw; }
        .contact-shell { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1.2fr; gap: 2rem; }
        .contact-card, .contact-form { background: rgba(21, 23, 31, 0.92); border: 1px solid var(--border); border-radius: 18px; padding: 1.5rem; }
        .contact-card h3, .contact-form h3 { margin-top: 0; }
        .contact-card p, .contact-card a { color: var(--mute); }
        .contact-form .input-field { margin-bottom: 1rem; }
        .contact-form input, .contact-form textarea { width: 100%; background: var(--panel-2); border: 1px solid var(--border); border-radius: 12px; color: var(--paper); padding: 0.9rem 1rem; }
        .contact-form textarea { min-height: 160px; resize: vertical; }
        @media (max-width: 760px) { .contact-shell { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include_once '../components/user_header.php'; ?>

    <div class="banner" style="--banner-image: url('../image/airpod.jfif');">
        <div class="detail">
            <h1>Contact Us</h1>
            <p>Need help? Reach out about orders, products or support.</p>
            <span>
                <a href="home.php">HOME</a>
                <i class="fa-solid fa-right-long"></i>CONTACT
            </span>
        </div>
    </div>

    <div class="contact-page">
        <div class="contact-shell">
            <div class="contact-card">
                <h3>Get in touch</h3>
                <p><i class="fa-solid fa-phone box-icon"></i> +234-81-195-0-7157</p>
                <p><i class="fa-solid fa-envelope box-icon"></i> ebeaguc@gmail.com</p>
                <p><i class="fa-solid fa-map-marker-alt box-icon"></i> Lagos, Nigeria.</p>
                <a href="mailto:ebeaguc@gmail.com" class="btn">Email support</a>
            </div>

            <form method="post" class="contact-form">
                <h3>Send a message</h3>
                <div class="input-field">
                    <input type="text" name="name" placeholder="Your full name" required>
                </div>
                <div class="input-field">
                    <input type="email" name="email" placeholder="Your email" required>
                </div>
                <div class="input-field">
                    <textarea name="message" placeholder="Tell us how we can help" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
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
