<?php
$id = (int)($_GET['id'] ?? 0);
$b = db()->fetch("SELECT b.*, p.title as package_title, d.name as dest_name FROM bookings b LEFT JOIN packages p ON b.package_id = p.id LEFT JOIN destinations d ON b.destination_id = d.id WHERE b.id = ?", [$id]);
if (!$b) { setFlash('error', 'Not found.'); redirect(ADMIN_URL . '?p=bookings'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $valid = ['pending','confirmed','cancelled','completed'];
    $status = in_array($_POST['status'], $valid) ? $_POST['status'] : 'pending';
    db()->update('bookings', ['status' => $status], 'id = ?', [$id]);
    setFlash('success', 'Status updated.');
    redirect(ADMIN_URL . '?p=booking-view&id=' . $id);
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Booking #<?= $id ?></h2>
        <a href="<?= ADMIN_URL ?>?p=bookings" class="btn-admin btn-admin-outline btn-admin-sm">&larr; Back</a>
    </div>
    <div class="admin-card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div>
                <h3 style="margin-bottom:15px;color:var(--admin-primary);">Customer Details</h3>
                <table class="admin-table" style="margin:0;">
                    <tr><td style="font-weight:600;width:120px;">Name</td><td><?= clean($b['name']) ?></td></tr>
                    <tr><td style="font-weight:600;">Email</td><td><a href="mailto:<?= clean($b['email']) ?>"><?= clean($b['email']) ?></a></td></tr>
                    <tr><td style="font-weight:600;">Phone</td><td><a href="tel:<?= clean($b['phone']) ?>"><?= clean($b['phone']) ?></a></td></tr>
                    <tr><td style="font-weight:600;">Submitted</td><td><?= date('d M Y, h:i A', strtotime($b['created_at'])) ?></td></tr>
                </table>
            </div>
            <div>
                <h3 style="margin-bottom:15px;color:var(--admin-primary);">Trip Details</h3>
                <table class="admin-table" style="margin:0;">
                    <tr><td style="font-weight:600;width:120px;">Package</td><td><?= clean($b['package_title'] ?? 'N/A') ?></td></tr>
                    <tr><td style="font-weight:600;">Destination</td><td><?= clean($b['dest_name'] ?? 'N/A') ?></td></tr>
                    <tr><td style="font-weight:600;">Travel Date</td><td><?= $b['travel_date'] ? date('d M Y', strtotime($b['travel_date'])) : '—' ?></td></tr>
                    <tr><td style="font-weight:600;">Guests</td><td><?= (int)$b['adults'] ?> Adults<?= $b['children'] ? ', '.(int)$b['children'].' Children' : '' ?></td></tr>
                </table>
            </div>
        </div>

        <?php if ($b['message']): ?>
        <div style="margin-top:20px;padding:15px;background:var(--admin-bg);border-radius:8px;">
            <h3 style="margin-bottom:8px;">Message</h3>
            <p style="margin:0;white-space:pre-line;"><?= clean($b['message']) ?></p>
        </div>
        <?php endif; ?>

        <div style="margin-top:25px;display:flex;align-items:center;gap:15px;padding-top:20px;border-top:1px solid var(--admin-border);">
            <strong>Status:</strong>
            <span class="badge badge-<?= $b['status'] === 'confirmed' ? 'active' : ($b['status'] === 'cancelled' ? 'inactive' : 'pending') ?>" style="font-size:0.95rem;padding:6px 16px;">
                <?= ucfirst($b['status']) ?>
            </span>
            <form method="POST" style="display:flex;gap:8px;margin-left:auto;">
                <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                <?php if ($s !== $b['status']): ?>
                <button type="submit" name="status" value="<?= $s ?>" class="btn-admin btn-admin-sm <?= $s === 'confirmed' ? 'btn-admin-primary' : ($s === 'cancelled' ? 'btn-admin-danger' : 'btn-admin-outline') ?>">
                    <?= ucfirst($s) ?>
                </button>
                <?php endif; ?>
                <?php endforeach; ?>
            </form>
        </div>
    </div>
</div>
