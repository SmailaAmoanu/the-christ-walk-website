<?php
$pageTitle = 'Subscribe | The Christ Walk';
require_once __DIR__ . '/../includes/header.php';
$prefillEmail = trim($_GET['email'] ?? '');
?>
<main class="page-main page-light simple-page simple-subscribe-page">
  <section class="simple-page-hero simple-page-hero--subscribe">
    <div class="container simple-hero-inner narrow reveal-up">
      <p class="eyebrow">Stay Connected</p>
      <h1>Choose the updates you want to receive</h1>
      <p class="lead">Select the topics you care about most and how often you would like to hear from us. You can change these choices or unsubscribe at any time.</p>
    </div>
  </section>
  <section class="section simple-section simple-section-first" id="preferences">
    <div class="container article-grid single-column">
      <article class="form-card reveal-up admin-form-card lift-card">
        <form action="<?= site_url('actions/subscribe.php') ?>" method="post" class="admin-form-grid">
          <div><label>Name</label><input type="text" name="name" placeholder="Your name"></div>
          <div><label>Email</label><input type="email" name="email" value="<?= esc($prefillEmail) ?>" placeholder="Your email address" required></div>
          <div class="full-span">
            <label>What would you like updates about?</label>
            <div class="check-stack">
              <?php foreach (subscriber_topic_options() as $key => $label): ?>
                <label class="checkbox-row"><input type="checkbox" name="topics[]" value="<?= esc($key) ?>" checked> <?= esc($label) ?></label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="full-span">
            <label>How often would you like to hear from us?</label>
            <div class="check-stack">
              <?php foreach (subscriber_frequency_options() as $key => $label): ?>
                <label class="checkbox-row"><input type="radio" name="frequency" value="<?= esc($key) ?>" <?= $key === 'immediate' ? 'checked' : '' ?>> <?= esc($label) ?></label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="full-span button-row"><button class="btn btn-primary" type="submit">Save my preferences</button></div>
        </form>
      </article>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
