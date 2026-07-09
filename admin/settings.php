<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = db();
    if ($pdo) {
        $stmt = $pdo->prepare('REPLACE INTO site_settings (setting_key, setting_value) VALUES (?, ?)');
        foreach ($_POST as $key => $value) {
            $stmt->execute([$key, trim((string)$value)]);
        }
    }
    set_flash('success', 'Settings updated.');
    redirect_to('admin/settings.php');
}
$pageHeading = 'Settings';
$pageTitle = 'Settings';
require __DIR__ . '/_top.php';
$settings = fetch_settings();
?>
<div class="container form-card reveal-up admin-form-card">
  <form method="post" class="admin-form-grid">
    <?php
    $fields = [
      'hero_eyebrow' => 'Hero line',
      'hero_title' => 'Hero title',
      'hero_text' => 'Hero text',
      'hero_note_title' => 'Hero side title',
      'hero_note_text' => 'Hero side text',
      'hero_image' => 'Hero image path',
      'hero_badge_one' => 'Hero badge one',
      'hero_badge_two' => 'Hero badge two',
      'hero_badge_three' => 'Hero badge three',
      'home_intro_title' => 'Home intro title',
      'home_intro_text' => 'Home intro text',
      'home_card_one_title' => 'Home card one title',
      'home_card_one_text' => 'Home card one text',
      'home_card_two_title' => 'Home card two title',
      'home_card_two_text' => 'Home card two text',
      'home_card_three_title' => 'Home card three title',
      'home_card_three_text' => 'Home card three text',
      'home_feature_title' => 'Feature strip title',
      'home_feature_text' => 'Feature strip text',
      'about_text' => 'About text',
      'mission_text' => 'Mission text',
      'footer_note' => 'Footer note',
      'contact_email' => 'Contact email',
      'notification_email' => 'Notification email',
      'contact_phone' => 'Contact phone',
      'site_public_url' => 'Public website URL',
      'social_facebook' => 'Facebook link',
      'social_youtube' => 'YouTube link',
      'social_instagram' => 'Instagram link',
      'social_tiktok' => 'TikTok link',
      'subscribe_title' => 'Subscribe title',
      'subscribe_text' => 'Subscribe text',
      'cta_title' => 'Call to action title',
      'cta_text' => 'Call to action text',
      'teens_hero_title' => 'Youth page hero title',
      'teens_hero_text' => 'Youth page hero text',
      'teens_intro_title' => 'Youth intro title',
      'teens_intro_text' => 'Youth intro text',
      'teens_note_title' => 'Youth note title',
      'teens_note_text' => 'Youth note text',
    ];
    foreach ($fields as $key => $label): ?>
      <div>
        <label><?= esc($label) ?></label>
        <?php if (str_contains($key, 'text') || str_contains($key, 'note') || str_contains($key, 'mission') || str_contains($key, 'about') || str_contains($key, 'cta_')): ?>
          <textarea name="<?= esc($key) ?>"><?= esc($settings[$key] ?? '') ?></textarea>
        <?php else: ?>
          <input type="text" name="<?= esc($key) ?>" value="<?= esc($settings[$key] ?? '') ?>">
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <div class="full-span"><button class="btn btn-primary" type="submit">Save settings</button></div>
  </form>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
