<?php
if (isset($_GET['delete'])) {
    try { db()->delete('reviews', 'id = ?', [(int)$_GET['delete']]); setFlash('success', 'Deleted.'); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=reviews');
}
try { $items = db()->fetchAll("SELECT * FROM reviews ORDER BY created_at DESC"); } catch (Exception $e) { $items = []; }
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Reviews (<?= count($items) ?>)</h2>
        <a href="<?= ADMIN_URL ?>?p=review-edit" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Add</a>
    </div>
    <div class="admin-card-body" style="padding:0;overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th>Name</th><th>Rating</th><th>Review</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items as $r): ?>
                <tr>
                    <td><strong><?= clean($r['name']) ?></strong><br><small style="color:var(--admin-muted);"><?= clean($r['location'] ?? '') ?></small></td>
                    <td style="color:#f5a623;"><?= str_repeat('★', (int)$r['rating']) ?><?= str_repeat('☆', 5 - (int)$r['rating']) ?></td>
                    <td style="max-width:300px;"><?= truncate(clean($r['review']), 80) ?></td>
                    <td><span class="badge badge-<?= $r['is_active'] ? 'active' : 'inactive' ?>"><?= $r['is_active'] ? 'Active' : 'Hidden' ?></span></td>
                    <td><div class="action-btns">
                        <a href="<?= ADMIN_URL ?>?p=review-edit&id=<?= $r['id'] ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-edit"></i></a>
                        <a href="<?= ADMIN_URL ?>?p=reviews&delete=<?= $r['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirmDelete()"><i class="fas fa-trash"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?><tr><td colspan="5" class="empty-state">No reviews yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
