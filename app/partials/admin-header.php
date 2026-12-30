<?php
require_admin();
/** @var string $adminTab */
$adminTab = $adminTab ?? '';
$tabs = [
    'settings' => ['label' => 'Settings', 'href' => 'settings.php'],
    'home' => ['label' => 'Home', 'href' => 'pages.php?page=home'],
    'treatments' => ['label' => 'Treatments', 'href' => 'crud.php?table=treatments'],
    'services' => ['label' => 'Services', 'href' => 'crud.php?table=services'],
    'clients' => ['label' => 'Clients', 'href' => 'crud.php?table=clients'],
    'reviews' => ['label' => 'Reviews', 'href' => 'crud.php?table=reviews'],
    'about' => ['label' => 'About', 'href' => 'pages.php?page=about'],
    'seo' => ['label' => 'SEO', 'href' => 'seo.php'],
    'inbox' => ['label' => 'Inbox', 'href' => 'inbox.php'],
];
$unreadCount = (int) db()->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Admin') ?> | NS Ecological Services Admin</title>
<meta name="robots" content="noindex">
<link rel="icon" href="<?= e(base_url('assets/favicon.ico')) ?>" sizes="any">
<link rel="stylesheet" href="<?= e(base_url('admin/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-sidebar__brand"><img src="<?= e(base_url(setting('logo_mark_path', 'assets/img/brand/logo-mark.png'))) ?>" width="31" height="22" alt="" loading="lazy"> NSE Admin</div>
    <nav>
      <?php foreach ($tabs as $key => $tab): ?>
        <a href="<?= e($tab['href']) ?>" class="<?= $adminTab === $key ? 'is-active' : '' ?>">
          <?= e($tab['label']) ?>
          <?php if ($key === 'inbox' && $unreadCount > 0): ?><span class="admin-badge"><?= $unreadCount ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar__footer">
      <a href="<?= e(base_url('/')) ?>" target="_blank">View site &rarr;</a>
      <a href="logout.php">Log out</a>
    </div>
  </aside>
  <main class="admin-main">
