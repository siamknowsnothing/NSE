<?php
/** @var string $pageTitle */
/** @var string $metaDescription */
/** @var string $currentPage slug used to mark the active nav item: home|pest-control|treatments|cleaning-service|about|company-profile|contact */
$currentPage = $currentPage ?? '';
if (is_preview_mode()) {
    $metaRobots = 'noindex, nofollow';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<script>
(function () {
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.classList.add('js');
  }
})();
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?= e(base_url('assets/favicon.ico')) ?>" sizes="any">
<link rel="icon" href="<?= e(base_url(setting('favicon_32_path'))) ?>" type="image/png" sizes="32x32">
<link rel="icon" href="<?= e(base_url(setting('favicon_16_path'))) ?>" type="image/png" sizes="16x16">
<link rel="apple-touch-icon" href="<?= e(base_url('assets/img/apple-touch-icon.png')) ?>">
<title><?= e($pageTitle ?? setting('site_title')) ?></title>
<meta name="description" content="<?= e($metaDescription ?? '') ?>">
<?php if (!empty($metaRobots)): ?><meta name="robots" content="<?= e($metaRobots) ?>"><?php endif; ?>
<?php
$canonicalPath = $canonicalPath ?? (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$canonicalUrl = base_url(ltrim($canonicalPath, '/'));
$ogImageMeta = og_image_meta($ogImage ?? null);
$ogImageAlt = $ogImageMeta['is_default']
    ? 'NS Ecological Services — pest control and cleaning in Dhaka and Chattogram'
    : (string) ($pageTitle ?? setting('site_title'));
?>
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php if (setting('gsc_verification_code')): ?><meta name="google-site-verification" content="<?= e(setting('gsc_verification_code')) ?>"><?php endif; ?>
<?php if (!empty($preloadImage)): ?><link rel="preload" as="image" href="<?= e(base_url($preloadImage)) ?>" fetchpriority="high"><?php endif; ?>
<meta property="og:site_name" content="NS Ecological Services">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($pageTitle ?? setting('site_title')) ?>">
<meta property="og:description" content="<?= e($metaDescription ?? '') ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e(base_url($ogImageMeta['path'])) ?>">
<meta property="og:image:width" content="<?= e((string) $ogImageMeta['width']) ?>">
<meta property="og:image:height" content="<?= e((string) $ogImageMeta['height']) ?>">
<meta property="og:image:alt" content="<?= e($ogImageAlt) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle ?? setting('site_title')) ?>">
<meta name="twitter:description" content="<?= e($metaDescription ?? '') ?>">
<meta name="twitter:image" content="<?= e(base_url($ogImageMeta['path'])) ?>">
<meta name="twitter:image:alt" content="<?= e($ogImageAlt) ?>">
<link rel="preload" as="font" type="font/woff2" href="<?= e(base_url('assets/fonts/dm-serif-display-latin-400-normal.woff2')) ?>" crossorigin>
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<?php if (!empty($extraStylesheets)): foreach ($extraStylesheets as $extraHref): ?>
<link rel="stylesheet" href="<?= e(base_url($extraHref)) ?>">
<?php endforeach; endif; ?>
<script type="application/ld+json"><?= json_encode(organization_schema(), JSON_UNESCAPED_SLASHES) ?></script>
<?php $ga4Id = effective_ga4_id(); if ($ga4Id): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga4Id) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= e($ga4Id) ?>');
</script>
<?php endif; ?>
</head>
<body>

<?php if (is_preview_mode()): ?>
<div role="note" style="background:#082C4C;color:#fff;text-align:center;font:600 13px/1.6 system-ui,-apple-system,sans-serif;padding:6px 12px;">Preview: this site is not live yet.</div>
<?php endif; ?>

<a class="skip-link" href="#main">Skip to content</a>

<?php if (!empty($homeV2)): ?>
<div class="nsv2">
<header class="hdr" id="hdr">
  <div class="wrap">
    <a class="brand" href="<?= e(base_url('/')) ?>" aria-label="NS Ecological Services, home">
      <img src="<?= e(base_url(setting('logo_full_path', 'assets/img/brand/logo-full.png'))) ?>" alt="" width="76" height="72">
      <span><b>NS Ecological Services</b><small>Pest Control &amp; Cleaning Solutions</small></span>
    </a>
    <nav class="nav" aria-label="Main">
      <a class="<?= $currentPage === 'home' ? 'on' : '' ?>" href="<?= e(base_url('/')) ?>" aria-current="<?= $currentPage === 'home' ? 'page' : 'false' ?>">Home</a>
      <a class="dd" href="<?= e(base_url('pest-control')) ?>">Services</a>
      <a class="dd" href="<?= e(base_url('about')) ?>">About</a>
      <a href="<?= e(base_url('company-profile')) ?>">Company Profile</a>
      <a href="<?= e(base_url('contact')) ?>">Contact</a>
    </nav>
    <div class="hbtns">
      <a class="btn btn-out" href="<?= e(tel_url()) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><span>Call us</span></a>
      <a class="btn btn-fill" href="<?= e(whatsapp_url($whatsappSuffix ?? '')) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.2-.2-.5-.3z"/></svg>WhatsApp</a>
    </div>
    <button class="burger" id="burger" aria-expanded="false" aria-controls="mnav" aria-label="Open menu">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>
  <nav class="mnav" id="mnav" aria-label="Mobile">
    <a href="<?= e(base_url('/')) ?>" aria-current="page">Home</a>
    <a href="<?= e(base_url('pest-control')) ?>">Pest control</a>
    <a href="<?= e(base_url('treatments')) ?>">Treatments</a>
    <a href="<?= e(base_url('cleaning-service')) ?>">Cleaning</a>
    <a href="<?= e(base_url('about')) ?>">About</a>
    <a href="<?= e(base_url('company-profile')) ?>">Company Profile</a>
    <a href="<?= e(base_url('contact')) ?>">Contact</a>
    <div class="mb">
      <a class="btn btn-out" href="<?= e(tel_url()) ?>">Call us</a>
      <a class="btn btn-fill" href="<?= e(whatsapp_url($whatsappSuffix ?? '')) ?>" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </nav>
</header>
</div>
<script>
(function(){
  var hdr = document.getElementById('hdr');
  var burger = document.getElementById('burger');
  var mnav = document.getElementById('mnav');
  if (!hdr || !burger || !mnav) return;
  var onScroll = function(){ hdr.classList.toggle('scrolled', window.scrollY > 4); };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
  burger.addEventListener('click', function(){
    var open = mnav.classList.toggle('open');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  mnav.addEventListener('click', function(e){ if (e.target.tagName === 'A') { mnav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); } });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && mnav.classList.contains('open')) { mnav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); burger.focus(); }
  });
})();
</script>
<?php else: ?>
<header class="site-header" id="siteHeader">
  <div class="container site-header__inner">
    <a class="site-header__brand" href="<?= e(base_url('/')) ?>">
      <img src="<?= e(base_url(setting('logo_full_path', 'assets/img/brand/logo-full.png'))) ?>" alt="NS Ecological Services logo" width="63" height="60">
      <span class="site-header__brand-text">
        <span class="site-header__brand-name">NS Ecological Services</span>
        <span class="site-header__brand-tag">Pest Control &amp; Cleaning Solutions</span>
      </span>
    </a>

    <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="siteNav">
      <span class="sr-only">Menu</span>
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
    </button>

    <nav class="site-nav" id="siteNav">
      <ul>
        <li><a href="<?= e(base_url('/')) ?>" class="<?= $currentPage === 'home' ? 'is-active' : '' ?>">Home</a></li>
        <li class="has-submenu">
          <button class="submenu-toggle" aria-expanded="false">Services</button>
          <ul class="submenu">
            <li><a href="<?= e(base_url('pest-control')) ?>" class="<?= $currentPage === 'pest-control' ? 'is-active' : '' ?>">Pest control</a></li>
            <li><a href="<?= e(base_url('treatments')) ?>" class="<?= $currentPage === 'treatments' ? 'is-active' : '' ?>">Treatments</a></li>
            <li><a href="<?= e(base_url('cleaning-service')) ?>" class="<?= $currentPage === 'cleaning-service' ? 'is-active' : '' ?>">Cleaning service</a></li>
          </ul>
        </li>
        <li><a href="<?= e(base_url('about')) ?>" class="<?= $currentPage === 'about' ? 'is-active' : '' ?>">About</a></li>
        <li><a href="<?= e(base_url('company-profile')) ?>" class="<?= $currentPage === 'company-profile' ? 'is-active' : '' ?>">Company Profile</a></li>
        <li><a href="<?= e(base_url('contact')) ?>" class="<?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact</a></li>
      </ul>
      <div class="site-nav__actions">
        <a class="btn btn--ghost" href="<?= e(tel_url()) ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
          Call us
        </a>
        <a class="btn btn--whatsapp" href="<?= e(whatsapp_url($whatsappSuffix ?? '')) ?>" target="_blank" rel="noopener">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.7.9-.9 1-.2.2-.3.2-.6.1-1.6-.8-2.7-1.4-3.8-3.3-.1-.2 0-.4.1-.5.3-.3.6-.7.8-.9.2-.2.1-.4 0-.6-.1-.2-.7-1.7-1-2.3-.2-.6-.4-.5-.6-.5h-.5c-.2 0-.5.1-.7.3-.2.3-.9 1-.9 2.3 0 1.4 1 2.8 1.1 3 .1.2 1.9 3 4.7 4.1 2.3.9 2.8.7 3.3.6.5-.1 1.7-.7 1.9-1.4.2-.6.2-1.2.2-1.3 0-.1-.1-.2-.4-.3z"/><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l4.9-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg>
          WhatsApp
        </a>
      </div>
    </nav>
  </div>
</header>
<?php endif; ?>

<main id="main">
