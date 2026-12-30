<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'About Us | NS Ecological Services';
$currentPage = 'about';

$intro = get_page_section('about', 'intro');
$vision = get_page_section('about', 'vision');
$callback = get_page_section('about', 'callback');
$team = get_page_section('about', 'team');
$promise = get_page_section('about', 'promise');
$metaDescription = 'Why NS Ecological Services exists: to fix pest problems at the root, not just spray and leave. Trained teams, safe products, serving Dhaka and Chattogram.';

[$pageTitle, $metaDescription, $ogImage] = seo_override('about', $pageTitle, $metaDescription, $ogImage ?? null);

$reviews = get_reviews();

include __DIR__ . '/app/partials/header.php';

$crumbs = [['Home', '/'], ['About', '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';
?>

<?php if ($intro): ?>
<section class="page-hero">
  <div class="container hero__inner">
    <div class="hero__copy">
      <?= breadcrumb_trail($crumbs) ?>
      <p class="eyebrow"><?= e($intro['subheading']) ?></p>
      <h1><?= e($intro['heading']) ?></h1>
      <p class="lede"><?= e($intro['body']) ?></p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="#inspection">Get a free quote</a>
        <a class="btn btn--whatsapp" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp us</a>
      </div>
    </div>
    <?php if ($intro['image_path']): ?>
      <div class="hero__media">
        <div class="hero__media-frame">
          <img src="<?= e(base_url($intro['image_path'])) ?>" width="1600" height="1200" alt="Two NS Ecological Services technicians with their pest-control equipment" loading="eager" fetchpriority="high">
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
<?php endif; ?>

<?php if ($vision): ?>
<section class="section about-teaser">
  <div class="container about-teaser__grid">
    <div>
      <p class="eyebrow"><?= e($vision['subheading']) ?></p>
      <h2><?= e($vision['heading']) ?></h2>
      <p><?= e($vision['body']) ?></p>
      <a class="btn btn--primary" href="#inspection">Get a free quote</a>
    </div>
    <div class="about-teaser__points">
      <?php foreach ($vision['extra'] as $item): ?>
        <div><h3><?= e($item['heading']) ?></h3><p><?= e($item['body']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($team): ?>
<section class="section">
  <div class="container about-teaser__grid<?= $team['image_path'] ? '' : ' narrow-copy' ?>">
    <div>
      <h2><?= e($team['heading']) ?></h2>
      <p><?= e($team['body']) ?></p>
    </div>
    <?php if ($team['image_path']): ?>
      <div class="hero__media">
        <img src="<?= e(base_url($team['image_path'])) ?>" width="1600" height="1200" alt="The NS Ecological Services team on site at a garment factory client" loading="lazy">
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($callback): ?>
<section class="section quote-section" id="inspection">
  <div class="container quote-section__grid">
    <div class="quote-section__copy">
      <p class="eyebrow">Get In Touch</p>
      <h2><?= e($callback['heading']) ?></h2>
      <p><?= e($callback['body']) ?></p>
    </div>
    <div class="quote-section__form">
      <?php $formId = 'about-quote-form'; include __DIR__ . '/app/partials/quote-form.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($promise): ?>
<section class="section">
  <div class="container narrow-copy">
    <h2><?= e($promise['heading']) ?></h2>
    <p><?= e($promise['body']) ?></p>
  </div>
</section>
<?php endif; ?>

<?php if ($reviews): ?>
<section class="section reviews">
  <div class="container">
    <h2>What Bangladesh says about us</h2>
    <div class="reviews__grid">
      <?php foreach ($reviews as $review): ?>
        <figure class="review-card">
          <blockquote><p>&ldquo;<?= e($review['review_text']) ?>&rdquo;</p></blockquote>
          <figcaption>
            <span class="review-card__avatar" aria-hidden="true"><?= e(mb_substr($review['name'] ?? $review['role_location'], 0, 1)) ?></span>
            <span><?php if ($review['name']): ?><strong><?= e($review['name']) ?></strong>, <?php endif; ?><?= e($review['role_location']) ?></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
