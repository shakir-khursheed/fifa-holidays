<?php $currentAdminPage = $adminPage ?? 'dashboard'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMIN_URL ?>assets/css/admin.css">
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2><?= clean(SITE_NAME) ?></h2>
        <small>Admin Panel</small>
    </div>
    <nav class="sidebar-nav">
        <a href="<?= ADMIN_URL ?>" class="<?= $currentAdminPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <div class="sidebar-divider"></div>
        <a href="<?= ADMIN_URL ?>?p=packages" class="<?= in_array($currentAdminPage, ['packages','package-edit']) ? 'active' : '' ?>">
            <i class="fas fa-suitcase"></i> Tour Packages
        </a>
        <a href="<?= ADMIN_URL ?>?p=destinations" class="<?= in_array($currentAdminPage, ['destinations','destination-edit']) ? 'active' : '' ?>">
            <i class="fas fa-map-marker-alt"></i> Destinations
        </a>
        <a href="<?= ADMIN_URL ?>?p=services" class="<?= in_array($currentAdminPage, ['services','service-edit']) ? 'active' : '' ?>">
            <i class="fas fa-concierge-bell"></i> Services
        </a>
        <a href="<?= ADMIN_URL ?>?p=gallery" class="<?= $currentAdminPage === 'gallery' ? 'active' : '' ?>">
            <i class="fas fa-images"></i> Gallery
        </a>
        <a href="<?= ADMIN_URL ?>?p=reviews" class="<?= in_array($currentAdminPage, ['reviews','review-edit']) ? 'active' : '' ?>">
            <i class="fas fa-star"></i> Reviews
        </a>
        <div class="sidebar-divider"></div>
        <a href="<?= ADMIN_URL ?>?p=bookings" class="<?= in_array($currentAdminPage, ['bookings','booking-view']) ? 'active' : '' ?>">
            <i class="fas fa-calendar-check"></i> Bookings
        </a>
        <a href="<?= ADMIN_URL ?>?p=messages" class="<?= $currentAdminPage === 'messages' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Messages
        </a>
        <div class="sidebar-divider"></div>
        <a href="<?= ADMIN_URL ?>?p=pages" class="<?= in_array($currentAdminPage, ['pages','page-edit']) ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i> Pages
        </a>
        <a href="<?= ADMIN_URL ?>?p=settings" class="<?= $currentAdminPage === 'settings' ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <div class="sidebar-divider"></div>
        <a href="<?= BASE_URL ?>" target="_blank">
            <i class="fas fa-external-link-alt"></i> View Site
        </a>
        <a href="<?= ADMIN_URL ?>?p=logout" style="color:var(--admin-danger);">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</aside>

<!-- Main Content -->
<div class="admin-main">
    <div class="admin-topbar">
        <div style="display:flex;align-items:center;gap:15px;">
            <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </button>
            <h1><?= ucwords(str_replace('-', ' ', $currentAdminPage)) ?></h1>
        </div>
        <div class="user-info">
            <i class="fas fa-user-circle"></i> <?= clean($_SESSION['admin_name'] ?? 'Admin') ?>
            <a href="<?= ADMIN_URL ?>?p=logout"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
    <div class="admin-content">
        <?php
        $flash = getFlash();
        if ($flash):
        ?>
        <div class="admin-alert admin-alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
            <?= clean($flash['message']) ?>
        </div>
        <?php endif; ?>
