<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$lockFile = __DIR__ . '/../app/install.lock';
$alreadyInstalled = file_exists($lockFile) || any_admin_exists();

$error = '';
if (!$alreadyInstalled && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Please fill in every field.';
    } elseif (strlen($password) < 10) {
        $error = 'Password must be at least 10 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = db()->prepare('INSERT INTO admins (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
        file_put_contents($lockFile, 'Installed ' . date('c') . "\n");
        redirect('/admin/login.php?installed=1');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Set up admin account | NS Ecological Services</title>
<meta name="robots" content="noindex">
<link rel="stylesheet" href="<?= e(base_url('admin/admin.css')) ?>">
</head>
<body class="admin-auth-page">
<main class="admin-auth-card">
  <h1>Set up the admin account</h1>
  <?php if ($alreadyInstalled): ?>
    <p>Setup has already run. <a href="<?= e(base_url('admin/login.php')) ?>">Go to login</a>.</p>
  <?php else: ?>
    <p>This runs once, to create the first admin account. This page locks itself after.</p>
    <?php if ($error): ?><p class="admin-form-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <label>Username<input type="text" name="username" required autofocus></label>
      <label>Email<input type="email" name="email" required></label>
      <label>Password (min. 10 characters)<input type="password" name="password" required minlength="10"></label>
      <label>Confirm password<input type="password" name="password_confirm" required minlength="10"></label>
      <button type="submit" class="btn btn--primary">Create admin account</button>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
