<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pkg = null;

if ($id) {
    try {
        $pkg = db()->fetch("SELECT * FROM packages WHERE id = ?", [$id]);
    } catch (Exception $e) {}
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => clean($_POST['title'] ?? ''),
        'slug' => slugify($_POST['title'] ?? ''),
        'short_description' => clean($_POST['short_description'] ?? ''),
        'description' => $_POST['description'] ?? '',
        'duration_nights' => (int)($_POST['duration_nights'] ?? 3),
        'duration_days' => (int)($_POST['duration_days'] ?? 4),
        'price' => (float)($_POST['price'] ?? 0),
        'sale_price' => !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null,
        'destination_id' => !empty($_POST['destination_id']) ? (int)$_POST['destination_id'] : null,
        'max_people' => (int)($_POST['max_people'] ?? 12),
        'terms_conditions' => $_POST['terms_conditions'] ?? '',
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'sort_order' => (int)($_POST['sort_order'] ?? 0),
        'meta_title' => clean($_POST['meta_title'] ?? ''),
        'meta_description' => clean($_POST['meta_description'] ?? ''),
    ];

    // Handle image - support both file upload and URL
    if (!empty($_POST['image_url'])) {
        $data['image'] = clean($_POST['image_url']);
    }
    if (!empty($_FILES['image']['tmp_name'])) {
        $upload = handleUpload($_FILES['image'], 'packages');
        if ($upload['success']) {
            $data['image'] = $upload['filename'];
        }
    }

    // Handle inclusions/exclusions as JSON arrays
    if (!empty($_POST['inclusions'])) {
        $data['inclusions'] = json_encode(array_filter(array_map('trim', explode("\n", $_POST['inclusions']))));
    }
    if (!empty($_POST['exclusions'])) {
        $data['exclusions'] = json_encode(array_filter(array_map('trim', explode("\n", $_POST['exclusions']))));
    }

    // Handle itinerary
    if (!empty($_POST['itinerary_titles'])) {
        $itinerary = [];
        foreach ($_POST['itinerary_titles'] as $i => $title) {
            if (!empty($title)) {
                $itinerary[] = [
                    'title' => clean($title),
                    'description' => clean($_POST['itinerary_descriptions'][$i] ?? '')
                ];
            }
        }
        $data['itinerary'] = json_encode($itinerary);
    }

    try {
        if ($id) {
            db()->update('packages', $data, 'id = ?', [$id]);
            setFlash('success', 'Package updated successfully.');
        } else {
            $id = db()->insert('packages', $data);
            setFlash('success', 'Package created successfully.');
        }
        redirect(ADMIN_URL . '?p=packages');
    } catch (Exception $e) {
        setFlash('error', 'Error: ' . $e->getMessage());
    }
}

try {
    $destinations = db()->fetchAll("SELECT * FROM destinations WHERE is_active = 1 ORDER BY sort_order");
} catch (Exception $e) {
    $destinations = [];
}

$inclusions = $pkg && $pkg['inclusions'] ? implode("\n", json_decode($pkg['inclusions'], true) ?: []) : '';
$exclusions = $pkg && $pkg['exclusions'] ? implode("\n", json_decode($pkg['exclusions'], true) ?: []) : '';
$itinerary = $pkg && $pkg['itinerary'] ? json_decode($pkg['itinerary'], true) : [];
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2><?= $id ? 'Edit' : 'Add New' ?> Package</h2>
        <a href="<?= ADMIN_URL ?>?p=packages" class="btn-admin btn-admin-outline btn-admin-sm">&larr; Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <!-- Basic Info -->
            <h3 style="margin-bottom:15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-info-circle"></i> Basic Information
            </h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Package Title *</label>
                    <input type="text" name="title" class="form-control" value="<?= clean($pkg['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Destination</label>
                    <select name="destination_id" class="form-control">
                        <option value="">-- Select --</option>
                        <?php foreach ($destinations as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= ($pkg['destination_id'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                            <?= clean($d['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Short Description</label>
                <textarea name="short_description" class="form-control" rows="2"><?= clean($pkg['short_description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Full Description (HTML allowed)</label>
                <textarea name="description" class="form-control" rows="6"><?= $pkg['description'] ?? '' ?></textarea>
            </div>

            <!-- Duration & Pricing -->
            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-clock"></i> Duration &amp; Pricing
            </h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Duration (Nights)</label>
                    <input type="number" name="duration_nights" class="form-control" value="<?= $pkg['duration_nights'] ?? 3 ?>" min="1">
                </div>
                <div class="form-group">
                    <label>Duration (Days)</label>
                    <input type="number" name="duration_days" class="form-control" value="<?= $pkg['duration_days'] ?? 4 ?>" min="1">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" class="form-control" value="<?= $pkg['price'] ?? 0 ?>" step="0.01">
                </div>
                <div class="form-group">
                    <label>Sale Price (₹) - leave empty if no discount</label>
                    <input type="number" name="sale_price" class="form-control" value="<?= $pkg['sale_price'] ?? '' ?>" step="0.01">
                </div>
            </div>

            <div class="form-group" style="max-width:200px;">
                <label>Max People</label>
                <input type="number" name="max_people" class="form-control" value="<?= $pkg['max_people'] ?? 12 ?>" min="1" max="100">
            </div>

            <!-- Image -->
            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-image"></i> Package Image
            </h3>
            <div class="form-group">
                <label>Upload Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label>Or Enter Image URL</label>
                <input type="text" name="image_url" class="form-control" value="<?= ($pkg && strpos($pkg['image'] ?? '', 'http') === 0) ? clean($pkg['image']) : '' ?>" placeholder="https://example.com/image.jpg">
                <div class="form-hint">Enter an external image URL. File upload takes priority if both are provided.</div>
            </div>
            <?php if ($pkg && $pkg['image']): ?>
                <div style="margin-bottom:15px;">
                    <label style="font-size:0.85rem;color:var(--admin-muted);">Current Image:</label>
                    <img src="<?= uploadUrl($pkg['image']) ?>" class="img-preview" alt="Current image" style="max-width:300px;margin-top:5px;border-radius:8px;">
                </div>
            <?php endif; ?>

            <!-- Inclusions & Exclusions -->
            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-list-check"></i> Inclusions &amp; Exclusions
            </h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Inclusions (one per line)</label>
                    <textarea name="inclusions" class="form-control" rows="6" placeholder="Hotel accommodation&#10;Airport transfers&#10;Sightseeing tours"><?= $inclusions ?></textarea>
                </div>
                <div class="form-group">
                    <label>Exclusions (one per line)</label>
                    <textarea name="exclusions" class="form-control" rows="6" placeholder="Flights&#10;Personal expenses&#10;Travel insurance"><?= $exclusions ?></textarea>
                </div>
            </div>

            <!-- Itinerary -->
            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-route"></i> Day-by-Day Itinerary
            </h3>
            <div class="form-group">
                <div id="itinerary-container">
                    <?php if (!empty($itinerary)): ?>
                        <?php foreach ($itinerary as $i => $day): ?>
                        <div class="itinerary-row" style="margin-bottom:12px;padding:12px;background:rgba(255,255,255,0.03);border:1px solid var(--admin-border);border-radius:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <strong style="color:var(--admin-primary);">Day <?= $i+1 ?></strong>
                                <button type="button" class="btn-admin btn-admin-sm" style="background:#e74c3c;color:#fff;border:none;padding:4px 10px;font-size:0.75rem;" onclick="this.closest('.itinerary-row').remove()">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                            <input type="text" name="itinerary_titles[]" class="form-control" value="<?= clean($day['title']) ?>" placeholder="Day <?= $i+1 ?> Title" style="margin-bottom:8px;">
                            <textarea name="itinerary_descriptions[]" class="form-control" rows="2" placeholder="Day <?= $i+1 ?> Description"><?= clean($day['description']) ?></textarea>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="itinerary-row" style="margin-bottom:12px;padding:12px;background:rgba(255,255,255,0.03);border:1px solid var(--admin-border);border-radius:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <strong style="color:var(--admin-primary);">Day 1</strong>
                                <button type="button" class="btn-admin btn-admin-sm" style="background:#e74c3c;color:#fff;border:none;padding:4px 10px;font-size:0.75rem;" onclick="this.closest('.itinerary-row').remove()">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                            <input type="text" name="itinerary_titles[]" class="form-control" placeholder="Day 1 Title" style="margin-bottom:8px;">
                            <textarea name="itinerary_descriptions[]" class="form-control" rows="2" placeholder="Day 1 Description"></textarea>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" onclick="addItineraryDay()">
                    <i class="fas fa-plus"></i> Add Day
                </button>
            </div>

            <!-- Terms & Conditions -->
            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-file-contract"></i> Terms &amp; Conditions
            </h3>
            <div class="form-group">
                <label>Special Notes / Terms</label>
                <textarea name="terms_conditions" class="form-control" rows="6" placeholder="Enter terms and conditions for this package..."><?= $pkg['terms_conditions'] ?? '' ?></textarea>
                <div class="form-hint">These terms will be displayed on the package detail page.</div>
            </div>

            <!-- Settings -->
            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-cog"></i> Settings
            </h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= $pkg['sort_order'] ?? 0 ?>">
                </div>
                <div class="form-group" style="display:flex;gap:20px;align-items:center;padding-top:30px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_featured" value="1" <?= ($pkg['is_featured'] ?? 1) ? 'checked' : '' ?>> Featured
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" <?= ($pkg['is_active'] ?? 1) ? 'checked' : '' ?>> Active
                    </label>
                </div>
            </div>

            <!-- SEO -->
            <h3 style="margin:25px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-search"></i> SEO
            </h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="<?= clean($pkg['meta_title'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="2"><?= clean($pkg['meta_description'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn-admin btn-admin-primary" style="padding:12px 30px;">
                <i class="fas fa-save"></i> <?= $id ? 'Update' : 'Create' ?> Package
            </button>
        </form>
    </div>
</div>

<script>
let dayCount = document.querySelectorAll('#itinerary-container .itinerary-row').length;
function addItineraryDay() {
    dayCount++;
    const html = `<div class="itinerary-row" style="margin-bottom:12px;padding:12px;background:rgba(255,255,255,0.03);border:1px solid var(--admin-border);border-radius:8px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <strong style="color:var(--admin-primary);">Day ${dayCount}</strong>
            <button type="button" class="btn-admin btn-admin-sm" style="background:#e74c3c;color:#fff;border:none;padding:4px 10px;font-size:0.75rem;" onclick="this.closest('.itinerary-row').remove()">
                <i class="fas fa-trash"></i> Remove
            </button>
        </div>
        <input type="text" name="itinerary_titles[]" class="form-control" placeholder="Day ${dayCount} Title" style="margin-bottom:8px;">
        <textarea name="itinerary_descriptions[]" class="form-control" rows="2" placeholder="Day ${dayCount} Description"></textarea>
    </div>`;
    document.getElementById('itinerary-container').insertAdjacentHTML('beforeend', html);
}
</script>
