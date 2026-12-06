<?php
require_once 'includes/auth.php';
requireLogin();
?>
<?php
$pageTitle = 'About | Coastal & Reef Conservation Group';

include 'includes/header.php';
?>

<main>
    <section class="page-banner">
        <h1>About Our Group</h1>
        <p>Founded as a community-driven conservation initiative dedicated to protecting coastal and reef environments.</p>
    </section>

    <section class="section-block">
        <div class="container">
            <div class="grid-3">
                <article class="card">
                    <img src="images/about-team.jpg" alt="Conservation team placeholder" class="card-img">
                    <div class="card-body">
                        <span class="badge">Our Story</span>
                        <h3>Community-Led Action</h3>
                        <p>Coastal &amp; Reef Conservation Group brings neighbors, students, and local volunteers together for practical shoreline care.</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-body">
                        <span class="badge">Leadership</span>
                        <h3>Field &amp; Program Leads</h3>
                        <p><strong>Maya Lin:</strong> Cleanup &amp; Logistics Coordinator</p>
                        <p><strong>Devon Brooks:</strong> Marine &amp; Watershed Educator</p>
                        <p><strong>Talia Gomez:</strong> Volunteer &amp; Outreach Lead</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-body">
                        <span class="badge">Impact</span>
                        <h3>Local Milestones</h3>
                        <p>Over <strong>420+</strong> volunteer hours logged, <strong>18</strong> shoreline drives hosted, and dozens of classroom talks delivered.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section-block section-soft">
        <div class="container">
            <div class="section-heading">
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers for first-time volunteers and community partners.</p>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question">Do I need prior conservation experience to join? <span>+</span></button>
                <div class="faq-answer">No experience is required. Our coordinators give a quick safety and sorting briefing before every activity.</div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question">Should I bring my own gear? <span>+</span></button>
                <div class="faq-answer">Bring reusable water, sun protection, and closed-toe shoes; gloves and collection supplies are provided at events.</div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question">Can schools or youth groups partner with the group? <span>+</span></button>
                <div class="faq-answer">Yes—use the Join/Contact page to request a workshop or group cleanup session.</div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>