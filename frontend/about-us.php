<?php
/*
  ABOUT US + SELLER PROGRAMME — E3-HUB
  File location: frontend/about-us.php
  components/ is a sibling of frontend/ under E3HUB.com/, so includes below
  go up one level first.

  connect.php MUST run before user_header.php — user_header.php uses $conn
  (your DB connection) but doesn't establish it itself. Without this line
  first, you get "Undefined variable: conn" / "Call to a member function
  prepare() on null".
*/
require_once '../components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else{
    $user_id = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E3HUB - About Us</title>
  <link rel="stylesheet" type="text/css" href="../css/user-style.css?v=4">
  <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
  <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
  <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
  <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
  <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
<!--
  Tokens used below (--void, --gold, --panel, --border, --mute, --font-display,
  --font-body, --font-mono, --ease, --shadow-elevated) are assumed to already
  exist in your global stylesheet. --font-display (Fraunces) is the one I'm
  least sure of the exact name for — it falls back to plain serif if missing.
  Font Awesome is assumed already loaded via user_header.php.
-->

<style>  
  .about-page {
    background: var(--void);
    color: var(--text-primary, #F1EDE4);
    font-family: var(--font-body);
    padding: clamp(3rem, 6vw, 5rem) 5vw 6rem;
  }

  .about-page section { max-width: 760px; margin: 0 auto; }

  .about-page .eyebrow {
    font-family: var(--font-mono);
    font-size: 12px;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--gold);
    margin: 0 0 16px;
  }

  .about-page h1, .about-page h2 {
    font-family: var(--font-display, serif);
    line-height: 1.2;
    font-weight: 600;
    margin: 0 0 20px;
  }
  .about-page h1 { font-size: clamp(32px, 5vw, 48px); }
  .about-page h2 { font-size: clamp(24px, 3vw, 32px); }

  .about-page .lede {
    font-size: 16px;
    line-height: 1.7;
    color: var(--mute);
    max-width: 560px;
    margin: 0 0 32px;
  }

  /* Mission */
  .mission-block { margin-top: 72px; }
  .mission-block blockquote {
    border-left: 3px solid var(--gold);
    background: rgba(201, 162, 75, 0.06);
    padding: 24px 28px;
    margin: 0;
    font-family: var(--font-display, serif);
    font-style: italic;
    font-size: 20px;
    line-height: 1.6;
  }
  .mission-block .label {
    display: block;
    font-family: var(--font-mono);
    font-style: normal;
    font-size: 11px;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 10px;
  }

  /* Card grids — same hover language as .step-marker in home.php */
  .card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin: 32px 0;
  }
  .info-card {
    position: relative;
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 28px 24px;
    overflow: hidden;
    transition: border-color 260ms var(--ease), box-shadow 260ms var(--ease), transform 260ms var(--ease);
  }
  .info-card:hover {
    border-color: var(--gold);
    box-shadow: var(--shadow-elevated);
    transform: translateY(-4px);
  }
  .info-card i { color: var(--gold); font-size: 20px; margin-bottom: 14px; display: block; }
  .info-card h3 { font-family: var(--font-body); font-weight: 600; font-size: 16px; margin: 0 0 8px; }
  .info-card p { font-size: 14px; color: var(--mute); line-height: 1.6; margin: 0; }

  /* Founder note */
  .founder-note { margin-top: 72px; }
  .founder-note .card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 32px;
  }
  .founder-note p.quote {
    font-family: var(--font-display, serif);
    font-style: italic;
    font-size: 18px;
    line-height: 1.7;
    margin: 0 0 14px;
  }
  .founder-note .sig { font-family: var(--font-mono); font-size: 12px; color: var(--gold); }

  /* CTA */
  .cta-row { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 48px; max-width: 760px; margin-left: auto; margin-right: auto; }
  .btn-gold, .btn-ghost {
    font-family: var(--font-body);
    font-weight: 600;
    font-size: 14px;
    padding: 14px 28px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    transition: transform 200ms var(--ease), box-shadow 200ms var(--ease);
  }
  .btn-gold { background: var(--gold); color: var(--void); border: none; }
  .btn-ghost { background: transparent; color: var(--text-primary, #F1EDE4); border: 1px solid var(--border); }
  .btn-gold:hover, .btn-ghost:hover { transform: translateY(-2px); box-shadow: var(--shadow-elevated); }

  /* Section divider — same gradient-line motif as .timeline-line */
  .section-divider {
    max-width: 760px;
    margin: 100px auto 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold) 8%, var(--gold) 92%, transparent);
    opacity: 0.4;
  }

  .programme-section { margin-top: 72px; }

  /* Timeline — reused directly from home.php's "How it Works" component */
  .how-it-works {
    position: relative;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    margin-bottom: 56px;
  }
  .step { position: relative; text-align: center; display: flex; flex-direction: column; align-items: center; }
  .step-circle {
    position: relative; z-index: 2;
    width: 80px; height: 80px; border-radius: 50%;
    background: var(--panel); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 1.2rem;
    overflow: hidden;
    transition: border-color 260ms var(--ease), box-shadow 260ms var(--ease), transform 260ms var(--ease);
  }
  .step-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Ensures the image covers the circle without distortion */
  }
  .step-number {
    position: absolute; top: -10px; right: -10px;
    width: 24px; height: 24px; border-radius: 50%;
    background: var(--gold); color: var(--void);
    font-family: var(--font-mono); font-size: 12px; font-weight: bold;
    display: grid; place-items: center;
  }
  .step h3 { margin: 0 0 0.3rem; font-size: 0.92rem; font-family: var(--font-body); font-weight: 600; }
  .step p { margin: 0; color: var(--mute); font-size: 0.78rem; line-height: 1.5; }
  .step:hover .step-circle { border-color: var(--gold); box-shadow: var(--shadow-elevated); transform: translateY(-4px); }

  @media (max-width: 900px) {
    .how-it-works { grid-template-columns: 1fr; gap: 2.2rem; }
    .step { flex-direction: row; text-align: left; gap: 1.2rem; align-items: center; }
    .step-circle { margin-bottom: 0; flex-shrink: 0; }
  }

  .requirements {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 28px;
    margin-bottom: 48px;
  }
  .requirements h3 {
    font-family: var(--font-mono);
    font-size: 13px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--gold);
    margin: 0 0 16px;
  }
  .requirements ul { margin: 0; padding-left: 20px; color: var(--mute); font-size: 15px; line-height: 2; }

  /* Fallback reveal styles — delete this block if .js-reveal/.in-view
     are already defined globally (they are in home.php) */
  .js-reveal { opacity: 0; transform: translateY(24px); transition: opacity 700ms var(--ease), transform 700ms var(--ease); }
  .js-reveal.in-view { opacity: 1; transform: translateY(0); }

  @media (prefers-reduced-motion: reduce) {
    .js-reveal { opacity: 1; transform: none; transition: none; }
    .info-card, .step-circle, .btn-gold, .btn-ghost { transition: none; }
  }
</style>
</head>

<body>
<?php include_once '../components/user_header.php'; ?>

<main class="about-page">

  <!-- ABOUT US -->
  <section class="about-hero js-reveal">
    <p class="eyebrow">Our story</p>
    <h1>Not another gadget marketplace.</h1>
    <p class="lede">
      Nigeria's gadget market is flooded with unverified sellers and counterfeit products.
      E3-HUB exists to fix that — a curated space where every seller is checked and every
      product is real.
    </p>
  </section>

  <section class="mission-block js-reveal">
    <blockquote>
      <span class="label">Mission</span>
      Connecting buyers with verified sellers of authentic gadgets, backed by
      security-first infrastructure.
    </blockquote>
  </section>

  <section class="js-reveal">
    <h2>Why buyers trust E3-HUB</h2>
    <div class="card-grid">
      <div class="info-card">
        <i class="fa-solid fa-shield-check"></i>
        <h3>Verified sellers</h3>
        <p>Every seller is reviewed before they're allowed to list a single product.</p>
      </div>
      <div class="info-card">
        <i class="fa-solid fa-lock"></i>
        <h3>Security-first</h3>
        <p>Encrypted accounts and sanitized inputs across every layer of the platform.</p>
      </div>
      <div class="info-card">
        <i class="fa-solid fa-gem"></i>
        <h3>Curated, not crowded</h3>
        <p>We choose quality listings over an endless, unfiltered scroll.</p>
      </div>
      <div class="info-card">
        <i class="fa-solid fa-eye"></i>
        <h3>Transparent</h3>
        <p>Clear pricing and real reviews. No hidden fees, no surprises at checkout.</p>
      </div>
    </div>
  </section>

  <section class="founder-note js-reveal">
    <div class="card">
      <p class="quote">
        "Built by a developer tired of buying gadgets that weren't what they were
        promised to be. E3-HUB is the marketplace I wanted to shop on myself."
      </p>
      <span class="sig">— The E3-HUB team</span>
    </div>
  </section>

  <div class="cta-row js-reveal">
    <a href="home.php" class="btn-ghost">Browse gadgets</a>
    <a href="#sell" class="btn-gold">Become a seller</a>
  </div>

  <div class="section-divider"></div>

  <!-- SELLER PROGRAMME -->
  <section class="programme-section js-reveal" id="sell">
    <p class="eyebrow">Seller programme</p>
    <h2>Sell on E3-HUB</h2>
    <p class="lede">
      Reach verified buyers, manage everything from one dashboard, and keep more
      of what you earn.
    </p>

    <div class="card-grid">
      <div class="info-card">
        <i class="fa-solid fa-users"></i>
        <h3>Verified buyer base</h3>
        <p>Sell to people who already trust the platform.</p>
      </div>
      <div class="info-card">
        <i class="fa-solid fa-chart-line"></i>
        <h3>Seller dashboard</h3>
        <p>Track inventory, orders, and earnings in one place.</p>
      </div>
      <div class="info-card">
        <i class="fa-solid fa-shield-halved"></i>
        <h3>Fraud protection</h3>
        <p>Secure transactions are the default, not an add-on.</p>
      </div>
      <div class="info-card">
        <i class="fa-solid fa-sack-dollar"></i>
        <h3>Low fees</h3>
        <p>Keep more of every sale instead of losing it to platform costs.</p>
      </div>
    </div>

    <h3 style="font-family: var(--font-mono); font-size: 13px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--gold); margin-bottom: 8px;">
      How it works
    </h3>
    <div class="how-it-works">
      <div class="step">
        <div class="step-circle">
          <img src="../image/m3.jpg" alt="Register icon">
          <span class="step-number">01</span>
        </div>
        <h3>Register</h3>
        <p>Create your seller account</p>
      </div>
      <div class="step">
        <div class="step-circle">
          <img src="../image/sum3.jpg" alt="Get verified icon">
          <span class="step-number">02</span>
        </div>
        <h3>Get verified</h3>
        <p>We confirm your identity and product source</p>
      </div>
      <div class="step">
        <div class="step-circle">
          <img src="../image/list3.jpg" alt="List products icon">
          <span class="step-number">03</span>
        </div>
        <h3>List products</h3>
        <p>Add your gadgets to the marketplace</p>
      </div>
      <div class="step">
        <div class="step-circle">
          <img src="../image/cust1.jpg" alt="Start selling icon">
          <span class="step-number">04</span>
        </div>
        <h3>Start selling</h3>
        <p>Reach verified buyers and get paid</p>
      </div>
    </div>

    <div class="requirements">
      <h3>Eligibility</h3>
      <ul>
        <li>Valid means of identification</li>
        <li>Proof of product authenticity</li>
        <li>Active phone number and bank details</li>
        <li>Agreement to the seller terms</li>
      </ul>
    </div>

    <a href="../adminpanel/register.php" class="btn-gold">Apply to sell</a>
  </section>

</main>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Generic fade-up reveal for section-level blocks
    var revealEls = document.querySelectorAll('.about-page .js-reveal:not(.step)');
    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });
      revealEls.forEach(function (el) { observer.observe(el); });
    }

    // Staggered reveal for the seller-programme timeline steps
    // (same pattern used for .usage .step in home.php)
    var steps = document.querySelectorAll('.programme-section .step');
    if (steps.length && 'IntersectionObserver' in window) {
      steps.forEach(function (el) { el.classList.add('js-reveal'); });
      var stepList = Array.from(steps);
      var stepObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var idx = stepList.indexOf(entry.target);
            setTimeout(function () { entry.target.classList.add('in-view'); }, idx * 120);
            stepObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });
      steps.forEach(function (el) { stepObserver.observe(el); });
    }
  });
</script>

<?php include '../components/footer.php'; ?>

<script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
<script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
<script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
<script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
<script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
</body>
</html>
