<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to();
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($name === '' || $email === '' || $message === '') {
    set_flash('error', 'Please complete the form before sending.');
    redirect_to('pages/contact.php');
}
$pdo = db();
if ($pdo) {
    $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $message]);
}

notify_submission('Contact message', [
    'Name' => $name,
    'Sender Email' => $email,
    'Message' => $message,

]);
redirect_to(form_success_url('contact', 'pages/contact.php'));
