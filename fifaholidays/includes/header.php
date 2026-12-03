<?php
$currentPage = $page ?? 'home';
$metaTitle = META_TITLE;
$metaDesc = META_DESCRIPTION;

// Try to load dynamic settings
try {
    $siteName = getSetting('site_name', SITE_NAME);
} catch (Exception $e) {
    $siteName = SITE_NAME;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($metaTitle) ?></title>
    <meta name="description" content="<?= clean($metaDesc) ?>">
    <meta name="keywords" content="<?= META_KEYWORDS ?>">

    <!-- DNS Prefetch & Preconnect for speed -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//fifaholidays.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fifaholidays.com" crossorigin>
    <meta name="theme-color" content="#0f0f1a">

    <!-- Critical CSS: Fonts (swap for fast first paint) -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Main CSS (preload for speed) -->
    <link rel="preload" href="<?= BASE_URL ?>assets/css/style.css?v=20261202c" as="style">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=20261202c">

    <!-- Font Awesome (deferred — icons load after first paint) -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/images/favicon.png">

    <!-- Performance: prevent render-blocking -->
    <style>
        /* Critical inline styles for above-the-fold layout stability */
        .top-bar { min-height: 38px; }
        .header { min-height: 74px; }
        .hero { min-height: 85vh; }
        img[loading="lazy"] { content-visibility: auto; }
    </style>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-contacts">
            <a href="mailto:<?= CONTACT_EMAIL ?>"><i class="fas fa-envelope"></i><?= CONTACT_EMAIL ?></a>
            <a href="mailto:<?= CONTACT_EMAIL_2 ?>"><i class="fas fa-envelope"></i><?= CONTACT_EMAIL_2 ?></a>
        </div>
        <div class="top-contacts">
            <a href="tel:<?= CONTACT_PHONE ?>"><i class="fas fa-phone"></i><?= CONTACT_PHONE ?></a>
            <a href="tel:<?= CONTACT_PHONE_2 ?>"><i class="fas fa-phone"></i><?= CONTACT_PHONE_2 ?></a>
        </div>
    </div>
</div>

<!-- Header -->
<header class="header">
    <div class="container">
        <a href="<?= BASE_URL ?>" class="logo">
            <?php $logoUrl = getSetting('site_logo', ''); ?>
            <?php if ($logoUrl): ?>
                <img src="<?= clean($logoUrl) ?>" alt="<?= clean($siteName) ?>" style="height:50px;">
            <?php else: ?>
                <span class="logo-text"><?= clean($siteName) ?></span>
            <?php endif; ?>
        </a>

        <nav>
            <button class="nav-toggle" onclick="toggleNav()" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="nav-links" id="navLinks">
                <a href="<?= BASE_URL ?>" class="<?= $currentPage === 'home' ? 'active' : '' ?>">Home</a>
                <a href="<?= BASE_URL ?>?page=packages" class="<?= $currentPage === 'packages' ? 'active' : '' ?>">Packages</a>
                <a href="<?= BASE_URL ?>?page=book-tour" class="<?= $currentPage === 'book-tour' ? 'active' : '' ?>">Book Tour</a>
                <a href="<?= BASE_URL ?>?page=about" class="<?= $currentPage === 'about' ? 'active' : '' ?>">About</a>
                <a href="<?= BASE_URL ?>?page=contact" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact Us</a>
            </div>
        </nav>
    </div>
</header>
