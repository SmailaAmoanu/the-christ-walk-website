<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Bible Answers | The Christ Walk';
$pageDescription = 'Clear biblical answers for questions about salvation, prayer, faith, Christian living, and growing with God.';
$search = trim((string)($_GET['search'] ?? ''));
$selectedCategory = trim((string)($_GET['category'] ?? 'all'));
$categories = answer_categories();
if (!in_array($selectedCategory, $categories, true)) {
    $selectedCategory = 'all';
}
$items = public_answers(200);
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-main page-light simple-page simple-answer-list-page">
  <section class="simple-page-hero simple-page-hero--answers">
    <div class="container simple-hero-inner narrow reveal-up">
      <p class="eyebrow">Bible Answers</p>
      <h1>Clear biblical help for questions people really ask</h1>
      <p class="lead">Search by topic, read at your own pace, and keep walking with God with more clarity and confidence.</p>
      <form class="search-shell page-search live-search-shell simple-search" method="get" action="#posts" autocomplete="off">
        <input id="answerSearch" type="text" name="search" value="<?= esc($search) ?>" placeholder="Search salvation, prayer, faith, fear, forgiveness" data-live-search-input data-live-endpoint="<?= site_url('actions/live_search.php') ?>" data-live-scope="answers">
        <button class="btn btn-gold" type="submit">Search</button>
        <div class="live-search-results" data-live-search-results hidden></div>
      </form>
    </div>
  </section>

  <section class="simple-guide-strip" aria-label="Bible answer topics">
    <div class="container simple-guide-inner">
      <a href="#posts" data-filter-jump="all">All</a>
      <?php foreach (array_slice($categories, 0, 6) as $category): ?>
        <a href="<?= site_url('pages/answers.php?category=' . urlencode($category) . '#posts') ?>"><?= esc($category) ?></a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section simple-section simple-section-first" id="posts">
    <div class="container">
      <div class="section-head reveal-up">
        <div>
          <p class="eyebrow"><?= $selectedCategory !== 'all' ? esc($selectedCategory) : 'All answers' ?></p>
          <h2>Choose an answer to read</h2>
          <p class="lead">Use the filters below or type a word into the search box to narrow the list.</p>
        </div>
      </div>

      <div class="answers-toolbar reveal-up">
        <div class="answers-filters">
          <button type="button" class="filter-pill <?= $selectedCategory === 'all' ? 'active' : '' ?>" data-filter="all">All</button>
          <?php foreach ($categories as $category): ?>
            <button type="button" class="filter-pill <?= $selectedCategory === $category ? 'active' : '' ?>" data-filter="<?= esc($category) ?>"><?= esc($category) ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="answers-grid reveal-up simple-answer-grid" id="answersGrid">
        <?php foreach ($items as $item): ?>
          <?php $searchText = strtolower($item['title'] . ' ' . plain_text_preview($item['excerpt']) . ' ' . strip_tags((string)$item['body']) . ' ' . $item['category']); ?>
          <article class="answer-card stagger-item lift-card" data-category="<?= esc($item['category']) ?>" data-search="<?= esc($searchText) ?>">
            <span class="answer-category"><?= esc($item['category']) ?></span>
            <h3 class="answer-title"><?= esc($item['title']) ?></h3>
            <p class="answer-excerpt"><?= esc(plain_text_preview($item['excerpt'], 150)) ?></p>
            <a href="<?= site_url('pages/answer.php?slug=' . urlencode($item['slug']) . '#article') ?>" class="answer-link">Read answer <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </article>
        <?php endforeach; ?>
      </div>

      <p class="empty-state" data-empty-state hidden>No answer matches that search yet. Try a different word or choose another category.</p>

      <?php if (!$items): ?>
        <div class="empty-block reveal-up">
          <h3>No answers have been published yet</h3>
          <p>Published Bible answers will appear here.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
