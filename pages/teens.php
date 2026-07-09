<?php
$pageTitle = 'Youth | The Christ Walk';
require_once __DIR__ . '/../includes/header.php';
$search = trim((string)($_GET['search'] ?? ''));
$youthSearchPosts = function (?string $audience, int $limit) use ($search): array {
    $sql = 'SELECT * FROM youth_posts WHERE status = ?';
    $params = ['published'];
    if ($audience) {
        $sql .= ' AND audience = ?';
        $params[] = $audience;
    }
    if ($search !== '') {
        $sql .= ' AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ? OR audience LIKE ?)';
        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term, $term);
    }
    $sql .= ' ORDER BY featured DESC, created_at DESC LIMIT ' . (int)$limit;
    return db_all($sql, $params);
};
$teens = $youthSearchPosts('Teens', 6);
$children = $youthSearchPosts('Children', 6);
$family = $youthSearchPosts('Family', 4);
?>
<main class="page-main page-light simple-page simple-youth-page youth-page-main">
  <section class="simple-page-hero simple-page-hero--youth youth-hero">
    <div class="container simple-youth-hero-grid">
      <div class="simple-hero-copy reveal-up">
        <p class="eyebrow">Youth and Children</p>
        <h1><?= esc(setting('teens_hero_title') ?: 'Growing in faith for the next generation') ?></h1>
        <p class="lead"><?= esc(setting('teens_hero_text') ?: 'Simple biblical teaching and encouragement for young people, children, parents, and those guiding the next generation.') ?></p>
        <form class="search-shell page-search live-search-shell youth-page-search simple-search" method="get" action="#posts" autocomplete="off">
          <input type="text" name="search" value="<?= esc($search) ?>" placeholder="Search identity, prayer, courage, friendship, school" data-live-search-input data-live-endpoint="<?= site_url('actions/live_search.php') ?>" data-live-scope="youth">
          <button class="btn btn-gold" type="submit">Search</button>
          <div class="live-search-results" data-live-search-results hidden></div>
        </form>
        <div class="simple-hero-actions">
          <a class="btn btn-primary" href="#posts">Start reading</a>
          <a class="btn btn-secondary" href="<?= site_url('pages/contact.php#question-form') ?>">Ask a question</a>
        </div>
      </div>

      <div class="simple-youth-media reveal-up delay-1">
        <div class="youth-slider-shell simple-slider-shell lift-card" data-youth-slider>
          <div class="youth-slider-stage">
            <div class="youth-slider-track" data-youth-track>
              <div class="youth-slide"><img src="<?= site_url('assets/images/teens-page.png') ?>" alt="Young people learning and growing together"></div>
              <div class="youth-slide"><img src="<?= site_url('assets/images/children-page.png') ?>" alt="Children growing in joyful faith"></div>
              <div class="youth-slide"><img src="<?= site_url('assets/images/teens-children-hero-community.png') ?>" alt="Children and teens together in a warm and welcoming community setting"></div>
            </div>
            <div class="youth-slider-dots" aria-label="Youth page image slider navigation">
              <button type="button" class="youth-slider-dot active" data-youth-dot="0" aria-label="Show first image"></button>
              <button type="button" class="youth-slider-dot" data-youth-dot="1" aria-label="Show second image"></button>
              <button type="button" class="youth-slider-dot" data-youth-dot="2" aria-label="Show third image"></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="simple-guide-strip" aria-label="Youth page sections">
    <div class="container simple-guide-inner">
      <a href="#why-youth">Why it matters</a>
      <a href="#posts">Teens</a>
      <a href="#children-reading">Children</a>
      <a href="#family-reading">Families</a>
    </div>
  </section>

  <section class="section simple-section simple-section-first" id="why-youth">
    <div class="container">
      <div class="panel-card simple-youth-note reveal-up lift-card">
        <p class="eyebrow">Why this page matters</p>
        <h2><?= esc(setting('teens_intro_title') ?: 'Faith formation should feel clear, steady, and welcoming') ?></h2>
        <p class="lead"><?= esc(setting('teens_intro_text') ?: 'Young people need biblical truth that speaks to real questions with kindness, clarity, and courage.') ?></p>
      </div>
    </div>
  </section>

  <section class="section simple-section" id="posts">
    <div class="container">
      <div class="section-head reveal-up">
        <div>
          <p class="eyebrow">For teens</p>
          <h2>Reading for young people</h2>
          <p class="lead">Simple teaching for faith, identity, decisions, courage, and everyday pressure.</p>
        </div>
      </div>
      <div class="grid cards-3 youth-card-grid simple-card-grid">
        <?php foreach ($teens as $item): ?>
          <article class="content-card simple-list-card reveal-up lift-card preview-card preview-card--youth">
            <img src="<?= site_url($item['cover_image'] ?: 'assets/images/teens-page.png') ?>" alt="<?= esc($item['title']) ?>">
            <div class="content-body">
              <p class="meta-row"><span><?= esc($item['audience']) ?></span><span><?= esc($item['reading_time']) ?></span></p>
              <h3><?= esc($item['title']) ?></h3>
              <p><?= esc(plain_text_preview($item['excerpt'] ?: strip_tags((string)$item['body']), 150)) ?></p>
              <a class="read-link" href="<?= site_url('pages/youth-post.php?slug=' . urlencode($item['slug']) . '#article') ?>">Read more</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if (!$teens && $search !== ''): ?>
        <div class="empty-block reveal-up"><h3>No teen posts matched that search</h3><p>Try another word or clear the search to see the latest youth posts.</p></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section simple-section simple-soft-section" id="children-reading">
    <div class="container">
      <div class="section-head reveal-up">
        <div>
          <p class="eyebrow">For children</p>
          <h2>Gentle teaching for younger hearts</h2>
          <p class="lead">Short and clear pieces that parents, teachers, and children can read together.</p>
        </div>
      </div>
      <div class="grid cards-3 youth-card-grid simple-card-grid">
        <?php foreach ($children as $item): ?>
          <article class="content-card simple-list-card reveal-up lift-card preview-card preview-card--youth">
            <img src="<?= site_url($item['cover_image'] ?: 'assets/images/children-page.png') ?>" alt="<?= esc($item['title']) ?>">
            <div class="content-body">
              <p class="meta-row"><span><?= esc($item['audience']) ?></span><span><?= esc($item['reading_time']) ?></span></p>
              <h3><?= esc($item['title']) ?></h3>
              <p><?= esc(plain_text_preview($item['excerpt'] ?: strip_tags((string)$item['body']), 150)) ?></p>
              <a class="read-link" href="<?= site_url('pages/youth-post.php?slug=' . urlencode($item['slug']) . '#article') ?>">Read more</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if (!$children && $search !== ''): ?>
        <div class="empty-block reveal-up"><h3>No children posts matched that search</h3><p>Try another word or clear the search to see all children posts.</p></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section simple-section" id="family-reading">
    <div class="container">
      <div class="section-head reveal-up">
        <div>
          <p class="eyebrow">For families</p>
          <h2>Encouragement for parents and those guiding young people</h2>
          <p class="lead">Practical encouragement for helping young people walk with God faithfully and honestly.</p>
        </div>
      </div>
      <div class="grid cards-2 simple-card-grid">
        <?php foreach ($family as $item): ?>
          <article class="panel-card simple-family-card reveal-up lift-card preview-card preview-card--family">
            <p class="meta-row"><span><?= esc($item['audience']) ?></span><span><?= esc($item['reading_time']) ?></span></p>
            <h3><?= esc($item['title']) ?></h3>
            <p><?= esc(plain_text_preview($item['excerpt'] ?: strip_tags((string)$item['body']), 150)) ?></p>
            <a class="read-link" href="<?= site_url('pages/youth-post.php?slug=' . urlencode($item['slug']) . '#article') ?>">Read more</a>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if (!$family && $search !== ''): ?>
        <div class="empty-block reveal-up"><h3>No family posts matched that search</h3><p>Try another word or clear the search to see all family posts.</p></div>
      <?php endif; ?>
    </div>
  </section>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const slider = document.querySelector('[data-youth-slider]');
  if (!slider) return;

  const track = slider.querySelector('[data-youth-track]');
  const dots = Array.from(slider.querySelectorAll('[data-youth-dot]'));
  const total = dots.length;
  let index = 0;
  let timer = null;

  const show = (nextIndex) => {
    index = (nextIndex + total) % total;
    track.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
  };

  const start = () => {
    stop();
    timer = setInterval(() => show(index + 1), 4600);
  };

  const stop = () => {
    if (timer) clearInterval(timer);
  };

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      show(i);
      start();
    });
  });

  slider.addEventListener('mouseenter', stop);
  slider.addEventListener('mouseleave', start);
  slider.addEventListener('touchstart', stop, { passive: true });
  slider.addEventListener('touchend', start, { passive: true });

  show(0);
  start();
});
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
