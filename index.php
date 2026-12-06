<?php
require_once 'includes/auth.php';
requireLogin();
?>
<?php
$pageTitle = 'Home | Coastal & Reef Conservation Group';
include 'includes/header.php';
?>

<main>
    <!-- Hero inspired by reference design -->
    <section class="hero-coastal" style="--hero-bg: url('images/hero-coast.jpg');">
        <div class="hero-inner">
            <h1 class="hero-display-title">Protecting Our Coast &amp; Reefs</h1>
            <p class="hero-lead">
                Join local shoreline cleanups, coral reef protection drives, and coastal workshops
                that keep our beaches and marine habitats thriving.
            </p>
            <p class="hero-highlight">Next Community Drive: Saturday, December 19</p>
            <a href="join.php" class="btn-pill" data-tooltip="Sign up to volunteer or send a message">Get Involved</a>
        </div>
    </section>

    <!-- Mission & Quick Highlights -->
    <section class="section-block section-soft">
        <div class="container">
            <div class="section-heading">
                <h2>Our Mission in Action</h2>
                <p>Practical community conservation focused on clean beaches, healthy reefs, and local education.</p>
            </div>

            <div class="grid-3">
                <article class="card">
                    <img src="images/program-cleanup.jpg" alt="Shoreline cleanup placeholder" class="card-img">
                    <div class="card-body">
                        <span class="badge">Shorelines</span>
                        <h3>Beach &amp; Bay Cleanups</h3>
                        <p>Regular morning cleanups remove plastics and debris before they reach reef ecosystems.</p>
                    </div>
                </article>

                <article class="card">
                    <img src="images/program-reef.jpeg" alt="Coral reef conservation" class="card-img">
                    <div class="card-body">
                        <span class="badge">Reef Care</span>
                        <h3>Reef &amp; Runoff Awareness</h3>
                        <p>Community guides on reef-safe sun care, storm drain protection, and coastal stewardship.</p>
                    </div>
                </article>

                <article class="card">
                    <img src="images/program-watershed.jpg" alt="Coastal workshop placeholder" class="card-img">
                    <div class="card-body">
                        <span class="badge">Education</span>
                        <h3>Youth &amp; School Workshops</h3>
                        <p>Hands-on sessions teaching students and families how coastal habitats support marine life.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>