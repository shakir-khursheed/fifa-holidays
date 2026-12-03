<?php
/**
 * WebP Image Proxy & Converter
 * Converts JPG/PNG images to WebP format on-the-fly with caching
 * Usage: webp.php?src=URL_OR_PATH&q=80
 */

// Cache directory
$cacheDir = __DIR__ . '/uploads/webp-cache';
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0755, true);
}

// Get source image
$src = $_GET['src'] ?? '';
$quality = min(90, max(10, intval($_GET['q'] ?? 80)));

if (empty($src)) {
    http_response_code(400);
    exit('Missing src parameter');
}

// Generate cache key from URL + quality
$cacheKey = md5($src . $quality);
$cachePath = $cacheDir . '/' . $cacheKey . '.webp';

// Serve from cache if exists and fresh (7 days)
if (file_exists($cachePath) && (time() - filemtime($cachePath)) < 604800) {
    header('Content-Type: image/webp');
    header('Cache-Control: public, max-age=604800, immutable');
    header('X-WebP-Cache: HIT');
    readfile($cachePath);
    exit;
}

// Determine if external URL or local path
if (strpos($src, 'http://') === 0 || strpos($src, 'https://') === 0) {
    // External URL — download with cURL
    $ch = curl_init($src);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 3,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_USERAGENT => 'FifaHolidays-WebP/1.0',
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $imageData = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);

    if ($httpCode !== 200 || empty($imageData)) {
        // Redirect to original on failure
        header('Location: ' . $src, true, 302);
        exit;
    }
} else {
    // Local file
    $localPath = __DIR__ . '/uploads/' . ltrim($src, '/');
    if (!file_exists($localPath) || !is_readable($localPath)) {
        http_response_code(404);
        exit('Image not found');
    }
    $imageData = file_get_contents($localPath);
    $contentType = mime_content_type($localPath);
}

// If already WebP, just serve it
if (strpos($contentType, 'webp') !== false || strtolower(pathinfo($src, PATHINFO_EXTENSION)) === 'webp') {
    header('Content-Type: image/webp');
    header('Cache-Control: public, max-age=604800, immutable');
    header('X-WebP-Cache: PASS');
    echo $imageData;
    exit;
}

// Convert to WebP using GD
$gdImage = @imagecreatefromstring($imageData);
if (!$gdImage) {
    // Can't convert — redirect to original
    if (strpos($src, 'http') === 0) {
        header('Location: ' . $src, true, 302);
    } else {
        header('Content-Type: ' . ($contentType ?: 'image/jpeg'));
        echo $imageData;
    }
    exit;
}

// Preserve transparency for PNG
imagepalettetotruecolor($gdImage);
imagealphablending($gdImage, true);
imagesavealpha($gdImage, true);

// Convert and cache
if (imagewebp($gdImage, $cachePath, $quality)) {
    imagedestroy($gdImage);

    // Serve the cached file
    header('Content-Type: image/webp');
    header('Cache-Control: public, max-age=604800, immutable');
    header('X-WebP-Cache: MISS');
    readfile($cachePath);
} else {
    imagedestroy($gdImage);
    // Fallback to original
    if (strpos($src, 'http') === 0) {
        header('Location: ' . $src, true, 302);
    } else {
        header('Content-Type: ' . ($contentType ?: 'image/jpeg'));
        echo $imageData;
    }
}
