<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['hero_title','hero_subtitle','cta_title','cta_subtitle','review_count','about_short','footer_about','google_maps_embed','meta_title','meta_description','meta_keywords','hero_video_url'];
    foreach ($fields as $f) {
        if (isset($_POST[$f])) {
            updateSetting($f, $_POST[$f]);
        }
    }
    // Handle checkbox toggle for video section
    updateSetting('enable_video_section', isset($_POST['enable_video_section']) ? '1' : '0');

    setFlash('success', 'Settings saved.');
    redirect(ADMIN_URL . '?p=settings');
}

// Load current values
$settings = [];
$fields = ['hero_title','hero_subtitle','cta_title','cta_subtitle','review_count','about_short','footer_about','google_maps_embed','meta_title','meta_description','meta_keywords','enable_video_section','hero_video_url'];
foreach ($fields as $f) {
    $settings[$f] = getSetting($f, '');
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Site Settings</h2>
    </div>
    <div class="admin-card-body">
        <form method="POST" class="admin-form">
            <h3 style="margin-bottom:15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-home"></i> Homepage
            </h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Hero Title</label>
                    <input type="text" name="hero_title" class="form-control" value="<?= clean($settings['hero_title']) ?>" placeholder="Discover the Paradise on Earth">
                </div>
                <div class="form-group">
                    <label>Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" class="form-control" value="<?= clean($settings['hero_subtitle']) ?>" placeholder="Explore Kashmir with us">
                </div>
            </div>

            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-video"></i> Video Section
            </h3>
            <div class="form-row">
                <div class="form-group" style="display:flex;align-items:center;gap:10px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0;">
                        <input type="checkbox" name="enable_video_section" value="1" <?= ($settings['enable_video_section'] ?? '0') === '1' ? 'checked' : '' ?>>
                        <strong>Show Video Section on Homepage</strong>
                    </label>
                    <span style="color:var(--admin-muted);font-size:0.85rem;">(Off by default)</span>
                </div>
                <div class="form-group">
                    <label>Video Embed URL (YouTube/Vimeo)</label>
                    <input type="text" name="hero_video_url" class="form-control" value="<?= clean($settings['hero_video_url'] ?? '') ?>" placeholder="https://www.youtube.com/embed/VIDEO_ID">
                    <div class="form-hint">Paste the embed URL from YouTube or Vimeo (not the regular video URL)</div>
                </div>
            </div>

            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-bullhorn"></i> Call to Action
            </h3>
            <div class="form-row">
                <div class="form-group">
                    <label>CTA Title</label>
                    <input type="text" name="cta_title" class="form-control" value="<?= clean($settings['cta_title']) ?>" placeholder="Ready for Your Dream Vacation?">
                </div>
                <div class="form-group">
                    <label>CTA Subtitle</label>
                    <input type="text" name="cta_subtitle" class="form-control" value="<?= clean($settings['cta_subtitle']) ?>">
                </div>
            </div>

            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-info-circle"></i> About &amp; Footer
            </h3>
            <div class="form-group">
                <label>Short About (for homepage)</label>
                <textarea name="about_short" class="form-control" rows="3"><?= clean($settings['about_short']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Footer About Text</label>
                <textarea name="footer_about" class="form-control" rows="2"><?= clean($settings['footer_about']) ?></textarea>
            </div>

            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-star"></i> Reviews
            </h3>
            <div class="form-group" style="max-width:200px;">
                <label>Total Review Count (displayed)</label>
                <input type="number" name="review_count" class="form-control" value="<?= clean($settings['review_count']) ?>" placeholder="500">
            </div>

            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-map"></i> Contact
            </h3>
            <div class="form-group">
                <label>Google Maps Embed URL</label>
                <input type="text" name="google_maps_embed" class="form-control" value="<?= clean($settings['google_maps_embed']) ?>" placeholder="https://www.google.com/maps/embed?...">
                <div class="form-hint">Paste the full iframe src URL from Google Maps embed code</div>
            </div>

            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-search"></i> SEO Defaults
            </h3>
            <div class="form-group">
                <label>Meta Title</label>
                <input type="text" name="meta_title" class="form-control" value="<?= clean($settings['meta_title']) ?>">
            </div>
            <div class="form-group">
                <label>Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="2"><?= clean($settings['meta_description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Meta Keywords</label>
                <input type="text" name="meta_keywords" class="form-control" value="<?= clean($settings['meta_keywords']) ?>">
            </div>

            <button type="submit" class="btn-admin btn-admin-primary" style="margin-top:10px;"><i class="fas fa-save"></i> Save Settings</button>
        </form>
    </div>
</div>
