<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? db()->fetch("SELECT * FROM reviews WHERE id = ?", [$id]) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => clean($_POST['name'] ?? ''),
        'location' => clean($_POST['location'] ?? ''),
        'rating' => max(1, min(5, (int)($_POST['rating'] ?? 5))),
        'review' => clean($_POST['review'] ?? ''),
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
    ];
    if (!empty($_FILES['avatar']['tmp_name'])) {
        $upload = handleUpload($_FILES['avatar'], 'reviews');
        if ($upload['success']) $data['avatar'] = $upload['filename'];
    }
    try {
        if ($id) { db()->update('reviews', $data, 'id = ?', [$id]); }
        else { db()->insert('reviews', $data); }
        setFlash('success', 'Saved.');
        redirect(ADMIN_URL . '?p=reviews');
    } catch (Exception $e) { setFlash('error', $e->getMessage()); }
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2><?= $id ? 'Edit' : 'Add' ?> Review</h2>
        <a href="<?= ADMIN_URL ?>?p=reviews" class="btn-admin btn-admin-outline btn-admin-sm">&larr; Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Reviewer Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= clean($item['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="<?= clean($item['location'] ?? '') ?>" placeholder="e.g., Mumbai, India">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Rating (1-5)</label>
                    <select name="rating" class="form-control">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>" <?= ($item['rating'] ?? 5) == $i ? 'selected' : '' ?>><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Avatar Photo</label>
                    <input type="file" name="avatar" class="form-control" accept="image/*">
                    <?php if ($item && !empty($item['avatar'])): ?><img src="<?= uploadUrl($item['avatar']) ?>" class="img-preview" style="width:50px;height:50px;border-radius:50%;"><?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label>Review Text *</label>
                <textarea name="review" class="form-control" rows="4" required><?= clean($item['review'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= ($item['is_active'] ?? 1) ? 'checked' : '' ?>> Show on website
                </label>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> Save</button>
        </form>
    </div>
</div>
