<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');

$staticPages = [
    ['path' => '', 'priority' => '1.0'],
    ['path' => 'pest-control', 'priority' => '0.9'],
    ['path' => 'treatments', 'priority' => '0.9'],
    ['path' => 'cleaning-service', 'priority' => '0.9'],
    ['path' => 'about', 'priority' => '0.6'],
    ['path' => 'company-profile', 'priority' => '0.6'],
    ['path' => 'contact', 'priority' => '0.6'],
];

$treatments = get_treatments();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticPages as $page): ?>
  <url>
    <loc><?= e(base_url($page['path'])) ?></loc>
    <priority><?= e($page['priority']) ?></priority>
  </url>
<?php endforeach; ?>
<?php foreach ($treatments as $treatment): ?>
  <url>
    <loc><?= e(base_url('treatments/' . $treatment['slug'])) ?></loc>
    <?php if (!empty($treatment['updated_at'])): ?>
    <lastmod><?= e(date('Y-m-d', strtotime((string) $treatment['updated_at']))) ?></lastmod>
    <?php endif; ?>
    <priority>0.7</priority>
  </url>
<?php endforeach; ?>
</urlset>
