<?php
require_once __DIR__ . '/../config.php';

/**
 * Get a site setting from the database, with fallback
 */
function getSetting($key, $default = '') {
    try {
        $result = db()->fetch("SELECT setting_value FROM site_settings WHERE setting_key = ?", [$key]);
        return $result ? $result['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Update a site setting
 */
function updateSetting($key, $value) {
    $existing = db()->fetch("SELECT id FROM site_settings WHERE setting_key = ?", [$key]);
    if ($existing) {
        db()->update('site_settings', ['setting_value' => $value], 'setting_key = ?', [$key]);
    } else {
        db()->insert('site_settings', ['setting_key' => $key, 'setting_value' => $value]);
    }
}

/**
 * Sanitize input
 */
function clean($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate slug from string
 */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text);
}

/**
 * Format price in INR
 */
function formatPrice($amount) {
    return '₹' . number_format($amount, 0);
}

/**
 * Get asset URL
 */
function asset($path) {
    return BASE_URL . 'assets/' . ltrim($path, '/');
}

/**
 * Get upload URL — supports both local uploads and absolute URLs
 * Automatically serves WebP version for non-WebP images when browser supports it
 */
function uploadUrl($path) {
    if (empty($path)) return '';

    // Get the raw URL first
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        $rawUrl = $path;
    } else {
        $rawUrl = BASE_URL . 'uploads/' . ltrim($path, '/');
    }

    // If already WebP, return as-is
    $ext = strtolower(pathinfo(parse_url($rawUrl, PHP_URL_PATH), PATHINFO_EXTENSION));
    if ($ext === 'webp') {
        return $rawUrl;
    }

    // Check if browser supports WebP
    $supportsWebp = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') !== false;

    // Route JPG/PNG through WebP converter
    if ($supportsWebp && in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        return BASE_URL . 'webp.php?src=' . urlencode($rawUrl) . '&q=80';
    }

    return $rawUrl;
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * Flash message helper
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Handle file upload
 */
function handleUpload($file, $directory, $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif']) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'error' => 'No file uploaded'];
    }

    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }

    if ($file['size'] > 5 * 1024 * 1024) { // 5MB max
        return ['success' => false, 'error' => 'File too large (max 5MB)'];
    }

    $uploadDir = UPLOAD_DIR . $directory . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $directory . '/' . $filename];
    }

    return ['success' => false, 'error' => 'Upload failed'];
}

/**
 * Truncate text
 */
function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Get current page slug from URL
 */
function getCurrentPage() {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = trim(str_replace(BASE_URL, '', $uri), '/');
    return $uri ?: 'home';
}

/**
 * Check if current page matches
 */
function isPage($page) {
    return getCurrentPage() === $page;
}

/**
 * Star rating HTML
 */
function starRating($rating) {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
    }
    return $html;
}
