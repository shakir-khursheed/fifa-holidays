<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? db()->fetch("SELECT * FROM services WHERE id = ?", [$id]) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => clean($_POST['name'] ?? ''),
        'slug' => slugify($_POST['name'] ?? ''),
        'description' => clean($_POST['description'] ?? ''),
        'icon' => clean($_POST['icon'] ?? 'fa-plane'),
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'sort_order' => (int)($_POST['sort_order'] ?? 0),
    ];
    try {
        if ($id) { db()->update('services', $data, 'id = ?', [$id]); }
        else { db()->insert('services', $data); }
        setFlash('success', 'Saved.');
        redirect(ADMIN_URL . '?p=services');
    } catch (Exception $e) { setFlash('error', $e->getMessage()); }
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2><?= $id ? 'Edit' : 'Add' ?> Service</h2>
        <a href="<?= ADMIN_URL ?>?p=services" class="btn-admin btn-admin-outline btn-admin-sm">&larr; Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Service Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= clean($item['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Icon (Font Awesome class)</label>
                    <input type="text" name="icon" class="form-control" value="<?= clean($item['icon'] ?? 'fa-plane') ?>" placeholder="fa-plane">
                    <div class="form-hint">e.g., fa-plane, fa-hotel, fa-car, fa-ship, fa-mountain</div>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?= clean($item['description'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= $item['sort_order'] ?? 0 ?>">
                </div>
                <div class="form-group" style="padding-top:30px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" <?= ($item['is_active'] ?? 1) ? 'checked' : '' ?>> Active
                    </label>
                </div>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> Save</button>
        </form>
    </div>
</div>
