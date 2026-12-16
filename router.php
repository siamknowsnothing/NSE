<?php
/**
 * Router for PHP's built-in server during local development only.
 * Mirrors the pretty-URL and redirect rules in .htaccess (which Apache uses on WebX).
 * Run with: php -S localhost:8000 router.php
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim($uri, '/');

$oldRedirects = [
    'services/pest-control' => '/pest-control',
    'services/after-builders-cleaning' => '/cleaning-service',
    'end-of-tenancy-cleaning' => '/cleaning-service',
    'office-cleaning' => '/cleaning-service',
    'school-cleaning' => '/cleaning-service',
    'commercial-cleaning' => '/cleaning-service',
];
if (isset($oldRedirects[$path])) {
    header('Location: ' . $oldRedirects[$path], true, 301);
    exit;
}

if (str_starts_with($path, 'app/') || str_starts_with($path, 'database/') || str_starts_with($path, 'nsfiles/')) {
    http_response_code(403);
    exit('Forbidden');
}

$routes = [
    '' => '/index.php',
    'pest-control' => '/services.php',
    'cleaning-service' => '/cleaning.php',
    'treatments' => '/treatments.php',
    'company-profile' => '/profile.php',
    'about' => '/about.php',
    'contact' => '/contact.php',
    'privacy' => '/privacy.php',
    'sitemap.xml' => '/sitemap.php',
    'robots.txt' => '/robots.php',
    'admin/style-guide' => '/admin/style-guide.php',
];
if (isset($routes[$path])) {
    require __DIR__ . $routes[$path];
    return true;
}
if (preg_match('#^treatments/([a-z-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/treatment.php';
    return true;
}

// Existing real file (css/js/images/admin/*.php etc.) — let the built-in server handle it.
if ($path !== '' && file_exists(__DIR__ . '/' . $path) && !is_dir(__DIR__ . '/' . $path)) {
    return false;
}

http_response_code(404);
require __DIR__ . '/404.php';
