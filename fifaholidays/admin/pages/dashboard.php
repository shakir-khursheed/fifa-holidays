<?php
try {
    $totalPackages = db()->fetchColumn("SELECT COUNT(*) FROM packages");
    $totalBookings = db()->fetchColumn("SELECT COUNT(*) FROM bookings");
    $newBookings = db()->fetchColumn("SELECT COUNT(*) FROM bookings WHERE status = 'new'");
    $totalMessages = db()->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
    $totalReviews = db()->fetchColumn("SELECT COUNT(*) FROM reviews WHERE is_active = 1");
    $recentBookings = db()->fetchAll("SELECT b.*, p.title as package_title FROM bookings b LEFT JOIN packages p ON b.package_id = p.id ORDER BY b.created_at DESC LIMIT 5");
    $recentMessages = db()->fetchAll("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
} catch (Exception $e) {
    $totalPackages = $totalBookings = $newBookings = $totalMessages = $totalReviews = 0;
    $recentBookings = $recentMessages = [];
}
?>

<!-- Stats -->
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-suitcase"></i></div>
        <div class="stat-info">
            <h3><?= $totalPackages ?></h3>
            <p>Tour Packages</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-info">
            <h3><?= $totalBookings ?></h3>
            <p>Total Bookings</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-bell"></i></div>
        <div class="stat-info">
            <h3><?= $newBookings ?></h3>
            <p>New Bookings</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-envelope"></i></div>
        <div class="stat-info">
            <h3><?= $totalMessages ?></h3>
            <p>Unread Messages</p>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2>Recent Bookings</h2>
        <a href="<?= ADMIN_URL ?>?p=bookings" class="btn-admin btn-admin-outline btn-admin-sm">View All</a>
    </div>
    <div class="admin-card-body" style="padding:0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th><th>Phone</th><th>Package</th><th>Date</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentBookings)): ?>
                    <?php foreach ($recentBookings as $b): ?>
                    <tr>
                        <td><?= clean($b['name']) ?></td>
                        <td><?= clean($b['phone']) ?></td>
                        <td><?= clean($b['package_title'] ?? 'General Inquiry') ?></td>
                        <td><?= date('d M Y', strtotime($b['created_at'])) ?></td>
                        <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--admin-muted);">No bookings yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Messages -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2>Recent Messages</h2>
        <a href="<?= ADMIN_URL ?>?p=messages" class="btn-admin btn-admin-outline btn-admin-sm">View All</a>
    </div>
    <div class="admin-card-body" style="padding:0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th><th>Subject</th><th>Date</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentMessages)): ?>
                    <?php foreach ($recentMessages as $m): ?>
                    <tr>
                        <td><?= clean($m['name']) ?></td>
                        <td><?= clean($m['subject'] ?: 'No subject') ?></td>
                        <td><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                        <td><span class="badge badge-<?= $m['is_read'] ? 'active' : 'new' ?>"><?= $m['is_read'] ? 'Read' : 'New' ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;color:var(--admin-muted);">No messages yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
