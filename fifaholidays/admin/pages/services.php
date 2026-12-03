<?php
if (isset($_GET['delete'])) {
    try { db()->delete('services', 'id = ?', [(int)$_GET['delete']]); setFlash('success', 'Deleted.'); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=services');
}
try { $items = db()->fetchAll("SELECT * FROM services ORDER BY sort_order"); } catch (Exception $e) { $items = []; }
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Services (<?= count($items) ?>)</h2>
        <a href="<?= ADMIN_URL ?>?p=service-edit" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Add</a>
    </div>
    <div class="admin-card-body" style="padding:0;overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th>Icon</th><th>Name</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items as $s): ?>
                <tr>
                    <td><i class="fas <?= clean($s['icon']) ?>" style="font-size:1.5rem;color:var(--admin-primary);"></i></td>
                    <td><strong><?= clean($s['name']) ?></strong></td>
                    <td><span class="badge badge-<?= $s['is_active'] ? 'active' : 'inactive' ?>"><?= $s['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                    <td><div class="action-btns">
                        <a href="<?= ADMIN_URL ?>?p=service-edit&id=<?= $s['id'] ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-edit"></i></a>
                        <a href="<?= ADMIN_URL ?>?p=services&delete=<?= $s['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirmDelete()"><i class="fas fa-trash"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?><tr><td colspan="4" class="empty-state">No services yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
