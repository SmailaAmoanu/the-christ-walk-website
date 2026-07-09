<?php
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('pages/subscribe.php');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$topics = normalize_subscriber_topics($_POST['topics'] ?? []);
$frequency = trim($_POST['frequency'] ?? 'immediate');
if (!array_key_exists($frequency, subscriber_frequency_options())) {
    $frequency = 'immediate';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Please enter a valid email address.');
    redirect_to('pages/subscribe.php');
}

$pdo = db();
if (!$pdo) {
    set_flash('error', 'Subscription could not be completed right now.');
    redirect_to('pages/subscribe.php');
}

$existing = db_one('SELECT * FROM subscribers WHERE email = ?', [$email]);
$token = $existing['token'] ?? bin2hex(random_bytes(18));
$topicsJson = json_encode($topics);

if ($existing) {
    $stmt = $pdo->prepare('UPDATE subscribers SET name = ?, topics = ?, frequency = ?, token = ?, is_active = 1, confirmed_at = NOW() WHERE email = ?');
    $stmt->execute([$name, $topicsJson, $frequency, $token, $email]);
} else {
    $stmt = $pdo->prepare('INSERT INTO subscribers (name, email, topics, frequency, token, is_active, confirmed_at) VALUES (?, ?, ?, ?, ?, 1, NOW())');
    $stmt->execute([$name, $email, $topicsJson, $frequency, $token]);
}

$subscriber = db_one('SELECT * FROM subscribers WHERE email = ?', [$email]);
if ($subscriber) {
    send_subscription_welcome_email($subscriber);
}

set_flash('success', 'Your subscription preferences have been saved.');
redirect_to('pages/subscription-preferences.php?token=' . urlencode($token) . '&saved=1');
