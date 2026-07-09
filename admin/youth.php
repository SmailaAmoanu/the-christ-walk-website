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
    $audience = trim($_POST['audience'] ?? 'Teens');
    $status = trim($_POST['status'] ?? 'draft');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    $existingCover = trim($_POST['existing_cover_image'] ?? '');
    $cover = upload_image_file('cover_upload', default_post_image('youth', $audience), $existingCover ?: default_post_image('youth', $audience));
    $reading = trim($_POST['reading_time'] ?? '4 min read');
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        $previous = db_one('SELECT status FROM youth_posts WHERE id=?', [$id]);
    }
    if ($id > 0) {
        if (ensure_published_timestamp_column('youth_posts')) {
            $stmt = $pdo->prepare('UPDATE youth_posts SET title=?, slug=?, audience=?, excerpt=?, body=?, cover_image=?, reading_time=?, status=?, featured=?, published_at = CASE WHEN ? = "published" AND (published_at IS NULL OR published_at = "0000-00-00 00:00:00") THEN NOW() ELSE published_at END WHERE id=?');
            $stmt->execute([$title, $slug, $audience, $excerpt, $body, $cover, $reading, $status, $featured, $status, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE youth_posts SET title=?, slug=?, audience=?, excerpt=?, body=?, cover_image=?, reading_time=?, status=?, featured=? WHERE id=?');
            $stmt->execute([$title, $slug, $audience, $excerpt, $body, $cover, $reading, $status, $featured, $id]);
        }
        if ($status === 'published' && (($previous['status'] ?? '') !== 'published')) {
            $shouldNotifyNewPublication = true;
        }
        set_flash('success', 'Youth post updated.');
    } else {
        if (ensure_published_timestamp_column('youth_posts')) {
            $stmt = $pdo->prepare('INSERT INTO youth_posts (title, slug, audience, excerpt, body, cover_image, reading_time, status, featured, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, CASE WHEN ? = "published" THEN NOW() ELSE NULL END)');
            $stmt->execute([$title, $slug, $audience, $excerpt, $body, $cover, $reading, $status, $featured, $status]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO youth_posts (title, slug, audience, excerpt, body, cover_image, reading_time, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$title, $slug, $audience, $excerpt, $body, $cover, $reading, $status, $featured]);
        }
        if ($status === 'published') {
            $shouldNotifyNewPublication = true;
        }
        set_flash('success', 'Youth post created.');
    }
    if ($shouldNotifyNewPublication) {
        send_new_post_notifications('youth', $title, $excerpt, 'pages/youth-post.php?slug=' . urlencode($slug) . '#article');
    }
    redirect_to('admin/youth.php');
}
if (isset($_GET['delete']) && $pdo) {
    $pdo->prepare('DELETE FROM youth_posts WHERE id=?')->execute([(int)$_GET['delete']]);
    set_flash('success', 'Youth post deleted.');
    redirect_to('admin/youth.php');
}
$edit = isset($_GET['edit']) ? db_one('SELECT * FROM youth_posts WHERE id=?', [(int)$_GET['edit']]) : null;
$items = db_all('SELECT * FROM youth_posts ORDER BY created_at DESC');
$pageHeading = 'Youth Content';
$pageTitle = 'Youth Content';
require __DIR__ . '/_top.php';
$currentAudience = $edit['audience'] ?? 'Teens';
$currentCover = $edit['cover_image'] ?? default_post_image('youth', $currentAudience);
?>
<div class="container admin-two-col">
  <div class="form-card reveal-up admin-form-card">
    <h2><?= $edit ? 'Edit youth post' : 'Add youth post' ?></h2>
    <form method="post" class="admin-form-grid" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= esc((string)($edit['id'] ?? '')) ?>">
      <input type="hidden" name="existing_cover_image" value="<?= esc($currentCover) ?>">
      <div class="full-span"><label>Title</label><input type="text" name="title" value="<?= esc($edit['title'] ?? '') ?>" required></div>
      <div><label>Slug</label><input type="text" name="slug" value="<?= esc($edit['slug'] ?? '') ?>"></div>
      <div><label>Audience</label><select name="audience"><?php foreach (youth_categories() as $cat): ?><option value="<?= esc($cat) ?>" <?= (($edit['audience'] ?? '') === $cat) ? 'selected' : '' ?>><?= esc($cat) ?></option><?php endforeach; ?></select></div>
      <div><label>Reading time</label><input type="text" name="reading_time" value="<?= esc($edit['reading_time'] ?? '4 min read') ?>"></div>
      <div class="full-span upload-field">
        <label>Cover image</label>
        <div class="upload-panel">
          <img src="<?= site_url($currentCover ?: default_post_image('youth', $currentAudience)) ?>" alt="Current youth cover image preview">
          <div>
            <p class="upload-help">Choose an image here and it will be uploaded and connected to this post automatically.</p>
            <input type="file" name="cover_upload" accept=".png,.jpg,.jpeg,.webp">
          </div>
        </div>
      </div>
      <div class="full-span"><label>Excerpt</label><textarea name="excerpt" data-rich-editor="basic" required><?= esc($edit['excerpt'] ?? '') ?></textarea></div>
      <div class="full-span"><label>Body</label><textarea name="body" class="tall-area" data-rich-editor required><?= esc($edit['body'] ?? '') ?></textarea></div>
      <div><label>Status</label><select name="status"><option value="draft" <?= (($edit['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option><option value="published" <?= (($edit['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option></select></div>
      <div class="check-stack"><label class="checkbox-row"><input type="checkbox" name="featured" value="1" <?= !empty($edit['featured']) ? 'checked' : '' ?>> Feature this post</label></div>
      <div class="full-span button-row"><button class="btn btn-primary" type="submit">Save youth post</button><?php if ($edit): ?><a class="btn btn-secondary" href="<?= site_url('admin/youth.php') ?>">Cancel</a><?php endif; ?></div>
    </form>
  </div>
  <div class="panel-card reveal-up delay-1 table-card">
    <h2>Saved youth posts</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Audience</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= esc($item['title']) ?></td>
            <td><?= esc($item['audience']) ?></td>
            <td><?= esc($item['status']) ?></td>
            <td class="table-actions"><a href="<?= site_url('admin/youth.php?edit=' . $item['id']) ?>">Edit</a><a href="<?= site_url('admin/youth.php?delete=' . $item['id']) ?>" onclick="return confirm('Delete this youth post?')">Delete</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
