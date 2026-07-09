<?php
$pageTitle = 'Devotionals | The Christ Walk';
require_once __DIR__ . '/../includes/header.php';
$search = trim($_GET['search'] ?? '');
$sql = 'SELECT * FROM devotionals WHERE status = ?';
$params = ['published'];
if ($search !== '') {
    $sql .= ' AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ? OR category LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= ' ORDER BY featured DESC, published_at DESC, created_at DESC';
$items = db_all($sql, $params);
?>
<main class="page-main page-light simple-page simple-devotionals-page">
  <section class="simple-page-hero simple-page-hero--devotionals">
    <div class="container simple-hero-inner narrow">
      <p class="eyebrow">Devotionals</p>
      <h1>Read devotionals rooted in Scripture and written for daily growth</h1>
      <p class="lead">Simple reflections to help you remain grounded in God’s Word through prayer, hope, waiting, courage, and everyday life.</p>
      <form class="search-shell page-search live-search-shell simple-search" method="get" action="#posts" autocomplete="off">
        <input type="text" name="search" value="<?= esc($search) ?>" placeholder="Search prayer, hope, peace, waiting, courage" data-live-search-input data-live-endpoint="<?= site_url('actions/live_search.php') ?>" data-live-scope="devotionals">
        <button class="btn btn-gold" type="submit">Search</button>
        <div class="live-search-results" data-live-search-results hidden></div>
      </form>
    </div>
  </section>

  <section class="simple-guide-strip" aria-label="Devotional themes">
    <div class="container simple-guide-inner">
      <span>Prayer</span>
      <span>Hope</span>
      <span>Faith</span>
      <span>Waiting</span>
      <span>Strength</span>
    </div>
  </section>

  <section class="section simple-section simple-section-first" id="posts">
    <div class="container">
      <div class="section-head reveal-up">
        <div>
          <p class="eyebrow"><?= $search !== '' ? 'Search results' : 'Latest devotionals' ?></p>
          <h2><?= $search !== '' ? 'Devotionals matching your search' : 'Choose one reading for today' ?></h2>
          <p class="lead">Let one devotional guide your thoughts, prayer, and faith for the day.</p>
        </div>
      </div>

      <?php if ($items): ?>
        <div class="grid cards-3 simple-card-grid devotional-card-grid">
          <?php foreach ($items as $item): ?>
            <article class="content-card simple-list-card reveal-up lift-card">
              <img src="<?= media_url($item['cover_image'] ?: default_post_image('devotional')) ?>" alt="<?= esc($item['title']) ?>">
              <div class="content-body">
                <p class="meta-row"><span><?= esc($item['category']) ?></span><span><?= esc($item['reading_time']) ?></span></p>
                <h3><?= esc($item['title']) ?></h3>
                <p><?= esc(plain_text_preview($item['excerpt'])) ?></p>
                <a class="read-link" href="<?= site_url('pages/devotional.php?slug=' . urlencode($item['slug']) . '#article') ?>">Read devotional</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="empty-block reveal-up">
          <h3>No devotionals matched that search</h3>
          <p>Try a different word or come back to the latest entries.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
