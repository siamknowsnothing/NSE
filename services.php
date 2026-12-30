<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$service = get_service_by_slug('pest-control');
if (!$service) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $service['meta_title'] ?: 'Pest Control in Bangladesh | NS Ecological Services';
$metaDescription = $service['meta_description'] ?: $service['summary'];
$currentPage = 'pest-control';
$whatsappSuffix = 'pest control';

$treatments = get_treatments();
$faqs = get_faqs_for_service((int) $service['id']);
$canonicalPath = 'pest-control';
if ($service['og_image_path'] || $service['hero_image_path'] || $service['image_path']) {
    $ogImage = $service['og_image_path'] ?: ($service['hero_image_path'] ?: $service['image_path']);
}

include __DIR__ . '/app/partials/header.php';

echo '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $service['name'],
    'description' => $service['summary'],
    'provider' => ['@id' => base_url('/') . '#organization'],
    'areaServed' => [
        ['@type' => 'City', 'name' => 'Dhaka'],
        ['@type' => 'City', 'name' => 'Chattogram'],
    ],
], JSON_UNESCAPED_SLASHES) . '</script>';

$crumbs = [['Home', '/'], ['Pest control', '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';
?>

<?php include __DIR__ . '/app/partials/flash-message.php'; ?>

<section class="page-hero">
  <div class="container hero__inner">
    <div class="hero__copy">
      <?= breadcrumb_trail($crumbs) ?>
      <p class="eyebrow">Pest control</p>
      <h1><?= e($service['name']) ?>: protect your space for good</h1>
      <p class="lede"><?= e($service['summary']) ?></p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="#inspection">Get your free quote</a>
        <a class="btn btn--whatsapp" href="<?= e(whatsapp_url($whatsappSuffix)) ?>" target="_blank" rel="noopener">WhatsApp us</a>
      </div>
    </div>
    <?php if ($service['hero_image_path']): ?>
      <div class="hero__media">
        <div class="hero__media-frame">
          <img src="<?= e(base_url($service['hero_image_path'])) ?>" width="1600" height="1200" alt="NS Ecological Services technician fogging a garment factory sewing floor" loading="eager" fetchpriority="high">
        </div>
      </div>
    <?php endif; ?>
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
      <?php if ($service['image_path']): ?>
        <img class="rich-text__hero-img" src="<?= e(base_url($service['image_path'])) ?>" width="1600" height="900" alt="NS Ecological Services technician outdoor fogging near a client building" loading="eager">
      <?php endif; ?>
      <?= $service['description'] ?>
    </article>

    <aside class="page-layout__sidebar">
      <div class="sidebar-card">
        <h2>Get your free quote</h2>
        <p>Call us anytime:</p>
        <a class="sidebar-card__phone" href="<?= e(tel_url()) ?>"><?= e(setting('phone_chattogram_2')) ?></a>
        <a class="btn btn--whatsapp btn--small" href="<?= e(whatsapp_url($whatsappSuffix)) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
      </div>
      <div class="sidebar-card">
        <h2>All services</h2>
        <ul>
          <li><a href="<?= e(base_url('pest-control')) ?>">Pest control</a></li>
          <li><a href="<?= e(base_url('treatments')) ?>">Treatments</a></li>
          <li><a href="<?= e(base_url('cleaning-service')) ?>">Cleaning service</a></li>
        </ul>
      </div>
    </aside>
  </div>
</section>

<?php if ($treatments): ?>
<section class="section treatments-grid-section">
  <div class="container">
    <h2>Pests we treat</h2>
    <p class="section-intro">Spotted signs of one of these? See how we treat it, or book a free quote and we'll take it from there.</p>
    <div class="treatments-grid">
      <?php foreach ($treatments as $t): ?>
        <a class="treatment-chip" href="<?= e(base_url('treatments/' . $t['slug'])) ?>">
          <span class="treatment-chip__en"><?= e($t['name_en']) ?></span>
          <?php if ($t['name_bn']): ?><span class="treatment-chip__bn" lang="bn"><?= e($t['name_bn']) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($faqs): ?>
<section class="section faqs">
  <div class="container">
    <h2>Common questions</h2>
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
      <h2>Need pest control near you?</h2>
      <p>We cover Dhaka and Chattogram. Fast, careful, and made for your space. Call us today for a free quote.</p>
    </div>
    <div class="quote-section__form">
      <?php $formId = 'pest-control-quote-form'; $defaultService = 'Pest control'; include __DIR__ . '/app/partials/quote-form.php'; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
