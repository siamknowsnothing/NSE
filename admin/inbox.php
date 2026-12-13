<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'mark_handled' && $id) {
        $pdo->prepare("UPDATE leads SET status = 'handled' WHERE id = ?")->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'mark_new' && $id) {
        $pdo->prepare("UPDATE leads SET status = 'new' WHERE id = ?")->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'delete' && $id) {
        $pdo->prepare('DELETE FROM leads WHERE id = ?')->execute([$id]);
    }
    redirect('/admin/inbox.php');
}

$leads = $pdo->query('SELECT * FROM leads ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Inbox';
$adminTab = 'inbox';
include __DIR__ . '/../app/partials/admin-header.php';
?>
<h1>Inbox</h1>
<p>Form submissions from the Book a quote and Contact forms.</p>

<div class="admin-leads">
  <?php foreach ($leads as $lead): ?>
    <div class="admin-lead-card admin-lead-card--<?= e($lead['status']) ?>">
      <div class="admin-lead-card__head">
        <strong><?= e($lead['name']) ?></strong>
        <span class="admin-lead-card__type"><?= $lead['type'] === 'quote' ? 'Quote request' : 'Contact message' ?></span>
        <span class="admin-lead-card__date"><?= e($lead['created_at']) ?></span>
      </div>
      <div class="admin-lead-card__body">
        <p><a href="tel:<?= e($lead['phone']) ?>"><?= e($lead['phone']) ?></a>
          <?php if ($lead['email']): ?> &middot; <a href="mailto:<?= e($lead['email']) ?>"><?= e($lead['email']) ?></a><?php endif; ?></p>
        <?php if ($lead['service']): ?><p>Service: <?= e($lead['service']) ?></p><?php endif; ?>
        <?php if ($lead['preferred_date']): ?><p>Preferred: <?= e($lead['preferred_date']) ?> <?= e($lead['preferred_time'] ?? '') ?></p><?php endif; ?>
        <?php if ($lead['message']): ?><p><?= e($lead['message']) ?></p><?php endif; ?>
      </div>
      <div class="admin-lead-card__actions">
        <a class="btn btn--whatsapp btn--small" href="https://wa.me/<?= e(preg_replace('/\D/', '', $lead['phone'])) ?>" target="_blank" rel="noopener">WhatsApp</a>
        <form method="post" style="display:inline">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $lead['id'] ?>">
          <?php if ($lead['status'] === 'new'): ?>
            <input type="hidden" name="action" value="mark_handled">
            <button type="submit" class="btn btn--ghost btn--small">Mark handled</button>
          <?php else: ?>
            <input type="hidden" name="action" value="mark_new">
            <button type="submit" class="btn btn--ghost btn--small">Mark new</button>
          <?php endif; ?>
        </form>
        <form method="post" style="display:inline" onsubmit="return confirm('Delete this message?');">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $lead['id'] ?>">
          <input type="hidden" name="action" value="delete">
          <button type="submit" class="admin-link-button">Delete</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (!$leads): ?><p>No messages yet.</p><?php endif; ?>
</div>

<?php include __DIR__ . '/../app/partials/admin-footer.php'; ?>
