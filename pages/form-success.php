<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$type = trim($_GET['type'] ?? 'message');
$returnTarget = trim($_GET['return'] ?? '');
$messages = [
    'prayer' => [
        'eyebrow' => 'Prayer Request Sent',
        'title' => 'Thank you for sharing your prayer request.',
        'text' => 'Your message has been received. We are grateful you reached out and we trust God to meet you with peace, strength, and help.',
        'button' => ['label' => 'Return to contact page', 'href' => site_url('pages/contact.php#prayer-form')],
    ],
    'question' => [
        'eyebrow' => 'Question Received',
        'title' => 'Your Bible question has been received.',
        'text' => 'Thank you for sending your question. It has been stored for review and we appreciate the trust it takes to ask honestly.',
        'button' => ['label' => 'Return to contact page', 'href' => site_url('pages/contact.php#question-form')],
    ],
    'testimony' => [
        'eyebrow' => 'Testimony Received',
        'title' => 'Thank you for sharing what God has done.',
        'text' => 'Your testimony has been received. We are thankful for every story of grace, help, and faithfulness.',
        'button' => ['label' => 'Return to contact page', 'href' => site_url('pages/contact.php#testimony-form')],
    ],
    'contact' => [
        'eyebrow' => 'Message Sent',
        'title' => 'Your message has been sent successfully.',
        'text' => 'Thank you for getting in touch. Your message has been received and saved for follow up.',
        'button' => ['label' => 'Return to contact page', 'href' => site_url('pages/contact.php')],
    ],
    'subscribe' => [
        'eyebrow' => 'You Are Subscribed',
        'title' => 'Thank you for subscribing.',
        'text' => 'You have been added to the mailing list. We look forward to sharing devotionals, answers, and ministry updates with you.',
        'button' => ['label' => 'Go to homepage', 'href' => site_url()],
    ],
    'message' => [
        'eyebrow' => 'Thank You',
        'title' => 'Your submission has been received.',
        'text' => 'Thank you for reaching out. Your message has been received successfully.',
        'button' => ['label' => 'Go to homepage', 'href' => site_url()],
    ],
];
$data = $messages[$type] ?? $messages['message'];
$redirectHref = $returnTarget !== '' ? site_url($returnTarget) : $data['button']['href'];
$pageTitle = $data['title'] . ' | The Christ Walk';
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-main dialog-screen page-light simple-page">
  <section class="simple-page-hero simple-page-hero--success success-hero">
    <div class="container success-wrap reveal-up">
      <div class="success-dialog" data-success-redirect="<?= esc($redirectHref) ?>" data-success-seconds="4">
        <div class="dialog-badge">✓</div>
        <p class="eyebrow"><?= esc($data['eyebrow']) ?></p>
        <h1><?= esc($data['title']) ?></h1>
        <p class="lead"><?= esc($data['text']) ?></p>
        <p class="success-countdown">Returning in <strong data-success-counter>4</strong> seconds.</p>
        <div class="button-row center-row">
          <a class="btn btn-primary" href="<?= esc($redirectHref) ?>"><?= esc($data['button']['label']) ?></a>
          <a class="btn btn-secondary" href="<?= site_url('pages/answers.php#posts') ?>">Browse Bible Answers</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
