<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$uploadDir = BASE_PATH . '/assets/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saved = upload_image_file('image');
    if ($saved !== '') {
        set_flash('success', 'Image uploaded successfully.');
    } else {
        set_flash('error', 'Choose a valid image first.');
    }
    redirect_to('admin/media.php');
}
$files = [];
foreach (glob($uploadDir . '/*.{png,jpg,jpeg,webp}', GLOB_BRACE) as $file) {
    $files[] = [
        'name' => basename($file),
        'path' => 'assets/uploads/' . basename($file),
    ];
}
$pageHeading = 'Media';
$pageTitle = 'Media';
require __DIR__ . '/_top.php';
?>
<div class="container split-panel">
  <div class="form-card reveal-up admin-form-card">
    <h2>Upload an image</h2>
    <p class="form-intro">You can still upload images here in bulk, but you can now also upload an image directly while adding a devotional, answer, or youth post.</p>
    <form method="post" enctype="multipart/form-data">
      <label>Select image</label>
      <input type="file" name="image" accept=".png,.jpg,.jpeg,.webp" required>
      <div class="button-row top-gap">
        <button class="btn btn-primary" type="submit">Upload image</button>
      </div>
    </form>
  </div>
  <div class="panel-card reveal-up delay-1 table-card">
    <h2>Uploaded images</h2>
    <div class="media-grid">
      <?php foreach ($files as $file): ?>
        <article class="media-card">
          <img src="<?= site_url($file['path']) ?>" alt="<?= esc($file['name']) ?>">
          <div>
            <strong><?= esc($file['name']) ?></strong>
            <code><?= esc($file['path']) ?></code>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (!$files): ?>
        <p>No uploaded images yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
