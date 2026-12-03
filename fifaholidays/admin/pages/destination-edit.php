<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? db()->fetch("SELECT * FROM destinations WHERE id = ?", [$id]) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => clean($_POST['name'] ?? ''),
        'slug' => slugify($_POST['name'] ?? ''),
        'description' => clean($_POST['description'] ?? ''),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'sort_order' => (int)($_POST['sort_order'] ?? 0),
    ];
    if (!empty($_FILES['image']['tmp_name'])) {
        $upload = handleUpload($_FILES['image'], 'destinations');
        if ($upload['success']) $data['image'] = $upload['filename'];
    }
    try {
        if ($id) { db()->update('destinations', $data, 'id = ?', [$id]); }
        else { db()->insert('destinations', $data); }
        setFlash('success', 'Saved successfully.');
        redirect(ADMIN_URL . '?p=destinations');
    } catch (Exception $e) { setFlash('error', $e->getMessage()); }
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2><?= $id ? 'Edit' : 'Add' ?> Destination</h2>
        <a href="<?= ADMIN_URL ?>?p=destinations" class="btn-admin btn-admin-outline btn-admin-sm">&larr; Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= clean($item['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= $item['sort_order'] ?? 0 ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?= clean($item['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <?php if ($item && $item['image']): ?><img src="<?= uploadUrl($item['image']) ?>" class="img-preview"><?php endif; ?>
            </div>
            <div class="form-group" style="display:flex;gap:20px;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?= ($item['is_featured'] ?? 1) ? 'checked' : '' ?>> Featured
                </label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= ($item['is_active'] ?? 1) ? 'checked' : '' ?>> Active
                </label>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> Save</button>
        </form>
    </div>
</div>
