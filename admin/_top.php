<?php require_once __DIR__ . '/../includes/auth.php'; require_admin(); $pageTitle = ($pageTitle ?? 'Admin') . ' | The Christ Walk'; require __DIR__ . '/../includes/header.php'; ?>
<main class="admin-shell">
  <section class="section pt-small">
    <div class="container admin-topbar reveal-up">
      <div>
        <p class="eyebrow">Admin Dashboard</p>
        <h1><?= esc($pageHeading ?? 'Admin') ?></h1>
      </div>
      <div class="button-row">
        <a class="btn btn-secondary" href="<?= site_url('admin/index.php') ?>">Dashboard</a>
        <a class="btn btn-secondary" href="<?= site_url('admin/settings.php') ?>">Settings</a>
        <a class="btn btn-secondary" href="<?= site_url('admin/answers.php') ?>">Answers</a>
        <a class="btn btn-secondary" href="<?= site_url('admin/devotionals.php') ?>">Devotionals</a>
        <a class="btn btn-secondary" href="<?= site_url('admin/youth.php') ?>">Youth</a>
        <a class="btn btn-secondary" href="<?= site_url('admin/resources.php') ?>">Resources</a>
        <a class="btn btn-secondary" href="<?= site_url('admin/submissions.php') ?>">Submissions</a>
        <a class="btn btn-primary" href="<?= site_url('admin/logout.php') ?>">Sign out</a>
      </div>
    </div>
