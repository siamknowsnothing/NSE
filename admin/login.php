<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

if (current_admin() !== null) {
    redirect('/admin/index.php');
}

if (!any_admin_exists()) {
    redirect('/admin/install.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $admin = attempt_login($username, $password);
    if ($admin) {
        login_admin($admin);
        redirect('/admin/index.php');
    }
    $error = 'Incorrect username/password, or too many failed attempts — please wait a few minutes and try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin login | NS Ecological Services</title>
<meta name="robots" content="noindex">
<link rel="icon" href="<?= e(base_url('assets/favicon.ico')) ?>" sizes="any">
<link rel="stylesheet" href="<?= e(base_url('admin/admin.css')) ?>">
</head>
<body class="admin-auth-page">
<main class="admin-auth-card">
  <a class="admin-auth-card__back" href="<?= e(base_url('/')) ?>">&larr; Back to site</a>
  <img class="admin-auth-card__logo" src="<?= e(base_url(setting('logo_full_path', 'assets/img/brand/logo-full.png'))) ?>" width="50" height="48" alt="NS Ecological Services">
  <h1>Admin login</h1>
  <?php if (!empty($_GET['installed'])): ?><p class="admin-form-success">Admin account created — log in below.</p><?php endif; ?>
  <?php if ($error): ?><p class="admin-form-error"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Username<input type="text" name="username" autocomplete="username" required autofocus></label>
    <label>Password
      <span class="admin-auth-card__password-wrap">
        <input type="password" name="password" id="adminPassword" autocomplete="current-password" required>
        <button type="button" class="admin-auth-card__toggle-password" id="togglePassword" aria-label="Show password" aria-pressed="false">Show</button>
      </span>
    </label>
    <button type="submit" class="btn btn--primary">Log in</button>
  </form>
</main>
<script>
(function () {
  var btn = document.getElementById('togglePassword');
  var input = document.getElementById('adminPassword');
  if (!btn || !input) { return; }
  btn.addEventListener('click', function () {
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? 'Hide' : 'Show';
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
  });
})();
</script>
</body>
</html>
