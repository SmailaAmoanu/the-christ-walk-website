<?php
require_once __DIR__ . '/../includes/header.php';
$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$subscriber = $token ? db_one('SELECT * FROM subscribers WHERE token = ?', [$token]) : null;

if (!$subscriber) {
    echo '<main class="page-main page-light"><section class="section"><div class="container empty-block"><h3>Subscription record not found</h3><p>Please use the link from your email to manage your preferences.</p></div></section></main>';
    require __DIR__ . '/../includes/footer.php';
    return;
}

if (($_GET['action'] ?? '') === 'unsubscribe') {
    db()->prepare('UPDATE subscribers SET is_active = 0 WHERE token = ?')->execute([$token]);
    $subscriber['is_active'] = 0;
    set_flash('success', 'You have been unsubscribed successfully.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    $name = trim($_POST['name'] ?? '');
    $topics = normalize_subscriber_topics($_POST['topics'] ?? []);
    $frequency = trim($_POST['frequency'] ?? 'immediate');
    if (!array_key_exists($frequency, subscriber_frequency_options())) {
        $frequency = 'immediate';
    }
    db()->prepare('UPDATE subscribers SET name = ?, topics = ?, frequency = ?, is_active = 1 WHERE token = ?')->execute([$name, json_encode($topics), $frequency, $token]);
    set_flash('success', 'Your subscription preferences have been updated.');
    redirect_to('pages/subscription-preferences.php?token=' . urlencode($token));
}

$currentTopics = parse_subscriber_topics($subscriber['topics'] ?? '');
$currentFrequency = $subscriber['frequency'] ?? 'immediate';
?>
<main class="page-main page-light simple-page simple-subscribe-page">
  <section class="simple-page-hero simple-page-hero--subscribe">
    <div class="container simple-hero-inner narrow reveal-up">
      <p class="eyebrow">Manage Preferences</p>
      <h1>Update or unsubscribe from email notifications</h1>
      <p class="lead">You are in control of what you receive. Adjust your topics, choose a new delivery schedule, or unsubscribe completely.</p>
    </div>
  </section>
  <section class="section simple-section simple-section-first" id="preferences">
    <div class="container article-grid single-column">
      <article class="form-card reveal-up admin-form-card lift-card">
        <form method="post" class="admin-form-grid">
          <input type="hidden" name="token" value="<?= esc($token) ?>">
          <input type="hidden" name="form_action" value="save">
          <div><label>Name</label><input type="text" name="name" value="<?= esc($subscriber['name'] ?? '') ?>"></div>
          <div><label>Email</label><input type="email" value="<?= esc($subscriber['email']) ?>" disabled></div>
          <div class="full-span">
            <label>Topics</label>
            <div class="check-stack">
              <?php foreach (subscriber_topic_options() as $key => $label): ?>
                <label class="checkbox-row"><input type="checkbox" name="topics[]" value="<?= esc($key) ?>" <?= in_array($key, $currentTopics, true) ? 'checked' : '' ?>> <?= esc($label) ?></label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="full-span">
            <label>Frequency</label>
            <div class="check-stack">
              <?php foreach (subscriber_frequency_options() as $key => $label): ?>
                <label class="checkbox-row"><input type="radio" name="frequency" value="<?= esc($key) ?>" <?= $currentFrequency === $key ? 'checked' : '' ?>> <?= esc($label) ?></label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="full-span button-row">
            <button class="btn btn-primary" type="submit">Save preferences</button>
            <a class="btn btn-secondary" href="<?= site_url('pages/subscription-preferences.php?token=' . urlencode($token) . '&action=unsubscribe') ?>">Unsubscribe</a>
          </div>
        </form>
      </article>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
