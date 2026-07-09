<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$item = null;
if ($slug !== '') {
    $item = db_one('SELECT * FROM devotionals WHERE slug = ? AND status = ? LIMIT 1', [$slug, 'published']);
}
if (!$item) {
    set_flash('error', 'That devotional could not be found.');
    redirect_to('pages/devotionals.php#posts');
}
$pageTitle = $item['title'] . ' | The Christ Walk';
$pageDescription = plain_text_preview($item['excerpt'] ?: strip_tags((string)$item['body']), 160);
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-main page-light simple-page simple-article-page">
  <section class="simple-page-hero simple-page-hero--article reveal-up">
    <div class="container simple-hero-inner narrow reveal-up">
      <a class="back-link" href="<?= site_url('pages/devotionals.php#posts') ?>">← Back to Devotionals</a>
      <p class="eyebrow"><?= esc($item['category']) ?></p>
      <h1><?= esc($item['title']) ?></h1>
      <p class="lead"><?= esc(plain_text_preview($item['excerpt'])) ?></p>
    </div>
  </section>
  <section class="section simple-section simple-section-first" id="article">
    <div class="container article-grid reveal-up">
      <article class="article-card reveal-up">
        <img class="article-cover" src="<?= media_url($item['cover_image'] ?: default_post_image('devotional')) ?>" alt="<?= esc($item['title']) ?>">
        <div class="article-body rich-text"><?= render_body($item['body']) ?></div>
      </article>
      <aside class="sidebar-card reveal-up delay-1">
        <h3>Keep reading</h3>
        <p>Continue with more devotionals, biblical help, and prayer support for your walk with God.</p>
        <div class="button-row stack-mobile">
          <a class="btn btn-primary full" href="<?= site_url('pages/devotionals.php#posts') ?>">Back to Devotionals</a>
          <a class="btn btn-secondary full" href="<?= site_url('pages/contact.php#prayer-form') ?>">Send Prayer Request</a>
        </div>
      </aside>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
