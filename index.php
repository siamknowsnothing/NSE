<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Pest Control & Cleaning in Dhaka & Chattogram | NS Ecological Services';
$metaDescription = 'Pest control and professional cleaning for factories, offices and homes across Dhaka and Chattogram. Trained team, safe products, clear quotes.';
$currentPage = 'home';
$homeV2 = true;
$extraStylesheets = ['assets/css/home-v2.css'];

$hero = get_page_section('home', 'hero');
$servicesIntro = get_page_section('home', 'services_intro');
$whyUs = get_page_section('home', 'why_choose_us');
$gallery = get_page_section('home', 'gallery');
$homeFaq = get_page_section('home', 'faq');
$aboutTeaser = get_page_section('home', 'about_teaser'); // reused for the new "About" section (I) below
$howWeWork = get_page_section('home', 'how_we_work');
$ctaInspection = get_page_section('home', 'cta_inspection');
$finalCta = get_page_section('home', 'final_cta');

$heroExtra = $hero['extra'] ?? [];
$serviceCards = ($servicesIntro['extra'] ?? []) ?: [];
$finalCtaExtra = $finalCta['extra'] ?? [];

[$pageTitle, $metaDescription, $seoOgImage] = seo_override('home', $pageTitle, $metaDescription, null);

$pestControl = get_service_by_slug('pest-control');
$industrialCleaning = get_service_by_slug('factory-cleaning');
$generalCleaning = get_service_by_slug('home-cleaning');

$clients = get_clients();
$reviews = get_reviews(true);

$heroMediaType = setting('hero_media_type', 'photo');
$heroVideoMp4 = setting('hero_video_mp4_path');
$heroVideoWebm = setting('hero_video_webm_path');
$heroVideoPoster = setting('hero_video_poster_path');
$useHeroVideo = $heroMediaType === 'video' && $heroVideoMp4 && $heroVideoWebm && $heroVideoPoster;

$whatsappSuffix = '';
$officeHours = trim((string) setting('office_hours_text'));

// Admin's own SEO share image if set, else the sitewide branded default
// (assets/img/og/og-default.jpg, applied in header.php) — matching every
// other page rather than falling back to the hero photo, which isn't
// framed for a social-preview crop.
$ogImage = $seoOgImage;
$preloadImage = $useHeroVideo ? $heroVideoPoster : ($hero['image_path'] ?? null);

include __DIR__ . '/app/partials/header.php';
?>

<?php include __DIR__ . '/app/partials/flash-message.php'; ?>

<?php if ($hero): ?>
<!-- B+C. Hero + Services — ported 1:1 from design-ref/index.html, scoped under
     .nsv2 (assets/css/home-v2.css) so it can never collide with .hero/.btn/.card
     rules elsewhere in style.css. Text/image/link values are CMS-driven; markup,
     classes and SVG path data match the reference exactly. -->
<div class="nsv2">
<section class="hero" aria-labelledby="hero-h">
  <svg class="contours" viewBox="0 0 1536 515" preserveAspectRatio="none" aria-hidden="true">
    <g fill="none" stroke="#C9DDF0" stroke-width="1">
      <path d="M-20 70 C 200 30, 360 120, 560 80 S 900 20, 1100 60"/>
      <path d="M-20 160 C 180 120, 380 210, 600 170 S 880 110, 1020 150"/>
      <path d="M-20 260 C 220 220, 420 300, 620 260 S 860 210, 960 240"/>
      <path d="M-20 360 C 160 330, 380 400, 600 360 S 820 320, 900 350"/>
    </g>
    <path d="M0 470 C 230 430, 520 500, 880 515 L0 515 Z" fill="#DDF0E4" opacity=".8"/>
  </svg>

  <?php $heroAlt = 'NS Ecological Services technician spraying a garment factory sewing floor'; ?>
  <svg class="art" viewBox="700 0 836 515" preserveAspectRatio="xMinYMid slice" role="img" aria-label="<?= e($heroAlt) ?>">
    <defs>
      <clipPath id="heroClip">
        <path d="M1150 0 C 985 55, 850 170, 832 300 C 818 400, 880 480, 985 515 L1536 515 L1536 0 Z"/>
      </clipPath>
      <linearGradient id="sw1" x1="0" y1="1" x2="1" y2="0">
        <stop offset="0" stop-color="#16A34A"/><stop offset=".55" stop-color="#3CC164"/><stop offset="1" stop-color="#9BE7A9"/>
      </linearGradient>
      <linearGradient id="sw2" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="#22B04F"/><stop offset="1" stop-color="#7DDC8F"/>
      </linearGradient>
      <linearGradient id="feather" x1="0" x2="1">
        <stop offset="0" stop-color="#EAF4FD" stop-opacity=".85"/><stop offset=".16" stop-color="#EAF4FD" stop-opacity="0"/>
      </linearGradient>
    </defs>
    <g clip-path="url(#heroClip)"><g class="photo-in">
      <image href="<?= e(base_url($hero['image_path'])) ?>" x="760" y="-30" width="900" height="600" preserveAspectRatio="xMidYMid slice"/>
      <rect x="800" y="0" width="420" height="515" fill="url(#feather)"/>
    </g></g>
    <path d="M1132 0 L1192 0 C 1020 55, 892 165, 852 300 C 870 180, 970 66, 1132 0 Z" fill="url(#sw2)"/>
    <g class="swoosh">
      <path d="M930 515 C 1120 512, 1330 440, 1536 268 L1536 352 C 1370 470, 1180 515, 1010 515 Z" fill="url(#sw1)"/>
      <path d="M965 515 C 1170 512, 1380 450, 1536 360 L1536 515 Z" fill="#C8F2D2" opacity=".92"/>
    </g>
  </svg>

  <div class="wrap">
    <div class="hero-copy">
      <p class="eyebrow"><?= e($hero['subheading']) ?></p>
      <h1 id="hero-h"><?php if ($hero['heading'] === 'Cleaner Spaces, Healthier People'): ?>Cleaner Spaces,<br>Healthier People<?php else: ?><?= e($hero['heading']) ?><?php endif; ?></h1>
      <p class="lead"><?= e($hero['body']) ?></p>
      <div class="ctas">
        <a class="btn btn-fill" href="#inspection"><?= e($heroExtra['cta_primary'] ?? 'Request a Free Inspection') ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a class="btn btn-out" href="#services"><?= e($heroExtra['cta_secondary'] ?? 'Explore Services') ?></a>
      </div>
      <ul class="trust">
        <?php if ($clients): ?>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round" aria-hidden="true"><path d="M5 42V22l10 7v-7l10 7v-7l10 7V8h6v34z"/><path d="M12 36h4M21 36h4M30 36h4"/></svg><div><b><?= count($clients) ?>+</b><span><?= e($heroExtra['trust_factories_label'] ?? 'Factories Served') ?></span></div></li>
        <?php endif; ?>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M24 4 7 10v12c0 11 7.3 18.5 17 22 9.7-3.5 17-11 17-22V10z"/><path d="m16 24 6 6 11-12"/></svg><div><b class="sm"><?= nl2br(e($heroExtra['trust_license_label'] ?? "Government-\nApproved Licence")) ?></b></div></li>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round" aria-hidden="true"><path d="M24 44s14-13 14-24a14 14 0 0 0-28 0c0 11 14 24 14 24z"/><circle cx="24" cy="20" r="5"/></svg><div><b class="sm"><?= nl2br(e($heroExtra['trust_coverage_label'] ?? "Dhaka &\nChattogram")) ?></b></div></li>
      </ul>
    </div>
  </div>

  <div class="m-art">
    <svg class="tab" viewBox="0 0 900 430" role="img" aria-label="<?= e($heroAlt) ?>" style="display:block;width:100%;height:auto">
      <defs><clipPath id="tClip"><path d="M0 70 C 260 0, 600 -10, 900 46 L900 430 L0 430 Z"/></clipPath>
      <linearGradient id="tsw" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#16A34A"/><stop offset="1" stop-color="#9BE7A9"/></linearGradient></defs>
      <image href="<?= e(base_url($hero['image_path'])) ?>" x="0" y="0" width="900" height="430" preserveAspectRatio="xMidYMid slice" clip-path="url(#tClip)"/>
      <path d="M0 430 C 330 424, 680 380, 900 290 L900 340 C 690 420, 360 430, 90 430 Z" fill="url(#tsw)"/>
      <path d="M150 430 C 450 426, 740 390, 900 350 L900 430 Z" fill="#C8F2D2"/>
    </svg>
    <svg class="mob" viewBox="0 0 390 300" role="img" aria-label="<?= e($heroAlt) ?>" style="display:block;width:100%;height:auto">
      <defs><clipPath id="mClip"><path d="M0 40 C 120 0, 260 0, 390 28 L390 300 L0 300 Z"/></clipPath>
      <linearGradient id="msw" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#16A34A"/><stop offset="1" stop-color="#9BE7A9"/></linearGradient></defs>
      <image href="<?= e(base_url($hero['image_path'])) ?>" x="0" y="0" width="390" height="300" preserveAspectRatio="xMidYMid slice" clip-path="url(#mClip)"/>
      <path d="M0 300 C 140 296, 290 266, 390 214 L390 246 C 290 290, 150 300, 40 300 Z" fill="url(#msw)"/>
      <path d="M60 300 C 190 298, 320 272, 390 250 L390 300 Z" fill="#C8F2D2"/>
    </svg>
  </div>
</section>

<?php if ($servicesIntro && $pestControl): ?>
<section class="svc" id="services" aria-labelledby="svc-h">
  <div class="wrap">
    <div class="svc-head">
      <div><p class="eyebrow">Our Services</p><h2 id="svc-h"><?php if ($servicesIntro['heading'] === 'Our services'): ?>Comprehensive cleaning and pest control solutions.<?php else: ?><?= e($servicesIntro['heading']) ?><?php endif; ?></h2></div>
      <span class="div" aria-hidden="true"></span>
      <p><?= e($servicesIntro['body'] ?: 'We provide reliable, safe and eco-friendly services to keep your spaces clean, healthy and pest-free.') ?></p>
    </div>
    <?php
      // Card title/subtitle/image/link are CMS-driven (Admin → Home → services_intro,
      // "Repeatable items" JSON); each card's icon stays fixed by position.
      $svcCardDefaults = [
          ['title' => 'Pest Control Services', 'subtitle' => 'Safe and effective pest management for long-term protection.', 'image' => 'assets/img/home-v2/fogging-sewing-floor-jinnat-apparels-lg.webp', 'alt' => 'Technician fogging a garment factory floor', 'link' => 'pest-control'],
          ['title' => 'Industrial Cleaning', 'subtitle' => 'Professional cleaning for factories, offices and large facilities.', 'image' => 'assets/img/home-v2/spraying-industrial-dryers-laundry-lg.webp', 'alt' => 'Technician treating industrial machinery on a factory floor', 'link' => 'cleaning-service#factory-cleaning'],
          ['title' => 'General Cleaning', 'subtitle' => 'Reliable and hygienic cleaning for homes and workplaces.', 'image' => 'assets/img/home-v2/washroom-drain-spraying-lg.webp', 'alt' => 'Technician cleaning and treating a washroom', 'link' => 'cleaning-service'],
      ];
      $svcCardIcons = [
          '<svg class="ic" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><ellipse cx="20" cy="23" rx="7" ry="10"/><circle cx="20" cy="11" r="4"/><path d="M13 19H6M13 26H6M14 32l-5 4M27 19h7M27 26h7M26 32l5 4M17 8l-3-4M23 8l3-4M20 15v18"/></svg>',
          '<svg class="ic" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M27 4 17 20M12 20h12l2 4-4 12H8l2-12z"/><path d="M14 28v6M18 28v6M31 10l3-1M32 15h3M30 20l3 2"/></svg>',
          '<svg class="ic" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 20 6l15 13"/><path d="M9 16v18h22V16"/><path d="M17 34v-9h6v9"/></svg>',
      ];
    ?>
    <div class="cards">
      <?php foreach ($svcCardDefaults as $i => $default): $card = $serviceCards[$i] ?? $default; ?>
      <article class="card">
        <div class="ph"><img src="<?= e(base_url($card['image'] ?? $default['image'])) ?>" alt="<?= e($card['alt'] ?? $default['alt']) ?>" loading="lazy" width="1600" height="1200"></div>
        <div class="cap">
          <?= $svcCardIcons[$i] ?>
          <div><h3><a class="stretch" href="<?= e(base_url($card['link'] ?? $default['link'])) ?>"><?= e($card['title'] ?? $default['title']) ?></a></h3><p><?= e($card['subtitle'] ?? $default['subtitle']) ?></p></div>
          <span class="go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
</div>
<?php endif; ?>

<?php if ($clients): ?>
<!-- D. Trusted-by strip -->
<section class="section trusted-by section-wave section-wave--to-white">
  <div class="container">
    <p class="eyebrow eyebrow--center">Trusted By</p>
    <h2><?= count($clients) ?>+ garment &amp; textile factories trust us</h2>
  </div>
  <div class="clients-marquee" aria-hidden="true">
    <div class="clients-marquee__track">
      <?php foreach (array_merge($clients, $clients) as $client): ?>
        <span><?= e($client['name']) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="container">
    <a class="link-more" href="<?= e(base_url('company-profile')) ?>">See all our clients</a>
  </div>
</section>
<?php endif; ?>

<?php if ($whyUs): ?>
<!-- E. Why Choose Us -->
<section class="section why-us">
  <div class="container why-us__grid">
    <div class="why-us__photo">
      <img src="<?= e(base_url('assets/img/work/equipment-team-lg.webp')) ?>" width="1200" height="1600" alt="Two NS Ecological Services technicians with their full pest control equipment kit" loading="lazy">
    </div>
    <div>
      <p class="eyebrow">Why Choose Us</p>
      <h2><?= e($whyUs['heading']) ?></h2>
      <div class="why-us__points">
        <div class="why-us__point">
          <svg class="why-us__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 21c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>
          <div><h3>Trained, uniformed professionals</h3></div>
        </div>
        <div class="why-us__point">
          <svg class="why-us__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2 4 5v6c0 5 3.5 8.5 8 11 4.5-2.5 8-6 8-11V5l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
          <div><h3>Safe and effective methods</h3><p>Safe for people, pets and food areas.</p></div>
        </div>
        <div class="why-us__point">
          <svg class="why-us__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21V9l6-4 6 4v12"/><path d="M15 21V11l6-3v13"/><path d="M9 9h.01M9 13h.01M9 17h.01"/></svg>
          <div><h3>Industrial experience</h3><p>Garment &amp; textile factories.</p></div>
        </div>
        <div class="why-us__point">
          <svg class="why-us__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v3m0 12v3M5 8l2.5 1.5M16.5 14.5 19 16M5 16l2.5-1.5M16.5 9.5 19 8"/><circle cx="12" cy="12" r="4"/></svg>
          <div><h3>Clear, transparent pricing</h3><p>A quote before we start.</p></div>
        </div>
        <div class="why-us__point">
          <svg class="why-us__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 12a9 9 0 0 1 15.3-6.4L21 8M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.3 6.4L3 16M3 21v-5h5"/></svg>
          <div><h3>Reliable service and follow-up</h3><p>If the problem comes back, so do we.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- F. How We Work -->
<section class="section how-we-work">
  <div class="container">
    <div class="section-header">
      <div class="section-header__main">
        <p class="eyebrow">How We Work</p>
        <h2><?= e($howWeWork['heading'] ?? 'Inspect, plan, treat, prevent') ?></h2>
      </div>
    </div>
    <div class="how-we-work__grid">
      <figure class="how-we-work__figure">
        <div data-hairline-mount="skitter"></div>
        <figcaption><?= e($howWeWork['body'] ?? 'What a pest does when we show up.') ?></figcaption>
      </figure>
      <div class="how-we-work__list">
        <?php
          $stepsDefault = [
              ['title' => 'Inspect', 'body' => 'We visit your space and check for signs of pests, entry points, and risk areas.'],
              ['title' => 'Plan', 'body' => 'We explain what we found and give you a clear plan and price.'],
              ['title' => 'Treat', 'body' => 'Our trained team carries out the treatment with safe, targeted methods.'],
              ['title' => 'Prevent', 'body' => 'We share simple tips and book a follow-up so the problem does not return.'],
          ];
          $steps = ($howWeWork['extra'] ?? []) ?: $stepsDefault;
        ?>
        <?php foreach ($steps as $i => $step): ?>
        <div class="how-we-work__step">
          <span class="how-we-work__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <div><h3><?= e($step['title']) ?></h3><p><?= e($step['body']) ?></p></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<script src="<?= e(base_url('assets/js/vendor/hairline-kernel.js')) ?>"></script>
<script type="module" src="<?= e(base_url('assets/js/vendor/hairline-mount.js')) ?>"></script>
<script type="module" src="<?= e(base_url('assets/js/vendor/hairline-skitter.js')) ?>"></script>

<?php if ($gallery && $gallery['extra']):
  $workItems = $gallery['extra'];
  $videoTile = [
    'image' => 'assets/video/warehouse-fogging-tile-poster.webp',
    'alt' => 'NS Ecological Services technician fogging a warehouse aisle',
    'caption' => 'Fogging a warehouse aisle (video)',
  ];
?>
<!-- G. Our Work / Projects -->
<section class="section gallery-section gallery-section--our-work" aria-label="<?= e($gallery['heading']) ?>">
  <div class="container">
    <div class="section-header">
      <div class="section-header__main">
        <p class="eyebrow">Our Work</p>
        <h2><?= e($gallery['heading']) ?></h2>
      </div>
      <div class="section-header__aside"><p><?= e($gallery['body']) ?></p></div>
    </div>
    <div class="gallery-grid">
      <?php foreach ($workItems as $i => $item): ?>
        <button type="button" class="gallery-grid__item" data-gallery-index="<?= $i ?>" aria-label="View larger photo: <?= e($item['caption']) ?>">
          <img src="<?= e(base_url($item['image'])) ?>" alt="<?= e($item['alt']) ?>" width="800" height="600" loading="lazy">
          <span class="gallery-grid__caption"><?= e($item['caption']) ?></span>
        </button>
      <?php endforeach; ?>
      <div class="gallery-grid__item">
        <video muted loop playsinline preload="none" poster="<?= e(base_url($videoTile['image'])) ?>" aria-label="<?= e($videoTile['alt']) ?>" data-work-tile-video data-src-mp4="<?= e(base_url('assets/video/warehouse-fogging-tile.mp4')) ?>" data-src-webm="<?= e(base_url('assets/video/warehouse-fogging-tile.webm')) ?>"></video>
        <span class="gallery-grid__caption">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
          <?= e($videoTile['caption']) ?>
        </span>
      </div>
    </div>
    <?php if (setting('facebook_url')): ?>
      <p class="services-more-link"><a href="<?= e(setting('facebook_url')) ?>" target="_blank" rel="noopener">See more on Facebook &rarr;</a></p>
    <?php endif; ?>
  </div>

  <div class="lightbox" id="workLightbox" role="dialog" aria-modal="true" aria-label="Photo viewer" hidden>
    <button type="button" class="lightbox__close" data-lightbox-close aria-label="Close photo viewer">&times;</button>
    <button type="button" class="lightbox__nav lightbox__nav--prev" data-lightbox-prev aria-label="Previous photo">&#8249;</button>
    <img class="lightbox__image" src="" alt="" width="1600" height="1200">
    <p class="lightbox__caption"></p>
    <button type="button" class="lightbox__nav lightbox__nav--next" data-lightbox-next aria-label="Next photo">&#8250;</button>
  </div>
  <script type="application/json" id="workGalleryData"><?= json_encode(array_map(static function (array $item): array {
      return [
          'src' => base_url(str_replace('-md.webp', '-lg.webp', $item['image'])),
          'alt' => $item['alt'],
          'caption' => $item['caption'],
      ];
  }, $workItems), JSON_UNESCAPED_SLASHES) ?></script>
</section>
<?php endif; ?>

<?php if ($reviews): ?>
<!-- H. What clients say -->
<section class="section reviews">
  <div class="container">
    <p class="eyebrow">Testimonials</p>
    <h2>What clients say</h2>
    <p class="section-intro">Real feedback from clients who trust NS Ecological Services for their pest control and cleaning needs.</p>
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

<?php if ($aboutTeaser): ?>
<!-- I. About / Company intro -->
<section class="section about-teaser">
  <div class="container about-teaser__grid">
    <div class="why-us__photo why-us__photo--wide">
      <img src="<?= e(base_url('assets/img/work/team-group-lg.webp')) ?>" width="1600" height="1200" alt="The NS Ecological Services team on site at a garment factory client" loading="lazy">
    </div>
    <div>
      <p class="eyebrow">About Us</p>
      <h2><?= e($aboutTeaser['heading']) ?></h2>
      <p><?= e($aboutTeaser['body']) ?></p>
      <div class="profile-badges">
        <span class="profile-badge">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 4 5v6c0 5 3.5 8.5 8 11 4.5-2.5 8-6 8-11V5l-8-3Z"/></svg>
          <?= e(setting('badge_approved_text')) ?>
        </span>
        <span class="profile-badge">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/></svg>
          <?= e(setting('badge_license_text')) ?>
        </span>
      </div>
      <p class="about-teaser__proprietor"><strong><?= e(setting('proprietor_name')) ?></strong><span>Proprietor, NS Ecological Services</span></p>
      <div class="hero__actions">
        <a class="btn btn--ghost" href="<?= e(base_url('company-profile')) ?>">Company Profile</a>
        <?php if (setting('profile_pdf_path')): ?>
          <a class="btn btn--ghost" href="<?= e(base_url(setting('profile_pdf_path'))) ?>" target="_blank" rel="noopener">Download PDF</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($homeFaq && $homeFaq['extra']): ?>
<!-- J. FAQ -->
<section class="section faq-section" id="faq">
  <div class="container">
    <p class="eyebrow">FAQ</p>
    <h2><?= e($homeFaq['heading']) ?></h2>
    <div class="faq-list">
      <?php foreach ($homeFaq['extra'] as $faq): ?>
        <details class="faq-item">
          <summary><?= e($faq['question']) ?></summary>
          <p><?= e($faq['answer']) ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script type="application/ld+json"><?= json_encode(faq_schema($homeFaq['extra']), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>

<!-- K. Request a Free Site Inspection -->
<section class="section quote-section section-wave section-wave--to-green" id="inspection">
  <div class="container quote-section__grid">
    <div class="quote-section__copy">
      <p class="eyebrow">Get In Touch</p>
      <h2><?= e($ctaInspection['heading'] ?? 'Request a Free Site Inspection') ?></h2>
      <p><?= e($ctaInspection['body'] ?? "Tell us about your space and we'll get back to you with a clear quote.") ?></p>
      <p class="quote-section__callline">Call us anytime: <a href="<?= e(tel_url()) ?>"><?= e(setting('phone_chattogram_2')) ?></a></p>

      <div class="quote-section__whatsapp-card">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.7.9-.9 1-.2.2-.3.2-.6.1-1.6-.8-2.7-1.4-3.8-3.3-.1-.2 0-.4.1-.5.3-.3.6-.7.8-.9.2-.2.1-.4 0-.6-.1-.2-.7-1.7-1-2.3-.2-.6-.4-.5-.6-.5h-.5c-.2 0-.5.1-.7.3-.2.3-.9 1-.9 2.3 0 1.4 1 2.8 1.1 3 .1.2 1.9 3 4.7 4.1 2.3.9 2.8.7 3.3.6.5-.1 1.7-.7 1.9-1.4.2-.6.2-1.2.2-1.3 0-.1-.1-.2-.4-.3z"/><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l4.9-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg>
        <div>
          <h3>Prefer WhatsApp?</h3>
          <p>Chat with us for a quick reply.</p>
          <a class="btn btn--whatsapp btn--small" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
      </div>
      <?php if ($officeHours): ?>
        <p class="quote-section__hours">Office hours: <?= e($officeHours) ?></p>
      <?php endif; ?>
    </div>
    <div class="quote-section__form">
      <?php $formId = 'home-quote-form'; include __DIR__ . '/app/partials/quote-form.php'; ?>
    </div>
  </div>
</section>

<section class="section final-cta">
  <div class="container final-cta__inner">
    <h2><?= e($finalCta['heading'] ?? 'Ready for a pest-free, spotless space?') ?></h2>
    <div class="final-cta__actions">
      <a class="btn btn--primary" href="#inspection"><?= e($finalCtaExtra['btn_primary'] ?? 'Get a free quote') ?></a>
      <a class="btn btn--whatsapp" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener"><?= e($finalCtaExtra['btn_whatsapp'] ?? 'WhatsApp us') ?></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
