<?php
/**
 * topnav.php — Sticky navigation bar (shared across all pages)
 * Usage: <?php include 'topnav.php'; ?>
*/

// Determine the current page for active-link styling (PHP-side fallback)
$current_page = basename($_SERVER['PHP_SELF']);
function is_active($page)
{
global $current_page;
return ($current_page === $page) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="icon" type="image/png" href="images/logo/triscopemetrics.png" />
    <meta name="theme-color" content="#ffffff" />
    <title>
        <?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | Triscope Metrics PH' : 'Triscope Metrics PH — Thesis Progress'; ?>
    </title>
    <meta name="description"
        content="<?php echo isset($page_desc) ? htmlspecialchars($page_desc) : 'Track our thesis research progress, meet the team, and explore our work.'; ?>" />

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap"
        rel="stylesheet" />

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>

    <!-- ======================= TOP NAVIGATION ======================= -->
    <header class="topnav" role="banner">
        <div class="container">

            <!-- Brand -->
            <a class="nav-brand" href="index.php" aria-label="ThesisHub Home">
                <img class="nav-logo" src="images/logo/triscopemetrics.png" alt="Triscope Metrics PH logo" />
                <div class="nav-brand-text">
                    <span class="nav-brand-name">Triscope Metrics PH</span>
                    <span class="nav-brand-sub">Research Progress</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="nav-links" id="navLinks" role="navigation" aria-label="Main navigation">
                <a href="index.php" class="<?php echo trim(is_active('index.php')); ?>">Home</a>
                <a href="about.php" class="<?php echo trim(is_active('about.php')); ?>">About Us</a>
                <a href="gallery.php" class="<?php echo trim(is_active('gallery.php')); ?>">Gallery</a>
                <a href="progress.php" class="<?php echo trim(is_active('progress.php')); ?>">Progress</a>
                <a href="contact.php" class="nav-cta <?php echo trim(is_active('contact.php')); ?>">Contact</a>
            </nav>

            <!-- Mobile Hamburger -->
            <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false"
                aria-controls="navLinks">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </header>
    <!-- ============================================================== -->