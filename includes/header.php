<?php
require_once __DIR__ . '/bootstrap.php';
$settings = fetch_settings();
$flash = get_flash();
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? setting('hero_text');
$currentPath = strtok($_SERVER['REQUEST_URI'], '?');
function nav_active(string $needle, string $currentPath): string {
    return str_contains($currentPath, $needle) ? 'active' : '';
}
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = rtrim(setting('site_public_url'), '/');
if ($baseUrl === '') {
    $baseUrl = $scheme . '://' . $host;
}
$requestPath = $_SERVER['REQUEST_URI'] ?? '/';
$canonicalUrl = $baseUrl . strtok($requestPath, '?');
$shareImage = default_logo_path() ?: (setting('hero_image') ?: 'assets/images/hero-home-large.png');
$shareImageUrl = media_url($shareImage);
if ($shareImageUrl !== '' && !preg_match('#^https?://#i', $shareImageUrl)) {
    $shareImageUrl = $baseUrl . '/' . ltrim($shareImageUrl, '/');
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title><?= esc($pageTitle) ?></title>
  <meta name="description" content="<?= esc($pageDescription) ?>">
  <meta name="theme-color" content="#1E1A16">
  <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
  <link rel="canonical" href="<?= esc($canonicalUrl) ?>">
  <meta property="og:site_name" content="<?= esc(SITE_NAME) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= esc($pageTitle) ?>">
  <meta property="og:description" content="<?= esc($pageDescription) ?>">
  <meta property="og:url" content="<?= esc($canonicalUrl) ?>">
  <?php if ($shareImageUrl): ?>
  <meta property="og:image" content="<?= esc($shareImageUrl) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="<?= esc($shareImageUrl) ?>">
  <?php else: ?>
  <meta name="twitter:card" content="summary">
  <?php endif; ?>
  <meta name="twitter:title" content="<?= esc($pageTitle) ?>">
  <meta name="twitter:description" content="<?= esc($pageDescription) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@300;400;500;600;700;800&family=Caveat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset_url('assets/css/style.css') ?>">
  <?php $faviconPath = default_favicon_path(); if ($faviconPath): ?>
  <link rel="icon" type="image/png" href="<?= media_url($faviconPath) ?>">
  <link rel="apple-touch-icon" href="<?= media_url($faviconPath) ?>">
  <?php endif; ?>
  <!-- GSAP Animation Library (REQUIRED) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

  <!-- Fallback: if GSAP fails to load, hide loader after 3 seconds -->
  <script>
    window.addEventListener('load', function() {
      setTimeout(function() {
        if (typeof gsap === 'undefined') {
          var loader = document.getElementById('loader');
          if (loader) { loader.style.opacity = '0'; loader.style.transition = 'opacity 0.5s'; setTimeout(function(){ loader.style.display = 'none'; }, 500); }
          var header = document.getElementById('siteHeader');
          if (header) header.classList.add('is-visible');
        }
      }, 3000);
    });
  </script>
</head>
<body>
  <div class="reading-progress" id="readingProgress"></div>

  <!-- LOADER -->
  <div class="loader" id="loader">
    <div class="loader-particles" id="loaderParticles"></div>
    <div class="loader-cross"></div>
    <div class="loader-text">The Christ Walk</div>
    <div class="loader-sub">Let's walk together in Christ</div>
  </div>

  <!-- HEADER -->
  <header class="site-header" id="siteHeader">
    <div class="header-inner">
      <a href="<?= site_url() ?>" class="brand" id="headerBrand">
        <?php $logoPath = default_logo_path(); ?>
        <?php if ($logoPath): ?>
          <img class="brand-logo" src="<?= media_url($logoPath) ?>" alt="The Christ Walk logo">
        <?php else: ?>
          <div class="brand-mark">CW</div>
        <?php endif; ?>
        <div class="brand-text">
          <strong>The Christ Walk</strong>
          <small>Walking daily with God</small>
        </div>
      </a>
      <nav class="main-nav" id="mainNav">
        <a class="<?= nav_active('answers.php', $currentPath) ?>" href="<?= site_url('pages/answers.php') ?>">Bible Answers</a>
        <a class="<?= nav_active('devotionals.php', $currentPath) ?>" href="<?= site_url('pages/devotionals.php') ?>">Devotionals</a>
        <a class="<?= nav_active('resources.php', $currentPath) ?>" href="<?= site_url('pages/resources.php') ?>">Resources</a>
        <a class="<?= nav_active('teens.php', $currentPath) ?>" href="<?= site_url('pages/teens.php') ?>">Youth</a>
        <a class="<?= nav_active('contact.php', $currentPath) ?>" href="<?= site_url('pages/contact.php') ?>">Prayer</a>
        <a class="<?= nav_active('about.php', $currentPath) ?>" href="<?= site_url('pages/about.php') ?>">About</a>
        <a href="<?= site_url('pages/contact.php#prayer-form') ?>" class="nav-cta">Need Prayer?</a>
      </nav>
      <div class="header-actions">
        <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        </button>
        <button class="mobile-toggle" id="mobileToggle" aria-label="Open menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- MOBILE MENU -->
  <div class="mobile-panel" id="mobilePanel">
    <a href="<?= site_url('pages/answers.php') ?>">Bible Answers</a>
    <a href="<?= site_url('pages/devotionals.php') ?>">Devotionals</a>
    <a href="<?= site_url('pages/resources.php') ?>">Resources</a>
    <a href="<?= site_url('pages/teens.php') ?>">Youth</a>
    <a href="<?= site_url('pages/contact.php') ?>">Prayer</a>
    <a href="<?= site_url('pages/about.php') ?>">About</a>
    <a href="<?= site_url('pages/contact.php#prayer-form') ?>" class="btn btn-primary">Need Prayer?</a>
  </div>

  <?php if ($flash): ?>
    <div class="flash flash-<?= esc($flash['type']) ?>">
      <div class="header-inner"><?= esc($flash['message']) ?></div>
    </div>
  <?php endif; ?>
