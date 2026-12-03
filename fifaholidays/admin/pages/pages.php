<?php
if (isset($_GET['delete'])) {
    try { db()->delete('pages', 'id = ?', [(int)$_GET['delete']]); setFlash('success', 'Deleted.'); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=pages');
}
try { $items = db()->fetchAll("SELECT * FROM pages ORDER BY title"); } catch (Exception $e) { $items = []; }
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Pages (<?= count($items) ?>)</h2>
        <a href="<?= ADMIN_URL ?>?p=page-edit" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Add Page</a>
    </div>
    <div class="admin-card-body" style="padding:0;overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th>Title</th><th>Slug</th><th>Updated</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items as $pg): ?>
                <tr>
                    <td><strong><?= clean($pg['title']) ?></strong></td>
                    <td><code style="font-size:0.85rem;color:var(--admin-muted);">/<?= clean($pg['slug']) ?></code></td>
                    <td><small><?= date('d M Y', strtotime($pg['updated_at'])) ?></small></td>
                    <td><div class="action-btns">
                        <a href="<?= ADMIN_URL ?>?p=page-edit&id=<?= $pg['id'] ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-edit"></i></a>
                        <a href="<?= ADMIN_URL ?>?p=pages&delete=<?= $pg['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirmDelete()"><i class="fas fa-trash"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?><tr><td colspan="4" class="empty-state">No pages yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
