<?php
/**
 * Main Router
 * Routes all requests to the appropriate page
 */
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

// Get the requested page
$page = isset($_GET['page']) ? clean($_GET['page']) : 'home';

// Valid pages
$validPages = ['home', 'packages', 'package', 'book-tour', 'about', 'contact', 'gallery'];

if (!in_array($page, $validPages)) {
    $page = 'home';
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($page === 'book-tour') {
        require_once __DIR__ . '/pages/process-booking.php';
    } elseif ($page === 'contact') {
        require_once __DIR__ . '/pages/process-contact.php';
    }
}

// Include header
include __DIR__ . '/includes/header.php';

// Include the page
$pageFile = __DIR__ . '/pages/' . $page . '.php';
if (file_exists($pageFile)) {
    include $pageFile;
} else {
    include __DIR__ . '/pages/home.php';
}

// Include footer
include __DIR__ . '/includes/footer.php';
