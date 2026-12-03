<?php
/**
 * Database Installation Script
 * Run this ONCE to set up the database tables and seed data.
 * DELETE this file after installation!
 */
require_once __DIR__ . '/config.php';

try {
    // Connect without database first to create it
    $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    echo "<pre>";
    echo "✓ Database '" . DB_NAME . "' created/verified.\n\n";

    // ─── Site Settings Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `site_settings` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `setting_key` VARCHAR(100) UNIQUE NOT NULL,
        `setting_value` TEXT,
        `setting_group` VARCHAR(50) DEFAULT 'general',
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'site_settings' created.\n";

    // ─── Admin Users Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin_users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) UNIQUE NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `full_name` VARCHAR(100),
        `email` VARCHAR(100),
        `role` ENUM('super_admin','admin','editor') DEFAULT 'admin',
        `is_active` TINYINT(1) DEFAULT 1,
        `last_login` DATETIME,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'admin_users' created.\n";

    // ─── Destinations Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `destinations` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `slug` VARCHAR(100) UNIQUE NOT NULL,
        `description` TEXT,
        `image` VARCHAR(255),
        `is_featured` TINYINT(1) DEFAULT 0,
        `sort_order` INT DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'destinations' created.\n";

    // ─── Tour Packages Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `packages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200) NOT NULL,
        `slug` VARCHAR(200) UNIQUE NOT NULL,
        `short_description` TEXT,
        `description` LONGTEXT,
        `duration_nights` INT DEFAULT 3,
        `duration_days` INT DEFAULT 4,
        `price` DECIMAL(10,2) DEFAULT 0,
        `sale_price` DECIMAL(10,2) DEFAULT NULL,
        `image` VARCHAR(255),
        `gallery_images` TEXT,
        `destination_id` INT,
        `inclusions` TEXT,
        `exclusions` TEXT,
        `itinerary` LONGTEXT,
        `is_featured` TINYINT(1) DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1,
        `sort_order` INT DEFAULT 0,
        `meta_title` VARCHAR(200),
        `meta_description` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (`destination_id`) REFERENCES `destinations`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB");
    echo "✓ Table 'packages' created.\n";

    // ─── Services Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `services` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `slug` VARCHAR(100) UNIQUE NOT NULL,
        `description` TEXT,
        `icon` VARCHAR(50) DEFAULT 'fa-plane',
        `image` VARCHAR(255),
        `is_active` TINYINT(1) DEFAULT 1,
        `sort_order` INT DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'services' created.\n";

    // ─── Gallery Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `gallery` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200),
        `image` VARCHAR(255) NOT NULL,
        `category` VARCHAR(50) DEFAULT 'general',
        `is_active` TINYINT(1) DEFAULT 1,
        `sort_order` INT DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'gallery' created.\n";

    // ─── Reviews/Testimonials Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `reviews` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `reviewer_name` VARCHAR(100) NOT NULL,
        `reviewer_image` VARCHAR(255),
        `rating` TINYINT DEFAULT 5,
        `review_text` TEXT NOT NULL,
        `source` VARCHAR(50) DEFAULT 'google',
        `review_date` VARCHAR(50),
        `is_active` TINYINT(1) DEFAULT 1,
        `sort_order` INT DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'reviews' created.\n";

    // ─── Bookings / Inquiries Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `bookings` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100),
        `phone` VARCHAR(20) NOT NULL,
        `package_id` INT DEFAULT NULL,
        `destination` VARCHAR(100),
        `travel_date` DATE,
        `num_adults` INT DEFAULT 1,
        `num_children` INT DEFAULT 0,
        `message` TEXT,
        `status` ENUM('new','contacted','confirmed','cancelled') DEFAULT 'new',
        `admin_notes` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`package_id`) REFERENCES `packages`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB");
    echo "✓ Table 'bookings' created.\n";

    // ─── Contact Messages Table ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `contact_messages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100),
        `phone` VARCHAR(20),
        `subject` VARCHAR(200),
        `message` TEXT NOT NULL,
        `is_read` TINYINT(1) DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'contact_messages' created.\n";

    // ─── Pages Table (for About, etc.) ───
    $pdo->exec("CREATE TABLE IF NOT EXISTS `pages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200) NOT NULL,
        `slug` VARCHAR(200) UNIQUE NOT NULL,
        `content` LONGTEXT,
        `meta_title` VARCHAR(200),
        `meta_description` TEXT,
        `is_active` TINYINT(1) DEFAULT 1,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Table 'pages' created.\n";

    // ═══════════════════════════════════════════
    // SEED DATA
    // ═══════════════════════════════════════════
    echo "\n--- Seeding data ---\n\n";

    // Admin user
    $hashedPass = password_hash(ADMIN_DEFAULT_PASS, PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO `admin_users` (`username`, `password`, `full_name`, `email`, `role`)
                 VALUES ('" . ADMIN_DEFAULT_USER . "', '{$hashedPass}', 'Site Admin', '" . CONTACT_EMAIL . "', 'super_admin')");
    echo "✓ Admin user created (username: " . ADMIN_DEFAULT_USER . ")\n";

    // Destinations
    $destinations = [
        ['Kashmir', 'kashmir', 'Discover the paradise on earth with stunning valleys, pristine lakes, and snow-capped mountains.', 1, 1],
        ['Leh-Ladakh', 'leh-ladakh', 'Experience the land of high passes with breathtaking landscapes and ancient monasteries.', 1, 2],
        ['Vaishno Devi', 'vaishno-devi', 'Embark on a spiritual journey to one of the most revered Hindu temples in India.', 1, 3],
        ['Amarnath Yatra', 'amarnath-yatra', 'Join the sacred pilgrimage to the holy cave temple of Lord Shiva.', 1, 4],
    ];
    $stmtDest = $pdo->prepare("INSERT IGNORE INTO `destinations` (`name`, `slug`, `description`, `is_featured`, `sort_order`) VALUES (?, ?, ?, ?, ?)");
    foreach ($destinations as $d) { $stmtDest->execute($d); }
    echo "✓ Destinations seeded.\n";

    // Services
    $services = [
        ['Tour Packages', 'tour-packages', 'Customized tour packages for every budget and preference.', 'fa-plane', 1],
        ['Hotels', 'hotels', 'Premium hotel accommodations at the best locations.', 'fa-hotel', 2],
        ['Adventures', 'adventures', 'Thrilling adventure activities for the adrenaline seekers.', 'fa-mountain', 3],
        ['Flight Booking', 'flight-booking', 'Hassle-free domestic and international flight bookings.', 'fa-plane-departure', 4],
        ['Houseboats', 'houseboats', 'Unique houseboat stays on the serene Dal Lake.', 'fa-ship', 5],
        ['Travel Transportation', 'travel-transportation', 'Comfortable and reliable transportation services.', 'fa-car', 6],
    ];
    $stmtSvc = $pdo->prepare("INSERT IGNORE INTO `services` (`name`, `slug`, `description`, `icon`, `sort_order`) VALUES (?, ?, ?, ?, ?)");
    foreach ($services as $s) { $stmtSvc->execute($s); }
    echo "✓ Services seeded.\n";

    // Tour Packages
    $packages = [
        ['3N 4D Kashmir Tour', '3n-4d-kashmir-tour', 'Experience the beauty of Kashmir in a compact 3 nights and 4 days tour.', 3, 4, 12999, 1, 1],
        ['4N 5D Kashmir Tour', '4n-5d-kashmir-tour', 'Explore more of Kashmir with our 4 nights and 5 days package.', 4, 5, 16999, 1, 2],
        ['5N 6D Kashmir Tour', '5n-6d-kashmir-tour', 'Comprehensive Kashmir tour covering all major attractions.', 5, 6, 21999, 1, 3],
        ['6N 7D Kashmir Tour', '6n-7d-kashmir-tour', 'Extended Kashmir tour for a relaxed and thorough experience.', 6, 7, 25999, 1, 4],
        ['7N 8D Kashmir Tour', '7n-8d-kashmir-tour', 'The ultimate Kashmir experience with 7 nights and 8 days.', 7, 8, 29999, 1, 5],
        ['Kashmir Honeymoon Tour', 'kashmir-honeymoon-tour', 'Romantic honeymoon package with special couple activities.', 5, 6, 24999, 1, 6],
        ['Srinagar-Leh Tour', 'srinagar-leh-tour', 'Adventure from Srinagar to Leh through stunning landscapes.', 6, 7, 32999, 1, 7],
        ['Srinagar-Ladakh Tour', 'srinagar-ladakh-tour', 'Complete Srinagar to Ladakh road trip experience.', 7, 8, 35999, 1, 8],
        ['Ladakh Spiritual Tour', 'ladakh-spiritual-tour', 'Spiritual journey through ancient monasteries of Ladakh.', 5, 6, 28999, 1, 9],
        ['Honeymoon Package', 'honeymoon-package', 'Special honeymoon package with luxury stays and activities.', 4, 5, 22999, 1, 10],
    ];
    $stmtPkg = $pdo->prepare("INSERT IGNORE INTO `packages` (`title`, `slug`, `short_description`, `duration_nights`, `duration_days`, `price`, `destination_id`, `sort_order`, `is_featured`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
    foreach ($packages as $p) { $stmtPkg->execute($p); }
    echo "✓ Tour packages seeded.\n";

    // Reviews
    $reviews = [
        ['Dharmendra Pandey', 5, 'Such an Awesome experience in Kashmir. Tysm FIFA HOLIDAYS', '2 years ago'],
        ['Rajendra Stha', 5, 'Osm vibes in Kashmir. Tysm Fifa Holidays', '2 years ago'],
        ['Ranjeet Kumar', 5, 'Osm experience in Kashmir with team Fifa. They make our trip all perfect. Tysm especially Rahi Ma\'am n Irfan Sir.', '2 years ago'],
        ['Subhash Kumar', 5, 'Have an awesome experience in Kashmir with Fifa Holidays. Tysm Team Fifa. For making our trip so memorable. Highly recommend this travel agency for Kashmir Tour.', '2 years ago'],
        ['Pujan Rana', 5, 'Had an awesome experience in Kashmir with Fifa Holidays. Mr Irfan and Ms Rahi are very polite and professional and they give us a genuine price on Kashmir Package. Highly recommend this travel agency.', '2 years ago'],
        ['Govinda Thapa', 5, 'Had an amazing experience in Kashmir trip 6N7D plan with Fifa Holidays. Tysm Fifa. Recommended this travel agency for Kashmir tour. Love from Delhi.', '2 years ago'],
    ];
    $stmtRev = $pdo->prepare("INSERT IGNORE INTO `reviews` (`reviewer_name`, `rating`, `review_text`, `review_date`) VALUES (?, ?, ?, ?)");
    foreach ($reviews as $r) { $stmtRev->execute($r); }
    echo "✓ Reviews seeded.\n";

    // Site settings
    $settings = [
        ['site_name', SITE_NAME, 'general'],
        ['site_tagline', SITE_TAGLINE, 'general'],
        ['site_description', SITE_DESCRIPTION, 'general'],
        ['hero_title', 'EXPLORE THE ENCHANTMENT OF ' . strtoupper(SITE_REGION), 'homepage'],
        ['hero_subtitle', 'Embark on a journey through stunning scenery and welcoming hospitality.', 'homepage'],
        ['hero_video_url', '', 'homepage'],
        ['total_reviews', '68', 'reviews'],
        ['review_rating', 'EXCELLENT', 'reviews'],
        ['cta_title', 'EMBARK ON YOUR KASHMIR ADVENTURE', 'homepage'],
        ['cta_subtitle', 'The most affordable price', 'homepage'],
        ['about_content', 'We are a leading tour and travel company specializing in Kashmir tourism. With years of experience, we offer the best travel packages, hotel bookings, and adventure activities.', 'about'],
        ['google_maps_embed', '', 'contact'],
    ];
    $stmtSet = $pdo->prepare("INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES (?, ?, ?)");
    foreach ($settings as $s) { $stmtSet->execute($s); }
    echo "✓ Site settings seeded.\n";

    // About page
    $pdo->exec("INSERT IGNORE INTO `pages` (`title`, `slug`, `content`) VALUES
        ('About Us', 'about', '<h2>Welcome to " . SITE_NAME . "</h2><p>We are a premier tour and travel company based in Kashmir, India. With years of experience in the tourism industry, we specialize in providing unforgettable travel experiences across Kashmir, Leh-Ladakh, and other popular destinations.</p><h3>Our Mission</h3><p>To make Kashmir tourism accessible, affordable, and memorable for every traveler. We believe in personalized service, genuine pricing, and creating lasting memories.</p><h3>Why Choose Us?</h3><ul><li>Expert local guides with deep knowledge</li><li>Customized tour packages for every budget</li><li>24/7 customer support during your trip</li><li>Best price guarantee on all packages</li><li>Safe and comfortable transportation</li></ul>')");
    echo "✓ About page seeded.\n";

    echo "\n═══════════════════════════════════════\n";
    echo "✅ Installation complete!\n";
    echo "═══════════════════════════════════════\n";
    echo "\n⚠️  DELETE this file (install.php) now!\n";
    echo "Admin login: " . ADMIN_DEFAULT_USER . " / " . ADMIN_DEFAULT_PASS . "\n";
    echo "</pre>";

} catch (PDOException $e) {
    die("<pre>Installation error: " . $e->getMessage() . "</pre>");
}
