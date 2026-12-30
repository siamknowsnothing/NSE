<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$slug = $_GET['slug'] ?? '';
$treatment = $slug ? get_treatment_by_slug((string) $slug) : null;

if (!$treatment) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $treatment['meta_title'] ?: ($treatment['name_en'] . ' | NS Ecological Services');
$metaDescription = $treatment['meta_description'] ?: $treatment['summary'];
$currentPage = 'treatments';
$whatsappSuffix = $treatment['whatsapp_prefill'] ?: $treatment['name_en'];

$faqs = get_faqs_for_treatment((int) $treatment['id']);
$canonicalPath = 'treatments/' . $treatment['slug'];
if ($treatment['og_image_path'] || $treatment['icon_path']) {
    $ogImage = $treatment['og_image_path'] ?: hero_image_path($treatment['icon_path']);
}

include __DIR__ . '/app/partials/header.php';

$serviceSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $treatment['name_en'],
    'description' => $treatment['summary'],
    'provider' => ['@id' => base_url('/') . '#organization'],
    'areaServed' => [
        ['@type' => 'City', 'name' => 'Dhaka'],
        ['@type' => 'City', 'name' => 'Chattogram'],
    ],
];
echo '<script type="application/ld+json">' . json_encode($serviceSchema, JSON_UNESCAPED_SLASHES) . '</script>';

$crumbs = [['Home', '/'], ['Treatments', 'treatments'], [$treatment['name_en'], '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';

if ($faqs) {
    echo '<script type="application/ld+json">' . json_encode(faq_schema($faqs), JSON_UNESCAPED_SLASHES) . '</script>';
}
?>

<section class="page-hero">
  <div class="container">
    <?= breadcrumb_trail($crumbs) ?>
    <p class="eyebrow"><a href="<?= e(base_url('treatments')) ?>">Treatments</a></p>
    <h1><?= e($treatment['name_en']) ?><?php if ($treatment['name_bn']): ?> <span lang="bn" class="page-hero__bn"><?= e($treatment['name_bn']) ?></span><?php endif; ?></h1>
    <p class="lede"><?= e($treatment['summary']) ?></p>
    <div class="hero__actions">
      <a class="btn btn--primary" href="#inspection">Get your free quote</a>
      <a class="btn btn--whatsapp" href="<?= e(whatsapp_url($whatsappSuffix)) ?>" target="_blank" rel="noopener">WhatsApp us</a>
    </div>
  </div>
  <div class="hero__wave-divider" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,50 C280,110 480,0 760,30 C1040,60 1200,100 1440,40 L1440,90 L0,90 Z" fill="#16A34A" opacity="0.14"></path>
    </svg>
  </div>
</section>

<section class="section">
  <div class="container page-layout">
    <article class="page-layout__main rich-text">
      <?php if ($treatment['icon_path']): ?>
        <div class="treatment-hero-photo">
          <img class="rich-text__hero-img" src="<?= e(base_url(hero_image_path($treatment['icon_path']))) ?>" width="1600" height="1200" alt="NS Ecological Services technician treating <?= e(strtolower($treatment['name_en'])) ?> on site" loading="eager">
          <?php if (!in_array($treatment['slug'], ['bird-control', 'bed-bug'], true)): ?>
            <div class="treatment-hero-photo__badge">
              <img src="<?= e(base_url($treatment['icon_path'])) ?>" width="120" height="90" alt="Close-up of a <?= e(strtolower($treatment['name_en'])) ?>" loading="lazy">
              <span>What it looks like</span>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <h2>What to look for</h2>
      <p><?= e($treatment['signs']) ?></p>

      <h2>Why it matters</h2>
      <p><?= e($treatment['description']) ?></p>

      <h2>How we treat it</h2>
      <p><?= e($treatment['how_we_treat']) ?></p>

      <?php if ($treatment['safety_note']): ?>
        <h2>Safe for your space</h2>
        <p><?= e($treatment['safety_note']) ?></p>
      <?php endif; ?>
    </article>

    <aside class="page-layout__sidebar">
      <div class="sidebar-card">
        <h2>Get your free quote</h2>
        <p>Call us anytime:</p>
        <a class="sidebar-card__phone" href="<?= e(tel_url()) ?>"><?= e(setting('phone_chattogram_2')) ?></a>
        <a class="btn btn--whatsapp btn--small" href="<?= e(whatsapp_url($whatsappSuffix)) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
      </div>
      <div class="sidebar-card">
        <h2>All treatments</h2>
        <ul>
          <?php foreach (get_treatments() as $t): ?>
            <li><a href="<?= e(base_url('treatments/' . $t['slug'])) ?>" class="<?= $t['slug'] === $treatment['slug'] ? 'is-active' : '' ?>"><?= e($t['name_en']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>

<?php if ($faqs): ?>
<section class="section faqs">
  <div class="container">
    <h2>Questions about <?= e($treatment['name_en']) ?></h2>
    <div class="faq-list">
      <?php foreach ($faqs as $faq): ?>
        <details class="faq-item">
          <summary><?= e($faq['question']) ?></summary>
          <p><?= e($faq['answer']) ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section quote-section" id="inspection">
  <div class="container quote-section__grid">
    <div class="quote-section__copy">
      <p class="eyebrow">Get In Touch</p>
      <h2>Need <?= e(strtolower($treatment['name_en'])) ?> near you?</h2>
      <p>We cover Dhaka and Chattogram. Fast, careful, and made for your space. Call us today for a free quote.</p>
    </div>
    <div class="quote-section__form">
      <?php $formId = 'treatment-quote-form'; $defaultService = 'Pest control'; include __DIR__ . '/app/partials/quote-form.php'; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
