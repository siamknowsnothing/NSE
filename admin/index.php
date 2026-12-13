<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$pageTitle = 'Dashboard';
$adminTab = '';

$stats = [
    'Treatments' => db()->query('SELECT COUNT(*) FROM treatments')->fetchColumn(),
    'Services' => db()->query('SELECT COUNT(*) FROM services')->fetchColumn(),
    'Clients' => db()->query('SELECT COUNT(*) FROM clients')->fetchColumn(),
    'Reviews' => db()->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
    'New messages' => db()->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn(),
];

include __DIR__ . '/../app/partials/admin-header.php';
?>
<h1>Welcome back, <?= e(current_admin()['username']) ?></h1>
<div class="admin-stats-grid">
  <?php foreach ($stats as $label => $value): ?>
    <div class="admin-stat-card"><strong><?= (int) $value ?></strong><span><?= e($label) ?></span></div>
  <?php endforeach; ?>
</div>
<p>Use the menu on the left to edit site content, contact details, and view messages from the website's forms.</p>
<?php include __DIR__ . '/../app/partials/admin-footer.php'; ?>
