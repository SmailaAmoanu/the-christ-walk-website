<?php
$pageTitle = 'Contact | The Christ Walk';
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-main page-light simple-page simple-contact-page">
  <section class="simple-page-hero simple-page-hero--contact">
    <div class="container simple-hero-inner narrow reveal-up">
      <p class="eyebrow">Prayer and Contact</p>
      <h1>Reach out in the way that fits what you need</h1>
      <p class="lead">Send a prayer request, ask a Bible question, share a testimony, or send a simple message. Each section below is clear and easy to use.</p>
    </div>
  </section>

  <section class="simple-guide-strip" aria-label="Contact options">
    <div class="container simple-guide-inner">
      <a href="#prayer-form">Prayer Request</a>
      <a href="#question-form">Bible Question</a>
      <a href="#testimony-form">Testimony</a>
      <a href="#message-form">Message</a>
    </div>
  </section>

  <section class="section simple-section simple-section-first" id="contact-options">
    <div class="container forms-grid simple-form-grid">
      <article class="form-card reveal-up lift-card" id="prayer-form">
        <h2>Prayer Request</h2>
        <p class="form-intro">Share what is on your heart. Prayer requests are private by default.</p>
        <form action="<?= site_url('actions/prayer_request.php') ?>" method="post">
          <div class="form-row">
            <div>
              <label>Name</label>
              <input type="text" name="name" placeholder="Your name">
            </div>
            <div>
              <label>Email</label>
              <input type="email" name="email" placeholder="Your email address">
            </div>
          </div>
          <label>Your prayer request</label>
          <textarea name="message" placeholder="Share your prayer request" required></textarea>
          <button class="btn btn-primary" type="submit">Send prayer request</button>
        </form>
      </article>

      <article class="form-card reveal-up delay-1 lift-card" id="question-form">
        <h2>Ask a Bible Question</h2>
        <p class="form-intro">Ask the question plainly and it will be stored in the backend for review.</p>
        <form action="<?= site_url('actions/question.php') ?>" method="post">
          <div class="form-row">
            <div>
              <label>Name</label>
              <input type="text" name="name" placeholder="Your name">
            </div>
            <div>
              <label>Email</label>
              <input type="email" name="email" placeholder="Your email address">
            </div>
          </div>
          <label>Your question</label>
          <textarea name="message" placeholder="Type your Bible question" required></textarea>
          <button class="btn btn-primary" type="submit">Send question</button>
        </form>
      </article>

      <article class="form-card reveal-up lift-card" id="testimony-form">
        <h2>Share a Testimony</h2>
        <p class="form-intro">Tell us what God has done. You can also choose to allow it to be posted publicly after review.</p>
        <form action="<?= site_url('actions/testimony.php') ?>" method="post">
          <div class="form-row">
            <div>
              <label>Name</label>
              <input type="text" name="name" placeholder="Your name" required>
            </div>
            <div>
              <label>Email</label>
              <input type="email" name="email" placeholder="Your email address">
            </div>
          </div>
          <label>Your testimony</label>
          <textarea name="message" placeholder="Share your testimony" required></textarea>
          <label class="checkbox-row"><input type="checkbox" name="allow_public" value="1"> I am happy for this testimony to appear publicly after review.</label>
          <button class="btn btn-primary" type="submit">Send testimony</button>
        </form>
      </article>

      <article class="form-card reveal-up delay-1 lift-card" id="message-form">
        <h2>General Message</h2>
        <p class="form-intro">For ministry inquiries, partnership, or a simple note.</p>
        <form action="<?= site_url('actions/contact_message.php') ?>" method="post">
          <div class="form-row">
            <div>
              <label>Name</label>
              <input type="text" name="name" placeholder="Your name" required>
            </div>
            <div>
              <label>Email</label>
              <input type="email" name="email" placeholder="Your email address" required>
            </div>
          </div>
          <label>Your message</label>
          <textarea name="message" placeholder="Write your message" required></textarea>
          <button class="btn btn-primary" type="submit">Send message</button>
        </form>
      </article>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
