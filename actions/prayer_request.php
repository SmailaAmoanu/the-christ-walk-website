<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to();
$message = trim($_POST['message'] ?? '');
if ($message === '') {
    set_flash('error', 'Please enter your prayer request.');
    redirect_to('pages/contact.php#prayer-form');
}
$pdo = db();
if ($pdo) {
    $stmt = $pdo->prepare('INSERT INTO prayer_requests (name, email, message) VALUES (?, ?, ?)');
    $stmt->execute([trim($_POST['name'] ?? ''), trim($_POST['email'] ?? ''), $message]);
}

notify_submission('Prayer request', [
    'Name' => trim($_POST['name'] ?? ''),
    'Email' => trim($_POST['email'] ?? ''),
    'Prayer request' => $message,

]);
redirect_to(form_success_url('prayer', 'pages/contact.php#prayer-form'));
