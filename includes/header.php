<?php
// Default page title if not set on the individual page
$pageTitle = $pageTitle ?? 'Coastal & Reef Conservation Group';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?php echo $currentPage === 'index.php' ? 'page-home' : 'page-sub'; ?>">
    <header class="site-header">
        <div class="nav-pill">
            <a href="index.php" class="brand">
                <span class="brand-mark" aria-hidden="true">CR</span>
                <span class="brand-text">
                    <strong>COASTAL &amp; REEF</strong>
                    <small>CONSERVATION</small>
                </span>
            </a>

            <button type="button" class="nav-toggle" title= "Open or close navigation menu" aria-label="Toggle navigation" aria-expanded="false">
                &#9776;
            </button>

            <nav class="main-nav" aria-label="Main Navigation">
                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="programs.php" class="<?php echo $currentPage === 'programs.php' ? 'active' : ''; ?>">Programs/Activities</a></li>
                    <li><a href="about.php" class="<?php echo $currentPage === 'about.php' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="events.php" class="<?php echo $currentPage === 'events.php' ? 'active' : ''; ?>">Events/Gallery</a></li>
                    <li><a href="join.php" class="<?php echo $currentPage === 'join.php' ? 'active' : ''; ?>">Join/Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>