<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function nse_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    nse_session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    nse_session_start();
    $sent = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        http_response_code(403);
        die('Security check failed. Please go back and try again.');
    }
}

function current_admin(): ?array
{
    nse_session_start();
    return $_SESSION['admin'] ?? null;
}

function require_admin(): void
{
    if (current_admin() === null) {
        redirect('/admin/login.php');
    }
}

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCKOUT_MINUTES = 15;

function is_locked_out(string $username, string $ip): bool
{
    $stmt = db()->prepare(
        'SELECT COUNT(*) FROM login_attempts
         WHERE username = ? AND ip_address = ? AND success = 0
           AND attempted_at > (NOW() - INTERVAL ? MINUTE)'
    );
    $stmt->execute([$username, $ip, LOGIN_LOCKOUT_MINUTES]);
    return (int) $stmt->fetchColumn() >= LOGIN_MAX_ATTEMPTS;
}

function record_login_attempt(string $username, string $ip, bool $success): void
{
    $stmt = db()->prepare('INSERT INTO login_attempts (username, ip_address, success) VALUES (?, ?, ?)');
    $stmt->execute([$username, $ip, $success ? 1 : 0]);
}

function attempt_login(string $username, string $password): ?array
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (is_locked_out($username, $ip)) {
        return null;
    }
    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        record_login_attempt($username, $ip, true);
        return $admin;
    }
    record_login_attempt($username, $ip, false);
    return null;
}

function login_admin(array $admin): void
{
    nse_session_start();
    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id' => $admin['id'],
        'username' => $admin['username'],
        'role' => $admin['role'],
    ];
}

function logout_admin(): void
{
    nse_session_start();
    $_SESSION = [];
    session_destroy();
}

function any_admin_exists(): bool
{
    return (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
}
