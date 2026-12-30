<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Contact Us | NS Ecological Services';
$metaDescription = "Contact NS Ecological Services — offices in Chattogram and Dhaka, phone, WhatsApp and email.";
$currentPage = 'contact';

[$pageTitle, $metaDescription, $ogImage] = seo_override('contact', $pageTitle, $metaDescription, $ogImage ?? null);

include __DIR__ . '/app/partials/header.php';

$crumbs = [['Home', '/'], ['Contact', '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';
?>

<?php include __DIR__ . '/app/partials/flash-message.php'; ?>

<section class="page-hero">
  <div class="container">
    <?= breadcrumb_trail($crumbs) ?>
    <p class="eyebrow">Contact</p>
    <h1>Contact us</h1>
    <p class="lede">Call, WhatsApp, or send a message below — our Chattogram and Dhaka teams can help with pest control, treatments, or cleaning for your factory, office, or home.</p>
  </div>
  <div class="hero__wave-divider" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,50 C280,110 480,0 760,30 C1040,60 1200,100 1440,40 L1440,90 L0,90 Z" fill="#16A34A" opacity="0.14"></path>
    </svg>
  </div>
</section>

<section class="section">
  <div class="container offices-grid">
    <div class="office-card">
      <h2>Chattogram</h2>
      <p><?= e(setting('address_chattogram')) ?></p>
      <p><a href="<?= e(tel_url()) ?>"><?= e(setting('phone_chattogram_2')) ?></a></p>
      <p><a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener"><?= e(setting('phone_chattogram_1')) ?></a></p>
    </div>
    <div class="office-card">
      <h2>Dhaka</h2>
      <p><?= e(setting('address_dhaka')) ?></p>
      <p><a href="tel:<?= e(setting('phone_dhaka_1')) ?>"><?= e(setting('phone_dhaka_1')) ?></a></p>
      <p><a href="tel:<?= e(setting('phone_dhaka_2')) ?>"><?= e(setting('phone_dhaka_2')) ?></a></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="map-embed">
      <iframe
        title="Map to our Chattogram office"
        src="https://maps.google.com/maps?q=<?= e(rawurlencode(setting('map_embed_query'))) ?>&output=embed"
        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>

<section class="section contact-form-section">
  <div class="container narrow-copy">
    <h2>Send a message</h2>
    <p>Tell us what's going on and where you're located, and we'll get back to you with next steps.</p>
    <?php include __DIR__ . '/app/partials/contact-form.php'; ?>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
