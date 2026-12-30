<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Pest Treatments | NS Ecological Services';
$metaDescription = 'Every pest treatment we offer, from cockroaches and termites to fumigation, with signs, risks and how we treat each one.';
$currentPage = 'treatments';

[$pageTitle, $metaDescription, $ogImage] = seo_override('treatments', $pageTitle, $metaDescription, $ogImage ?? null);

$treatments = get_treatments();
$canonicalPath = 'treatments';

include __DIR__ . '/app/partials/header.php';

$crumbs = [['Home', '/'], ['Treatments', '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';
?>

<section class="page-hero">
  <div class="container">
    <?= breadcrumb_trail($crumbs) ?>
    <p class="eyebrow">Services &rsaquo; Treatments</p>
    <h1>Pest treatments for factories, offices and homes</h1>
    <p class="lede">Every pest we treat, with the signs to look for and how NS Ecological Services deals with it — in plain language, in English and Bangla.</p>
    <div class="hero__actions">
      <a class="btn btn--primary" href="#inspection">Get your free quote</a>
      <a class="btn btn--whatsapp" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp us</a>
    </div>
  </div>
  <div class="hero__wave-divider" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,50 C280,110 480,0 760,30 C1040,60 1200,100 1440,40 L1440,90 L0,90 Z" fill="#16A34A" opacity="0.14"></path>
    </svg>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="treatments-index-grid">
      <?php foreach ($treatments as $t): ?>
        <a class="treatment-card" href="<?= e(base_url('treatments/' . $t['slug'])) ?>">
          <?php if ($t['icon_path']): ?>
            <div class="treatment-card__media">
              <img src="<?= e(base_url(hero_image_path($t['icon_path']))) ?>" width="800" height="600" alt="NS Ecological Services technician treating <?= e(strtolower($t['name_en'])) ?>" loading="lazy">
              <?php if (!in_array($t['slug'], ['bird-control', 'bed-bug'], true)): ?>
                <div class="treatment-card__badge">
                  <img src="<?= e(base_url($t['icon_path'])) ?>" alt="" loading="lazy">
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <div class="treatment-card__body">
            <?php if ($t['name_bn']): ?><span lang="bn" class="treatment-card__bn-pill"><?= e($t['name_bn']) ?></span><?php endif; ?>
            <h2><?= e($t['name_en']) ?></h2>
            <p><?= e($t['summary']) ?></p>
            <span class="link-more">See treatment &rarr;</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section quote-section" id="inspection">
  <div class="container quote-section__grid">
    <div class="quote-section__copy">
      <p class="eyebrow">Get In Touch</p>
      <h2>Not sure which treatment you need?</h2>
      <p>Tell us what you're seeing and we'll recommend the right plan — no charge for the inspection quote.</p>
    </div>
    <div class="quote-section__form">
      <?php $formId = 'treatments-quote-form'; include __DIR__ . '/app/partials/quote-form.php'; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
