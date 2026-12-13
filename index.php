<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'NS Ecological Services — Pest Control & Cleaning in Dhaka & Chattogram, Bangladesh';
$metaDescription = 'Pest control and professional cleaning for factories, offices and homes across Dhaka and Chattogram. Trained team, safe products, clear quotes.';
$currentPage = 'home';

$hero = get_page_section('home', 'hero');
$servicesIntro = get_page_section('home', 'services_intro');
$whyUs = get_page_section('home', 'why_choose_us');
$gallery = get_page_section('home', 'gallery');
$homeFaq = get_page_section('home', 'faq');
$aboutTeaser = get_page_section('home', 'about_teaser'); // reused for the new "About" section (I) below

$pestControl = get_service_by_slug('pest-control');
$industrialCleaning = get_service_by_slug('factory-cleaning');
$generalCleaning = get_service_by_slug('home-cleaning');

$clients = get_clients();
$reviews = get_reviews(true);
$avgRating = $reviews ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) : null;

$heroMediaType = setting('hero_media_type', 'photo');
$heroVideoMp4 = setting('hero_video_mp4_path');
$heroVideoWebm = setting('hero_video_webm_path');
$heroVideoPoster = setting('hero_video_poster_path');
$useHeroVideo = $heroMediaType === 'video' && $heroVideoMp4 && $heroVideoWebm && $heroVideoPoster;

$whatsappSuffix = '';
$officeHours = trim((string) setting('office_hours_text'));

$ogImage = $useHeroVideo ? $heroVideoPoster : ($hero['image_path'] ?? 'assets/img/work/sewing-floor-spray-og.webp');
$preloadImage = $useHeroVideo ? $heroVideoPoster : ($hero['image_path'] ?? null);

include __DIR__ . '/app/partials/header.php';
?>

<?php include __DIR__ . '/app/partials/flash-message.php'; ?>

<?php if ($hero): ?>
<!-- B. Hero -->
<section class="hero">
  <div class="hero__texture" aria-hidden="true">
    <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <pattern id="contour" width="120" height="120" patternUnits="userSpaceOnUse">
          <path d="M0,60 Q30,0 60,60 T120,60" fill="none" stroke="#0F4C81" stroke-width="1" opacity="0.06"></path>
          <path d="M0,100 Q30,40 60,100 T120,100" fill="none" stroke="#16A34A" stroke-width="1" opacity="0.05"></path>
        </pattern>
      </defs>
      <rect width="100%" height="100%" fill="url(#contour)"></rect>
    </svg>
  </div>

  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
      <clipPath id="heroClip" clipPathUnits="userSpaceOnUse">
        <path d="M1150 0 C 905 120, 770 330, 810 540 L 1536 540 L 1536 0 Z"/>
      </clipPath>
      <clipPath id="heroClipBB" clipPathUnits="objectBoundingBox">
        <path d="M0.7487 0 C 0.5892 0.2222, 0.5013 0.6111, 0.5273 1 L 1 1 L 1 0 Z"/>
      </clipPath>
      <linearGradient id="swoosh" x1="0" y1="1" x2="1" y2="0">
        <stop offset="0" stop-color="#16A34A"/>
        <stop offset="1" stop-color="#86EFAC"/>
      </linearGradient>
    </defs>
  </svg>

  <div class="container hero__inner">
    <div class="hero__copy">
      <p class="eyebrow"><?= e($hero['subheading']) ?></p>
      <h1><?= e($hero['heading']) ?></h1>
      <p class="lede"><?= e($hero['body']) ?></p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="#inspection">Request a Free Inspection &rarr;</a>
        <a class="btn btn--ghost" href="#services">Explore Services</a>
      </div>
      <div class="hero__trust-row">
        <?php if ($clients): ?>
          <div class="hero__trust-item">
            <svg class="hero__trust-icon" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21V9l6-4 6 4v12"/><path d="M15 21V11l6-3v13"/><path d="M9 9h.01M9 13h.01M9 17h.01"/></svg>
            <div><strong><?= count($clients) ?>+</strong><span>Factories Served</span></div>
          </div>
        <?php endif; ?>
        <?php if ($avgRating): ?>
          <div class="hero__trust-item">
            <svg class="hero__trust-icon" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 2 2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2Z"/></svg>
            <div><strong><?= e(number_format($avgRating, 1)) ?>&#9733;</strong><span>Client Reviews</span></div>
          </div>
        <?php endif; ?>
        <div class="hero__trust-item">
          <svg class="hero__trust-icon" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2 4 5v6c0 5 3.5 8.5 8 11 4.5-2.5 8-6 8-11V5l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
          <div><a href="<?= e(base_url('company-profile')) ?>"><strong>Government-Approved</strong><span>Licence</span></a></div>
        </div>
      </div>
    </div>
  </div>

  <?php $heroAlt = 'NS Ecological Services technician spraying along a garment factory sewing floor'; ?>
  <div class="hero__media">
    <svg class="hero__swoosh" viewBox="0 0 1536 540" preserveAspectRatio="xMaxYMid meet" xmlns="http://www.w3.org/2000/svg"<?= $useHeroVideo ? ' aria-hidden="true"' : ' role="img" aria-label="' . e($heroAlt) . '"' ?>>
      <?php if (!$useHeroVideo): ?>
        <image href="<?= e(base_url($hero['image_path'])) ?>" x="700" y="0" width="836" height="540" preserveAspectRatio="xMidYMid slice" clip-path="url(#heroClip)"></image>
      <?php endif; ?>
      <path d="M1162 0 C 915 124, 782 334, 822 540" fill="none" stroke="#16A34A" stroke-width="2" opacity=".55"></path>
      <path d="M900 540 C 1120 520, 1340 450, 1536 300 L 1536 380 C 1370 480, 1160 540, 980 540 Z" fill="url(#swoosh)"></path>
      <path d="M1000 540 C 1220 530, 1400 480, 1536 410 L 1536 540 Z" fill="#BBF7D0" opacity=".9"></path>
      <path d="M0 500 C 250 470, 520 520, 860 540 L 0 540 Z" fill="#E6F4EA"></path>
    </svg>
    <?php if ($useHeroVideo): ?>
      <div class="hero__video-wrap">
        <video id="heroVideo" muted loop playsinline preload="none" poster="<?= e(base_url($heroVideoPoster)) ?>" aria-label="NS Ecological Services technician fogging a warehouse aisle">
          <source data-src="<?= e(base_url($heroVideoWebm)) ?>" type="video/webm">
          <source data-src="<?= e(base_url($heroVideoMp4)) ?>" type="video/mp4">
        </video>
        <button type="button" class="hero__video-toggle" aria-label="Play video"></button>
        <button type="button" class="hero__video-tap" aria-label="Play video">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="rgba(8,44,76,.55)"/><path d="M10 8.5v7l6-3.5-6-3.5Z" fill="#fff"/></svg>
        </button>
      </div>
    <?php endif; ?>
  </div>

  <div class="hero__media--mobile">
    <div class="hero__media-mobile-frame">
      <?php if ($useHeroVideo): ?>
        <video id="heroVideoMobile" muted loop playsinline preload="none" poster="<?= e(base_url($heroVideoPoster)) ?>" aria-label="NS Ecological Services technician fogging a warehouse aisle">
          <source data-src="<?= e(base_url($heroVideoWebm)) ?>" type="video/webm">
          <source data-src="<?= e(base_url($heroVideoMp4)) ?>" type="video/mp4">
        </video>
        <button type="button" class="hero__video-toggle" aria-label="Play video"></button>
        <button type="button" class="hero__video-tap" aria-label="Play video">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="rgba(8,44,76,.55)"/><path d="M10 8.5v7l6-3.5-6-3.5Z" fill="#fff"/></svg>
        </button>
      <?php else: ?>
        <img src="<?= e(base_url($hero['image_path'])) ?>" width="1600" height="1200" alt="<?= e($heroAlt) ?>" loading="eager" fetchpriority="high">
      <?php endif; ?>
    </div>
    <svg class="hero__media-mobile-swoosh" viewBox="0 0 400 48" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0 32 C110 4 260 46 400 12 L400 48 L0 48 Z" fill="url(#swoosh)"></path>
    </svg>
  </div>
</section>
<?php endif; ?>

<?php if ($servicesIntro && $pestControl): ?>
<!-- C. Our Services: comes directly after the hero. The old "Trained professionals /
     Safe and effective / Fair pricing" strip that used to live here was folded into
     Why Choose Us's 5-point list below (E), which already covers the same facts
     (trained/uniformed, safe & effective, clear pricing) in fuller form — see
     REDESIGN-NOTES.md for this decision. -->
<section class="section" id="services">
  <div class="container">
    <div class="section-header">
      <div class="section-header__main">
        <p class="eyebrow">Our Services</p>
        <h2><?= e($servicesIntro['heading'] === 'Our services' ? 'Comprehensive cleaning and pest control solutions.' : $servicesIntro['heading']) ?></h2>
      </div>
      <div class="section-header__aside">
        <p>We provide reliable, safe and eco-friendly services to keep your spaces clean, healthy and pest-free.</p>
      </div>
    </div>

    <div class="services-grid__cards services-grid__cards--premium">
      <a class="service-card service-card--premium" href="<?= e(base_url('pest-control')) ?>">
        <div class="service-card__media">
          <img src="<?= e(base_url('assets/img/work/sewing-floor-fogging-lg.webp')) ?>" alt="" loading="lazy">
        </div>
        <div class="service-card__caption">
          <svg class="service-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="7" r="2"/><path d="M8.5 5.5 6.3 3.3M15.5 5.5l2.2-2.2M12 9v10"/><ellipse cx="12" cy="14" rx="4" ry="5.5"/><path d="M8 10.5 4 9M8 14H3M8 17.5l-3.5 2M16 10.5 20 9M16 14h5M16 17.5l3.5 2"/></svg>
          <h3>Pest Control Services</h3>
          <p>Cockroach, rodent, termite, mosquito and other pest treatments.</p>
        </div>
        <span class="service-card__arrow" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </span>
      </a>

      <a class="service-card service-card--premium" href="<?= e(base_url('cleaning-service')) ?>#factory-cleaning">
        <div class="service-card__media">
          <img src="<?= e(base_url('assets/img/work/corridor-daylight-lg.webp')) ?>" alt="" loading="lazy">
        </div>
        <div class="service-card__caption">
          <svg class="service-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 20a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1V9l-6.5 4.5V9L9 13.5V4a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1Z"/><path d="M7 18v-3M12 18v-3M17 18v-3"/></svg>
          <h3>Industrial Cleaning</h3>
          <p>Professional cleaning for factories, warehouses and large facilities.</p>
        </div>
        <span class="service-card__arrow" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </span>
      </a>

      <a class="service-card service-card--premium" href="<?= e(base_url('cleaning-service')) ?>#home-cleaning">
        <div class="service-card__media">
          <img src="<?= e(base_url('assets/img/cleaning/home-cleaning.webp')) ?>" alt="" loading="lazy">
        </div>
        <div class="service-card__caption">
          <svg class="service-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11 12 3l9 8M5 10v10h14V10"/></svg>
          <h3>General Cleaning</h3>
          <p>Reliable and hygienic cleaning for homes and workplaces.</p>
        </div>
        <span class="service-card__arrow" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </span>
      </a>
    </div>

    <p class="services-more-link">Also: <a href="<?= e(base_url('cleaning-service')) ?>">Termite</a> &middot; <a href="<?= e(base_url('cleaning-service')) ?>">Fumigation</a> &middot; <a href="<?= e(base_url('cleaning-service')) ?>">Water tank cleaning</a> &middot; <a href="<?= e(base_url('cleaning-service')) ?>">Carpet &amp; sofa</a> &middot; <a href="<?= e(base_url('treatments')) ?>">All 13 treatments &rarr;</a></p>
  </div>
</section>
<?php endif; ?>

<?php if ($clients): ?>
<!-- D. Trusted-by strip -->
<section class="section trusted-by">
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
      <img src="<?= e(base_url('assets/img/work/equipment-team-lg.webp')) ?>" alt="Two NS Ecological Services technicians with their full pest control equipment kit" loading="lazy">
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
        <h2>Inspect, plan, treat, prevent</h2>
      </div>
    </div>
    <div class="how-we-work__timeline">
      <div class="how-we-work__step">
        <span class="how-we-work__num">01</span>
        <h3>Inspect</h3>
        <p>We visit your space and check for signs of pests, entry points, and risk areas.</p>
      </div>
      <div class="how-we-work__step">
        <span class="how-we-work__num">02</span>
        <h3>Plan</h3>
        <p>We explain what we found and give you a clear plan and price.</p>
      </div>
      <div class="how-we-work__step">
        <span class="how-we-work__num">03</span>
        <h3>Treat</h3>
        <p>Our trained team carries out the treatment with safe, targeted methods.</p>
      </div>
      <div class="how-we-work__step">
        <span class="how-we-work__num">04</span>
        <h3>Prevent</h3>
        <p>We share simple tips and book a follow-up so the problem does not return.</p>
      </div>
    </div>
  </div>
</section>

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
      <img src="<?= e(base_url('assets/img/work/team-group-lg.webp')) ?>" alt="The NS Ecological Services team on site at a garment factory client" loading="lazy">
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
<section class="section" id="faq">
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
<section class="section quote-section" id="inspection">
  <div class="container quote-section__grid">
    <div class="quote-section__copy">
      <p class="eyebrow">Get In Touch</p>
      <h2>Request a Free Site Inspection</h2>
      <p>Tell us about your space and we'll get back to you with a clear quote.</p>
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
    <h2>Ready for a pest-free, spotless space?</h2>
    <div class="final-cta__actions">
      <a class="btn btn--primary" href="#inspection">Get a free quote</a>
      <a class="btn btn--whatsapp" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp us</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
