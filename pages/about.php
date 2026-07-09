<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'About | The Christ Walk';
$pageDescription = setting('about_hero_text') ?: 'A place that speaks the truth clearly and receives people kindly.';
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-main page-light simple-page simple-about-page">
  <section class="simple-page-hero simple-page-hero--about">
    <div class="container simple-hero-inner narrow">
      <p class="eyebrow">About The Christ Walk</p>
      <h1><?= esc(setting('about_hero_title') ?: 'A place that speaks the truth clearly and receives people kindly') ?></h1>
      <p class="lead"><?= esc($pageDescription) ?></p>
      <div class="simple-hero-actions">
        <a class="btn btn-primary" href="<?= site_url('pages/devotionals.php#posts') ?>">Read devotionals</a>
        <a class="btn btn-secondary" href="<?= site_url('pages/contact.php#prayer-form') ?>">Send a prayer request</a>
      </div>
    </div>
  </section>

  <section class="section simple-section simple-section-first" id="story">
    <div class="container simple-about-grid">
      <article class="article-card simple-text-card reveal-up">
        <p class="eyebrow">Why we exist</p>
        <div class="article-body rich-text">
          <?= render_body(setting('about_body') ?: '<p>The Christ Walk is a ministry dedicated to sharing biblical truth, prayer support, and daily encouragement. We believe everyone deserves clear answers to their spiritual questions and a warm welcome when they seek God.</p>') ?>
        </div>
      </article>

      <aside class="simple-side-card reveal-up delay-1">
        <img src="<?= site_url('assets/images/about-page.png') ?>" alt="A calm visual representing The Christ Walk ministry">
        <div>
          <p class="eyebrow">Our heart</p>
          <h2>Truth with warmth. Scripture with care.</h2>
          <p>We want visitors to feel guided, welcomed, and strengthened through the Word of God.</p>
        </div>
      </aside>
    </div>
  </section>

  <section class="section simple-section simple-soft-section">
    <div class="container">
      <div class="section-head reveal-up">
        <div>
          <p class="eyebrow">Our Focus</p>
          <h2>How this platform serves people</h2>
          <p class="lead">Simple, scriptural, and practical support for everyday faith.</p>
        </div>
      </div>
      <div class="grid cards-3 simple-card-grid">
        <article class="panel-card simple-info-card reveal-up">
          <span class="simple-card-number">01</span>
          <h3>Biblical answers</h3>
          <p class="lead">Clear responses to sincere questions about faith, prayer, life, identity, and walking with God.</p>
        </article>
        <article class="panel-card simple-info-card reveal-up delay-1">
          <span class="simple-card-number">02</span>
          <h3>Daily devotionals</h3>
          <p class="lead">Short reflections written to help believers remain steady in changing seasons.</p>
        </article>
        <article class="panel-card simple-info-card reveal-up delay-2">
          <span class="simple-card-number">03</span>
          <h3>Prayer support</h3>
          <p class="lead">A warm space for encouragement, prayer requests, and spiritual support without harshness.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section simple-section" id="beliefs">
    <div class="container">
      <div class="section-head reveal-up">
        <div>
          <p class="eyebrow">Our Beliefs</p>
          <h2>What we stand for</h2>
        </div>
      </div>
      <div class="grid cards-3 simple-card-grid">
        <article class="panel-card simple-belief-card reveal-up">
          <h3>The Authority of Scripture</h3>
          <p class="lead">We believe the Bible is the inspired, authoritative Word of God and the foundation for teaching and guidance.</p>
        </article>
        <article class="panel-card simple-belief-card reveal-up delay-1">
          <h3>Salvation by Grace</h3>
          <p class="lead">We believe salvation is a gift received through faith in Jesus Christ, not earned by human effort.</p>
        </article>
        <article class="panel-card simple-belief-card reveal-up delay-2">
          <h3>Prayer and Community</h3>
          <p class="lead">We believe in the power of prayer and the importance of walking alongside one another in faith.</p>
        </article>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
