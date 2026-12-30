<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

/** Escape for HTML output. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $base = rtrim(nse_config()['base_url'], '/');
    return $base . '/' . ltrim($path, '/');
}

function is_preview_mode(): bool
{
    return (bool) (nse_config()['preview_mode'] ?? false);
}

function preview_email(): string
{
    return (string) (nse_config()['preview_email'] ?? '');
}

/** GA4 measurement ID to actually use — always empty in preview mode, even if one is configured. */
function effective_ga4_id(): string
{
    if (is_preview_mode()) {
        return '';
    }
    return trim((string) setting('ga4_measurement_id'));
}

/** Small allow-list sanitizer for admin rich-text fields (treatments/services description). */
function sanitize_rich_text(string $html): string
{
    $allowed = '<p><br><strong><b><em><i><ul><ol><li><h2><h3><h4><a>';
    $clean = strip_tags($html, $allowed);
    // Strip any on*="" handlers or javascript: hrefs that slipped through in an <a> tag.
    $clean = preg_replace('/\s+on\w+\s*=\s*"[^"]*"/i', '', $clean) ?? $clean;
    $clean = preg_replace('/href\s*=\s*"(?:\s*javascript:[^"]*)"/i', 'href="#"', $clean) ?? $clean;
    return $clean;
}

function slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

// ---------- Settings ----------

function get_settings(): array
{
    static $settings = null;
    if ($settings === null) {
        $rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['key']] = $row['value'];
        }
    }
    return $settings;
}

function setting(string $key, string $default = ''): string
{
    $all = get_settings();
    return $all[$key] ?? $default;
}

function whatsapp_url(string $prefillSuffix = ''): string
{
    $number = setting('whatsapp_number');
    $text = setting('whatsapp_default_text');
    if ($prefillSuffix !== '') {
        $text .= ' for ' . $prefillSuffix;
    }
    return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
}

function tel_url(): string
{
    return 'tel:' . setting('phone_call');
}

/**
 * Given a treatment/service icon_path, return the larger "-hero" rendition for detail-page
 * heroes if one sits alongside it on disk (our seeded photos ship both sizes); otherwise
 * fall back to the same path, so a single photo the client uploads later still works fine.
 */
function hero_image_path(?string $iconPath): ?string
{
    if (!$iconPath) {
        return null;
    }
    if (str_ends_with($iconPath, '-card.webp')) {
        $heroPath = substr($iconPath, 0, -strlen('-card.webp')) . '-hero.webp';
        if (is_file(__DIR__ . '/../' . $heroPath)) {
            return $heroPath;
        }
    }
    return $iconPath;
}

/** Site-wide LocalBusiness JSON-LD, with both offices as branch locations. */
function organization_schema(): array
{
    $orgId = base_url('/') . '#organization';
    return [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        '@id' => $orgId,
        'name' => 'NS Ecological Services',
        'url' => base_url('/'),
        'logo' => base_url(setting('logo_full_path') ?: setting('logo_path')),
        'image' => base_url(setting('logo_path')),
        'telephone' => setting('phone_call'),
        'email' => setting('email_contact'),
        'description' => 'Government-approved pest control and professional cleaning company serving factories, offices and homes across Dhaka and Chattogram, Bangladesh.',
        'founder' => setting('proprietor_name') ? ['@type' => 'Person', 'name' => setting('proprietor_name')] : null,
        'sameAs' => array_values(array_filter([setting('facebook_url')])),
        'department' => [
            [
                '@type' => 'LocalBusiness',
                'name' => 'NS Ecological Services — Chattogram',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => setting('address_chattogram'),
                    'addressCountry' => 'BD',
                ],
                'telephone' => setting('phone_chattogram_2'),
            ],
            [
                '@type' => 'LocalBusiness',
                'name' => 'NS Ecological Services — Dhaka',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => setting('address_dhaka'),
                    'addressCountry' => 'BD',
                ],
                'telephone' => setting('phone_dhaka_1'),
            ],
        ],
    ];
}

/** BreadcrumbList JSON-LD for an inner page. $crumbs is [[label, path], ...], path '' for the final (current) item. */
function breadcrumb_schema(array $crumbs): array
{
    $items = [];
    foreach ($crumbs as $i => [$label, $path]) {
        $item = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $label,
        ];
        if ($path !== '') {
            $item['item'] = base_url($path);
        }
        $items[] = $item;
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

/** Visible breadcrumb trail matching breadcrumb_schema()'s $crumbs shape: [[label, path], ...], path '' for the current page. */
function breadcrumb_trail(array $crumbs): string
{
    $html = '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>';
    $last = array_key_last($crumbs);
    foreach ($crumbs as $i => [$label, $path]) {
        $html .= '<li>';
        if ($i === $last || $path === '') {
            $html .= '<span aria-current="page">' . e($label) . '</span>';
        } else {
            $html .= '<a href="' . e(base_url($path)) . '">' . e($label) . '</a>';
        }
        $html .= '</li>';
    }
    $html .= '</ol></nav>';
    return $html;
}

/** FAQPage JSON-LD. $faqs is a list of ['question' => ..., 'answer' => ...]. */
function faq_schema(array $faqs): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn(array $faq): array => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
        ], $faqs),
    ];
}

// ---------- Content lookups ----------

function get_page_section(string $page, string $sectionKey): ?array
{
    $stmt = db()->prepare('SELECT * FROM pages WHERE page = ? AND section_key = ? AND published = 1 LIMIT 1');
    $stmt->execute([$page, $sectionKey]);
    $row = $stmt->fetch();
    if ($row && $row['extra_json']) {
        $row['extra'] = json_decode($row['extra_json'], true) ?? [];
    } else if ($row) {
        $row['extra'] = [];
    }
    return $row ?: null;
}

/** Admin-editable meta title/description/OG image for a static page (Settings → SEO tab). */
function get_page_seo(string $pageSlug): ?array
{
    $stmt = db()->prepare('SELECT * FROM page_seo WHERE page_slug = ? LIMIT 1');
    $stmt->execute([$pageSlug]);
    return $stmt->fetch() ?: null;
}

/**
 * Applies a static page's admin-set SEO overrides (if any) on top of the page's own
 * hardcoded defaults. Call right before including header.php:
 *   [$pageTitle, $metaDescription, $ogImage] = seo_override('home', $pageTitle, $metaDescription, $ogImage ?? null);
 */
function seo_override(string $pageSlug, string $title, string $description, ?string $ogImage): array
{
    $seo = get_page_seo($pageSlug);
    if ($seo) {
        if (!empty($seo['meta_title'])) {
            $title = $seo['meta_title'];
        }
        if (!empty($seo['meta_description'])) {
            $description = $seo['meta_description'];
        }
        if (!empty($seo['og_image_path'])) {
            $ogImage = $seo['og_image_path'];
        }
    }
    return [$title, $description, $ogImage];
}

/**
 * Resolves the social-share (og:image / twitter:image) for a page. Falls
 * back to the sitewide branded default whenever nothing more specific was
 * set, and whenever what was set isn't a JPG/PNG — crawlers for WhatsApp,
 * Facebook and LinkedIn link previews don't reliably render WebP, so a
 * WebP content photo (e.g. a service/treatment's own image) is never used
 * here even though it's a legitimate image elsewhere on the page.
 */
function og_image_meta(?string $path): array
{
    $default = 'assets/img/og/og-default.jpg';
    $isDefault = empty($path) || !preg_match('/\.(jpe?g|png)$/i', $path);
    $resolvedPath = $isDefault ? $default : $path;
    $size = @getimagesize(dirname(__DIR__) . '/' . ltrim($resolvedPath, '/'));
    return [
        'path' => $resolvedPath,
        'width' => $size[0] ?? 1200,
        'height' => $size[1] ?? 630,
        'is_default' => $isDefault,
    ];
}

function get_treatments(bool $publishedOnly = true): array
{
    $sql = 'SELECT * FROM treatments' . ($publishedOnly ? ' WHERE published = 1' : '') . ' ORDER BY sort_order ASC';
    return db()->query($sql)->fetchAll();
}

function get_treatment_by_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM treatments WHERE slug = ? AND published = 1 LIMIT 1');
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function get_services_by_category(string $category, ?string $excludeSlug = null, bool $publishedOnly = true): array
{
    $sql = 'SELECT * FROM services WHERE category = ?' . ($publishedOnly ? ' AND published = 1' : '');
    $params = [$category];
    if ($excludeSlug !== null) {
        $sql .= ' AND slug != ?';
        $params[] = $excludeSlug;
    }
    $sql .= ' ORDER BY sort_order ASC';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function get_service_by_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM services WHERE slug = ? AND published = 1 LIMIT 1');
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function get_faqs_for_treatment(int $treatmentId): array
{
    $stmt = db()->prepare('SELECT * FROM faqs WHERE treatment_id = ? ORDER BY sort_order ASC');
    $stmt->execute([$treatmentId]);
    return $stmt->fetchAll();
}

function get_faqs_for_service(int $serviceId): array
{
    $stmt = db()->prepare('SELECT * FROM faqs WHERE service_id = ? ORDER BY sort_order ASC');
    $stmt->execute([$serviceId]);
    return $stmt->fetchAll();
}

function get_clients(bool $publishedOnly = true): array
{
    $sql = 'SELECT * FROM clients' . ($publishedOnly ? ' WHERE published = 1' : '') . ' ORDER BY sort_order ASC';
    return db()->query($sql)->fetchAll();
}

function get_reviews(bool $homeOnly = false): array
{
    $sql = 'SELECT * FROM reviews' . ($homeOnly ? ' WHERE show_on_home = 1' : '') . ' ORDER BY sort_order ASC';
    return db()->query($sql)->fetchAll();
}

// ---------- Leads (forms) ----------

function insert_lead(array $data): int
{
    $stmt = db()->prepare(
        'INSERT INTO leads (type, name, phone, email, service, message, preferred_date, preferred_time, ip_address)
         VALUES (:type, :name, :phone, :email, :service, :message, :preferred_date, :preferred_time, :ip_address)'
    );
    $stmt->execute([
        ':type' => $data['type'],
        ':name' => $data['name'],
        ':phone' => $data['phone'],
        ':email' => $data['email'] ?? null,
        ':service' => $data['service'] ?? null,
        ':message' => $data['message'] ?? null,
        ':preferred_date' => $data['preferred_date'] ?? null,
        ':preferred_time' => $data['preferred_time'] ?? null,
        ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
    return (int) db()->lastInsertId();
}

function notify_lead_by_email(array $data): void
{
    // In preview mode, notifications go to the preview inbox, not the client — the lead itself
    // is already saved to the database (Inbox) by insert_lead() regardless of this setting.
    $to = is_preview_mode() ? preview_email() : setting('email_contact');
    if (!$to) {
        return;
    }
    $subject = 'New ' . ($data['type'] === 'quote' ? 'quote request' : 'contact message') . ' — NS Ecological Services website';
    $lines = [];
    foreach (['name', 'phone', 'email', 'service', 'preferred_date', 'preferred_time', 'message'] as $field) {
        if (!empty($data[$field])) {
            $lines[] = ucfirst(str_replace('_', ' ', $field)) . ': ' . $data[$field];
        }
    }
    $body = implode("\n", $lines);
    $headers = 'From: ' . setting('email_contact') . "\r\n";
    // mail() failures are not fatal to the form submission — the lead is already saved in the database either way.
    @mail($to, $subject, $body, $headers);
}

// ---------- Uploads ----------

/**
 * Handle a single uploaded file from $_FILES. Returns the stored relative path, or null if no file was sent.
 * Throws RuntimeException on an invalid file so the caller can show a friendly error.
 */
function handle_upload(string $fieldName, array $allowedExts = ['jpg', 'jpeg', 'png', 'webp'], int $maxBytes = 5 * 1024 * 1024): ?string
{
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed.');
    }
    if ($file['size'] > $maxBytes) {
        throw new RuntimeException('File is larger than ' . round($maxBytes / (1024 * 1024)) . 'MB.');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        throw new RuntimeException('File type not allowed.');
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $allowedMimes = [
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
        'webp' => 'image/webp', 'pdf' => 'application/pdf',
        'mp4' => 'video/mp4', 'webm' => 'video/webm',
    ];
    if (($allowedMimes[$ext] ?? null) !== $mime) {
        throw new RuntimeException('File content does not match its extension.');
    }
    $randomName = bin2hex(random_bytes(16)) . '.' . $ext;
    $destDir = __DIR__ . '/../uploads';
    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }
    $dest = $destDir . '/' . $randomName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }
    return 'uploads/' . $randomName;
}
