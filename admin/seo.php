<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

/**
 * Per-page SEO (meta title / description / share image) for the pages that aren't backed by
 * their own database row — home, about, contact, company profile, treatments index, privacy.
 * Pest control / cleaning service and individual treatments have their own SEO fields on
 * their own edit screens (Services / Treatments tabs), since they're already per-row there.
 */
$pageLabels = [
    'home' => ['label' => 'Home', 'url' => '/'],
    'about' => ['label' => 'About', 'url' => 'about'],
    'contact' => ['label' => 'Contact', 'url' => 'contact'],
    'company-profile' => ['label' => 'Company Profile', 'url' => 'company-profile'],
    'treatments' => ['label' => 'Treatments (index)', 'url' => 'treatments'],
    'privacy' => ['label' => 'Privacy Policy', 'url' => 'privacy'],
];

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo = db();
    foreach (array_keys($pageLabels) as $slug) {
        if (!isset($_POST['slug'][$slug])) {
            continue;
        }
        $title = trim((string) ($_POST['meta_title'][$slug] ?? ''));
        $desc = trim((string) ($_POST['meta_description'][$slug] ?? ''));
        $sql = 'UPDATE page_seo SET meta_title = ?, meta_description = ?';
        $params = [$title !== '' ? $title : null, $desc !== '' ? $desc : null];
        try {
            $path = handle_upload('og_image_' . $slug, ['jpg', 'jpeg', 'png', 'webp']);
            if ($path !== null) {
                $sql .= ', og_image_path = ?';
                $params[] = $path;
            }
        } catch (RuntimeException $e) {
            $message = 'Upload error (' . $slug . '): ' . $e->getMessage();
        }
        $sql .= ' WHERE page_slug = ?';
        $params[] = $slug;
        $pdo->prepare($sql)->execute($params);
    }
    if ($message === '') {
        $message = 'SEO settings saved.';
    }
}

$rows = [];
foreach (db()->query('SELECT * FROM page_seo')->fetchAll() as $row) {
    $rows[$row['page_slug']] = $row;
}

$pageTitle = 'SEO';
$adminTab = 'seo';
include __DIR__ . '/../app/partials/admin-header.php';
?>
<h1>SEO</h1>
<p>Meta title, meta description and share image for each page. Leave a field blank to use the site's default for that page.</p>
<?php if ($message): ?><p class="admin-flash"><?= e($message) ?></p><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">
  <?= csrf_field() ?>
  <?php foreach ($pageLabels as $slug => $meta): $row = $rows[$slug] ?? null; ?>
    <details class="admin-accordion" <?= $slug === 'home' ? 'open' : '' ?>>
      <summary><?= e($meta['label']) ?></summary>
      <input type="hidden" name="slug[<?= e($slug) ?>]" value="1">
      <p><a href="<?= e(base_url($meta['url'])) ?>" target="_blank" rel="noopener">View on site &rarr;</a></p>
      <div class="admin-form__row">
        <label>Meta title</label>
        <input type="text" name="meta_title[<?= e($slug) ?>]" value="<?= e($row['meta_title'] ?? '') ?>">
      </div>
      <div class="admin-form__row">
        <label>Meta description</label>
        <textarea name="meta_description[<?= e($slug) ?>]" rows="3"><?= e($row['meta_description'] ?? '') ?></textarea>
      </div>
      <div class="admin-form__row">
        <label>Share image (used when this page is shared on Facebook/WhatsApp, and in search results)</label>
        <?php if (!empty($row['og_image_path'])): ?>
          <p class="admin-form__current"><img src="<?= e(base_url($row['og_image_path'])) ?>" alt="" style="max-width:160px"></p>
        <?php endif; ?>
        <input type="file" name="og_image_<?= e($slug) ?>" accept=".jpg,.jpeg,.png,.webp">
      </div>
    </details>
  <?php endforeach; ?>
  <p><button type="submit" class="btn btn--primary">Save SEO settings</button></p>
</form>

<h2>Site-wide SEO</h2>
<p>Google Analytics, Search Console and Facebook are set in <a href="settings.php">Settings</a>.</p>

<?php include __DIR__ . '/../app/partials/admin-footer.php'; ?>
