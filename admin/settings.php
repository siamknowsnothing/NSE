<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$fields = [
    'email_contact' => ['label' => 'Contact email (forms + footer)', 'type' => 'text'],
    'phone_call' => ['label' => 'Call button number (tel: format, e.g. +8801895669310)', 'type' => 'text'],
    'whatsapp_number' => ['label' => 'WhatsApp number (digits only, with country code, e.g. 8801895669311)', 'type' => 'text'],
    'whatsapp_default_text' => ['label' => 'Default WhatsApp message', 'type' => 'text'],
    'phone_chattogram_1' => ['label' => 'Chattogram phone/WhatsApp (display text)', 'type' => 'text'],
    'phone_chattogram_2' => ['label' => 'Chattogram call centre (display text)', 'type' => 'text'],
    'address_chattogram' => ['label' => 'Chattogram office address', 'type' => 'textarea'],
    'phone_dhaka_1' => ['label' => 'Dhaka phone 1', 'type' => 'text'],
    'phone_dhaka_2' => ['label' => 'Dhaka phone 2', 'type' => 'text'],
    'address_dhaka' => ['label' => 'Dhaka office address', 'type' => 'textarea'],
    'facebook_url' => ['label' => 'Facebook URL', 'type' => 'text'],
    'proprietor_name' => ['label' => 'Proprietor name', 'type' => 'text'],
    'trade_license_text' => ['label' => 'Licence / trust badge text', 'type' => 'textarea'],
    'vision_text' => ['label' => 'Vision statement', 'type' => 'textarea'],
    'mission_text' => ['label' => 'Mission statement', 'type' => 'textarea'],
    'map_embed_query' => ['label' => 'Map search text (for the Contact page map)', 'type' => 'text'],
    'years_experience' => ['label' => 'Years of experience (leave blank to hide)', 'type' => 'text'],
    'projects_complete' => ['label' => 'Projects complete (leave blank to hide)', 'type' => 'text'],
    'team_members' => ['label' => 'Team members (leave blank to hide)', 'type' => 'text'],
    'google_rating_value' => ['label' => 'Google rating, e.g. 4.9 (leave blank to hide; only add once this is a real, current rating)', 'type' => 'text'],
    'google_rating_count' => ['label' => 'Google review count, e.g. 32 (leave blank to hide)', 'type' => 'text'],
    'badge_approved_text' => ['label' => 'Company Profile badge 1 (e.g. "Govt-approved pest control company")', 'type' => 'text'],
    'badge_license_text' => ['label' => 'Company Profile badge 2 (e.g. "Trade Licence TRAD/DNCC/001732/2026")', 'type' => 'text'],
    'badge_coverage_text' => ['label' => 'Company Profile badge 3 (e.g. "Dhaka & Chattogram")', 'type' => 'text'],
    'proprietor_message' => ['label' => 'Proprietor message (Company Profile page — REPLACE this placeholder with the proprietor\'s own words)', 'type' => 'textarea'],
    'ga4_measurement_id' => ['label' => 'Google Analytics 4 Measurement ID (e.g. G-XXXXXXX — leave blank to disable analytics)', 'type' => 'text'],
    'gsc_verification_code' => ['label' => 'Google Search Console verification code (the "content" value Google gives you — leave blank if not verifying)', 'type' => 'text'],
    'office_hours_text' => ['label' => 'Office hours (leave blank to hide, e.g. "Sat–Thu, 9am–6pm")', 'type' => 'text'],
    'hero_media_type' => ['label' => 'Home hero media', 'type' => 'select', 'options' => ['photo' => 'Photo', 'video' => 'Video']],
    'footer_description' => ['label' => 'Footer description (under the logo)', 'type' => 'textarea'],
];
$fileFields = [
    'logo_mark_path' => ['label' => 'Logo — mark only (header, next to the business name)', 'exts' => ['png', 'webp']],
    'logo_full_path' => ['label' => 'Logo — full (footer, admin login, search engines, default share image)', 'exts' => ['png', 'webp']],
    'logo_path' => ['label' => 'Logo (legacy — only used if the two logos above are not set)', 'exts' => ['png', 'jpg', 'jpeg', 'webp']],
    'favicon_16_path' => ['label' => 'Favicon 16x16', 'exts' => ['png']],
    'favicon_32_path' => ['label' => 'Favicon 32x32', 'exts' => ['png']],
    'profile_pdf_path' => ['label' => 'Company Profile PDF', 'exts' => ['pdf']],
    'profile_pdf_cover_path' => ['label' => 'Company Profile PDF cover thumbnail (optional)', 'exts' => ['png', 'jpg', 'jpeg', 'webp']],
    'profile_photo_path' => ['label' => 'Company Profile photo', 'exts' => ['png', 'jpg', 'jpeg', 'webp']],
    'proprietor_photo_path' => ['label' => 'Proprietor photo (optional — shows initials until uploaded)', 'exts' => ['png', 'jpg', 'jpeg', 'webp']],
    'license_doc_1_path' => ['label' => 'Licence scan 1 (optional, hidden until uploaded)', 'exts' => ['png', 'jpg', 'jpeg', 'webp', 'pdf']],
    'license_doc_2_path' => ['label' => 'Licence scan 2 (optional, hidden until uploaded)', 'exts' => ['png', 'jpg', 'jpeg', 'webp', 'pdf']],
];
$videoFields = [
    'hero_video_mp4_path' => ['label' => 'Home hero video — MP4 (H.264, no audio, 8–15s loop, max 15MB)', 'exts' => ['mp4']],
    'hero_video_webm_path' => ['label' => 'Home hero video — WebM (same clip, max 15MB)', 'exts' => ['webm']],
    'hero_video_poster_path' => ['label' => 'Home hero video — poster image (shown first; also the LCP image)', 'exts' => ['webp', 'jpg', 'jpeg', 'png']],
];

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo = db();
    $update = $pdo->prepare('UPDATE settings SET `value` = ? WHERE `key` = ?');
    foreach ($fields as $key => $meta) {
        $update->execute([trim((string) ($_POST[$key] ?? '')), $key]);
    }
    foreach ($fileFields as $key => $meta) {
        try {
            $path = handle_upload($key, $meta['exts']);
            if ($path !== null) {
                $update->execute([$path, $key]);
            }
        } catch (RuntimeException $e) {
            $message = 'Upload error for ' . $meta['label'] . ': ' . $e->getMessage();
        }
    }
    foreach ($videoFields as $key => $meta) {
        try {
            $path = handle_upload($key, $meta['exts'], 15 * 1024 * 1024);
            if ($path !== null) {
                $update->execute([$path, $key]);
            }
        } catch (RuntimeException $e) {
            $message = 'Upload error for ' . $meta['label'] . ': ' . $e->getMessage();
        }
    }
    if ($message === '') {
        $message = 'Settings saved.';
    }
}

$current = [];
$rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
foreach ($rows as $row) {
    $current[$row['key']] = $row['value'];
}

$pageTitle = 'Settings';
$adminTab = 'settings';
include __DIR__ . '/../app/partials/admin-header.php';
?>
<h1>Settings</h1>
<?php if ($message): ?><p class="admin-flash"><?= e($message) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="admin-form">
  <?= csrf_field() ?>

  <h2>Logo &amp; files</h2>
  <?php foreach ($fileFields as $key => $meta): ?>
    <div class="admin-form__row">
      <label><?= e($meta['label']) ?></label>
      <?php if (!empty($current[$key])): ?>
        <p class="admin-form__current"><a href="<?= e(base_url($current[$key])) ?>" target="_blank">Current file &rarr;</a></p>
      <?php endif; ?>
      <input type="file" name="<?= e($key) ?>" accept="<?= e(implode(',', array_map(fn($ext) => '.' . $ext, $meta['exts']))) ?>">
    </div>
  <?php endforeach; ?>

  <h2>Home hero video (optional)</h2>
  <p>Upload a clip, then set "Home hero media" below to Video. The client can switch back to Photo at any time without losing the uploaded files.</p>
  <?php foreach ($videoFields as $key => $meta): ?>
    <div class="admin-form__row">
      <label><?= e($meta['label']) ?></label>
      <?php if (!empty($current[$key])): ?>
        <p class="admin-form__current"><a href="<?= e(base_url($current[$key])) ?>" target="_blank">Current file &rarr;</a></p>
      <?php endif; ?>
      <input type="file" name="<?= e($key) ?>" accept="<?= e(implode(',', array_map(fn($ext) => '.' . $ext, $meta['exts']))) ?>">
    </div>
  <?php endforeach; ?>

  <h2>Contact &amp; business details</h2>
  <?php foreach ($fields as $key => $meta): ?>
    <div class="admin-form__row">
      <label for="f-<?= e($key) ?>"><?= e($meta['label']) ?></label>
      <?php if ($meta['type'] === 'textarea'): ?>
        <textarea id="f-<?= e($key) ?>" name="<?= e($key) ?>" rows="3"><?= e($current[$key] ?? '') ?></textarea>
      <?php elseif ($meta['type'] === 'select'): ?>
        <select id="f-<?= e($key) ?>" name="<?= e($key) ?>">
          <?php foreach ($meta['options'] as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= ($current[$key] ?? 'photo') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <input id="f-<?= e($key) ?>" type="text" name="<?= e($key) ?>" value="<?= e($current[$key] ?? '') ?>">
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <button type="submit" class="btn btn--primary">Save settings</button>
</form>
<?php include __DIR__ . '/../app/partials/admin-footer.php'; ?>
