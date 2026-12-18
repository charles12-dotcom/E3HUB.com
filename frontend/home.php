<?php
require_once '../components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Home Page</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let slides = document.querySelectorAll('.slideBox');
        if (!slides.length) return;

        let currentSlide = 0;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            slides[index].classList.add('active');
        }

        function next() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prev() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }

        const nextBtn = document.querySelector('.controls .next');
        const prevBtn = document.querySelector('.controls .previous');

        if (nextBtn) {
            nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                next();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function(e) {
                e.preventDefault();
                prev();
            });
        }

        showSlide(currentSlide);

        function startAutoplay() {
            if (!autoplay) {
                autoplay = setInterval(next, 6000);
            }
        }

        function stopAutoplay() {
            if (autoplay) {
                clearInterval(autoplay);
                autoplay = null;
            }
        }

        startAutoplay();

        const sliderEl = document.querySelector('.slider-container');
        if (sliderEl) {
            sliderEl.addEventListener('mouseenter', stopAutoplay);
            sliderEl.addEventListener('mouseleave', startAutoplay);

            let touchStartX = 0;
            let touchEndX = 0;

            sliderEl.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoplay();
            }, { passive: true });

            sliderEl.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                if (touchEndX < touchStartX - 40) {
                    next();
                } else if (touchEndX > touchStartX + 40) {
                    prev();
                }
                startAutoplay();
            }, { passive: true });
        }

        const timelineSteps = document.querySelectorAll('.timeline .step');
        if (timelineSteps.length) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.25 });

            timelineSteps.forEach(step => revealObserver.observe(step));
        }
    });
    </script>

    <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
    <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/user-style.css?v=4" type="text/css">
</head>
<body>
    <?php include '../components/user_header.php'; ?>

    <div class="slider-container">
        <div class="slider">
            <div class="slideBox active">
                <div class="textBox">
                    <span class="discount-badge">Opening Sale — 30% Off</span>
                    <h1>The Best Place for<br>your GADGETS</h1>
                    <p>Flagship phones, tablets, laptops & more — all in one place.</p>
                    <a href="menu.php" class="btn">Shop the Sale</a>
                </div>
                <div class="imgBox">
                    <img src="../image/Phones and tablets/xiaomi-17-pro.jfif" alt="Xiaomi 17 Pro flagship phone">
                </div>
            </div>
            <div class="slideBox">
                <div class="textBox">
                    <span class="discount-badge">New Arrivals Weekly</span>
                    <h1>Premium Tech.<br>Curated for You.</h1>
                    <p>Hand-picked gadgets, always in stock.</p>
                    <a href="menu.php" class="btn">Explore New Arrivals</a>
                </div>
                <div class="imgBox">
                    <img src="../image/Phones and tablets/amanz-fYru5LNyJiM-unsplash.jpg" alt="Latest smartphone">
                </div>
            </div>
        </div>
        <ul class="controls">
            <li class="next"><i class="fa-solid fa-right-long long-icon"></i></li>
            <li class="previous"><i class="fa-solid fa-left-long long-icon"></i></li>
        </ul>
    </div>

    <div class="service">
        <div class="heading">
            <h1>Awesome Gadgets <br><span>Delivered Straight</span> to Your Doorstep</h1>
        </div>
        <div class="box-container">
            <div class="box">
                <div class="icon"><i class="fa-solid fa-truck service-icon"></i></div>
                <div class="detail"><h4>Quick, No-Cost Delivery &<br> Setup Included</h4></div>
            </div>
            <div class="box box-yellow">
                <div class="icon"><i class="fa-solid fa-dollar-sign service-icon"></i></div>
                <div class="detail"><h4>30-Day, No-Risk Money-Back<br>Assurance</h4></div>
            </div>
            <div class="box box-pink">
                <div class="icon"><i class="fa-solid fa-headset service-icon"></i></div>
                <div class="detail"><h4>24/7 Expert Help, Always<br>Just a Click Away</h4></div>
            </div>
            <div class="box box-blue">
                <div class="icon"><i class="fa-solid fa-credit-card service-icon"></i></div>
                <div class="detail"><h4>Flexible Payments with<br>Various Credit Card Options</h4></div>
            </div>
        </div>
    </div>

    <div class="categories">
        <div class="heading">
            <h1>Featured Categories</h1>
            <img src="../image/divider-swirls.png" alt="decorative divider" class="divider">
        </div>
        <div class="box-container">
            <div class="box">
                <img src="../image/Phones and tablets/Original Xiaomi 17 Pro Max 512GB 16GB .jfif" alt="Phones and tablets">
                <a href="menu.php" class="btn">Phones</a>
            </div>
            <div class="box">
                <img src="../image/laptops/Early Dell XPS 15 9500 product page confirms….jfif" alt="Laptops">
                <a href="menu.php" class="btn">Laptops</a>
            </div>
            <div class="box">
                <img src="../image/acessoriez/24,000mAh 3-Port Portable Charger with 140W….jfif" alt="Accessories">
                <a href="menu.php" class="btn">Accessories</a>
            </div>
            <div class="box">
                <img src="../image/audio/JBL Headphones.jpg" alt="Headphones">
                <a href="menu.php" class="btn">Headphones</a>
            </div>
            <div class="box">
                <img src="../image/Games/download (4).jfif" alt="Gaming consoles">
                <a href="menu.php" class="btn">Consoles</a>
            </div>
            <div class="box">
                <img src="../image/smartwatches/Samsung Galaxy Watch 7 44mm Bluetooth AI….jfif" alt="Smartwatches">
                <a href="menu.php" class="btn">Watches</a>
            </div>
        </div>
    </div>

    <div class="taste">
        <div class="heading">
            <span>Fresh Picks</span>
            <h1>Buy any GADGET item & GET 10% OFF</h1>
            <img src="../image/divider-swirls.png" alt="decorative divider" class="divider">
        </div>
        <div class="box-container">
            <div class="box">
                <div class="overlay"></div>
                <img src="../image/audio/4608308426347448704.jfif" alt="Headphones">
                <div class="detail fadein-bottom">
                    <h1>HEADPHONES</h1>
                    <div class="flex-btn"><a href="menu.php" class="btn">Shop Now</a></div>
                </div>
            </div>
            <div class="box">
                <div class="overlay"></div>
                <img src="../image/smartwatches/Das Xiaomi Smart Band 9 Pro ist ein vielseitiger….jfif" alt="Smartwatch">
                <div class="detail fadein-bottom">
                    <h1>SMARTWATCHES</h1>
                    <div class="flex-btn"><a href="menu.php" class="btn">Shop Now</a></div>
                </div>
            </div>
            <div class="box">
                <div class="overlay"></div>
                <img src="../image/Games/asus-rog-xbox-ally-x.jpeg" alt="Handheld gaming console">
                <div class="detail fadein-bottom">
                    <h1>GAMING</h1>
                    <div class="flex-btn"><a href="menu.php" class="btn">Shop Now</a></div>
                </div>
            </div>
        </div>
    </div>

    <div class="offer-container">
        <div class="overlay"></div>
        <div class="detail">
            <h1>A good gadget is the best choice<br>for a comfortable lifestyle</h1>
            <p>The best gadget will help pull you through your worst situations,<br>and make your life comfortable,<br>even in the worst situation</p>
            <a href="menu.php" class="btn">Shop Now</a>
        </div>
    </div>

    <div class="taste2">
        <div class="t-banner">
            <div class="overlay"></div>
            <img src="../image/Phones and tablets/samsung.jpg" alt="Samsung devices">
            <div class="detail">
                <h1>Find your everyday essentials</h1>
                <p>Discover over the top Gadgets from all over the world <br>from Japan to Canada<br>Finland to South-Africa</p>
                <div class="spec-strip">
                    <span>Worldwide Sourcing</span>
                    <span>2-Day Dispatch</span>
                    <span>30-Day Returns</span>
                </div>
                <a href="menu.php" class="btn">explore more</a>
            </div>
        </div>
        <div class="box-container">
            <div class="box">
                <div class="box-overlay"></div>
                <img src="../image/laptops/Apple MacBook Air 13 inch laptop, now with the….jfif" alt="Apple MacBook Air 13-inch">
                <div class="box-details fadein-bottom">
                    <h1>$999.99</h1>
                    <p>Apple MacBook Air 13-inch</p>
                    <a href="menu.php" class="btn">explore more</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="../image/Phones and tablets/2-in-1 17pro max Tablet PC.jfif" alt="2-in-1 tablet PC">
                <div class="box-details fadein-bottom">
                    <h1>$649.99</h1>
                    <p>2-in-1 17pro max Tablet PC</p>
                    <a href="menu.php" class="btn">explore more</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="../image/Phones and tablets/Tablet S10 Pro.jpeg" alt="Tablet S10 Pro">
                <div class="box-details fadein-bottom">
                    <h1>$729.99</h1>
                    <p>Tablet S10 Pro</p>
                    <a href="menu.php" class="btn">explore more</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="../image/Games/The New Xbox Series X _ Xbox.jfif" alt="Xbox Series X console">
                <div class="box-details fadein-bottom">
                    <h1>$499.99</h1>
                    <p>Xbox Series X</p>
                    <a href="menu.php" class="btn">explore more</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="../image/smartwatches/Bag great deals on incredible Apple Watch Series….jfif" alt="Apple Watch Series">
                <div class="box-details fadein-bottom">
                    <h1>$399.99</h1>
                    <p>Apple Watch Series</p>
                    <a href="menu.php" class="btn">explore more</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="../image/audio/Sony WH-1000XM5 Premium Noise Canceling….jfif" alt="Sony WH-1000XM5 headphones">
                <div class="box-details fadein-bottom">
                    <h1>$349.99</h1>
                    <p>Sony WH-1000XM5 Noise Canceling</p>
                    <a href="menu.php" class="btn">explore more</a>
                </div>
            </div>
        </div>
    </div>

    <div class="sale-banner">
        <div class="box-container">
            <img src="../image/iPhone 13.jfif" alt="iPhone 13">
            <div class="detail">
                <h1>Hot Deal! Sale Up to <span>20% off</span></h1>
                <p>Offer ends July 31st, 2026</p>
                <a href="menu.php" class="btn">Shop Now</a>
            </div>
        </div>
    </div>

    <div class="usage">
        <div class="heading">
            <h1>How it Works</h1>
            <img src="../image/divider-swirls.png" alt="decorative divider" class="divider">
        </div>
        <div class="timeline">
            <div class="timeline-line"></div>
            <div class="step">
                <div class="step-marker">
                    <i class="fa-solid fa-basket-shopping step-icon"></i>
                    <span class="step-num">01</span>
                </div>
                <h3>Browse the Catalog</h3>
                <p>Explore phones, laptops, audio & more</p>
            </div>
            <div class="step">
                <div class="step-marker">
                    <i class="fa-solid fa-credit-card step-icon"></i>
                    <span class="step-num">02</span>
                </div>
                <h3>Place Your Order</h3>
                <p>Secure checkout in a few clicks</p>
            </div>
            <div class="step">
                <div class="step-marker">
                    <i class="fa-solid fa-shopping-basket step-icon"></i>
                    <span class="step-num">03</span>
                </div>
                <h3>We Pack With Care</h3>
                <p>Every gadget checked before it ships</p>
            </div>
            <div class="step">
                <div class="step-marker">
                    <i class="fa-solid fa-truck step-icon"></i>
                    <span class="step-num">04</span>
                </div>
                <h3>Fast Delivery</h3>
                <p>Nationwide shipping, tracked door-to-door</p>
            </div>
            <div class="step">
                <div class="step-marker">
                    <i class="fa-solid fa-map step-icon"></i>
                    <span class="step-num">05</span>
                </div>
                <h3>Track Your Order</h3>
                <p>Live updates from warehouse to doorstep</p>
            </div>
            <div class="step">
                <div class="step-marker">
                    <i class="fa-solid fa-laugh step-icon"></i>
                    <span class="step-num">06</span>
                </div>
                <h3>Enjoy Your Gadget</h3>
                <p>Unbox premium tech, ready to use</p>
            </div>
        </div>
    </div>

    <div class="pride">
        <div class="detail">
            <h1>We Pride Ourselves On <br>Fresh Quality Gadgets...</h1>
            <p>The best high quality air pod pro max...<br>noise cancellation speakers<br>THE BEST...</p>
            <a href="menu.php" class="btn">Shop Now</a>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
    <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
    <script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
</body>
</html>