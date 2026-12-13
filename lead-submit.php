<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('/'));
}

verify_csrf();

$redirectTo = $_POST['redirect_to'] ?? '/';
// Only allow redirecting back to a path on this same site.
if (!is_string($redirectTo) || $redirectTo === '' || $redirectTo[0] !== '/' || str_starts_with($redirectTo, '//')) {
    $redirectTo = '/';
}

// Honeypot: a real visitor never fills this in.
if (!empty($_POST['website'])) {
    redirect(base_url($redirectTo));
}

// Timing check: a form submitted in under 3 seconds is almost certainly a bot.
$renderedAt = (int) ($_POST['form_rendered_at'] ?? 0);
if ($renderedAt > 0 && (time() - $renderedAt) < 3) {
    redirect(base_url($redirectTo));
}

// Simple per-IP rate limit: no more than 5 submissions per hour.
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$stmt = db()->prepare('SELECT COUNT(*) FROM leads WHERE ip_address = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
$stmt->execute([$ip]);
if ((int) $stmt->fetchColumn() >= 5) {
    redirect(base_url($redirectTo . '?lead=ratelimited'));
}

$type = ($_POST['type'] ?? '') === 'contact' ? 'contact' : 'quote';
$name = trim((string) ($_POST['name'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$service = trim((string) ($_POST['service'] ?? ''));

// Contact form has no service field; the quote form requires one.
if ($name === '' || $phone === '' || ($type === 'quote' && $service === '')) {
    redirect(base_url($redirectTo . '?lead=invalid'));
}

$data = [
    'type' => $type,
    'name' => $name,
    'phone' => $phone,
    'email' => trim((string) ($_POST['email'] ?? '')) ?: null,
    'service' => trim((string) ($_POST['service'] ?? '')) ?: null,
    'message' => trim((string) ($_POST['message'] ?? '')) ?: null,
    'preferred_date' => trim((string) ($_POST['preferred_date'] ?? '')) ?: null,
    'preferred_time' => trim((string) ($_POST['preferred_time'] ?? '')) ?: null,
];

insert_lead($data);
notify_lead_by_email($data);

$separator = str_contains($redirectTo, '?') ? '&' : '?';
redirect(base_url($redirectTo . $separator . 'lead=sent'));
