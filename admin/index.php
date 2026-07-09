<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$pageHeading = 'Overview';
$pageTitle = 'Overview';
$counts = [
    'answers' => db_one('SELECT COUNT(*) AS total FROM answers')['total'] ?? 0,
    'devotionals' => db_one('SELECT COUNT(*) AS total FROM devotionals')['total'] ?? 0,
    'resources' => db_one('SELECT COUNT(*) AS total FROM bible_resources')['total'] ?? 0,
    'prayer' => db_one('SELECT COUNT(*) AS total FROM prayer_requests')['total'] ?? 0,
    'questions' => db_one('SELECT COUNT(*) AS total FROM question_submissions')['total'] ?? 0,
    'testimonies' => db_one('SELECT COUNT(*) AS total FROM testimony_submissions')['total'] ?? 0,
    'subscribers' => db_one('SELECT COUNT(*) AS total FROM subscribers')['total'] ?? 0,
];
require __DIR__ . '/_top.php';
?>
<div class="container grid cards-3 admin-stat-grid">
  <article class="info-card reveal-up"><h3><?= esc((string)$counts['answers']) ?></h3><p>Published and draft Bible answers</p></article>
  <article class="info-card reveal-up delay-1"><h3><?= esc((string)$counts['devotionals']) ?></h3><p>Devotionals and teachings</p></article>
  <article class="info-card reveal-up delay-2"><h3><?= esc((string)$counts['resources']) ?></h3><p>Books and Bible resources</p></article>
  <article class="info-card reveal-up"><h3><?= esc((string)$counts['subscribers']) ?></h3><p>Subscribers</p></article>
  <article class="info-card reveal-up delay-1"><h3><?= esc((string)$counts['prayer']) ?></h3><p>Prayer requests</p></article>
  <article class="info-card reveal-up delay-2"><h3><?= esc((string)$counts['questions']) ?></h3><p>Question submissions</p></article>
  <article class="info-card reveal-up"><h3><?= esc((string)$counts['testimonies']) ?></h3><p>Testimony submissions</p></article>
</div>
<div class="container top-gap">
  <div class="panel-card reveal-up">
    <h2>What you can manage here</h2>
    <p class="lead">Edit homepage text, update social links, add answers, post devotionals, manage youth content, upload Bible resources, and review what visitors submit through the forms. Once content is saved here, it shows on the public site.</p>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
