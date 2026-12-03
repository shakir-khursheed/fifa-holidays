<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '?page=book-tour');
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$packageId = !empty($_POST['package_id']) ? (int)$_POST['package_id'] : null;
$destination = clean($_POST['destination'] ?? '');
$travelDate = $_POST['travel_date'] ?? null;
$numAdults = (int)($_POST['num_adults'] ?? 1);
$numChildren = (int)($_POST['num_children'] ?? 0);
$message = clean($_POST['message'] ?? '');

if (empty($name) || empty($phone)) {
    setFlash('error', 'Please fill in your name and phone number.');
    return;
}

try {
    db()->insert('bookings', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'package_id' => $packageId,
        'destination' => $destination,
        'travel_date' => $travelDate ?: null,
        'num_adults' => $numAdults,
        'num_children' => $numChildren,
        'message' => $message,
    ]);

    setFlash('success', 'Thank you! Your booking request has been submitted successfully. We will contact you shortly.');
} catch (Exception $e) {
    setFlash('error', 'Something went wrong. Please try again or contact us directly.');
}
