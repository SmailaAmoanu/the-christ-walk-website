<?php
require_once __DIR__ . '/../includes/auth.php';
if (admin_user()) redirect_to('admin/index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (attempt_login(trim($_POST['email'] ?? ''), $_POST['password'] ?? '')) {
        set_flash('success', 'Welcome back.');
        redirect_to('admin/index.php');
    }
    set_flash('error', 'That email or password was not correct.');
    redirect_to('admin/login.php');
}
$pageTitle = 'Admin Login | The Christ Walk';
require __DIR__ . '/../includes/header.php';
?>
<main class="admin-login-page">
  <section class="section admin-login-wrap">
    <div class="login-card reveal-up">
      <p class="eyebrow">Admin</p>
      <h1>Sign in</h1>
      <p class="lead">Use the admin area to manage answers, devotionals, settings, and submissions.</p>
      <form method="post">
        <label>Email</label>
        <input type="email" name="email" placeholder="Admin email" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn btn-primary full" type="submit">Sign in</button>
      </form>
      <p class="muted-note">Default login details are in the README. Change them after first login.</p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
