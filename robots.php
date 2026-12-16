<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';

header('Content-Type: text/plain; charset=UTF-8');

if (is_preview_mode()) {
    echo "User-agent: *\n";
    echo "Disallow: /\n";
    exit;
}

echo "User-agent: *\n";
echo "Disallow: /app/\n";
echo "Disallow: /database/\n";
echo "Disallow: /admin/\n";
echo "Disallow: /uploads/\n";
echo "Allow: /\n";
echo "\n";
echo 'Sitemap: ' . base_url('sitemap.xml') . "\n";
