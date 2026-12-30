<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Company Profile | NS Ecological Services';
$metaDescription = 'NS Ecological Services company profile: proprietor, licences, vision and mission, how we work, and the factories and businesses that trust us.';
$currentPage = 'company-profile';

[$pageTitle, $metaDescription, $ogImage] = seo_override('company-profile', $pageTitle, $metaDescription, $ogImage ?? null);

$clients = get_clients();
$treatments = get_treatments();
$cleaningSubs = get_services_by_category('cleaning', 'cleaning-service');
$gallery = get_page_section('company-profile', 'gallery');

$featuredClient = null;
foreach ($clients as $c) {
    if (stripos($c['name'], 'Jinnat') !== false) {
        $featuredClient = $c;
        break;
    }
}

$pdfPath = setting('profile_pdf_path');
$pdfSizeLabel = null;
if ($pdfPath) {
    $pdfFile = __DIR__ . '/' . $pdfPath;
    if (is_file($pdfFile)) {
        $bytes = filesize($pdfFile);
        $pdfSizeLabel = $bytes >= 1048576 ? round($bytes / 1048576, 1) . ' MB' : round($bytes / 1024) . ' KB';
    }
}

$licenseDocs = array_values(array_filter([
    setting('license_doc_1_path'),
    setting('license_doc_2_path'),
]));
// Image scans join the shared lightbox dataset (continuing its index); PDF scans get a
// plain "open in new tab" link instead, since a PDF has nothing a lightbox adds.
$licenseImageDocs = array_values(array_filter($licenseDocs, static fn (string $d): bool => !str_ends_with(strtolower($d), '.pdf')));
$lightboxBaseIndex = count($gallery['extra'] ?? []);
$extraLightboxItems = array_map(static function (string $doc, int $i) {
    return [
        'src' => base_url($doc),
        'alt' => 'Licence scan ' . ($i + 1),
        'caption' => 'Licence scan ' . ($i + 1),
    ];
}, $licenseImageDocs, array_keys($licenseImageDocs));

include __DIR__ . '/app/partials/header.php';

$crumbs = [['Home', '/'], ['Company Profile', '']];
echo '<script type="application/ld+json">' . json_encode(breadcrumb_schema($crumbs), JSON_UNESCAPED_SLASHES) . '</script>';
?>

<?php include __DIR__ . '/app/partials/flash-message.php'; ?>

<section class="page-hero">
  <div class="container hero__inner">
    <div class="hero__copy">
      <?= breadcrumb_trail($crumbs) ?>
      <p class="eyebrow">Company profile</p>
      <h1>NS Ecological Services</h1>
      <p class="lede">Pest control and professional cleaning for factories, offices and homes across Bangladesh.</p>
      <div class="hero__actions">
        <?php if ($pdfPath): ?>
          <a class="btn btn--primary" href="<?= e(base_url($pdfPath)) ?>" target="_blank" rel="noopener">Download company profile (PDF)</a>
        <?php endif; ?>
        <a class="btn btn--ghost" href="#inspection">Get a free quote</a>
      </div>
      <div class="profile-badges">
        <?php if (setting('badge_approved_text')): ?>
          <span class="profile-badge"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2 4 5v6c0 5 3.4 8.7 8 11 4.6-2.3 8-6 8-11V5l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg><?= e(setting('badge_approved_text')) ?></span>
        <?php endif; ?>
        <?php if (setting('badge_license_text')): ?>
          <span class="profile-badge"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9h10M7 13h10M7 17h6"/></svg><?= e(setting('badge_license_text')) ?></span>
        <?php endif; ?>
        <?php if (setting('badge_coverage_text')): ?>
          <span class="profile-badge"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s7-6.3 7-12a7 7 0 1 0-14 0c0 5.7 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg><?= e(setting('badge_coverage_text')) ?></span>
        <?php endif; ?>
      </div>
    </div>
    <div class="hero__media">
      <div class="hero__media-frame">
        <img src="<?= e(base_url('assets/img/work/team-group-lg.webp')) ?>" width="1600" height="1200" alt="Four NS Ecological Services technicians with their equipment at a client factory" loading="eager" fetchpriority="high">
      </div>
    </div>
  </div>
  <div class="hero__wave-divider" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,50 C280,110 480,0 760,30 C1040,60 1200,100 1440,40 L1440,90 L0,90 Z" fill="#16A34A" opacity="0.14"></path>
    </svg>
  </div>
</section>

<section class="section profile-stats" aria-label="NS Ecological Services in numbers">
  <div class="container profile-stats__grid">
    <div class="profile-stat" data-count-to="<?= count($clients) ?>"><strong><?= count($clients) ?></strong><span>garment &amp; textile factories</span></div>
    <div class="profile-stat" data-count-to="<?= count($treatments) ?>"><strong><?= count($treatments) ?></strong><span>pest treatments</span></div>
    <div class="profile-stat" data-count-to="<?= count($cleaningSubs) ?>"><strong><?= count($cleaningSubs) ?></strong><span>cleaning services</span></div>
    <div class="profile-stat" data-count-to="2"><strong>2</strong><span>offices</span></div>
    <?php if (setting('years_experience')): ?>
      <div class="profile-stat" data-count-to="<?= (int) setting('years_experience') ?>"><strong><?= (int) setting('years_experience') ?></strong><span>years in business</span></div>
    <?php endif; ?>
    <?php if (setting('team_members')): ?>
      <div class="profile-stat" data-count-to="<?= (int) setting('team_members') ?>"><strong><?= (int) setting('team_members') ?></strong><span>team members</span></div>
    <?php endif; ?>
  </div>
</section>

<?php if (setting('profile_photo_path')): ?>
<section class="section profile-photo-section">
  <div class="container">
    <img src="<?= e(base_url(setting('profile_photo_path'))) ?>" width="1600" height="1200" alt="NS Ecological Services technician performing ULV fogging in a factory storage area" loading="lazy">
  </div>
</section>
<?php endif; ?>

<section class="section proprietor-section">
  <div class="container proprietor-section__grid">
    <?php if (setting('proprietor_photo_path')): ?>
      <img class="proprietor-section__photo" src="<?= e(base_url(setting('proprietor_photo_path'))) ?>" width="200" height="200" alt="<?= e(setting('proprietor_name')) ?>" loading="lazy">
    <?php else: ?>
      <span class="proprietor-section__photo proprietor-section__photo--initials" aria-hidden="true"><?php
        $initials = '';
        foreach (explode(' ', (string) setting('proprietor_name')) as $word) {
            if ($word !== '') { $initials .= mb_substr($word, 0, 1); }
        }
        echo e(mb_strtoupper(mb_substr($initials, 0, 3)));
      ?></span>
    <?php endif; ?>
    <div>
      <p class="proprietor-section__message">&ldquo;<?= nl2br(e(setting('proprietor_message'))) ?>&rdquo;</p>
      <p class="proprietor-section__name"><?= e(setting('proprietor_name')) ?>, Proprietor</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container profile-vision-grid">
    <div class="vision-card vision-card--brand">
      <span class="vision-card__quote" aria-hidden="true">&ldquo;</span>
      <h2>Vision</h2>
      <p><?= e(setting('vision_text')) ?></p>
    </div>
    <div class="vision-card">
      <span class="vision-card__quote" aria-hidden="true">&ldquo;</span>
      <h2>Mission</h2>
      <p><?= e(setting('mission_text')) ?></p>
    </div>
  </div>
</section>

<?php if ($treatments || $cleaningSubs): ?>
<section class="section what-we-do">
  <div class="container">
    <h2>What we do</h2>
    <p class="section-intro">Every pest treatment and cleaning service we offer, in one place.</p>
    <div class="what-we-do__grid">
      <?php foreach ($treatments as $t): ?>
        <a class="what-we-do__item" href="<?= e(base_url('treatments/' . $t['slug'])) ?>">
          <?= e($t['name_en']) ?>
        </a>
      <?php endforeach; ?>
      <?php foreach ($cleaningSubs as $sub): ?>
        <a class="what-we-do__item" href="<?= e(base_url('cleaning-service#' . $sub['slug'])) ?>">
          <?= e($sub['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section how-we-work">
  <div class="container">
    <h2>How we work</h2>
    <div class="how-we-work__timeline">
      <div class="how-we-work__step">
        <span class="how-we-work__num">1</span>
        <h3>Inspect</h3>
        <p>We visit your space and check for signs of pests, entry points, and risk areas.</p>
      </div>
      <div class="how-we-work__step">
        <span class="how-we-work__num">2</span>
        <h3>Plan</h3>
        <p>We explain what we found and give you a clear plan and price.</p>
      </div>
      <div class="how-we-work__step">
        <span class="how-we-work__num">3</span>
        <h3>Treat</h3>
        <p>Our trained team carries out the treatment with safe, targeted methods.</p>
      </div>
      <div class="how-we-work__step">
        <span class="how-we-work__num">4</span>
        <h3>Prevent</h3>
        <p>We share simple tips and book a follow-up so the problem does not return.</p>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/gallery.php'; ?>

<?php if ($licenseDocs): ?>
<section class="section licenses-section">
  <div class="container">
    <h2>Licences</h2>
    <div class="gallery-grid">
      <?php $imgIndex = 0; foreach ($licenseDocs as $doc): ?>
        <?php if (str_ends_with(strtolower($doc), '.pdf')): ?>
          <a class="license-card" href="<?= e(base_url($doc)) ?>" target="_blank" rel="noopener">
            <span class="license-card__icon" aria-hidden="true">&#128196;</span>
            <span>View licence (PDF)</span>
          </a>
        <?php else: ?>
          <button type="button" class="gallery-grid__item" data-gallery-index="<?= $lightboxBaseIndex + $imgIndex ?>" aria-label="View licence scan <?= $imgIndex + 1 ?>">
            <img src="<?= e(base_url($doc)) ?>" alt="Licence scan <?= $imgIndex + 1 ?>" width="800" height="600" loading="lazy">
          </button>
          <?php $imgIndex++; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($clients): ?>
<section class="section clients-section">
  <div class="clients-marquee" aria-hidden="true">
    <div class="clients-marquee__track">
      <?php foreach (array_merge($clients, $clients) as $client): ?>
        <span><?= e($client['name']) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="container">
    <h2><?= count($clients) ?>+ garment &amp; textile factories trust us</h2>
    <p class="section-intro">The businesses NS Ecological Services serves across Bangladesh.</p>

    <div class="clients-controls">
      <input type="search" id="clientSearch" placeholder="Search a client name&hellip;" aria-label="Search clients">
    </div>

    <div class="clients-grid" id="clientsGrid">
      <?php if ($featuredClient): ?>
        <div class="client-card client-card--featured" data-client-name="<?= e(mb_strtolower($featuredClient['name'])) ?>">
          <img src="<?= e(base_url('assets/img/work/sewing-floor-fogging-md.webp')) ?>" width="800" height="600" alt="" aria-hidden="true">
          <span><?= e($featuredClient['name']) ?></span>
          <small>Featured client</small>
        </div>
      <?php endif; ?>
      <?php $shown = 0; foreach ($clients as $client):
        if ($featuredClient && $client['id'] === $featuredClient['id']) { continue; }
        $shown++;
      ?>
        <div class="client-card<?= $shown > 12 ? ' client-card--extra' : '' ?>" data-client-name="<?= e(mb_strtolower($client['name'])) ?>">
          <?php if ($client['logo_path']): ?>
            <img src="<?= e(base_url($client['logo_path'])) ?>" alt="<?= e($client['name']) ?>" loading="lazy">
          <?php else: ?>
            <span class="client-avatar client-avatar--tint-<?= $shown % 4 ?>" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($client['name'], 0, 1))) ?></span>
            <span><?= e($client['name']) ?></span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (count($clients) > 12): ?>
      <p class="clients-show-all"><button type="button" class="btn btn--ghost btn--small" id="showAllClientsBtn">Show all <?= count($clients) ?></button></p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($pdfPath): ?>
<section class="section pdf-card-section">
  <div class="container">
    <div class="pdf-card">
      <?php if (setting('profile_pdf_cover_path')): ?>
        <img class="pdf-card__cover" src="<?= e(base_url(setting('profile_pdf_cover_path'))) ?>" alt="Company profile document cover" width="120" height="160" loading="lazy">
      <?php else: ?>
        <span class="pdf-card__cover pdf-card__cover--icon" aria-hidden="true">&#128196;</span>
      <?php endif; ?>
      <div class="pdf-card__body">
        <h2>Full company profile</h2>
        <p>Our complete profile document<?= $pdfSizeLabel ? ' (' . e($pdfSizeLabel) . ')' : '' ?>, with our history, licences, and client list.</p>
        <div class="pdf-card__actions">
          <a class="btn btn--ghost btn--small" href="<?= e(base_url($pdfPath)) ?>" target="_blank" rel="noopener">View online</a>
          <a class="btn btn--primary btn--small" href="<?= e(base_url($pdfPath)) ?>" download>Download</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section quote-section" id="inspection">
  <div class="container quote-section__grid">
    <div class="quote-section__copy">
      <p class="eyebrow">Get In Touch</p>
      <h2>Request a free site inspection for your factory</h2>
      <p>Tell us about your space and we'll get back to you with a clear quote.</p>
      <p class="quote-section__callline"><a class="btn btn--whatsapp btn--small" href="<?= e(whatsapp_url('a company profile inspection')) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></p>
    </div>
    <div class="quote-section__form">
      <?php $formId = 'profile-quote-form'; include __DIR__ . '/app/partials/quote-form.php'; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container offices-grid">
    <div class="office-card">
      <h2>Chattogram</h2>
      <p><?= e(setting('address_chattogram')) ?></p>
      <p><a href="<?= e(tel_url()) ?>"><?= e(setting('phone_chattogram_2')) ?></a></p>
      <a class="link-more" href="https://www.google.com/maps/search/?api=1&query=<?= e(rawurlencode(setting('address_chattogram'))) ?>" target="_blank" rel="noopener">Get directions &rarr;</a>
    </div>
    <div class="office-card">
      <h2>Dhaka</h2>
      <p><?= e(setting('address_dhaka')) ?></p>
      <p><a href="tel:<?= e(setting('phone_dhaka_1')) ?>"><?= e(setting('phone_dhaka_1')) ?></a></p>
      <a class="link-more" href="https://www.google.com/maps/search/?api=1&query=<?= e(rawurlencode(setting('address_dhaka'))) ?>" target="_blank" rel="noopener">Get directions &rarr;</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/app/partials/footer.php'; ?>
