<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$pdo = db();
$shouldNotifyNewPublication = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $previous = null;
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $category = trim($_POST['category'] ?? 'Devotional');
    $status = trim($_POST['status'] ?? 'draft');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    $existingCover = trim($_POST['existing_cover_image'] ?? '');
    $cover = upload_image_file('cover_upload', default_post_image('devotional'), $existingCover ?: default_post_image('devotional'));
    $reading = trim($_POST['reading_time'] ?? '5 min read');
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        $previous = db_one('SELECT status FROM devotionals WHERE id=?', [$id]);
    }
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE devotionals SET title=?, slug=?, category=?, excerpt=?, body=?, cover_image=?, reading_time=?, status=?, featured=? WHERE id=?');
        $stmt->execute([$title, $slug, $category, $excerpt, $body, $cover, $reading, $status, $featured, $id]);
        if ($status === 'published' && (($previous['status'] ?? '') !== 'published')) {
            $shouldNotifyNewPublication = true;
        }
        set_flash('success', 'Devotional updated.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO devotionals (title, slug, category, excerpt, body, cover_image, reading_time, status, featured, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$title, $slug, $category, $excerpt, $body, $cover, $reading, $status, $featured]);
        if ($status === 'published') {
            $shouldNotifyNewPublication = true;
        }
        set_flash('success', 'Devotional created.');
    }
    if ($shouldNotifyNewPublication) {
        send_new_post_notifications('devotionals', $title, $excerpt, 'pages/devotional.php?slug=' . urlencode($slug) . '#article');
    }
    redirect_to('admin/devotionals.php');
}
if (isset($_GET['delete']) && $pdo) {
    $pdo->prepare('DELETE FROM devotionals WHERE id=?')->execute([(int)$_GET['delete']]);
    set_flash('success', 'Devotional deleted.');
    redirect_to('admin/devotionals.php');
}
$edit = isset($_GET['edit']) ? db_one('SELECT * FROM devotionals WHERE id=?', [(int)$_GET['edit']]) : null;
$items = db_all('SELECT * FROM devotionals ORDER BY created_at DESC');
$pageHeading = 'Devotionals';
$pageTitle = 'Devotionals';
require __DIR__ . '/_top.php';
$currentCover = $edit['cover_image'] ?? default_post_image('devotional');
?>
<div class="container admin-two-col">
  <div class="form-card reveal-up admin-form-card">
    <h2><?= $edit ? 'Edit devotional' : 'Add devotional' ?></h2>
    <form method="post" class="admin-form-grid" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= esc((string)($edit['id'] ?? '')) ?>">
      <input type="hidden" name="existing_cover_image" value="<?= esc($currentCover) ?>">
      <div class="full-span"><label>Title</label><input type="text" name="title" value="<?= esc($edit['title'] ?? '') ?>" required></div>
      <div><label>Slug</label><input type="text" name="slug" value="<?= esc($edit['slug'] ?? '') ?>"></div>
      <div><label>Category</label><input type="text" name="category" value="<?= esc($edit['category'] ?? 'Devotional') ?>"></div>
      <div><label>Reading time</label><input type="text" name="reading_time" value="<?= esc($edit['reading_time'] ?? '5 min read') ?>"></div>
      <div class="full-span upload-field">
        <label>Cover image</label>
        <div class="upload-panel">
          <img src="<?= site_url($currentCover ?: default_post_image('devotional')) ?>" alt="Current cover image preview">
          <div>
            <p class="upload-help">Choose a new image here and it will be uploaded and connected to this devotional automatically.</p>
            <input type="file" name="cover_upload" accept=".png,.jpg,.jpeg,.webp">
          </div>
        </div>
      </div>
      <div class="full-span"><label>Excerpt</label><textarea name="excerpt" data-rich-editor="basic" required><?= esc($edit['excerpt'] ?? '') ?></textarea></div>
      <div class="full-span"><label>Body</label><textarea name="body" class="tall-area" data-rich-editor required><?= esc($edit['body'] ?? '') ?></textarea></div>
      <div><label>Status</label><select name="status"><option value="draft" <?= (($edit['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option><option value="published" <?= (($edit['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option></select></div>
      <div class="check-stack"><label class="checkbox-row"><input type="checkbox" name="featured" value="1" <?= !empty($edit['featured']) ? 'checked' : '' ?>> Feature this devotional</label></div>
      <div class="full-span button-row"><button class="btn btn-primary" type="submit">Save devotional</button><?php if ($edit): ?><a class="btn btn-secondary" href="<?= site_url('admin/devotionals.php') ?>">Cancel</a><?php endif; ?></div>
    </form>
  </div>
  <div class="panel-card reveal-up delay-1 table-card">
    <h2>Saved devotionals</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Category</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= esc($item['title']) ?></td>
            <td><?= esc($item['category']) ?></td>
            <td><?= esc($item['status']) ?></td>
            <td class="table-actions"><a href="<?= site_url('admin/devotionals.php?edit=' . $item['id']) ?>">Edit</a><a href="<?= site_url('admin/devotionals.php?delete=' . $item['id']) ?>" onclick="return confirm('Delete this devotional?')">Delete</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
