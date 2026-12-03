<?php
$slug = isset($_GET['slug']) ? clean($_GET['slug']) : '';

try {
    $pkg = db()->fetch(
        "SELECT p.*, d.name as dest_name FROM packages p
         LEFT JOIN destinations d ON p.destination_id = d.id
         WHERE p.slug = ? AND p.is_active = 1",
        [$slug]
    );
} catch (Exception $e) {
    $pkg = null;
}

if (!$pkg) {
    echo '<section class="section"><div class="container" style="text-align:center;padding:80px 0;">
        <i class="fas fa-exclamation-circle" style="font-size:3rem;color:var(--accent);margin-bottom:15px;display:block;"></i>
        <h2>Package Not Found</h2>
        <p style="color:var(--text-muted);margin:15px 0;">The package you are looking for does not exist.</p>
        <a href="?page=packages" class="btn btn-primary">View All Packages</a>
    </div></section>';
    return;
}

$inclusions = $pkg['inclusions'] ? json_decode($pkg['inclusions'], true) : [];
$exclusions = $pkg['exclusions'] ? json_decode($pkg['exclusions'], true) : [];
$itinerary = $pkg['itinerary'] ? json_decode($pkg['itinerary'], true) : [];
$maxPeople = isset($pkg['max_people']) ? (int)$pkg['max_people'] : 12;
$termsConditions = $pkg['terms_conditions'] ?? '';
?>

<!-- Page Banner -->
<section class="page-banner" style="background-image: url('<?= $pkg['image'] ? uploadUrl($pkg['image']) : asset('images/banner-packages.jpg') ?>');">
    <div class="container">
        <h1><?= clean($pkg['title']) ?></h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a>
            <span>/</span>
            <a href="?page=packages">Packages</a>
            <span>/</span>
            <span><?= clean($pkg['title']) ?></span>
        </div>
    </div>
</section>

<section class="package-detail">
    <div class="container">
        <div class="package-detail-grid">
            <!-- Main Content -->
            <div class="pkg-main-content">
                <?php if ($pkg['image']): ?>
                <div class="pkg-image-main">
                    <img src="<?= uploadUrl($pkg['image']) ?>" alt="<?= clean($pkg['title']) ?>">
                </div>
                <?php endif; ?>

                <!-- Overview -->
                <div class="pkg-section">
                    <h2><i class="fas fa-info-circle" style="color:var(--primary);margin-right:8px;"></i>Overview</h2>
                    <div style="color:rgba(255,255,255,0.85);line-height:1.8;">
                        <?php if ($pkg['description']): ?>
                            <?= $pkg['description'] ?>
                        <?php else: ?>
                            <p><?= clean($pkg['short_description']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Itinerary -->
                <?php if (!empty($itinerary)): ?>
                <div class="pkg-section">
                    <h2><i class="fas fa-route" style="color:var(--primary);margin-right:8px;"></i>Day-by-Day Itinerary</h2>
                    <div class="itinerary-timeline">
                        <?php foreach ($itinerary as $day => $details): ?>
                        <div class="itinerary-day">
                            <div class="itinerary-day-badge">Day<span><?= $day + 1 ?></span></div>
                            <div class="itinerary-day-content">
                                <h4><?= clean($details['title'] ?? '') ?></h4>
                                <p><?= clean($details['description'] ?? '') ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Inclusions & Exclusions -->
                <?php if (!empty($inclusions) || !empty($exclusions)): ?>
                <div class="pkg-section">
                    <h2><i class="fas fa-list-check" style="color:var(--primary);margin-right:8px;"></i>Inclusions / Exclusions</h2>
                    <div class="inc-exc-grid">
                        <?php if (!empty($inclusions)): ?>
                        <div class="inc-exc-box inc-box">
                            <h3><i class="fas fa-check-circle"></i> What's Included</h3>
                            <ul>
                                <?php foreach ($inclusions as $item): ?>
                                <li><i class="fas fa-check"></i> <?= clean($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($exclusions)): ?>
                        <div class="inc-exc-box exc-box">
                            <h3><i class="fas fa-times-circle"></i> What's Not Included</h3>
                            <ul>
                                <?php foreach ($exclusions as $item): ?>
                                <li><i class="fas fa-times"></i> <?= clean($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Terms & Conditions -->
                <?php if (!empty($termsConditions)): ?>
                <div class="pkg-section">
                    <h2><i class="fas fa-file-contract" style="color:var(--primary);margin-right:8px;"></i>Terms &amp; Conditions</h2>
                    <div class="terms-box">
                        <?= nl2br(clean($termsConditions)) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="pkg-sidebar">
                <div class="pkg-info-box">
                    <?php if ($pkg['price'] > 0): ?>
                    <div class="price-tag">
                        <?php if ($pkg['sale_price']): ?>
                            <?= formatPrice($pkg['sale_price']) ?>
                            <span style="text-decoration:line-through;color:var(--text-muted);font-size:1rem;font-weight:400;margin-left:8px;"><?= formatPrice($pkg['price']) ?></span>
                        <?php else: ?>
                            <?= formatPrice($pkg['price']) ?>
                        <?php endif; ?>
                    </div>
                    <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:20px;">per person</p>
                    <?php endif; ?>

                    <div class="pkg-details-list">
                        <div class="pkg-detail-row">
                            <span class="pkg-detail-label"><i class="fas fa-clock"></i> Duration</span>
                            <span class="pkg-detail-value"><?= $pkg['duration_nights'] ?>N / <?= $pkg['duration_days'] ?>D</span>
                        </div>
                        <?php if ($pkg['dest_name']): ?>
                        <div class="pkg-detail-row">
                            <span class="pkg-detail-label"><i class="fas fa-map-marker-alt"></i> Destination</span>
                            <span class="pkg-detail-value"><?= clean($pkg['dest_name']) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="pkg-detail-row">
                            <span class="pkg-detail-label"><i class="fas fa-users"></i> Max People</span>
                            <span class="pkg-detail-value">Up to <?= $maxPeople ?></span>
                        </div>
                        <?php if (!empty($itinerary)): ?>
                        <div class="pkg-detail-row">
                            <span class="pkg-detail-label"><i class="fas fa-route"></i> Itinerary</span>
                            <span class="pkg-detail-value"><?= count($itinerary) ?> Days Plan</span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <a href="?page=book-tour&pkg=<?= $pkg['id'] ?>" class="btn btn-primary" style="width:100%;text-align:center;display:block;padding:14px;">
                        <i class="fas fa-calendar-check"></i> Book This Tour
                    </a>

                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hi! I'm interested in the <?= urlencode($pkg['title']) ?> package."
                       target="_blank" class="btn btn-outline" style="width:100%;text-align:center;display:block;margin-top:10px;border-color:#25d366;color:#25d366;">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>

                    <a href="tel:<?= CONTACT_PHONE ?>" class="btn btn-outline" style="width:100%;text-align:center;display:block;margin-top:10px;">
                        <i class="fas fa-phone"></i> Call Us Now
                    </a>
                </div>

                <!-- Quick Enquiry -->
                <div class="pkg-info-box" style="margin-top:20px;">
                    <h3 style="margin-bottom:15px;font-size:1.1rem;"><i class="fas fa-envelope" style="color:var(--primary);margin-right:5px;"></i> Quick Enquiry</h3>
                    <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:15px;">Have questions? Send us a message.</p>
                    <a href="?page=contact" class="btn btn-outline btn-sm" style="width:100%;text-align:center;display:block;">
                        Send Enquiry
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Package Detail Styles */
.package-detail { padding: 50px 0; }
.package-detail-grid { display: grid; grid-template-columns: 1fr 350px; gap: 40px; align-items: start; }
.pkg-main-content { min-width: 0; }
.pkg-sidebar { position: sticky; top: 100px; }

.pkg-image-main { border-radius: 12px; overflow: hidden; margin-bottom: 30px; }
.pkg-image-main img { width: 100%; height: 400px; object-fit: cover; display: block; }

.pkg-section { margin-bottom: 40px; }
.pkg-section h2 { font-size: 1.5rem; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid var(--primary); display: flex; align-items: center; }

/* Itinerary Timeline */
.itinerary-timeline { position: relative; padding-left: 80px; }
.itinerary-timeline::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--primary);
    opacity: 0.3;
}
.itinerary-day {
    position: relative;
    margin-bottom: 25px;
    display: flex;
    gap: 15px;
    align-items: flex-start;
}
.itinerary-day-badge {
    position: absolute;
    left: -72px;
    width: 54px;
    height: 54px;
    background: var(--primary);
    border-radius: 50%;
    top: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 0.65rem;
    line-height: 1.1;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    z-index: 2;
}
.itinerary-day-badge span {
    font-size: 1.1rem;
    font-weight: 800;
    line-height: 1;
}
.itinerary-day-content {
    background: rgba(255,255,255,0.05);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 20px;
    width: 100%;
    transition: border-color 0.3s;
}
.itinerary-day-content:hover { border-color: var(--primary); }
.itinerary-day-content h4 {
    color: var(--primary);
    font-size: 1.1rem;
    margin-bottom: 8px;
}
.itinerary-day-content p {
    color: rgba(255,255,255,0.75);
    line-height: 1.7;
    font-size: 0.95rem;
}

/* Inclusions / Exclusions */
.inc-exc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.inc-exc-box {
    background: rgba(255,255,255,0.03);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 20px;
}
.inc-exc-box h3 {
    font-size: 1.1rem;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.inc-box h3 { color: #2ecc71; }
.exc-box h3 { color: var(--accent); }
.inc-exc-box ul { list-style: none; padding: 0; margin: 0; }
.inc-exc-box li {
    padding: 8px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: rgba(255,255,255,0.8);
    font-size: 0.9rem;
    line-height: 1.5;
}
.inc-exc-box li:last-child { border-bottom: none; }
.inc-box li i { color: #2ecc71; margin-top: 3px; flex-shrink: 0; }
.exc-box li i { color: var(--accent); margin-top: 3px; flex-shrink: 0; }

/* Terms Box */
.terms-box {
    background: rgba(255,255,255,0.03);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 20px;
    color: rgba(255,255,255,0.75);
    line-height: 1.8;
    font-size: 0.9rem;
}

/* Sidebar */
.pkg-info-box {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 25px;
}
.price-tag { font-size: 2rem; font-weight: 700; color: var(--primary); }
.pkg-details-list { margin-bottom: 20px; }
.pkg-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid var(--border-color);
}
.pkg-detail-row:last-child { border-bottom: none; }
.pkg-detail-label { color: var(--text-muted); display: flex; align-items: center; gap: 8px; font-size: 0.9rem; }
.pkg-detail-value { font-weight: 600; font-size: 0.95rem; }

/* Mobile Responsive */
@media (max-width: 968px) {
    .package-detail-grid { grid-template-columns: 1fr; }
    .pkg-sidebar { position: static; }
    .inc-exc-grid { grid-template-columns: 1fr; }
    .pkg-image-main img { height: 250px; }
}
</style>
