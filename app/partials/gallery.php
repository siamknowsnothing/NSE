<?php
/**
 * @var array $gallery a page-section row from get_page_section(), with 'extra' decoded to
 *                      a list of ['image' => md-width webp path, 'alt' => ..., 'caption' => ...]
 * @var array|null $extraLightboxItems optional additional items (e.g. licence scans elsewhere on
 *                      the page), each ['src' => full resolved path, 'alt' => ..., 'caption' => ...].
 *                      Appended after the gallery's own photos in the shared lightbox dataset; the
 *                      calling page uses count($gallery['extra']) + its own index as the
 *                      data-gallery-index for its own trigger buttons.
 * Opens photos in the shared #workLightbox (see assets/js/main.js); only one gallery
 * renders per page load, so the fixed element ids never collide.
 */
$extraLightboxItems = $extraLightboxItems ?? [];
if ($gallery && $gallery['extra']):
?>
<section class="section gallery-section" aria-label="<?= e($gallery['heading']) ?>">
  <div class="container">
    <h2><?= e($gallery['heading']) ?></h2>
    <?php if ($gallery['body']): ?><p class="section-intro"><?= e($gallery['body']) ?></p><?php endif; ?>
    <div class="gallery-grid">
      <?php foreach ($gallery['extra'] as $i => $item): ?>
        <button type="button" class="gallery-grid__item" data-gallery-index="<?= $i ?>" aria-label="View larger photo: <?= e($item['caption']) ?>">
          <img src="<?= e(base_url($item['image'])) ?>" alt="<?= e($item['alt']) ?>" width="800" height="600" loading="lazy">
          <span class="gallery-grid__caption"><?= e($item['caption']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="lightbox" id="workLightbox" role="dialog" aria-modal="true" aria-label="Photo viewer" hidden>
    <button type="button" class="lightbox__close" data-lightbox-close aria-label="Close photo viewer">&times;</button>
    <button type="button" class="lightbox__nav lightbox__nav--prev" data-lightbox-prev aria-label="Previous photo">&#8249;</button>
    <img class="lightbox__image" src="" alt="" width="1600" height="1200">
    <p class="lightbox__caption"></p>
    <button type="button" class="lightbox__nav lightbox__nav--next" data-lightbox-next aria-label="Next photo">&#8250;</button>
  </div>
  <script type="application/json" id="workGalleryData"><?= json_encode(array_merge(array_map(static function (array $item): array {
      return [
          'src' => base_url(str_replace('-md.webp', '-lg.webp', $item['image'])),
          'alt' => $item['alt'],
          'caption' => $item['caption'],
      ];
  }, $gallery['extra']), $extraLightboxItems), JSON_UNESCAPED_SLASHES) ?></script>
</section>
<?php endif; ?>
