<?php
// Load data for homepage
try {
    $destinations = db()->fetchAll("SELECT * FROM destinations WHERE is_active = 1 AND is_featured = 1 ORDER BY sort_order");
    $services = db()->fetchAll("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order");
    $packages = db()->fetchAll("SELECT * FROM packages WHERE is_active = 1 AND is_featured = 1 ORDER BY sort_order LIMIT 10");
    $reviews = db()->fetchAll("SELECT * FROM reviews WHERE is_active = 1 ORDER BY sort_order LIMIT 6");
    $gallery = db()->fetchAll("SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order LIMIT 8");
    $heroTitle = getSetting('hero_title', 'EXPLORE THE ENCHANTMENT OF KASHMIR');
    $heroSubtitle = getSetting('hero_subtitle', SITE_DESCRIPTION);
    $totalReviews = getSetting('total_reviews', '68');
    $ctaTitle = getSetting('cta_title', 'EMBARK ON YOUR KASHMIR ADVENTURE');
    $ctaSubtitle = getSetting('cta_subtitle', 'The most affordable price');
    $enableVideo = getSetting('enable_video_section', '0');
    $videoUrl = getSetting('hero_video_url', '');
} catch (Exception $e) {
    // Fallback: show static content if DB isn't set up yet
    $destinations = [];
    $services = [];
    $packages = [];
    $reviews = [];
    $gallery = [];
    $heroTitle = 'EXPLORE THE ENCHANTMENT OF KASHMIR';
    $heroSubtitle = SITE_DESCRIPTION;
    $totalReviews = '68';
    $ctaTitle = 'EMBARK ON YOUR KASHMIR ADVENTURE';
    $ctaSubtitle = 'The most affordable price';
    $enableVideo = '0';
    $videoUrl = '';
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg" style="background-image: url('https://fifaholidays.com/wp-content/uploads/2024/03/good-kashmir-image.webp');">
    </div>
    <div class="hero-content">
        <h1><?= clean($heroTitle) ?></h1>
        <p><?= clean($heroSubtitle) ?></p>
        <a href="?page=book-tour" class="btn btn-primary">Book Now</a>
    </div>
    <div class="hero-zigzag"></div>
</section>

<?php if ($enableVideo === '1'): ?>
<!-- Video Section -->
<section class="video-section">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Explore the Dynamic Essence of <?= clean(SITE_REGION) ?></p>
            <h2 class="section-title">Discover the Beauty</h2>
            <div class="section-divider"></div>
        </div>
        <div class="video-wrapper">
            <?php if (!empty($videoUrl)): ?>
                <iframe src="<?= clean($videoUrl) ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;"></iframe>
            <?php else: ?>
                <div style="display:flex;align-items:center;justify-content:center;height:100%;background:var(--bg-card);color:var(--text-muted);">
                    <div style="text-align:center;">
                        <i class="fas fa-play-circle" style="font-size:4rem;color:var(--primary);margin-bottom:15px;display:block;"></i>
                        <p>Add your promotional video URL in the admin panel</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Choose Us / Stats -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid stagger-children reveal">
            <div class="stat-item">
                <i class="fas fa-route stat-icon"></i>
                <span class="stat-number" data-count="50">50+</span>
                <span class="stat-label">Tour Packages</span>
            </div>
            <div class="stat-item">
                <i class="fas fa-smile stat-icon"></i>
                <span class="stat-number" data-count="5000">5000+</span>
                <span class="stat-label">Happy Travelers</span>
            </div>
            <div class="stat-item">
                <i class="fas fa-map-marked-alt stat-icon"></i>
                <span class="stat-number" data-count="15">15+</span>
                <span class="stat-label">Destinations</span>
            </div>
            <div class="stat-item">
                <i class="fas fa-award stat-icon"></i>
                <span class="stat-number" data-count="8">8+</span>
                <span class="stat-label">Years Experience</span>
            </div>
        </div>
    </div>
</section>

<!-- Top Destinations -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <p class="section-subtitle">What most people like</p>
            <h2 class="section-title">Top Tours Destinations</h2>
            <div class="section-divider"></div>
        </div>

        <div class="destinations-grid stagger-children reveal">
            <?php if (!empty($destinations)): ?>
                <?php foreach ($destinations as $dest): ?>
                <a href="?page=packages&dest=<?= $dest['slug'] ?>" class="dest-card">
                    <?php if ($dest['image']): ?>
                        <img src="<?= uploadUrl($dest['image']) ?>" alt="<?= clean($dest['name']) ?>" loading="lazy">
                    <?php else: ?>
                        <div style="width:100%;height:100%;background:var(--bg-card);display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-mountain" style="font-size:3rem;color:var(--primary);"></i>
                        </div>
                    <?php endif; ?>
                    <div class="dest-overlay">
                        <h3><?= clean($dest['name']) ?></h3>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback static destinations -->
                <?php
                $defaultDests = ['Kashmir', 'Leh-Ladakh', 'Vaishno Devi', 'Amarnath Yatra'];
                foreach ($defaultDests as $dd):
                ?>
                <div class="dest-card">
                    <div style="width:100%;height:100%;background:var(--bg-card);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-mountain" style="font-size:3rem;color:var(--primary);"></i>
                    </div>
                    <div class="dest-overlay">
                        <h3><?= $dd ?></h3>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Our Services -->
<section class="section" style="background: var(--bg-darker);">
    <div class="container">
        <div class="section-header reveal">
            <p class="section-subtitle">What we Do</p>
            <h2 class="section-title">Our Services</h2>
            <div class="section-divider"></div>
        </div>

        <div class="services-grid stagger-children reveal">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $svc): ?>
                <div class="service-card">
                    <i class="fas <?= clean($svc['icon']) ?>"></i>
                    <h4><?= clean($svc['name']) ?></h4>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <?php
                $defaultSvcs = [
                    ['Tour Packages', 'fa-plane'],
                    ['Hotels', 'fa-hotel'],
                    ['Adventures', 'fa-mountain'],
                    ['Flight Booking', 'fa-plane-departure'],
                    ['Houseboats', 'fa-ship'],
                    ['Transportation', 'fa-car'],
                ];
                foreach ($defaultSvcs as $ds):
                ?>
                <div class="service-card">
                    <i class="fas <?= $ds[1] ?>"></i>
                    <h4><?= $ds[0] ?></h4>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Tour Packages -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <p class="section-subtitle">Booking</p>
            <h2 class="section-title"><?= clean(SITE_REGION) ?> Travel Packages</h2>
            <div class="section-divider"></div>
        </div>

        <div class="packages-grid stagger-children reveal">
            <?php if (!empty($packages)): ?>
                <?php foreach ($packages as $pkg): ?>
                <div class="package-card">
                    <div class="pkg-image">
                        <?php if ($pkg['image']): ?>
                            <img src="<?= uploadUrl($pkg['image']) ?>" alt="<?= clean($pkg['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div style="width:100%;height:100%;background:var(--bg-card);display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-image" style="font-size:3rem;color:var(--text-muted);"></i>
                            </div>
                        <?php endif; ?>
                        <span class="pkg-badge"><?= $pkg['duration_nights'] ?>N <?= $pkg['duration_days'] ?>D</span>
                    </div>
                    <div class="pkg-body">
                        <h3><?= clean($pkg['title']) ?></h3>
                        <div class="pkg-meta">
                            <span><i class="fas fa-clock"></i><?= $pkg['duration_nights'] ?> Nights / <?= $pkg['duration_days'] ?> Days</span>
                        </div>
                        <?php if ($pkg['price'] > 0): ?>
                        <div class="pkg-price">
                            <?php if ($pkg['sale_price']): ?>
                                <?= formatPrice($pkg['sale_price']) ?>
                                <span class="original"><?= formatPrice($pkg['price']) ?></span>
                            <?php else: ?>
                                <?= formatPrice($pkg['price']) ?>
                            <?php endif; ?>
                            <span style="font-size:0.8rem;font-weight:400;color:var(--text-muted);">/person</span>
                        </div>
                        <?php endif; ?>
                        <div class="pkg-actions">
                            <a href="?page=package&slug=<?= $pkg['slug'] ?>" class="btn btn-outline btn-sm">View Detail</a>
                            <a href="?page=book-tour&pkg=<?= $pkg['id'] ?>" class="btn btn-primary btn-sm">Book Now</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align:center; padding:40px; color:var(--text-muted);">
                    <i class="fas fa-box-open" style="font-size:3rem;margin-bottom:15px;display:block;color:var(--primary);"></i>
                    <p>Tour packages will appear here once added from the admin panel.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Reviews -->
<section class="section reviews-section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Our Reviews</h2>
            <div class="section-divider"></div>
        </div>

        <div class="reviews-header">
            <span class="rating-badge">EXCELLENT</span>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p class="review-count">Based on <?= clean($totalReviews) ?> reviews</p>
        </div>

        <div class="reviews-grid stagger-children reveal">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $rev): ?>
                <div class="review-card">
                    <div class="review-top">
                        <div class="reviewer-avatar"><?= strtoupper(substr($rev['reviewer_name'], 0, 1)) ?></div>
                        <div>
                            <div class="reviewer-name"><?= clean($rev['reviewer_name']) ?></div>
                            <div class="review-date"><?= clean($rev['review_date']) ?></div>
                        </div>
                    </div>
                    <div class="review-stars"><?= starRating($rev['rating']) ?></div>
                    <p class="review-text"><?= clean($rev['review_text']) ?></p>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Photo Gallery -->
<?php if (!empty($gallery)): ?>
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Photo Gallery</h2>
            <div class="section-divider"></div>
        </div>

        <div class="gallery-grid stagger-children reveal">
            <?php foreach ($gallery as $photo): ?>
            <div class="gallery-item">
                <img src="<?= uploadUrl($photo['image']) ?>" alt="<?= clean($photo['title'] ?? 'Gallery') ?>" loading="lazy">
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:30px;">
            <a href="?page=gallery" class="btn btn-outline">View More</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="cta-section reveal" style="background-image: url('https://fifaholidays.com/wp-content/uploads/2023/12/kashmir.webp');">
    <div class="container">
        <p class="section-subtitle"><?= clean($ctaSubtitle) ?></p>
        <h2><?= clean($ctaTitle) ?></h2>
        <a href="?page=book-tour" class="btn btn-primary">Book Now</a>
    </div>
</section>
