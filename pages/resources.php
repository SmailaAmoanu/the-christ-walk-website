<?php
$pageTitle = 'Bible Resources | The Christ Walk';
$pageDescription = 'Books, study helps, and Christ-centered resources for growth in the Word of God.';
require_once __DIR__ . '/../includes/header.php';
$search = trim((string)($_GET['search'] ?? ''));
$sql = "SELECT * FROM bible_resources WHERE status = 'published'";
$params = [];
if ($search !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ? OR format_label LIKE ? OR short_description LIKE ? OR description LIKE ?)";
    $term = '%' . $search . '%';
    $params = [$term, $term, $term, $term, $term];
}
$sql .= " ORDER BY featured DESC, sort_order ASC, created_at DESC";
$resources = db_all($sql, $params);
?>
<style>
.resources-intro-wrap{max-width:980px;}
.resources-intro-card{padding:28px;}
.resources-list{display:grid;gap:24px;}
.resource-list-card{
  display:grid;
  grid-template-columns:220px minmax(0,1fr);
  gap:28px;
  align-items:start;
  background:#fff;
  border:1px solid rgba(196,168,116,.28);
  border-radius:26px;
  padding:24px;
  box-shadow:0 14px 40px rgba(28,37,54,.08);
}
.resource-cover-wrap{
  display:block;
  background:#faf7f1;
  border:1px solid rgba(196,168,116,.18);
  border-radius:18px;
  padding:14px;
}
.resource-cover-wrap img{
  width:100%;
  height:320px;
  object-fit:contain;
  display:block;
  border-radius:12px;
  box-shadow:0 12px 26px rgba(25,35,52,.12);
  background:#fff;
}
.resource-header-row{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:14px;
  margin-bottom:10px;
}
.resource-kicker{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:12px;
  color:var(--muted);
  font-size:.94rem;
}
.resource-pill{
  display:inline-flex;
  align-items:center;
  padding:6px 12px;
  border-radius:999px;
  background:#f7f2e7;
  border:1px solid rgba(196,168,116,.26);
  color:#4a5568;
  font-weight:600;
  font-size:.86rem;
}
.resource-title{
  margin:0;
  font-size:1.8rem;
  line-height:1.2;
}
.resource-short{
  margin:14px 0 0;
  color:#364152;
  font-size:1.05rem;
  line-height:1.75;
}
.resource-rich-text{
  margin-top:14px;
  color:var(--muted);
  font-size:1rem;
  line-height:1.85;
}
.resource-rich-text p:last-child{margin-bottom:0;}
.resource-actions{
  display:flex;
  flex-wrap:wrap;
  gap:12px;
  margin-top:20px;
}
.resource-featured-badge{
  white-space:nowrap;
  font-size:.84rem;
  font-weight:700;
  color:#7a5c16;
  background:rgba(212,169,63,.16);
  border:1px solid rgba(212,169,63,.28);
  border-radius:999px;
  padding:7px 12px;
}
@media (max-width:1024px){
  .resource-list-card{grid-template-columns:1fr;gap:20px;padding:20px;}
  .resource-cover-wrap{max-width:280px;margin:0 auto;}
  .resource-cover-wrap img{height:320px;}
}
@media (max-width:768px){
  .resource-list-card{gap:16px;padding:16px;border-radius:var(--radius-lg);}
  .resource-cover-wrap{max-width:240px;padding:10px;}
  .resource-cover-wrap img{height:260px;}
  .resource-header-row{flex-direction:column;align-items:flex-start;gap:10px;}
  .resource-title{font-size:1.3rem;}
  .resource-short{font-size:1rem;}
  .resource-actions{flex-direction:column;}
  .resource-actions .btn{width:100%;}
}
@media (max-width:480px){
  .resource-list-card{padding:14px;border-radius:var(--radius);}
  .resource-cover-wrap img{height:220px;}
  .resource-title{font-size:1.15rem;}
  .resource-kicker{font-size:0.88rem;}
  .resource-pill{padding:4px 10px;font-size:0.8rem;}
}
</style>
<main class="page-main page-light simple-page simple-resources-page">
  <section class="simple-page-hero simple-page-hero--resources">
    <div class="container simple-hero-inner narrow reveal-up">
      <p class="eyebrow">Bible Resources</p>
      <h1>Books and study resources for your walk with God</h1>
      <p class="lead">Books and biblical resources meant to strengthen faith, deepen understanding of Scripture, and provide lasting help for prayer, study, and daily walk with Christ</p>
      <form class="search-shell page-search live-search-shell simple-search" method="get" action="#posts" autocomplete="off">
        <input type="text" name="search" value="<?= esc($search) ?>" placeholder="Search books, study guides, prayer, faith, Scripture" data-live-search-input data-live-endpoint="<?= site_url('actions/live_search.php') ?>" data-live-scope="resources">
        <button class="btn btn-gold" type="submit">Search</button>
        <div class="live-search-results" data-live-search-results hidden></div>
      </form>
    </div>
  </section>

  <section class="section simple-section simple-section-first">
    <div class="container resources-intro-wrap reveal-up">
      <div class="panel-card resources-intro-card simple-info-card">
        <p class="eyebrow">What you will find here</p>
        <h2>Resources prepared with truth, clarity, and spiritual purpose</h2>
        <p class="lead">Some resources on this page are available for direct download, while others lead to a purchase page. Each one is presented clearly to help you understand what it offers and choose the next step with ease.</p>
      </div>
    </div>
  </section>

  <section class="section simple-section" id="posts">
    <div class="container resources-list">
      <?php foreach ($resources as $resource): ?>
        <?php $resourceSearchText = strtolower($resource['title'] . ' ' . ($resource['author'] ?? '') . ' ' . ($resource['format_label'] ?? '') . ' ' . plain_text_preview((string)($resource['short_description'] ?? ''), 500) . ' ' . plain_text_preview((string)($resource['description'] ?? ''), 500)); ?>
        <article class="resource-list-card reveal-up lift-card" id="resource-<?= esc($resource['slug']) ?>" data-search="<?= esc($resourceSearchText) ?>">
          <div class="resource-cover-wrap">
            <img src="<?= site_url($resource['cover_image'] ?: 'assets/book-resource-default.png') ?>" alt="<?= esc($resource['title']) ?> cover image">
          </div>

          <div class="resource-copy">
            <div class="resource-header-row">
              <div>
                <div class="resource-kicker">
                  <?php if (!empty($resource['author'])): ?><span><?= esc($resource['author']) ?></span><?php endif; ?>
                  <?php if (!empty($resource['format_label'])): ?><span class="resource-pill"><?= esc($resource['format_label']) ?></span><?php endif; ?>
                </div>
                <h3 class="resource-title"><?= esc($resource['title']) ?></h3>
              </div>
              <?php if (!empty($resource['featured'])): ?>
                <span class="resource-featured-badge">Featured Resource</span>
              <?php endif; ?>
            </div>

            <?php if (!empty($resource['short_description'])): ?>
              <p class="resource-short"><?= esc($resource['short_description']) ?></p>
            <?php endif; ?>

            <?php if (!empty($resource['description'])): ?>
              <div class="resource-rich-text"><?= $resource['description'] ?></div>
            <?php endif; ?>

            <div class="resource-actions">
              <?php if (!empty($resource['download_file'])): ?>
                <a class="btn btn-primary" href="<?= site_url($resource['download_file']) ?>" download>Download Book</a>
              <?php endif; ?>
              <?php if (!empty($resource['purchase_url'])): ?>
                <a class="btn btn-secondary" href="<?= esc($resource['purchase_url']) ?>" target="_blank" rel="noreferrer"><?= esc($resource['button_label'] ?: 'Purchase Book') ?></a>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php if (!$resources): ?>
      <div class="container empty-block reveal-up">
        <h3><?= $search !== '' ? 'No resources matched that search' : 'Resources will appear here soon' ?></h3>
        <p><?= $search !== '' ? 'Try a different word or clear the search to see all resources.' : 'Published books and study resources will appear here.' ?></p>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
