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
<section class="section not-found">
  <div class="container narrow-copy">
    <h1>Page not found</h1>
    <p>The page you're looking for may have moved. Try one of these:</p>
    <ul>
      <li><a href="<?= e(base_url('/')) ?>">Home</a></li>
      <li><a href="<?= e(base_url('pest-control')) ?>">Pest control</a></li>
      <li><a href="<?= e(base_url('cleaning-service')) ?>">Cleaning service</a></li>
      <li><a href="<?= e(base_url('contact')) ?>">Contact us</a></li>
    </ul>
  </div>
</section>
<?php include __DIR__ . '/app/partials/footer.php'; ?>
