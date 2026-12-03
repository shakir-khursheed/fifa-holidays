<?php
/**
 * Admin Panel Router
 */
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$adminPage = isset($_GET['p']) ? clean($_GET['p']) : 'dashboard';

// Pages that don't require auth
$publicPages = ['login'];

// Check authentication
if (!in_array($adminPage, $publicPages)) {
    if (!isset($_SESSION['admin_id'])) {
        redirect(ADMIN_URL . '?p=login');
    }
}

// Handle login/logout
if ($adminPage === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $admin = db()->fetch("SELECT * FROM admin_users WHERE username = ? AND is_active = 1", [$username]);
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'] ?: $admin['username'];
            $_SESSION['admin_role'] = $admin['role'];
            db()->update('admin_users', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$admin['id']]);
            redirect(ADMIN_URL);
        } else {
            $loginError = 'Invalid username or password.';
        }
    } catch (Exception $e) {
        $loginError = 'Database error. Please run install.php first.';
    }
}

if ($adminPage === 'logout') {
    session_destroy();
    redirect(ADMIN_URL . '?p=login');
}

// Valid admin pages
$validAdminPages = ['dashboard', 'login', 'packages', 'package-edit', 'destinations', 'destination-edit',
                     'services', 'service-edit', 'gallery', 'reviews', 'review-edit',
                     'bookings', 'booking-view', 'messages', 'settings', 'pages', 'page-edit'];

if (!in_array($adminPage, $validAdminPages)) {
    $adminPage = 'dashboard';
}

// Login page (no layout wrapper)
if ($adminPage === 'login') {
    include __DIR__ . '/pages/login.php';
    exit;
}

// Include admin layout
include __DIR__ . '/includes/header.php';

$pageFile = __DIR__ . '/pages/' . $adminPage . '.php';
if (file_exists($pageFile)) {
    include $pageFile;
} else {
    echo '<div class="admin-content"><h2>Page not found</h2></div>';
}

include __DIR__ . '/includes/footer.php';
