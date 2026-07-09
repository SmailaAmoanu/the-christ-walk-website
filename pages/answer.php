<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$item = null;
if ($slug !== '') {
    $item = db_one('SELECT * FROM answers WHERE slug = ? AND status = ? LIMIT 1', [$slug, 'published']);
}
if (!$item) {
    set_flash('error', 'That answer could not be found.');
    redirect_to('pages/answers.php#posts');
}
$pageTitle = $item['title'] . ' | The Christ Walk';
$pageDescription = plain_text_preview($item['excerpt'] ?: strip_tags((string)$item['body']), 160);
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-main page-light simple-page simple-article-page">
  <section class="simple-page-hero simple-page-hero--article reveal-up">
    <div class="container simple-hero-inner narrow reveal-up">
      <a class="back-link" href="<?= site_url('pages/answers.php#posts') ?>">← Back to Bible Answers</a>
      <p class="eyebrow"><?= esc($item['category']) ?></p>
      <h1><?= esc($item['title']) ?></h1>
      <p class="lead"><?= esc(plain_text_preview($item['excerpt'])) ?></p>
    </div>
  </section>
  <section class="section simple-section simple-section-first" id="article">
    <div class="container article-grid reveal-up">
      <article class="article-card reveal-up">
        <div class="article-body rich-text"><?= render_body($item['body']) ?></div>
      </article>
      <aside class="sidebar-card reveal-up delay-1">
        <h3>Keep exploring</h3>
        <p>Continue with more biblical answers, devotionals, and prayer support for your walk with God.</p>
        <div class="button-row stack-mobile">
          <a class="btn btn-primary full" href="<?= site_url('pages/answers.php#posts') ?>">More Answers</a>
          <a class="btn btn-secondary full" href="<?= site_url('pages/contact.php#question-form') ?>">Ask a Question</a>
        </div>
      </aside>
    </div>
  </section>

  <section class="section pt-small">
    <div class="container">
      <div class="article-nav">
        <div class="article-nav-grid">
          <a href="<?= site_url('pages/answers.php#posts') ?>" class="article-nav-card">
            <div class="article-nav-label"><span class="article-nav-arrow">←</span> Back to</div>
            <div class="article-nav-title">All Bible Answers</div>
          </a>
          <a href="<?= site_url('pages/contact.php#question-form') ?>" class="article-nav-card next">
            <div class="article-nav-label">Next <span class="article-nav-arrow">→</span></div>
            <div class="article-nav-title">Ask a Question</div>
          </a>
        </div>
      </div>

      <div class="related-section">
        <h2>Continue exploring</h2>
        <div class="button-row center-row">
          <a class="btn btn-primary" href="<?= site_url('pages/answers.php#posts') ?>">More Answers</a>
          <a class="btn btn-secondary" href="<?= site_url('pages/devotionals.php#posts') ?>">Devotionals</a>
          <a class="btn btn-secondary" href="<?= site_url('pages/contact.php') ?>">Contact Us</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
