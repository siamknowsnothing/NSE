<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$service = get_service_by_slug('cleaning-service');
if (!$service) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $service['meta_title'] ?: 'Professional Cleaning Services in Bangladesh | NS Ecological Services';
$metaDescription = $service['meta_description'] ?: $service['summary'];
$currentPage = 'cleaning-service';
$whatsappSuffix = 'cleaning service';

$subServices = get_services_by_category('cleaning', 'cleaning-service');
$faqs = get_faqs_for_service((int) $service['id']);
$canonicalPath = 'cleaning-service';
if ($service['og_image_path'] || $service['image_path']) {
    $ogImage = $service['og_image_path'] ?: $service['image_path'];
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

$crumbs = [['Home', '/'], ['Cleaning service', '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';
?>

<?php include __DIR__ . '/app/partials/flash-message.php'; ?>

<section class="page-hero">
  <div class="container">
    <?= breadcrumb_trail($crumbs) ?>
    <p class="eyebrow">Cleaning service</p>
    <h1>Professional cleaning services in Bangladesh</h1>
    <p class="lede"><?= e($service['summary']) ?></p>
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

<section class="section rich-text-section">
  <div class="container rich-text">
    <?php if ($service['image_path']): ?>
      <img class="rich-text__hero-img" src="<?= e(base_url($service['image_path'])) ?>" width="1600" height="900" alt="NS Ecological Services cleaning team at work" loading="eager">
    <?php endif; ?>
    <?= $service['description'] ?>
  </div>
</section>

<?php if ($subServices): ?>
<section class="section cleaning-services-grid">
  <div class="container">
    <div class="section-header">
      <div class="section-header__main">
        <p class="eyebrow">What We Clean</p>
        <h2>Our cleaning services</h2>
      </div>
    </div>
    <div class="services-grid__cards services-grid__cards--premium">
      <?php foreach ($subServices as $sub): ?>
        <div class="service-card service-card--premium service-card--no-arrow" id="<?= e($sub['slug']) ?>">
          <?php if ($sub['image_path']): ?>
            <div class="service-card__media"><img src="<?= e(base_url($sub['image_path'])) ?>" width="800" height="600" alt="<?= e($sub['name']) ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="service-card__caption">
            <h3><?= e($sub['name']) ?></h3>
            <p><?= e($sub['summary']) ?></p>
          </div>
        </div>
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
      <h2>Need cleaning near you?</h2>
      <p>We cover Dhaka and Chattogram. Fast, careful, and made for your space. Call us today for a free quote.</p>
    </div>
    <div class="quote-section__form">
      <?php $formId = 'cleaning-quote-form'; $defaultService = 'Factory/industrial cleaning'; include __DIR__ . '/app/partials/quote-form.php'; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
