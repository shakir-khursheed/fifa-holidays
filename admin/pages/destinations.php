<?php
if (isset($_GET['delete'])) {
    try { db()->delete('destinations', 'id = ?', [(int)$_GET['delete']]); setFlash('success', 'Deleted.'); } catch (Exception $e) { setFlash('error', 'Failed.'); }
    redirect(ADMIN_URL . '?p=destinations');
}

try { $items = db()->fetchAll("SELECT * FROM destinations ORDER BY sort_order"); } catch (Exception $e) { $items = []; }
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Destinations (<?= count($items) ?>)</h2>
        <a href="<?= ADMIN_URL ?>?p=destination-edit" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Add</a>
    </div>
    <div class="admin-card-body" style="padding:0;overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th>Image</th><th>Name</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items as $d): ?>
                <tr>
                    <td><?php if ($d['image']): ?><img src="<?= uploadUrl($d['image']) ?>" class="thumb"><?php else: ?><div class="thumb" style="background:var(--admin-bg);display:flex;align-items:center;justify-content:center;"><i class="fas fa-mountain" style="color:var(--admin-muted);"></i></div><?php endif; ?></td>
                    <td><strong><?= clean($d['name']) ?></strong></td>
                    <td><?= $d['is_featured'] ? '⭐' : '—' ?></td>
                    <td><span class="badge badge-<?= $d['is_active'] ? 'active' : 'inactive' ?>"><?= $d['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                    <td><div class="action-btns">
                        <a href="<?= ADMIN_URL ?>?p=destination-edit&id=<?= $d['id'] ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-edit"></i></a>
                        <a href="<?= ADMIN_URL ?>?p=destinations&delete=<?= $d['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirmDelete()"><i class="fas fa-trash"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?><tr><td colspan="5" class="empty-state">No destinations yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
