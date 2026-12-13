<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$pageTitle = 'Style Guide (Blue & Green v2) | NS Ecological Services';
$metaDescription = '';
$metaRobots = 'noindex, nofollow';
$currentPage = '';

include __DIR__ . '/../app/partials/header.php';

$colors = [
    ['Navy', '--navy', '#082C4C'],
    ['Blue', '--blue', '#0F4C81'],
    ['Green', '--green', '#16A34A'],
    ['Green (text, AA)', '--green-text', '#15803D'],
    ['Sky', '--sky', '#F0F7FF'],
    ['Mint', '--mint', '#E6F4EA'],
    ['Teal', '--teal', '#0E5560'],
    ['WhatsApp (AA)', '--whatsapp', '#188038'],
    ['Ink', '--ink', '#16242F'],
    ['Ink soft', '--ink-soft', '#526070'],
    ['Border', '--border', '#DCE6ED'],
];
?>

<section class="section narrow-copy">
  <p class="eyebrow">Internal — admin only</p>
  <h1>Blue &amp; Green design system (v2)</h1>
  <p class="lede">Reference page for the redesign's tokens and components. Not linked from the public site; noindex.</p>
</section>

<section class="section">
  <div class="container">
    <h2>Color tokens</h2>
    <div class="style-guide__row">
      <?php foreach ($colors as [$name, $var, $hex]): ?>
        <div class="style-guide__swatch">
          <span style="background: var(<?= e($var) ?>)"></span>
          <strong><?= e($name) ?></strong>
          <code><?= e($hex) ?></code>
        </div>
      <?php endforeach; ?>
    </div>

    <h2>Type</h2>
    <p class="lede">Headings: Lora (serif). Body: Inter. Bangla: Hind Siliguri.</p>
    <h1>H1 — Cleaner Spaces, Healthier People</h1>
    <h2>H2 — Our Services</h2>
    <h3>H3 — Trained professionals</h3>
    <p>Body text in Inter. Professional pest control and industrial cleaning solutions for factories, offices, and homes across Bangladesh.</p>
    <p lang="bn" class="lede">Bangla body text নমুনা: পেশাদার পোকামাকড় নিয়ন্ত্রণ ও শিল্প পরিষ্কার সেবা।</p>

    <h2>Buttons</h2>
    <div class="style-guide__row">
      <a class="btn btn--primary" href="#">Primary</a>
      <a class="btn btn--ghost" href="#">Ghost</a>
      <a class="btn btn--whatsapp" href="#">WhatsApp</a>
    </div>

    <h2>Eyebrow + section header</h2>
    <div class="section-header">
      <div class="section-header__main">
        <p class="eyebrow">Our Services</p>
        <h2>Comprehensive cleaning and pest control solutions.</h2>
      </div>
    </div>

    <h2>Service card (premium)</h2>
    <div class="services-grid__cards services-grid__cards--premium" style="max-width: 360px;">
      <a class="service-card service-card--premium" href="#">
        <div class="service-card__media">
          <img src="<?= e(base_url('assets/img/work/sewing-floor-spray-hero.webp')) ?>" alt="" loading="lazy">
        </div>
        <div class="service-card__caption">
          <svg class="service-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><ellipse cx="12" cy="13" rx="5" ry="7"/><path d="M12 6V3M9 9l-4-2M9 13H3M9 17l-4 2M15 9l4-2M15 13h6M15 17l4 2M9.5 8c0-1.5 1-2.5 2.5-2.5s2.5 1 2.5 2.5"/></svg>
          <h3>Pest Control Services</h3>
          <p>Cockroach, rodent, termite, mosquito and other pest control.</p>
        </div>
        <span class="service-card__arrow" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </span>
      </a>
    </div>

    <h2>FAQ accordion</h2>
    <div class="faq-list" style="max-width: 560px;">
      <details class="faq-item">
        <summary>Is your treatment safe for workers, children and pets?</summary>
        <p>Yes. We use products that are safe for people, pets and food areas.</p>
      </details>
    </div>

    <h2>Breadcrumbs</h2>
    <?= breadcrumb_trail([['Home', '/'], ['Treatments', 'treatments'], ['Cockroach treatment', '']]) ?>

    <h2>Form fields</h2>
    <div style="max-width: 360px;">
      <label style="display:block; font-size:.85rem; font-weight:600; margin-bottom:6px;">Name</label>
      <input type="text" placeholder="Jamal Uddin" style="width:100%; padding:11px 14px; border:1px solid var(--border); border-radius:8px; font:inherit; margin-bottom:16px;">
    </div>

    <h2>Wave divider</h2>
    <div class="page-hero" style="padding: 24px 0 48px;">
      <div class="container"><p class="eyebrow">Sky background + wave</p></div>
      <div class="hero__wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0,50 C280,110 480,0 760,30 C1040,60 1200,100 1440,40 L1440,90 L0,90 Z" fill="#16A34A" opacity="0.14"></path>
        </svg>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../app/partials/footer.php'; ?>
