<?php
require_once 'includes/auth.php';
requireLogin();
?>

<?php
$pageTitle = 'Programs & Activities | Coastal & Reef Conservation Group';
include 'includes/header.php';

$programs = [
    [
        'tag' => 'Weekly / Monthly',
        'title' => 'Shoreline Cleanup Crew',
        'schedule' => 'Saturdays · 7:30 AM – 10:00 AM',
        'image' => 'images/beach-cleanup.jpeg',
        'desc' => 'Hands-on beach and coastal trail cleanups with gloves, reusable collection bags, and waste tallying.'
    ],
    [
        'tag' => 'Outreach',
        'title' => 'Reef-Safe Coastal Initiative',
        'schedule' => 'Bi-weekly Community Booths',
        'image' => 'images/reef-exploration.jpg',
        'desc' => 'Helping residents and visitors reduce single-use plastics and choose reef-friendly daily habits.'
    ],
    [
        'tag' => 'Workshops',
        'title' => 'Mangrove & Watershed Watch',
        'schedule' => 'First Sunday of Each Month · 9:00 AM',
        'image' => 'images/mangrove-exploration.jpg',
        'desc' => 'Guided learning walks exploring how mangroves and coastal streams filter water and shelter wildlife.'
    ]
];
?>

<main>
    <section class="page-banner">
        <h1>Programs &amp; Activities</h1>
        <p>Explore how our fictional conservation group supports coastal habitats and engages local volunteers.</p>
    </section>

    <section class="section-block">
        <div class="container">
            <div class="grid-3">
                <?php foreach ($programs as $program): ?>
                    <article class="card">
                        <img src="<?php echo htmlspecialchars($program['image']); ?>" alt="<?php echo htmlspecialchars($program['title']); ?>" class="card-img">
                        <div class="card-body">
                            <span class="badge"><?php echo htmlspecialchars($program['tag']); ?></span>
                            <h3><?php echo htmlspecialchars($program['title']); ?></h3>
                            <p class="card-meta"><?php echo htmlspecialchars($program['schedule']); ?></p>
                            <p><?php echo htmlspecialchars($program['desc']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>