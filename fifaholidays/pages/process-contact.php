<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '?page=contact');
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$subject = clean($_POST['subject'] ?? '');
$message = clean($_POST['message'] ?? '');

if (empty($name) || empty($message)) {
    setFlash('error', 'Please fill in your name and message.');
    return;
}

try {
    db()->insert('contact_messages', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message,
    ]);

    setFlash('success', 'Thank you! Your message has been sent. We will get back to you soon.');
} catch (Exception $e) {
    setFlash('error', 'Something went wrong. Please try again.');
}
