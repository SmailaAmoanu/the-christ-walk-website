<?php
$pageTitle = 'The Christ Walk | Bible Answers, Devotionals, Prayer, and Encouragement';
$pageDescription = 'A warm and Godly welcome for people looking for Bible answers, prayer, testimony, and daily encouragement.';
require __DIR__ . '/includes/header.php';
$answers = featured_answers(6);
$devotionals = featured_devotionals(3);
$testimonies = public_testimonies(3);
$youth = youth_posts(null, 3);
?>
<main>
  <!-- HERO - Fixed Background Image -->
  <section class="hero" id="hero">
    <!-- Fixed Background Image -->
    <div class="hero-bg" style="background-image:url('<?= site_url(setting('hero_image') ?: 'assets/images/hero-home-large.png') ?>');"></div>

    <!-- Very light overlays for readability -->
    <div class="hero-overlay"></div>
    <div class="hero-glow"></div>
    <div class="hero-particles" id="heroParticles"></div>

    <!-- Content -->
    <div class="hero-content">
      <div class="hero-eyebrow" id="heroEyebrow"><?= esc(setting('hero_eyebrow') ?: 'Welcome to') ?></div>
      <h1 class="hero-title" id="heroTitle">
        <span class="line"><span class="line-inner">The Christ Walk</span></span>
      </h1>
      <p class="hero-subtitle" id="heroSubtitle"><?= esc(setting('hero_text') ?: "A sanctuary of devotion, answers, and community for every believer's journey with Christ.") ?></p>
      <div class="hero-live" id="heroLive">
        <span class="hero-live-dot"></span>
        <span><?= esc(setting('hero_live_text') ?: 'Join us in prayer') ?></span>
      </div>
      <div class="hero-portals" id="heroPortals">
        <a href="<?= site_url('pages/answers.php') ?>" class="portal">
          <span class="portal-arrow">→</span>
          <span class="portal-icon">📖</span>
          <div class="portal-title">I have questions</div>
          <div class="portal-desc">Bible answers for life's hardest questions</div>
        </a>
        <a href="<?= site_url('pages/devotionals.php') ?>" class="portal">
          <span class="portal-arrow">→</span>
          <span class="portal-icon">✨</span>
          <div class="portal-title">I need peace</div>
          <div class="portal-desc">Daily devotionals to calm your soul</div>
        </a>
        <a href="<?= site_url('pages/contact.php#prayer-form') ?>" class="portal">
          <span class="portal-arrow">→</span>
          <span class="portal-icon">🙏</span>
          <div class="portal-title">I need prayer</div>
          <div class="portal-desc">Share your burden, we'll carry it together</div>
        </a>
      </div>
    </div>

    <!-- Scroll indicator -->
    <div class="hero-scroll" id="heroScroll" onclick="document.getElementById('purpose').scrollIntoView({behavior:'smooth'})">
      <span>Scroll</span>
      <div class="hero-scroll-line"></div>
    </div>
  </section>

  <!-- PURPOSE -->
  <section class="section section-light" id="purpose">
    <div class="section-inner">
      <div class="purpose-grid">
        <div class="purpose-visual reveal-left">
          <div class="purpose-glow"></div>
          <div class="purpose-image">
            <img src="<?= site_url('assets/images/home-feature.png') ?>" alt="Gentle ministry welcome with Bible, tea, and light">
          </div>
        </div>
        <div class="purpose-content reveal-right">
          <div class="section-eyebrow">Why this place exists</div>
          <h2 class="section-title"><?= esc(setting('home_intro_title')) ?></h2>
          <p class="section-desc"><?= esc(setting('home_intro_text')) ?></p>
          <div class="purpose-quote"><?= esc(setting('home_intro_quote')) ?></div>
          <div class="purpose-stats">
            <div class="purpose-stat">
              <div class="purpose-stat-number" data-count="<?= esc(setting('stat_answers_count') ?: '127') ?>">0</div>
              <div class="purpose-stat-label">Bible Answers</div>
            </div>
            <div class="purpose-stat">
              <div class="purpose-stat-number" data-count="<?= esc(setting('stat_devotionals_count') ?: '48') ?>">0</div>
              <div class="purpose-stat-label">Devotionals</div>
            </div>
            <div class="purpose-stat">
              <div class="purpose-stat-number" data-count="<?= esc(setting('stat_prayers_count') ?: '3400') ?>">0</div>
              <div class="purpose-stat-label">Prayers Answered</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PILLARS -->
  <section class="pillars-section">
    <div class="section-inner">
      <div style="text-align:center;margin-bottom:60px;" class="reveal">
        <div class="section-eyebrow" style="justify-content:center;">What we offer</div>
        <h2 class="section-title">Three pillars of faith</h2>
      </div>
      <div class="pillars-grid" id="pillarsGrid">
        <article class="pillar-card stagger-item">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 17A2.5 2.5 0 0 0 4 14.5V5a2 2 0 0 1 2-2h14v14"/><path d="M8 7h8"/><path d="M8 10h6"/></svg>
          </div>
          <h3 class="pillar-title"><?= esc(setting('home_card_one_title')) ?></h3>
          <p class="pillar-text"><?= esc(setting('home_card_one_text')) ?></p>
        </article>
        <article class="pillar-card stagger-item">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24"><path d="M12 3v18"/><path d="M5 12h14"/><path d="M12 3c3.5 2.3 5 5.3 5 9s-1.5 6.7-5 9c-3.5-2.3-5-5.3-5-9s1.5-6.7 5-9Z" opacity=".55"/></svg>
          </div>
          <h3 class="pillar-title"><?= esc(setting('home_card_two_title')) ?></h3>
          <p class="pillar-text"><?= esc(setting('home_card_two_text')) ?></p>
        </article>
        <article class="pillar-card stagger-item">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24"><path d="M12 21s-6.5-4.35-6.5-10A3.5 3.5 0 0 1 12 8a3.5 3.5 0 0 1 6.5 3c0 5.65-6.5 10-6.5 10Z"/><path d="M10 12h4"/><path d="M12 10v4"/></svg>
          </div>
          <h3 class="pillar-title"><?= esc(setting('home_card_three_title')) ?></h3>
          <p class="pillar-text"><?= esc(setting('home_card_three_text')) ?></p>
        </article>
      </div>
    </div>
  </section>

  <!-- FEATURE -->
  <section class="section feature-section">
    <div class="section-inner">
      <div class="feature-grid">
        <div class="feature-content reveal-left">
          <div class="section-eyebrow">Today is a good day to begin</div>
          <h2 class="section-title light"><?= esc(setting('home_feature_title')) ?></h2>
          <p class="section-desc light"><?= esc(setting('home_feature_text')) ?></p>
          <div class="feature-links">
            <a href="<?= site_url('pages/answers.php?category=Salvation') ?>" class="feature-link"><span>Start with salvation</span><span class="feature-link-arrow">→</span></a>
            <a href="<?= site_url('pages/answers.php?category=Prayer') ?>" class="feature-link"><span>Grow in prayer</span><span class="feature-link-arrow">→</span></a>
            <a href="<?= site_url('pages/devotionals.php') ?>" class="feature-link"><span>Read devotionals</span><span class="feature-link-arrow">→</span></a>
            <a href="<?= site_url('pages/teens.php') ?>" class="feature-link"><span>Visit the youth page</span><span class="feature-link-arrow">→</span></a>
          </div>
        </div>
        <div class="feature-visual reveal-right">
          <img src="<?= site_url('assets/images/teens-children-hero-community.png') ?>" alt="Christian community and fellowship">
        </div>
      </div>
    </div>
  </section>

  <!-- ANSWERS -->
  <section class="section answers-section" id="answers">
    <div class="section-inner">
      <div class="answers-header reveal">
        <div>
          <div class="section-eyebrow">Bible Answers</div>
          <h2 class="section-title">Find help for questions<br>people really ask</h2>
          <p class="section-desc">This part of the site is built to help people search, read, and keep moving with confidence.</p>
        </div>
        <a href="<?= site_url('pages/answers.php') ?>" class="btn btn-secondary">View all answers</a>
      </div>
      <div class="answers-toolbar reveal">
        <div class="answers-search live-search-shell" data-live-search-label="Bible answers">
          <span class="answers-search-icon">⌕</span>
          <input type="text" placeholder="Search Bible answers..." id="answerSearch" data-live-search-input data-live-endpoint="<?= site_url('actions/live_search.php') ?>" data-live-scope="answers">
          <div class="live-search-results" data-live-search-results hidden></div>
        </div>
        <div class="answers-filters">
          <button class="filter-pill active" data-filter="all">All</button>
          <button class="filter-pill" data-filter="Salvation">Salvation</button>
          <button class="filter-pill" data-filter="Prayer">Prayer</button>
          <button class="filter-pill" data-filter="Faith">Faith</button>
          <button class="filter-pill" data-filter="Christian Living">Christian Living</button>
        </div>
      </div>
      <div class="answers-grid" id="answersGrid">
        <?php foreach ($answers as $answer): ?>
          <article class="answer-card stagger-item" data-category="<?= esc($answer['category']) ?>" data-search="<?= esc(strtolower($answer['title'] . ' ' . plain_text_preview($answer['excerpt']) . ' ' . $answer['category'])) ?>">
            <span class="answer-category"><?= esc($answer['category']) ?></span>
            <h3 class="answer-title"><?= esc($answer['title']) ?></h3>
            <p class="answer-excerpt"><?= esc(plain_text_preview($answer['excerpt'])) ?></p>
            <a href="<?= site_url('pages/answer.php?slug=' . urlencode($answer['slug'])) ?>" class="answer-link">Read answer <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </article>
        <?php endforeach; ?>
      </div>
      <p class="empty-state" data-empty-state hidden>No answer matches that search yet. Try a different word or open the full answers page.</p>
    </div>
  </section>

  <!-- DEVOTIONALS -->
  <section class="section devotionals-section" id="devotionals">
    <div class="starfield" id="starfield"></div>
    <div class="section-inner">
      <div class="answers-header reveal">
        <div>
          <div class="section-eyebrow" style="color:var(--gold-soft);">Fresh reading</div>
          <h2 class="section-title light">Devotionals and teaching<br>that feel steady</h2>
          <p class="section-desc light">Clear writing, calm spacing, and pages that are easy to stay with.</p>
        </div>
        <a href="<?= site_url('pages/devotionals.php') ?>" class="btn btn-secondary dark-outline">Open devotionals</a>
      </div>
      <div class="devotionals-grid" id="devotionalsGrid">
        <?php foreach ($devotionals as $item): ?>
          <article class="devotional-card stagger-item">
            <a href="<?= site_url('pages/devotional.php?slug=' . urlencode($item['slug'])) ?>" class="devotional-link">
              <div class="devotional-image">
                <!-- REAL IMAGE FROM DATABASE -->
                <img src="<?= site_url($item['cover_image'] ?: 'assets/images/devotional-default.png') ?>" alt="<?= esc($item['title']) ?>">
                <div class="devotional-hover-content">
                  <span class="devotional-verse"><?= esc($item['verse_reference'] ?: 'Devotional') ?></span>
                  <p class="devotional-preview"><?= esc(plain_text_preview($item['excerpt'], 120)) ?></p>
                </div>
              </div>
              <div class="devotional-body">
                <div class="devotional-meta">
                  <span class="devotional-type"><?= esc($item['category']) ?></span>
                  <span class="devotional-time">📖 <?= esc($item['reading_time']) ?></span>
                </div>
                <h3 class="devotional-title"><?= esc($item['title']) ?></h3>
                <p class="devotional-excerpt"><?= esc(plain_text_preview($item['excerpt'])) ?></p>
                <div class="devotional-footer">
                  <span class="devotional-read">Continue reading <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
                </div>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- YOUTH -->
  <section class="section youth-section" id="youth">
    <div class="section-inner">
      <div class="answers-header reveal">
        <div>
          <div class="section-eyebrow">Teens and children</div>
          <h2 class="section-title">A gentler doorway<br>for younger hearts</h2>
          <p class="section-desc">Short Bible help, family friendly encouragement, and content that feels easier to carry into school, friendship, and home life.</p>
        </div>
        <a href="<?= site_url('pages/teens.php') ?>" class="btn btn-secondary">View all youth posts</a>
      </div>
      <div class="youth-grid" id="youthGrid">
        <?php foreach ($youth as $item): ?>
          <article class="devotional-card stagger-item">
            <a href="<?= site_url('pages/teens.php#youth-reading') ?>" class="devotional-link">
              <div class="devotional-image">
                <!-- REAL IMAGE FROM DATABASE -->
                <img src="<?= site_url($item['cover_image'] ?: 'assets/images/teens-page.png') ?>" alt="<?= esc($item['title']) ?>">
                <div class="devotional-hover-content">
                  <span class="devotional-verse">Youth Devotional</span>
                  <p class="devotional-preview"><?= esc(plain_text_preview($item['excerpt'], 120)) ?></p>
                </div>
              </div>
              <div class="devotional-body">
                <div class="devotional-meta">
                  <span class="devotional-type" style="background:var(--sage-soft);color:var(--sage);"><?= esc($item['audience']) ?></span>
                  <span class="devotional-time">📖 <?= esc($item['reading_time']) ?></span>
                </div>
                <h3 class="devotional-title"><?= esc($item['title']) ?></h3>
                <p class="devotional-excerpt"><?= esc(plain_text_preview($item['excerpt'])) ?></p>
                <div class="devotional-footer">
                  <span class="devotional-read">Continue reading <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
                </div>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- PRAYER -->
  <section class="section prayer-section" id="prayer">
    <div class="section-inner">
      <div class="prayer-grid">
        <div class="prayer-panel reveal-left">
          <div class="section-eyebrow">Prayer</div>
          <h2 class="section-title"><?= esc(setting('cta_title')) ?></h2>
          <p class="section-desc"><?= esc(setting('cta_text')) ?></p>
          <div class="prayer-buttons">
            <a href="<?= site_url('pages/contact.php#prayer-form') ?>" class="btn btn-primary">Send prayer request</a>
            <a href="<?= site_url('pages/contact.php#question-form') ?>" class="btn btn-secondary">Ask a question</a>
          </div>
        </div>
        <div class="prayer-panel reveal-right">
          <div class="section-eyebrow">Recent testimonies</div>
          <h2 class="section-title">People are still<br>seeing God move</h2>
          <?php if ($testimonies): ?>
            <div class="testimony-stack">
              <?php foreach ($testimonies as $testimony): ?>
                <div class="testimony-card">
                  <p class="testimony-text"><?= esc($testimony['message']) ?></p>
                  <span class="testimony-author">— <?= esc($testimony['name']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="section-desc">Once public testimonies are approved from the backend, they will appear here.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- VERSE -->
  <section class="verse-section">
    <div class="section-inner">
      <div class="verse-card reveal">
        <p class="verse-quote"><?= esc(setting('home_verse_text') ?: 'For I know the plans I have for you, declares the Lord, plans to prosper you and not to harm you, plans to give you hope and a future.') ?></p>
        <cite class="verse-ref"><?= esc(setting('home_verse_ref') ?: 'Jeremiah 29:11') ?></cite>
      </div>
    </div>
  </section>

  <!-- GLOBAL -->
  <section class="global-section" id="global">
    <div class="section-inner">
      <div class="global-content reveal">
        <div class="section-eyebrow" style="justify-content:center;">The Great Commission</div>
        <h2 class="section-title light">The Gospel to<br>every nation</h2>
        <p class="section-desc light" style="margin:0 auto;"><?= esc(setting('global_text') ?: 'Go therefore and make disciples of all nations, baptizing them in the name of the Father and of the Son and of the Holy Spirit.') ?></p>
      </div>
      <div class="global-map">
        <svg class="global-map-svg" viewBox="0 0 1000 500" xmlns="http://www.w3.org/2000/svg">
          <path d="M150,200 Q200,150 250,180 Q300,200 280,250 Q260,300 220,320 Q180,340 150,300 Q120,260 150,200Z"/>
          <path d="M300,150 Q350,120 400,140 Q450,160 430,200 Q410,240 360,250 Q310,260 300,220 Q290,180 300,150Z"/>
          <path d="M450,180 Q500,160 550,170 Q600,180 580,220 Q560,260 510,270 Q460,280 450,240 Q440,200 450,180Z"/>
          <path d="M600,200 Q650,180 700,190 Q750,200 730,240 Q710,280 660,290 Q610,300 600,260 Q590,220 600,200Z"/>
          <path d="M750,220 Q800,200 850,210 Q900,220 880,260 Q860,300 810,310 Q760,320 750,280 Q740,240 750,220Z"/>
          <path d="M200,350 Q250,330 300,340 Q350,350 330,390 Q310,430 260,440 Q210,450 200,410 Q190,370 200,350Z"/>
          <path d="M400,320 Q450,300 500,310 Q550,320 530,360 Q510,400 460,410 Q410,420 400,380 Q390,340 400,320Z"/>
          <path d="M650,350 Q700,330 750,340 Q800,350 780,390 Q760,430 710,440 Q660,450 650,410 Q640,370 650,350Z"/>
        </svg>
        <div class="global-dot" style="top:35%;left:22%;"></div>
        <div class="global-dot" style="top:25%;left:48%;"></div>
        <div class="global-dot" style="top:40%;left:72%;"></div>
        <div class="global-dot" style="top:55%;left:35%;"></div>
        <div class="global-dot" style="top:60%;left:68%;"></div>
      </div>
      <div class="global-stats reveal">
        <div class="global-stat"><div class="global-stat-number" data-count="<?= esc(setting('stat_countries') ?: '47') ?>">0</div><div class="global-stat-label">Countries Reached</div></div>
        <div class="global-stat"><div class="global-stat-number" data-count="<?= esc(setting('stat_languages') ?: '12') ?>">0</div><div class="global-stat-label">Languages</div></div>
        <div class="global-stat"><div class="global-stat-number" data-count="<?= esc(setting('stat_readers') ?: '89000') ?>">0</div><div class="global-stat-label">Monthly Readers</div></div>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
