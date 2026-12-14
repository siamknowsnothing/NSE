<?php
declare(strict_types=1);
if (!function_exists('e')) {
    require_once __DIR__ . '/app/bootstrap.php';
}
$pageTitle = 'Page Not Found | NS Ecological Services';
$metaDescription = '';
$currentPage = '';
include __DIR__ . '/app/partials/header.php';
?>
<section class="page-hero">
  <div class="container narrow-copy">
    <p class="eyebrow">404</p>
    <h1>Page not found</h1>
    <p class="lede">The page you're looking for may have moved. Try one of these instead:</p>
  </div>
  <div class="hero__wave-divider" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,50 C280,110 480,0 760,30 C1040,60 1200,100 1440,40 L1440,90 L0,90 Z" fill="#16A34A" opacity="0.14"></path>
    </svg>
  </div>
</section>

<section class="section not-found">
  <div class="container narrow-copy">
    <ul>
      <li><a href="<?= e(base_url('/')) ?>">Home</a></li>
      <li><a href="<?= e(base_url('pest-control')) ?>">Pest control</a></li>
      <li><a href="<?= e(base_url('cleaning-service')) ?>">Cleaning service</a></li>
      <li><a href="<?= e(base_url('contact')) ?>">Contact us</a></li>
    </ul>
  </div>
</section>
<?php include __DIR__ . '/app/partials/footer.php'; ?>
