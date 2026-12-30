<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

/**
 * Generic admin list/add/edit/delete for treatments, services, clients and reviews.
 * Table-specific behaviour lives entirely in the $tables config below.
 */
$tables = [
    'treatments' => [
        'label' => 'Treatments',
        'adminTab' => 'treatments',
        'order' => 'sort_order ASC',
        'listCols' => ['name_en' => 'Name', 'name_bn' => 'Bangla', 'published' => 'Shown'],
        'hasFaqs' => true,
        'publicUrl' => static fn(array $row): string => base_url('treatments/' . $row['slug']),
        'fields' => [
            'name_en' => ['label' => 'Name (English)', 'type' => 'text', 'required' => true],
            'name_bn' => ['label' => 'Name (Bangla)', 'type' => 'text'],
            'slug' => ['label' => 'URL slug (leave blank to auto-generate)', 'type' => 'text'],
            'summary' => ['label' => 'Short summary (shown in lists)', 'type' => 'textarea'],
            'description' => ['label' => 'Why it matters', 'type' => 'textarea'],
            'signs' => ['label' => 'Signs to look for', 'type' => 'textarea'],
            'how_we_treat' => ['label' => 'How we treat it', 'type' => 'textarea'],
            'safety_note' => ['label' => 'Safety note', 'type' => 'textarea'],
            'icon_path' => ['label' => 'Photo', 'type' => 'file', 'exts' => ['jpg', 'jpeg', 'png', 'webp']],
            'whatsapp_prefill' => ['label' => 'WhatsApp message suffix (e.g. "cockroach treatment")', 'type' => 'text'],
            'meta_title' => ['label' => 'SEO: meta title (leave blank to use the treatment name)', 'type' => 'text'],
            'meta_description' => ['label' => 'SEO: meta description (leave blank to use the summary above)', 'type' => 'textarea'],
            'og_image_path' => ['label' => 'SEO: share image (leave blank to use the photo above)', 'type' => 'file', 'exts' => ['jpg', 'jpeg', 'png', 'webp']],
            'sort_order' => ['label' => 'Sort order (lower shows first)', 'type' => 'number'],
            'published' => ['label' => 'Published (shown on site)', 'type' => 'checkbox'],
        ],
    ],
    'services' => [
        'label' => 'Services',
        'adminTab' => 'services',
        'order' => 'category ASC, sort_order ASC',
        'listCols' => ['name' => 'Name', 'category' => 'Category', 'published' => 'Shown'],
        'hasFaqs' => true,
        'publicUrl' => static function (array $row): string {
            if (in_array($row['slug'], ['pest-control', 'cleaning-service'], true)) {
                return base_url($row['slug']);
            }
            return base_url('cleaning-service#' . $row['slug']);
        },
        'fields' => [
            'category' => ['label' => 'Category', 'type' => 'select', 'options' => ['pest_control' => 'Pest control', 'cleaning' => 'Cleaning'], 'required' => true],
            'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'URL slug (leave blank to auto-generate)', 'type' => 'text'],
            'summary' => ['label' => 'Short summary (shown in cards)', 'type' => 'textarea'],
            'description' => ['label' => 'Full page content (pest-control.php / cleaning.php pillar pages only — allowed tags: p, br, strong, em, ul, ol, li, h3, h4, a)', 'type' => 'richtext'],
            'image_path' => ['label' => 'Photo (used in the page body and on Home\'s "Our services" cards)', 'type' => 'file', 'exts' => ['jpg', 'jpeg', 'png', 'webp']],
            'hero_image_path' => ['label' => 'Page banner photo (optional, shown beside the title at the top of the page)', 'type' => 'file', 'exts' => ['jpg', 'jpeg', 'png', 'webp']],
            'meta_title' => ['label' => 'SEO: meta title (leave blank to use the default page title)', 'type' => 'text'],
            'meta_description' => ['label' => 'SEO: meta description (leave blank to use the summary above)', 'type' => 'textarea'],
            'og_image_path' => ['label' => 'SEO: share image (leave blank to use the photo above)', 'type' => 'file', 'exts' => ['jpg', 'jpeg', 'png', 'webp']],
            'sort_order' => ['label' => 'Sort order (lower shows first)', 'type' => 'number'],
            'published' => ['label' => 'Published (shown on site)', 'type' => 'checkbox'],
        ],
    ],
    'clients' => [
        'label' => 'Clients',
        'adminTab' => 'clients',
        'order' => 'sort_order ASC',
        'listCols' => ['name' => 'Name', 'published' => 'Shown'],
        'hasFaqs' => false,
        'publicUrl' => static fn(array $row): string => base_url('company-profile'),
        'fields' => [
            'name' => ['label' => 'Company name', 'type' => 'text', 'required' => true],
            'logo_path' => ['label' => 'Logo (optional)', 'type' => 'file', 'exts' => ['png', 'jpg', 'jpeg', 'webp']],
            'sort_order' => ['label' => 'Sort order (lower shows first)', 'type' => 'number'],
            'published' => ['label' => 'Published (shown on site)', 'type' => 'checkbox'],
        ],
    ],
    'reviews' => [
        'label' => 'Reviews',
        'adminTab' => 'reviews',
        'order' => 'sort_order ASC',
        'listCols' => ['name' => 'Name', 'role_location' => 'Role / location', 'show_on_home' => 'On Home'],
        'hasFaqs' => false,
        'publicUrl' => static fn(array $row): string => base_url($row['show_on_home'] ? '/' : 'about'),
        'fields' => [
            'name' => ['label' => 'Name (leave blank to show role only)', 'type' => 'text'],
            'role_location' => ['label' => 'Role / location', 'type' => 'text', 'required' => true],
            'review_text' => ['label' => 'Review text', 'type' => 'textarea', 'required' => true],
            'rating' => ['label' => 'Rating (1-5)', 'type' => 'number'],
            'photo_path' => ['label' => 'Photo (optional)', 'type' => 'file', 'exts' => ['jpg', 'jpeg', 'png', 'webp']],
            'sort_order' => ['label' => 'Sort order (lower shows first)', 'type' => 'number'],
            'show_on_home' => ['label' => 'Show on Home page', 'type' => 'checkbox'],
        ],
    ],
];

$table = $_GET['table'] ?? '';
if (!isset($tables[$table])) {
    http_response_code(404);
    die('Unknown table.');
}
$config = $tables[$table];
$pdo = db();

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$message = '';

function nse_unique_slug(PDO $pdo, string $table, string $base, int $excludeId): string
{
    $slug = slugify($base);
    if ($slug === '') {
        $slug = 'item';
    }
    $original = $slug;
    $i = 2;
    while (true) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `$table` WHERE slug = ? AND id != ?");
        $stmt->execute([$slug, $excludeId]);
        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $original . '-' . $i;
        $i++;
    }
}

// ---------- handle delete ----------
if ($action === 'delete' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo->prepare("DELETE FROM `$table` WHERE id = ?")->execute([$id]);
    redirect("/admin/crud.php?table=$table&deleted=1");
}

// ---------- handle add/edit save ----------
if (($action === 'add' || $action === 'edit') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $values = [];
    foreach ($config['fields'] as $name => $meta) {
        if ($meta['type'] === 'file') {
            continue; // handled separately below
        }
        if ($meta['type'] === 'checkbox') {
            $values[$name] = isset($_POST[$name]) ? 1 : 0;
            continue;
        }
        $raw = trim((string) ($_POST[$name] ?? ''));
        if ($meta['type'] === 'richtext') {
            $raw = sanitize_rich_text($raw);
        }
        $values[$name] = $raw;
    }
    if (array_key_exists('slug', $config['fields'])) {
        $nameField = $table === 'services' ? 'name' : 'name_en';
        $baseForSlug = $values['slug'] !== '' ? $values['slug'] : ($values[$nameField] ?? '');
        $values['slug'] = nse_unique_slug($pdo, $table, $baseForSlug, $id);
    }

    $fileUpdates = [];
    foreach ($config['fields'] as $name => $meta) {
        if ($meta['type'] !== 'file') {
            continue;
        }
        try {
            $path = handle_upload($name, $meta['exts']);
            if ($path !== null) {
                $fileUpdates[$name] = $path;
            }
        } catch (RuntimeException $e) {
            $message = 'Upload error: ' . $e->getMessage();
        }
    }
    $values = array_merge($values, $fileUpdates);

    if ($action === 'add') {
        $cols = array_keys($values);
        $sql = "INSERT INTO `$table` (" . implode(',', array_map(fn($c) => "`$c`", $cols)) . ')
                VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
        $pdo->prepare($sql)->execute(array_values($values));
        $id = (int) $pdo->lastInsertId();
    } else {
        $sets = implode(', ', array_map(fn($c) => "`$c` = ?", array_keys($values)));
        $pdo->prepare("UPDATE `$table` SET $sets WHERE id = ?")->execute([...array_values($values), $id]);
    }

    if ($config['hasFaqs']) {
        $fkCol = $table === 'treatments' ? 'treatment_id' : 'service_id';
        $pdo->prepare("DELETE FROM faqs WHERE $fkCol = ?")->execute([$id]);
        $questions = $_POST['faq_question'] ?? [];
        $answers = $_POST['faq_answer'] ?? [];
        $insertFaq = $pdo->prepare("INSERT INTO faqs ($fkCol, question, answer, sort_order) VALUES (?, ?, ?, ?)");
        $order = 1;
        foreach ($questions as $i => $q) {
            $q = trim((string) $q);
            $a = trim((string) ($answers[$i] ?? ''));
            if ($q === '' || $a === '') {
                continue;
            }
            $insertFaq->execute([$id, $q, $a, $order++]);
        }
    }

    redirect("/admin/crud.php?table=$table&action=edit&id=$id&saved=1");
}

// ---------- load data for list/edit views ----------
$row = null;
$faqs = [];
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        redirect("/admin/crud.php?table=$table");
    }
    if ($config['hasFaqs']) {
        $fkCol = $table === 'treatments' ? 'treatment_id' : 'service_id';
        $stmt = $pdo->prepare("SELECT * FROM faqs WHERE $fkCol = ? ORDER BY sort_order ASC");
        $stmt->execute([$id]);
        $faqs = $stmt->fetchAll();
    }
}

$list = [];
if ($action === 'list') {
    $list = $pdo->query("SELECT * FROM `$table` ORDER BY {$config['order']}")->fetchAll();
}

$pageTitle = $config['label'];
$adminTab = $config['adminTab'];
include __DIR__ . '/../app/partials/admin-header.php';
?>
<h1><?= e($config['label']) ?></h1>

<?php if (!empty($_GET['saved'])): ?><p class="admin-flash">Saved.</p><?php endif; ?>
<?php if (!empty($_GET['deleted'])): ?><p class="admin-flash">Deleted.</p><?php endif; ?>
<?php if ($message): ?><p class="admin-flash admin-flash--error"><?= e($message) ?></p><?php endif; ?>

<?php if ($action === 'list'): ?>
  <p><a class="btn btn--primary" href="crud.php?table=<?= e($table) ?>&action=add">Add new</a></p>
  <table class="admin-table">
    <thead><tr><?php foreach ($config['listCols'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th></th></tr></thead>
    <tbody>
      <?php foreach ($list as $item): ?>
        <tr>
          <?php foreach (array_keys($config['listCols']) as $col): ?>
            <td><?php
              $v = $item[$col] ?? '';
              if (in_array($col, ['published', 'show_on_home'], true)) { echo $v ? 'Yes' : 'No'; }
              else { echo e((string) $v); }
            ?></td>
          <?php endforeach; ?>
          <td class="admin-table__actions">
            <a href="crud.php?table=<?= e($table) ?>&action=edit&id=<?= (int) $item['id'] ?>">Edit</a>
            <?php if (isset($config['publicUrl'])): ?>
              <a href="<?= e($config['publicUrl']($item)) ?>" target="_blank" rel="noopener">View on site</a>
            <?php endif; ?>
            <form method="post" action="crud.php?table=<?= e($table) ?>&action=delete&id=<?= (int) $item['id'] ?>" onsubmit="return confirm('Delete this item?');" style="display:inline">
              <?= csrf_field() ?>
              <button type="submit" class="admin-link-button">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$list): ?><tr><td colspan="<?= count($config['listCols']) + 1 ?>">Nothing here yet.</td></tr><?php endif; ?>
    </tbody>
  </table>

<?php else: // add or edit form ?>
  <?php if ($action === 'edit' && isset($config['publicUrl'])): ?>
    <p><a href="<?= e($config['publicUrl']($row)) ?>" target="_blank" rel="noopener">View on site &rarr;</a></p>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="admin-form" action="crud.php?table=<?= e($table) ?>&action=<?= e($action) ?><?= $id ? '&id=' . $id : '' ?>">
    <?= csrf_field() ?>
    <?php foreach ($config['fields'] as $name => $meta):
        $value = $row[$name] ?? '';
    ?>
      <div class="admin-form__row<?= $meta['type'] === 'checkbox' ? ' admin-form__row--checkbox' : '' ?>">
        <?php if ($meta['type'] === 'checkbox'): ?>
          <label><input type="checkbox" name="<?= e($name) ?>" <?= $value ? 'checked' : '' ?>> <?= e($meta['label']) ?></label>
        <?php else: ?>
          <label for="f-<?= e($name) ?>"><?= e($meta['label']) ?><?= !empty($meta['required']) ? ' *' : '' ?></label>
          <?php if ($meta['type'] === 'textarea' || $meta['type'] === 'richtext'): ?>
            <textarea id="f-<?= e($name) ?>" name="<?= e($name) ?>" rows="<?= $meta['type'] === 'richtext' ? 8 : 3 ?>" <?= !empty($meta['required']) ? 'required' : '' ?>><?= e((string) $value) ?></textarea>
          <?php elseif ($meta['type'] === 'select'): ?>
            <select id="f-<?= e($name) ?>" name="<?= e($name) ?>">
              <?php foreach ($meta['options'] as $optVal => $optLabel): ?>
                <option value="<?= e($optVal) ?>" <?= $value === $optVal ? 'selected' : '' ?>><?= e($optLabel) ?></option>
              <?php endforeach; ?>
            </select>
          <?php elseif ($meta['type'] === 'file'): ?>
            <?php if (!empty($value)): ?>
              <p class="admin-form__current"><img src="<?= e(base_url((string) $value)) ?>" alt="" style="max-width:120px"></p>
            <?php endif; ?>
            <input id="f-<?= e($name) ?>" type="file" name="<?= e($name) ?>" accept="<?= e(implode(',', array_map(fn($ext) => '.' . $ext, $meta['exts']))) ?>">
          <?php else: ?>
            <input id="f-<?= e($name) ?>" type="<?= $meta['type'] === 'number' ? 'number' : 'text' ?>" name="<?= e($name) ?>" value="<?= e((string) $value) ?>" <?= !empty($meta['required']) ? 'required' : '' ?>>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <?php if ($config['hasFaqs']): ?>
      <h2>FAQs</h2>
      <div id="faq-rows">
        <?php foreach ($faqs as $i => $faq): ?>
          <div class="admin-faq-row">
            <label class="sr-only" for="faq-q-<?= $i ?>">FAQ question</label>
            <input id="faq-q-<?= $i ?>" type="text" name="faq_question[]" placeholder="Question" value="<?= e($faq['question']) ?>">
            <label class="sr-only" for="faq-a-<?= $i ?>">FAQ answer</label>
            <textarea id="faq-a-<?= $i ?>" name="faq_answer[]" placeholder="Answer" rows="2"><?= e($faq['answer']) ?></textarea>
          </div>
        <?php endforeach; ?>
        <div class="admin-faq-row">
          <label class="sr-only" for="faq-q-new">FAQ question</label>
          <input id="faq-q-new" type="text" name="faq_question[]" placeholder="Question">
          <label class="sr-only" for="faq-a-new">FAQ answer</label>
          <textarea id="faq-a-new" name="faq_answer[]" placeholder="Answer" rows="2"></textarea>
        </div>
      </div>
      <button type="button" id="add-faq-row" class="btn btn--ghost btn--small">+ Add FAQ</button>
    <?php endif; ?>

    <p><button type="submit" class="btn btn--primary">Save</button></p>
  </form>
<?php endif; ?>

<?php include __DIR__ . '/../app/partials/admin-footer.php'; ?>
