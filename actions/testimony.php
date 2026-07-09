<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to();
$message = trim($_POST['message'] ?? '');
$name = trim($_POST['name'] ?? '');
if ($message === '' || $name === '') {
    set_flash('error', 'Please enter your name and testimony.');
    redirect_to('pages/contact.php#testimony-form');
}
$pdo = db();
if ($pdo) {
    $stmt = $pdo->prepare('INSERT INTO testimony_submissions (name, email, message, requested_public) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, trim($_POST['email'] ?? ''), $message, isset($_POST['allow_public']) ? 1 : 0]);
}

notify_submission('Testimony submission', [
    'Name' => $name,
    'Email' => trim($_POST['email'] ?? ''),
    'Requested public display' => isset($_POST['allow_public']) ? 'Yes' : 'No',
    'Testimony' => $message,

]);
redirect_to(form_success_url('testimony', 'pages/contact.php#testimony-form'));
