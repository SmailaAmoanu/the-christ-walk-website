<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$pdo = db();
if ($pdo && isset($_GET['publish_testimony'])) {
    $pdo->prepare('UPDATE testimony_submissions SET is_public = 1 WHERE id = ?')->execute([(int)$_GET['publish_testimony']]);
    set_flash('success', 'Testimony approved for public display.');
    redirect_to('admin/submissions.php');
}
$pageHeading = 'Submissions';
$pageTitle = 'Submissions';
$prayer = db_all('SELECT * FROM prayer_requests ORDER BY created_at DESC');
$questions = db_all('SELECT * FROM question_submissions ORDER BY created_at DESC');
$testimonies = db_all('SELECT * FROM testimony_submissions ORDER BY created_at DESC');
$contacts = db_all('SELECT * FROM contact_messages ORDER BY created_at DESC');
$subscribers = db_all('SELECT * FROM subscribers ORDER BY created_at DESC');
require __DIR__ . '/_top.php';
?>
<div class="container admin-stack">
  <section class="panel-card reveal-up table-card">
    <h2>Prayer requests</h2>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Request</th><th>Date</th></tr></thead><tbody><?php foreach ($prayer as $item): ?><tr><td><?= esc($item['name']) ?></td><td><?= esc($item['email']) ?></td><td><?= esc($item['message']) ?></td><td><?= esc($item['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
  </section>
  <section class="panel-card reveal-up table-card">
    <h2>Question submissions</h2>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Question</th><th>Date</th></tr></thead><tbody><?php foreach ($questions as $item): ?><tr><td><?= esc($item['name']) ?></td><td><?= esc($item['email']) ?></td><td><?= esc($item['message']) ?></td><td><?= esc($item['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
  </section>
  <section class="panel-card reveal-up table-card">
    <h2>Testimonies</h2>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Public</th><th>Testimony</th><th></th></tr></thead><tbody><?php foreach ($testimonies as $item): ?><tr><td><?= esc($item['name']) ?></td><td><?= !empty($item['is_public']) ? 'Yes' : 'No' ?></td><td><?= esc($item['message']) ?></td><td><?php if (empty($item['is_public']) && !empty($item['requested_public'])): ?><a href="<?= site_url('admin/submissions.php?publish_testimony=' . $item['id']) ?>">Approve</a><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
  </section>
  <section class="panel-card reveal-up table-card">
    <h2>General messages</h2>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr></thead><tbody><?php foreach ($contacts as $item): ?><tr><td><?= esc($item['name']) ?></td><td><?= esc($item['email']) ?></td><td><?= esc($item['message']) ?></td><td><?= esc($item['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
  </section>
  <section class="panel-card reveal-up table-card">
    <h2>Subscribers</h2>
    <div class="table-wrap"><table><thead><tr><th>Email</th><th>Date</th></tr></thead><tbody><?php foreach ($subscribers as $item): ?><tr><td><?= esc($item['email']) ?></td><td><?= esc($item['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
  </section>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
