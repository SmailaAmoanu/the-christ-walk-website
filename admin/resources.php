<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$pdo = db();
$errorMessage = '';
$shouldNotifyNewPublication = false;

function ensure_upload_dir(string $relativePath): string
{
    $full = BASE_PATH . '/' . trim($relativePath, '/');
    if (!is_dir($full)) {
        @mkdir($full, 0775, true);
    }
    return $full;
}

function handle_uploaded_image(string $field, string $existing = ''): string
{
    if (empty($_FILES[$field]['name']) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $existing;
    }
    if (($_FILES[$field]['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The cover image could not be uploaded.');
    }
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException('Please upload a JPG, PNG, or WebP image for the book cover.');
    }
    ensure_upload_dir('uploads/resources-images');
    $name = 'book-cover-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $relative = 'uploads/resources-images/' . $name;
    $destination = BASE_PATH . '/' . $relative;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $destination)) {
        throw new RuntimeException('The cover image could not be saved.');
    }
    return $relative;
}

function handle_uploaded_book(string $field, string $existing = ''): string
{
    if (empty($_FILES[$field]['name']) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $existing;
    }
    if (($_FILES[$field]['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The book file could not be uploaded.');
    }
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'epub', 'zip', 'doc', 'docx'];
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException('Please upload a PDF, EPUB, ZIP, DOC, or DOCX file for the resource.');
    }
    ensure_upload_dir('uploads/resources-files');
    $name = 'book-file-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $relative = 'uploads/resources-files/' . $name;
    $destination = BASE_PATH . '/' . $relative;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $destination)) {
        throw new RuntimeException('The book file could not be saved.');
    }
    return $relative;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    $author = trim($_POST['author'] ?? '');
    $format = trim($_POST['format_label'] ?? 'Book');
    $short = trim($_POST['short_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $purchase = trim($_POST['purchase_url'] ?? '');
    $buttonLabel = trim($_POST['button_label'] ?? 'Get the Book');
    $status = trim($_POST['status'] ?? 'draft');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $sort = (int)($_POST['sort_order'] ?? 0);
    $existingCover = trim($_POST['existing_cover_image'] ?? 'assets/book-resource-default.png');
    $existingFile = trim($_POST['existing_download_file'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    if ($title === '') {
        $errorMessage = 'Please enter the book title.';
    } elseif ($short === '') {
        $errorMessage = 'Please add a short description for the book.';
    } elseif ($description === '') {
        $errorMessage = 'Please add the main description for the book.';
    } else {
        try {
            $coverImage = handle_uploaded_image('cover_upload', $existingCover ?: 'assets/book-resource-default.png');
            $downloadFile = handle_uploaded_book('book_upload', $existingFile);

            if ($id > 0) {
                $previous = db_one('SELECT status FROM bible_resources WHERE id=?', [$id]);
                if (ensure_published_timestamp_column('bible_resources')) {
                    $stmt = $pdo->prepare('UPDATE bible_resources SET title=?, slug=?, author=?, format_label=?, short_description=?, description=?, cover_image=?, download_file=?, purchase_url=?, button_label=?, status=?, featured=?, sort_order=?, published_at = CASE WHEN ? = "published" AND (published_at IS NULL OR published_at = "0000-00-00 00:00:00") THEN NOW() ELSE published_at END WHERE id=?');
                    $stmt->execute([$title, $slug, $author, $format, $short, $description, $coverImage, $downloadFile ?: null, $purchase ?: null, $buttonLabel, $status, $featured, $sort, $status, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE bible_resources SET title=?, slug=?, author=?, format_label=?, short_description=?, description=?, cover_image=?, download_file=?, purchase_url=?, button_label=?, status=?, featured=?, sort_order=? WHERE id=?');
                    $stmt->execute([$title, $slug, $author, $format, $short, $description, $coverImage, $downloadFile ?: null, $purchase ?: null, $buttonLabel, $status, $featured, $sort, $id]);
                }
                if ($status === 'published' && (($previous['status'] ?? '') !== 'published')) {
                    $shouldNotifyNewPublication = true;
                }
                set_flash('success', 'Bible resource updated.');
            } else {
                if (ensure_published_timestamp_column('bible_resources')) {
                    $stmt = $pdo->prepare('INSERT INTO bible_resources (title, slug, author, format_label, short_description, description, cover_image, download_file, purchase_url, button_label, status, featured, sort_order, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CASE WHEN ? = "published" THEN NOW() ELSE NULL END)');
                    $stmt->execute([$title, $slug, $author, $format, $short, $description, $coverImage, $downloadFile ?: null, $purchase ?: null, $buttonLabel, $status, $featured, $sort, $status]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO bible_resources (title, slug, author, format_label, short_description, description, cover_image, download_file, purchase_url, button_label, status, featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$title, $slug, $author, $format, $short, $description, $coverImage, $downloadFile ?: null, $purchase ?: null, $buttonLabel, $status, $featured, $sort]);
                }
                if ($status === 'published') {
                    $shouldNotifyNewPublication = true;
                }
                set_flash('success', 'Bible resource added.');
            }
            if ($shouldNotifyNewPublication) {
                send_new_post_notifications('resources', $title, $short, 'pages/resources.php#posts');
            }
            redirect_to('admin/resources.php');
        } catch (Throwable $e) {
            $errorMessage = $e->getMessage();
        }
    }
}

if (isset($_GET['delete']) && $pdo) {
    $pdo->prepare('DELETE FROM bible_resources WHERE id=?')->execute([(int)$_GET['delete']]);
    set_flash('success', 'Bible resource deleted.');
    redirect_to('admin/resources.php');
}

$edit = isset($_GET['edit']) ? db_one('SELECT * FROM bible_resources WHERE id=?', [(int)$_GET['edit']]) : null;
$items = db_all('SELECT * FROM bible_resources ORDER BY featured DESC, sort_order ASC, created_at DESC');
$pageHeading = 'Bible Resources';
$pageTitle = 'Bible Resources';
$useRichEditor = true;
require __DIR__ . '/_top.php';
?>
<style>
.resource-inline-alert{margin:0 0 18px;padding:14px 16px;border-radius:16px;background:rgba(143,45,45,.08);border:1px solid rgba(143,45,45,.18);color:#8f2d2d;font-weight:600;}
.resource-preview-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:start;}
.resource-preview-card{padding:16px;border:1px solid var(--line);border-radius:20px;background:rgba(255,255,255,.76);}
.resource-preview-card strong{display:block;margin-bottom:12px;}
.resource-preview-card img{width:100%;max-width:220px;border-radius:18px;border:1px solid var(--line);}
.resource-preview-file a{color:var(--primary);font-weight:700;}
@media (max-width:760px){.resource-preview-row{grid-template-columns:1fr;}}
</style>
<div class="container admin-two-col">
  <div class="form-card reveal-up admin-form-card">
    <h2><?= $edit ? 'Edit resource' : 'Add resource' ?></h2>
    <p class="lead">Upload a book cover, add the book file for download if you want, or include a purchase link for readers who should be sent to a store page.</p>
    <?php if ($errorMessage): ?>
      <div class="resource-inline-alert"><?= esc($errorMessage) ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="admin-form-grid">
      <input type="hidden" name="id" value="<?= esc((string)($edit['id'] ?? '')) ?>">
      <input type="hidden" name="existing_cover_image" value="<?= esc($edit['cover_image'] ?? 'assets/book-resource-default.png') ?>">
      <input type="hidden" name="existing_download_file" value="<?= esc($edit['download_file'] ?? '') ?>">

      <div class="full-span"><label>Book title</label><input type="text" name="title" value="<?= esc($edit['title'] ?? '') ?>" required></div>
      <div><label>Slug</label><input type="text" name="slug" value="<?= esc($edit['slug'] ?? '') ?>"></div>
      <div><label>Author</label><input type="text" name="author" value="<?= esc($edit['author'] ?? '') ?>" placeholder="Smaila Amoanu"></div>
      <div><label>Format label</label><input type="text" name="format_label" value="<?= esc($edit['format_label'] ?? 'Book') ?>" placeholder="Book, eBook, Study Guide"></div>
      <div><label>Button label</label><input type="text" name="button_label" value="<?= esc($edit['button_label'] ?? 'Get the Book') ?>"></div>
      <div><label>Sort order</label><input type="number" name="sort_order" value="<?= esc((string)($edit['sort_order'] ?? 0)) ?>"></div>

      <div class="full-span"><label>Short description</label><textarea name="short_description" required><?= esc($edit['short_description'] ?? '') ?></textarea></div>
      <div class="full-span"><label>Full description</label><textarea name="description" class="tall-area" data-rich-editor="full" required><?= esc($edit['description'] ?? '') ?></textarea></div>

      <div><label>Cover image upload</label><input type="file" name="cover_upload" accept=".jpg,.jpeg,.png,.webp"></div>
      <div><label>Book file upload</label><input type="file" name="book_upload" accept=".pdf,.epub,.zip,.doc,.docx"></div>
      <div class="full-span"><label>Purchase link</label><input type="url" name="purchase_url" value="<?= esc($edit['purchase_url'] ?? '') ?>" placeholder="https://..."></div>

      <?php if (!empty($edit['cover_image'])): ?>
      <div class="full-span resource-preview-row">
        <div class="resource-preview-card">
          <strong>Current cover</strong>
          <img src="<?= site_url($edit['cover_image']) ?>" alt="<?= esc($edit['title'] ?? 'Book cover') ?>">
        </div>
        <?php if (!empty($edit['download_file'])): ?>
        <div class="resource-preview-card resource-preview-file">
          <strong>Current file</strong>
          <a href="<?= site_url($edit['download_file']) ?>" target="_blank" rel="noreferrer">Open uploaded file</a>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <div><label>Status</label><select name="status"><option value="draft" <?= (($edit['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option><option value="published" <?= (($edit['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option></select></div>
      <div class="check-stack"><label class="checkbox-row"><input type="checkbox" name="featured" value="1" <?= !empty($edit['featured']) ? 'checked' : '' ?>> Feature this resource</label></div>
      <div class="full-span button-row"><button class="btn btn-primary" type="submit">Save resource</button><?php if ($edit): ?><a class="btn btn-secondary" href="<?= site_url('admin/resources.php') ?>">Cancel</a><?php endif; ?></div>
    </form>
  </div>

  <div class="panel-card reveal-up delay-1 table-card">
    <h2>Saved resources</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Format</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= esc($item['title']) ?></td>
            <td><?= esc($item['format_label']) ?></td>
            <td><?= esc($item['status']) ?></td>
            <td class="table-actions"><a href="<?= site_url('admin/resources.php?edit=' . $item['id']) ?>">Edit</a><a href="<?= site_url('admin/resources.php?delete=' . $item['id']) ?>" onclick="return confirm('Delete this resource?')">Delete</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
