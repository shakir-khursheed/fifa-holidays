<?php
$selectedPkg = isset($_GET['pkg']) ? (int)$_GET['pkg'] : 0;
$flash = getFlash();

try {
    $allPackages = db()->fetchAll("SELECT id, title FROM packages WHERE is_active = 1 ORDER BY sort_order");
} catch (Exception $e) {
    $allPackages = [];
}
?>

<!-- Page Banner -->
<section class="page-banner" style="background-image: url('https://fifaholidays.com/wp-content/uploads/2024/03/good-kashmir-image.webp');">
    <div class="container">
        <h1>Book Your Tour</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a>
            <span>/</span>
            <span>Book Tour</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="booking-form-wrapper">
            <div style="text-align:center;margin-bottom:30px;">
                <h2 style="font-family:var(--font-heading);font-size:1.8rem;margin-bottom:10px;">Plan Your Trip</h2>
                <p style="color:var(--text-muted);">Fill in the details below and we'll get back to you within 24 hours.</p>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= clean($flash['message']) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="?page=book-tour">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="+91-XXXXXXXXXX" required>
                    </div>
                    <div class="form-group">
                        <label for="travel_date">Travel Date</label>
                        <input type="date" id="travel_date" name="travel_date" class="form-control">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="package_id">Select Package</label>
                        <select id="package_id" name="package_id" class="form-control">
                            <option value="">-- Select a Package --</option>
                            <?php foreach ($allPackages as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $selectedPkg == $p['id'] ? 'selected' : '' ?>>
                                <?= clean($p['title']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="destination">Destination</label>
                        <input type="text" id="destination" name="destination" class="form-control" placeholder="e.g., Kashmir, Ladakh">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="num_adults">Number of Adults</label>
                        <input type="number" id="num_adults" name="num_adults" class="form-control" value="1" min="1" max="50">
                    </div>
                    <div class="form-group">
                        <label for="num_children">Number of Children</label>
                        <input type="number" id="num_children" name="num_children" class="form-control" value="0" min="0" max="20">
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Special Requirements</label>
                    <textarea id="message" name="message" class="form-control" placeholder="Any special requirements, preferences, or questions..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;text-align:center;">
                    <i class="fas fa-paper-plane"></i> Submit Booking Request
                </button>
            </form>
        </div>
    </div>
</section>
