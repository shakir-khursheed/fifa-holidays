<?php
if (isset($_GET['delete'])) {
    try { db()->delete('contact_messages', 'id = ?', [(int)$_GET['delete']]); setFlash('success', 'Deleted.'); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=messages');
}
if (isset($_GET['read'])) {
    try { db()->update('contact_messages', ['is_read' => 1], 'id = ?', [(int)$_GET['read']]); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=messages');
}

try { $items = db()->fetchAll("SELECT * FROM contact_messages ORDER BY created_at DESC"); } catch (Exception $e) { $items = []; }
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Contact Messages (<?= count($items) ?>)</h2>
    </div>
    <div class="admin-card-body" style="padding:0;overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th></th><th>Date</th><th>Name</th><th>Subject</th><th>Message</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items as $m): ?>
                <tr style="<?= !$m['is_read'] ? 'background:rgba(212,168,83,0.05);font-weight:500;' : '' ?>">
                    <td><?= !$m['is_read'] ? '<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--admin-primary);"></span>' : '' ?></td>
                    <td><small><?= date('d M Y', strtotime($m['created_at'])) ?></small></td>
                    <td>
                        <strong><?= clean($m['name']) ?></strong><br>
                        <small style="color:var(--admin-muted);"><?= clean($m['email']) ?></small>
                        <?php if (!empty($m['phone'])): ?><br><small style="color:var(--admin-muted);"><?= clean($m['phone']) ?></small><?php endif; ?>
                    </td>
                    <td><?= clean($m['subject'] ?? '—') ?></td>
                    <td style="max-width:300px;"><?= truncate(clean($m['message']), 100) ?></td>
                    <td><div class="action-btns">
                        <?php if (!$m['is_read']): ?>
                        <a href="<?= ADMIN_URL ?>?p=messages&read=<?= $m['id'] ?>" class="btn-admin btn-admin-outline btn-admin-sm" title="Mark read"><i class="fas fa-check"></i></a>
                        <?php endif; ?>
                        <a href="mailto:<?= clean($m['email']) ?>?subject=Re: <?= clean($m['subject'] ?? 'Your Inquiry') ?>" class="btn-admin btn-admin-primary btn-admin-sm" title="Reply"><i class="fas fa-reply"></i></a>
                        <a href="<?= ADMIN_URL ?>?p=messages&delete=<?= $m['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirmDelete()"><i class="fas fa-trash"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?><tr><td colspan="6" class="empty-state">No messages yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
