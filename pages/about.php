<?php
try {
    $aboutPage = db()->fetch("SELECT * FROM pages WHERE slug = 'about' AND is_active = 1");
    $aboutContent = $aboutPage ? $aboutPage['content'] : '';
} catch (Exception $e) {
    $aboutContent = '<h2>Welcome to ' . SITE_NAME . '</h2><p>' . SITE_DESCRIPTION . '</p>';
}
?>

<!-- Page Banner -->
<section class="page-banner" style="background-image: url('https://fifaholidays.com/wp-content/uploads/2024/03/houseboats-1024x683.webp');">
    <div class="container">
        <h1>About Us</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a>
            <span>/</span>
            <span>About Us</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="max-width:900px;margin:0 auto;">
            <div class="about-content">
                <?= $aboutContent ?>
            </div>

            <!-- Stats -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:25px;margin-top:50px;">
                <div style="text-align:center;padding:30px;background:var(--bg-card);border-radius:var(--radius);border:1px solid var(--border-color);">
                    <div style="font-size:2.5rem;font-weight:700;color:var(--primary);font-family:var(--font-heading);">500+</div>
                    <div style="color:var(--text-muted);margin-top:5px;">Happy Travelers</div>
                </div>
                <div style="text-align:center;padding:30px;background:var(--bg-card);border-radius:var(--radius);border:1px solid var(--border-color);">
                    <div style="font-size:2.5rem;font-weight:700;color:var(--primary);font-family:var(--font-heading);">10+</div>
                    <div style="color:var(--text-muted);margin-top:5px;">Tour Packages</div>
                </div>
                <div style="text-align:center;padding:30px;background:var(--bg-card);border-radius:var(--radius);border:1px solid var(--border-color);">
                    <div style="font-size:2.5rem;font-weight:700;color:var(--primary);font-family:var(--font-heading);">5+</div>
                    <div style="color:var(--text-muted);margin-top:5px;">Years Experience</div>
                </div>
                <div style="text-align:center;padding:30px;background:var(--bg-card);border-radius:var(--radius);border:1px solid var(--border-color);">
                    <div style="font-size:2.5rem;font-weight:700;color:var(--primary);font-family:var(--font-heading);">4.9</div>
                    <div style="color:var(--text-muted);margin-top:5px;">Google Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>
