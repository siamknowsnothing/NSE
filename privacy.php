<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Privacy Policy | NS Ecological Services';
$metaDescription = 'How NS Ecological Services collects, uses and stores the information you share with us.';
$currentPage = 'privacy';
$ga4Id = effective_ga4_id();

[$pageTitle, $metaDescription, $ogImage] = seo_override('privacy', $pageTitle, $metaDescription, $ogImage ?? null);

include __DIR__ . '/app/partials/header.php';

$crumbs = [['Home', '/'], ['Privacy Policy', '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';
?>

<section class="page-hero">
  <div class="container">
    <?= breadcrumb_trail($crumbs) ?>
    <p class="eyebrow">Privacy</p>
    <h1>Privacy Policy</h1>
    <p class="lede">What we collect when you contact us, and how we use it.</p>
  </div>
  <div class="hero__wave-divider" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,50 C280,110 480,0 760,30 C1040,60 1200,100 1440,40 L1440,90 L0,90 Z" fill="#16A34A" opacity="0.14"></path>
    </svg>
  </div>
</section>

<section class="section">
  <div class="container narrow-copy rich-text">
    <h2>Information we collect</h2>
    <p>When you use the "Request a Free Site Inspection" or contact form on this website, we collect the details you enter: your name, phone number, email address (if given), the service you're asking about, your message, and your preferred date/time if you choose one. We also record the IP address the request came from, to help prevent spam.</p>

    <h2>How we use it</h2>
    <p>We use this information only to respond to your enquiry — to call, message or email you back about pest control or cleaning services. We don't sell or share your contact details with third parties.</p>

    <h2>Cookies</h2>
    <p>This website does not use advertising or tracking cookies for visitors.
      <?php if ($ga4Id): ?>
        We use Google Analytics to understand how visitors use this site (e.g. which pages are viewed). Google Analytics uses cookies for this purpose; see <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google's Privacy Policy</a> for details.
      <?php endif; ?>
    </p>

    <h2>Contact</h2>
    <p>If you have questions about this policy or want your information removed, email us at <a href="mailto:<?= e(setting('email_contact')) ?>"><?= e(setting('email_contact')) ?></a> or call <a href="<?= e(tel_url()) ?>"><?= e(setting('phone_chattogram_2')) ?></a>.</p>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
