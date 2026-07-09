<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to();
$message = trim($_POST['message'] ?? '');
if ($message === '') {
    set_flash('error', 'Please enter your question.');
    redirect_to('pages/contact.php#question-form');
}
$pdo = db();
if ($pdo) {
    $stmt = $pdo->prepare('INSERT INTO question_submissions (name, email, message) VALUES (?, ?, ?)');
    $stmt->execute([trim($_POST['name'] ?? ''), trim($_POST['email'] ?? ''), $message]);
}
notify_submission('Bible question', [
    'Name' => trim($_POST['name'] ?? ''),
    'Email' => trim($_POST['email'] ?? ''),
    'Question' => $message,

]);
redirect_to(form_success_url('question', 'pages/contact.php#question-form'));
