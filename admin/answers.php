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
    $category = trim($_POST['category'] ?? 'Faith');
    $status = trim($_POST['status'] ?? 'draft');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        $previous = db_one('SELECT status FROM answers WHERE id=?', [$id]);
        if (ensure_published_timestamp_column('answers')) {
            $stmt = $pdo->prepare('UPDATE answers SET title=?, slug=?, category=?, excerpt=?, body=?, status=?, featured=?, published_at = CASE WHEN ? = "published" AND (published_at IS NULL OR published_at = "0000-00-00 00:00:00") THEN NOW() ELSE published_at END WHERE id=?');
            $stmt->execute([$title, $slug, $category, $excerpt, $body, $status, $featured, $status, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE answers SET title=?, slug=?, category=?, excerpt=?, body=?, status=?, featured=? WHERE id=?');
            $stmt->execute([$title, $slug, $category, $excerpt, $body, $status, $featured, $id]);
        }
        if ($status === 'published' && (($previous['status'] ?? '') !== 'published')) {
            $shouldNotifyNewPublication = true;
        }
        set_flash('success', 'Answer updated.');
    } else {
        if (ensure_published_timestamp_column('answers')) {
            $stmt = $pdo->prepare('INSERT INTO answers (title, slug, category, excerpt, body, status, featured, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, CASE WHEN ? = "published" THEN NOW() ELSE NULL END)');
            $stmt->execute([$title, $slug, $category, $excerpt, $body, $status, $featured, $status]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO answers (title, slug, category, excerpt, body, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$title, $slug, $category, $excerpt, $body, $status, $featured]);
        }
        if ($status === 'published') {
            $shouldNotifyNewPublication = true;
        }
        set_flash('success', 'Answer created.');
    }
    if ($shouldNotifyNewPublication) {
        send_new_post_notifications('answers', $title, $excerpt, 'pages/answer.php?slug=' . urlencode($slug) . '#article');
    }
    redirect_to('admin/answers.php');
}
if (isset($_GET['delete']) && $pdo) {
    $pdo->prepare('DELETE FROM answers WHERE id=?')->execute([(int)$_GET['delete']]);
    set_flash('success', 'Answer deleted.');
    redirect_to('admin/answers.php');
}
$edit = isset($_GET['edit']) ? db_one('SELECT * FROM answers WHERE id=?', [(int)$_GET['edit']]) : null;
$items = db_all('SELECT * FROM answers ORDER BY created_at DESC');
$pageHeading = 'Bible Answers';
$pageTitle = 'Bible Answers';
require __DIR__ . '/_top.php';
?>
<div class="container admin-two-col">
  <div class="form-card reveal-up admin-form-card">
    <h2><?= $edit ? 'Edit answer' : 'Add answer' ?></h2>
    <form method="post" class="admin-form-grid">
      <input type="hidden" name="id" value="<?= esc((string)($edit['id'] ?? '')) ?>">
      <div class="full-span"><label>Title</label><input type="text" name="title" value="<?= esc($edit['title'] ?? '') ?>" required></div>
      <div><label>Slug</label><input type="text" name="slug" value="<?= esc($edit['slug'] ?? '') ?>"></div>
      <div><label>Category</label><select name="category"><?php foreach (answer_categories() as $cat): ?><option value="<?= esc($cat) ?>" <?= (($edit['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= esc($cat) ?></option><?php endforeach; ?></select></div>
      <div class="full-span"><label>Excerpt</label><textarea name="excerpt" data-rich-editor="basic" required><?= esc($edit['excerpt'] ?? '') ?></textarea></div>
      <div class="full-span"><label>Body</label><textarea name="body" class="tall-area" data-rich-editor required><?= esc($edit['body'] ?? '') ?></textarea></div>
      <div><label>Status</label><select name="status"><option value="draft" <?= (($edit['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option><option value="published" <?= (($edit['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option></select></div>
      <div class="check-stack"><label class="checkbox-row"><input type="checkbox" name="featured" value="1" <?= !empty($edit['featured']) ? 'checked' : '' ?>> Feature this answer</label></div>
      <div class="full-span button-row"><button class="btn btn-primary" type="submit">Save answer</button><?php if ($edit): ?><a class="btn btn-secondary" href="<?= site_url('admin/answers.php') ?>">Cancel</a><?php endif; ?></div>
    </form>
  </div>
  <div class="panel-card reveal-up delay-1 table-card">
    <h2>Saved answers</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Category</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= esc($item['title']) ?></td>
            <td><?= esc($item['category']) ?></td>
            <td><?= esc($item['status']) ?></td>
            <td class="table-actions"><a href="<?= site_url('admin/answers.php?edit=' . $item['id']) ?>">Edit</a><a href="<?= site_url('admin/answers.php?delete=' . $item['id']) ?>" onclick="return confirm('Delete this answer?')">Delete</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
