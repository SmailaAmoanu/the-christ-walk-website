<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$item = null;
if ($slug !== '') {
    $item = db_one('SELECT * FROM youth_posts WHERE slug = ? AND status = ? LIMIT 1', [$slug, 'published']);
}
if (!$item) {
    http_response_code(404);
    $pageTitle = 'Youth Article Not Found | The Christ Walk';
    $pageDescription = 'The requested article could not be found.';
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <main class="page-main page-light simple-page simple-article-page">
      <section class="simple-page-hero simple-page-hero--article reveal-up">
        <div class="container">
          <div class="article-card reveal-up">
            <a class="back-link" href="<?= site_url('pages/teens.php#posts') ?>">&larr; Back to Youth</a>
            <h1>Article not found</h1>
            <p class="lead">The article you are looking for is no longer available.</p>
          </div>
        </div>
      </section>
    </main>
    <?php require __DIR__ . '/../includes/footer.php';
    return;
}
$pageTitle = $item['title'] . ' | The Christ Walk';
$pageDescription = plain_text_preview($item['excerpt'] ?: strip_tags((string)$item['body']), 160);
require_once __DIR__ . '/../includes/header.php';
$cover = $item['cover_image'] ?: default_post_image('youth', $item['audience']);
?>
<main class="page-main page-light simple-page simple-article-page">
  <section class="section simple-section simple-section-first" id="article">
    <div class="container article-grid reveal-up">
      <article class="article-card reveal-up">
        <a class="back-link" href="<?= site_url('pages/teens.php#posts') ?>">&larr; Back to Youth</a>
        <p class="eyebrow"><?= esc($item['audience']) ?></p>
        <h1><?= esc($item['title']) ?></h1>
        <?php if (!empty($item['reading_time'])): ?>
          <p class="meta-row"><span><?= esc($item['audience']) ?></span><span><?= esc($item['reading_time']) ?></span></p>
        <?php endif; ?>
        <?php if (!empty($cover)): ?>
          <img class="article-cover" src="<?= site_url($cover) ?>" alt="<?= esc($item['title']) ?>">
        <?php endif; ?>
        <?php if (!empty($item['excerpt'])): ?>
          <p class="lead"><?= esc(plain_text_preview($item['excerpt'], 260)) ?></p>
        <?php endif; ?>
        <div class="article-body rich-text"><?= render_body($item['body']) ?></div>
      </article>
      <aside class="sidebar-card reveal-up delay-1">
        <h3>Keep reading</h3>
        <p>Continue with more biblical help for children, families, and young people.</p>
        <div class="button-row stack-mobile">
          <a class="btn btn-primary full" href="<?= site_url('pages/teens.php#posts') ?>">Back to Youth</a>
          <a class="btn btn-secondary full" href="<?= site_url('pages/contact.php#question-form') ?>">Ask a question</a>
        </div>
      </aside>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
