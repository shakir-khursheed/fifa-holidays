<?php
if (isset($_GET['status']) && isset($_GET['id'])) {
    $valid = ['pending','confirmed','cancelled','completed'];
    $status = in_array($_GET['status'], $valid) ? $_GET['status'] : 'pending';
    try { db()->update('bookings', ['status' => $status], 'id = ?', [(int)$_GET['id']]); setFlash('success', 'Status updated.'); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=bookings');
}
if (isset($_GET['delete'])) {
    try { db()->delete('bookings', 'id = ?', [(int)$_GET['delete']]); setFlash('success', 'Deleted.'); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=bookings');
}

$filter = clean($_GET['f'] ?? '');
$where = $filter ? "WHERE b.status = '$filter'" : '';
try {
    $items = db()->fetchAll("SELECT b.*, p.title as package_title FROM bookings b LEFT JOIN packages p ON b.package_id = p.id $where ORDER BY b.created_at DESC");
} catch (Exception $e) { $items = []; }

$counts = ['all' => 0, 'pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
try {
    $all = db()->fetchAll("SELECT status, COUNT(*) as c FROM bookings GROUP BY status");
    foreach ($all as $row) { $counts[$row['status']] = (int)$row['c']; $counts['all'] += (int)$row['c']; }
} catch (Exception $e) {}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Bookings (<?= count($items) ?>)</h2>
    </div>
    <div class="admin-card-body">
        <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
            <a href="<?= ADMIN_URL ?>?p=bookings" class="btn-admin btn-admin-sm <?= !$filter ? 'btn-admin-primary' : 'btn-admin-outline' ?>">All (<?= $counts['all'] ?>)</a>
            <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
            <a href="<?= ADMIN_URL ?>?p=bookings&f=<?= $s ?>" class="btn-admin btn-admin-sm <?= $filter === $s ? 'btn-admin-primary' : 'btn-admin-outline' ?>"><?= ucfirst($s) ?> (<?= $counts[$s] ?>)</a>
            <?php endforeach; ?>
        </div>

        <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th>Date</th><th>Name</th><th>Package</th><th>Travel Date</th><th>Guests</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items as $b): ?>
                <tr>
                    <td><small><?= date('d M Y', strtotime($b['created_at'])) ?></small></td>
                    <td><strong><?= clean($b['name']) ?></strong><br><small style="color:var(--admin-muted);"><?= clean($b['email']) ?></small></td>
                    <td><?= clean($b['package_title'] ?? 'N/A') ?></td>
                    <td><?= $b['travel_date'] ? date('d M Y', strtotime($b['travel_date'])) : '—' ?></td>
                    <td><?= (int)$b['adults'] ?>A<?= $b['children'] ? ' + '.(int)$b['children'].'C' : '' ?></td>
                    <td><span class="badge badge-<?= $b['status'] === 'confirmed' ? 'active' : ($b['status'] === 'cancelled' ? 'inactive' : 'pending') ?>"><?= ucfirst($b['status']) ?></span></td>
                    <td><div class="action-btns">
                        <a href="<?= ADMIN_URL ?>?p=booking-view&id=<?= $b['id'] ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-eye"></i></a>
                        <?php if ($b['status'] === 'pending'): ?>
                        <a href="<?= ADMIN_URL ?>?p=bookings&id=<?= $b['id'] ?>&status=confirmed" class="btn-admin btn-admin-primary btn-admin-sm" title="Confirm"><i class="fas fa-check"></i></a>
                        <?php endif; ?>
                        <a href="<?= ADMIN_URL ?>?p=bookings&delete=<?= $b['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirmDelete()"><i class="fas fa-trash"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?><tr><td colspan="7" class="empty-state">No bookings yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
