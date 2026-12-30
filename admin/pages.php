<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$page = ($_GET['page'] ?? '') === 'about' ? 'about' : 'home';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $heading = trim((string) ($_POST['heading'] ?? ''));
    $subheading = trim((string) ($_POST['subheading'] ?? ''));
    $body = trim((string) ($_POST['body'] ?? ''));
    $extraRaw = trim((string) ($_POST['extra_json'] ?? ''));
    $published = isset($_POST['published']) ? 1 : 0;

    $extraJson = null;
    if ($extraRaw !== '') {
        $decoded = json_decode($extraRaw);
        if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
            $message = 'That "repeatable items" box is not valid JSON — nothing was changed there.';
        } else {
            $extraJson = $extraRaw;
        }
    }

    $imagePath = null;
    try {
        $imagePath = handle_upload('image');
    } catch (RuntimeException $e) {
        $message = 'Image upload error: ' . $e->getMessage();
    }

    $sql = 'UPDATE pages SET heading = ?, subheading = ?, body = ?, published = ?';
    $params = [$heading, $subheading, $body, $published];
    if ($extraJson !== null) {
        $sql .= ', extra_json = ?';
        $params[] = $extraJson;
    }
    if ($imagePath !== null) {
        $sql .= ', image_path = ?';
        $params[] = $imagePath;
    }
    $sql .= ' WHERE id = ?';
    $params[] = $id;
    db()->prepare($sql)->execute($params);

    if ($message === '') {
        $message = 'Saved.';
    }
}

$sections = db()->prepare('SELECT * FROM pages WHERE page = ? ORDER BY sort_order ASC');
$sections->execute([$page]);
$sections = $sections->fetchAll();

$pageTitle = ucfirst($page) . ' page';
$adminTab = $page;
include __DIR__ . '/../app/partials/admin-header.php';
?>
<h1><?= ucfirst(e($page)) ?> page sections</h1>
<p><a href="<?= e(base_url($page === 'home' ? '/' : $page)) ?>" target="_blank" rel="noopener">View on site &rarr;</a></p>
<?php if ($message): ?><p class="admin-flash"><?= e($message) ?></p><?php endif; ?>

<?php foreach ($sections as $section): ?>
  <details class="admin-accordion" <?= $section === $sections[0] ? 'open' : '' ?>>
    <summary><?= e($section['section_key']) ?><?= $section['published'] ? '' : ' (hidden)' ?></summary>
    <form method="post" enctype="multipart/form-data" class="admin-form">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) $section['id'] ?>">

      <div class="admin-form__row">
        <label>Heading</label>
        <input type="text" name="heading" value="<?= e($section['heading'] ?? '') ?>">
      </div>
      <div class="admin-form__row">
        <label>Subheading / eyebrow</label>
        <input type="text" name="subheading" value="<?= e($section['subheading'] ?? '') ?>">
      </div>
      <div class="admin-form__row">
        <label>Body text</label>
        <textarea name="body" rows="4"><?= e($section['body'] ?? '') ?></textarea>
      </div>
      <div class="admin-form__row">
        <label>Image</label>
        <?php if ($section['image_path']): ?>
          <p class="admin-form__current"><img src="<?= e(base_url($section['image_path'])) ?>" alt="" style="max-width:160px"></p>
        <?php endif; ?>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <?php if ($section['extra_json']): ?>
        <div class="admin-form__row">
          <label>Repeatable items (advanced — edit as JSON; leave as-is if unsure)</label>
          <textarea name="extra_json" rows="6" class="admin-form__code"><?= e($section['extra_json']) ?></textarea>
        </div>
      <?php endif; ?>
      <div class="admin-form__row admin-form__row--checkbox">
        <label><input type="checkbox" name="published" <?= $section['published'] ? 'checked' : '' ?>> Show this section on the site</label>
      </div>

      <button type="submit" class="btn btn--primary">Save</button>
    </form>
  </details>
<?php endforeach; ?>

<?php include __DIR__ . '/../app/partials/admin-footer.php'; ?>
