<?php
try {
    $photos = db()->fetchAll("SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order");
} catch (Exception $e) {
    $photos = [];
}
?>

<!-- Page Banner -->
<section class="page-banner" style="background-image: url('https://fifaholidays.com/wp-content/uploads/2024/03/houseboats-1024x683.webp');">
    <div class="container">
        <h1>Photo Gallery</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a>
            <span>/</span>
            <span>Gallery</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($photos)): ?>
        <div class="gallery-grid">
            <?php foreach ($photos as $photo): ?>
            <div class="gallery-item">
                <img src="<?= uploadUrl($photo['image']) ?>" alt="<?= clean($photo['title'] ?? 'Gallery Photo') ?>" loading="lazy">
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="text-align:center;padding:60px;color:var(--text-muted);">
            <i class="fas fa-images" style="font-size:3rem;margin-bottom:15px;display:block;color:var(--primary);"></i>
            <p>Gallery photos will be added soon. Check back later!</p>
        </div>
        <?php endif; ?>
    </div>
</section>
