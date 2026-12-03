<?php
$destFilter = isset($_GET['dest']) ? clean($_GET['dest']) : '';

try {
    if ($destFilter) {
        $packages = db()->fetchAll(
            "SELECT p.*, d.name as dest_name FROM packages p
             LEFT JOIN destinations d ON p.destination_id = d.id
             WHERE p.is_active = 1 AND d.slug = ?
             ORDER BY p.sort_order",
            [$destFilter]
        );
        $destInfo = db()->fetch("SELECT * FROM destinations WHERE slug = ?", [$destFilter]);
        $pageTitle = $destInfo ? $destInfo['name'] . ' Tour Packages' : 'Tour Packages';
    } else {
        $packages = db()->fetchAll(
            "SELECT p.*, d.name as dest_name FROM packages p
             LEFT JOIN destinations d ON p.destination_id = d.id
             WHERE p.is_active = 1
             ORDER BY p.sort_order"
        );
        $pageTitle = 'All Tour Packages';
    }
    $destinations = db()->fetchAll("SELECT * FROM destinations WHERE is_active = 1 ORDER BY sort_order");
} catch (Exception $e) {
    $packages = [];
    $destinations = [];
    $pageTitle = 'Tour Packages';
}
?>

<!-- Page Banner -->
<section class="page-banner" style="background-image: url('https://fifaholidays.com/wp-content/uploads/2024/03/good-kashmir-image.webp');">
    <div class="container">
        <h1><?= clean($pageTitle) ?></h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a>
            <span>/</span>
            <span>Packages</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Destination Filter -->
        <?php if (!empty($destinations)): ?>
        <div style="text-align:center;margin-bottom:40px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <a href="?page=packages" class="btn <?= !$destFilter ? 'btn-primary' : 'btn-outline' ?> btn-sm">All</a>
            <?php foreach ($destinations as $d): ?>
            <a href="?page=packages&dest=<?= $d['slug'] ?>"
               class="btn <?= $destFilter === $d['slug'] ? 'btn-primary' : 'btn-outline' ?> btn-sm">
                <?= clean($d['name']) ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="packages-grid">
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
                            <?php if (!empty($pkg['dest_name'])): ?>
                            <span><i class="fas fa-map-marker-alt"></i><?= clean($pkg['dest_name']) ?></span>
                            <?php endif; ?>
                        </div>
                        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:15px;"><?= truncate(clean($pkg['short_description']), 120) ?></p>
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
                <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
                    <i class="fas fa-search" style="font-size:3rem;margin-bottom:15px;display:block;color:var(--primary);"></i>
                    <p>No packages found. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
