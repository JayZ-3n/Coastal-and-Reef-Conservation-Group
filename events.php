<?php
require_once 'includes/auth.php';
requireLogin();
?>

<?php
$pageTitle = 'Events & Gallery | Coastal & Reef Conservation Group';
include 'includes/header.php';

$events = [
    [
        'title' => 'South Bay Shoreline Cleanup',
        'category' => 'cleanup',
        'label' => 'Cleanup',
        'date' => 'Dec 26, 2026',
        'image' => 'images/Bay-cleanup.webp',
        'desc' => 'Morning coastal waste removal and recycling sorting along the southern bay.'
    ],
    [
        'title' => 'Coral & Coastal Runoff Talk',
        'category' => 'workshop',
        'label' => 'Workshop',
        'date' => 'Jan 16, 2027',
        'image' => 'images/land-runoff.webp',
        'desc' => 'Interactive session on how land-based runoff affects reef health and what helps.'
    ],
    [
        'title' => 'Past Outing: Harbor Dune Restoration',
        'category' => 'gallery',
        'label' => 'Gallery',
        'date' => 'Jan 9, 2027',
        'image' => 'images/dune-planting.jpg',
        'desc' => 'Highlight from a recent community outing clearing coastal litter and planting native dune grass.'
    ]
];
?>

<main>
    <section class="page-banner">
        <h1>Events &amp; Gallery</h1>
        <p>Filter upcoming cleanups and workshops or browse recent coastal conservation highlights.</p>
    </section>

    <section class="section-block">
        <div class="container">
            <div class="filter-bar" role="group" aria-label="Filter events by category">
                <button type="button" class="filter-btn active" data-category="all" title="Show all events and gallery items">All</button>
                <button type="button" class="filter-btn" data-category="cleanup" title="Show beach and shoreline cleanups">Cleanups</button>
                <button type="button" class="filter-btn" data-category="workshop" title="Show educational workshops and talks">Workshops</button>
                <button type="button" class="filter-btn" data-category="gallery" title="Show photos from past outings">Gallery</button>
            </div>

            <div class="grid-3">
                <?php foreach ($events as $event): ?>
                    <article class="card event-card" data-category="<?php echo htmlspecialchars($event['category']); ?>">
                        <img src="<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="card-img">
                        <div class="card-body">
                            <span class="badge"><?php echo htmlspecialchars($event['label']); ?></span>
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="card-meta"><?php echo htmlspecialchars($event['date']); ?></p>
                            <p><?php echo htmlspecialchars($event['desc']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>