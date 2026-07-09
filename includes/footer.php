<?php $settings = fetch_settings(); ?>

<!-- FOOTER -->
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <div style="display:flex;align-items:center;gap:14px;">
          <?php if (function_exists('default_logo_path') && default_logo_path()): ?>
            <img class="brand-logo" src="<?= media_url(default_logo_path()) ?>" alt="The Christ Walk logo" style="height:48px;">
          <?php else: ?>
            <div class="brand-mark" style="width:48px;height:48px;">CW</div>
          <?php endif; ?>
          <span class="footer-brand-text">The Christ Walk</span>
        </div>
        <p class="footer-brand-desc"><?= esc(setting('footer_note')) ?></p>
      </div>
      <div class="footer-column">
        <h4>Explore</h4>
        <ul>
          <li><a href="<?= site_url('pages/answers.php#posts') ?>">Bible Answers</a></li>
          <li><a href="<?= site_url('pages/devotionals.php#posts') ?>">Devotionals</a></li>
          <li><a href="<?= site_url('pages/teens.php#posts') ?>">Youth</a></li>
          <li><a href="<?= site_url('pages/resources.php#posts') ?>">Resources</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h4>About</h4>
        <ul>
          <li><a href="<?= site_url('pages/about.php#story') ?>">Our Story</a></li>
          <li><a href="<?= site_url('pages/about.php#beliefs') ?>">Our Beliefs</a></li>
          <li><a href="<?= site_url('pages/contact.php') ?>">Contact</a></li>
          <li><a href="<?= site_url('pages/contact.php#prayer-form') ?>">Need Prayer?</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h4>Connect</h4>
        <ul>
          <li><a target="_blank" rel="noreferrer" href="<?= esc(setting('social_facebook')) ?>">Facebook</a></li>
          <li><a target="_blank" rel="noreferrer" href="<?= esc(setting('social_instagram')) ?>">Instagram</a></li>
          <li><a target="_blank" rel="noreferrer" href="<?= esc(setting('social_youtube')) ?>">YouTube</a></li>
          <li><a target="_blank" rel="noreferrer" href="<?= esc(setting('social_tiktok')) ?>">TikTok</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p class="footer-copyright">&copy; <?= date('Y') ?> The Christ Walk. All rights reserved.</p>
      <span class="footer-verse">"Let's walk together in Christ."</span>
      <div class="footer-social">
        <a href="<?= esc(setting('social_facebook')) ?>" aria-label="Facebook" target="_blank" rel="noreferrer"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="<?= esc(setting('social_instagram')) ?>" aria-label="Instagram" target="_blank" rel="noreferrer"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a>
        <a href="<?= esc(setting('social_youtube')) ?>" aria-label="YouTube" target="_blank" rel="noreferrer"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19.06c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg></a>
      </div>
    </div>
  </div>
</footer>

<!-- FLOATING PRAYER -->
<button class="floating-prayer" onclick="window.location.href='<?= site_url('pages/contact.php#prayer-form') ?>'" aria-label="Send a prayer request">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6.5-4.35-6.5-10A3.5 3.5 0 0 1 12 8a3.5 3.5 0 0 1 6.5 3c0 5.65-6.5 10-6.5 10Z"/><path d="M10 12h4"/><path d="M12 10v4"/></svg>
  <span>Need Prayer?</span>
</button>

<!-- COOKIE -->
<div class="cookie-consent" id="cookieConsent" hidden>
  <div class="cookie-inner">
    <div class="cookie-text"><strong>We value your privacy</strong><p>This site uses cookies to improve your experience. You can accept or dismiss this notice.</p></div>
    <div class="cookie-actions">
      <button class="btn btn-primary btn-sm" onclick="acceptCookie()">Accept</button>
      <button class="btn btn-secondary btn-sm" onclick="dismissCookie()">Dismiss</button>
    </div>
  </div>
</div>

<script src="<?= function_exists('asset_url') ? asset_url('assets/js/app.js') : site_url('assets/js/app.js') ?>"></script>
<?php $shouldLoadRichEditor = !empty($useRichEditor) || str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/'); ?>
<?php if ($shouldLoadRichEditor): ?>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script src="<?= function_exists('asset_url') ? asset_url('assets/js/editor.js') : site_url('assets/js/editor.js') ?>"></script>
<?php endif; ?>
</body>
</html>
