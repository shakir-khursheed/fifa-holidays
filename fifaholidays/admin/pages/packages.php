<?php
// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        db()->delete('packages', 'id = ?', [$id]);
        setFlash('success', 'Package deleted successfully.');
    } catch (Exception $e) {
        setFlash('error', 'Failed to delete package.');
    }
    redirect(ADMIN_URL . '?p=packages');
}

// Handle toggle active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    try {
        $pkg = db()->fetch("SELECT is_active FROM packages WHERE id = ?", [$id]);
        if ($pkg) {
            db()->update('packages', ['is_active' => $pkg['is_active'] ? 0 : 1], 'id = ?', [$id]);
        }
    } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=packages');
}

try {
    $packages = db()->fetchAll("SELECT p.*, d.name as dest_name FROM packages p LEFT JOIN destinations d ON p.destination_id = d.id ORDER BY p.sort_order");
} catch (Exception $e) {
    $packages = [];
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Tour Packages (<?= count($packages) ?>)</h2>
        <a href="<?= ADMIN_URL ?>?p=package-edit" class="btn-admin btn-admin-primary">
            <i class="fas fa-plus"></i> Add Package
        </a>
    </div>
    <div class="admin-card-body" style="padding:0;overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th><th>Title</th><th>Duration</th><th>Price</th><th>Destination</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($packages as $p): ?>
                <tr>
                    <td>
                        <?php if ($p['image']): ?>
                            <img src="<?= uploadUrl($p['image']) ?>" class="thumb" alt="">
                        <?php else: ?>
                            <div class="thumb" style="background:var(--admin-bg);display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-image" style="color:var(--admin-muted);"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= clean($p['title']) ?></strong></td>
                    <td><?= $p['duration_nights'] ?>N/<?= $p['duration_days'] ?>D</td>
                    <td><?= $p['price'] > 0 ? formatPrice($p['price']) : '—' ?></td>
                    <td><?= clean($p['dest_name'] ?? '—') ?></td>
                    <td>
                        <a href="<?= ADMIN_URL ?>?p=packages&toggle=<?= $p['id'] ?>">
                            <span class="badge badge-<?= $p['is_active'] ? 'active' : 'inactive' ?>">
                                <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </a>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= ADMIN_URL ?>?p=package-edit&id=<?= $p['id'] ?>" class="btn-admin btn-admin-outline btn-admin-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= ADMIN_URL ?>?p=packages&delete=<?= $p['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirmDelete()">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($packages)): ?>
                <tr><td colspan="7" class="empty-state"><i class="fas fa-suitcase"></i><br>No packages yet. Add your first tour package!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
