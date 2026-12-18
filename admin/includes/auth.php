<?php
require_once __DIR__ . '/db.php';

/** Giriş yapmış kullanıcıyı döner, yoksa null. */
function current_user(): ?array
{
    return $_SESSION['admin_user'] ?? null;
}

/** Bu sayfa sadece giriş yapmış kullanıcılara açıksa en üste çağrılır. */
function require_login(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

/** Formlara CSRF token basmak için. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/** POST isteklerinde CSRF token'ı doğrular, hatalıysa isteği keser. */
function require_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        http_response_code(403);
        die('Güvenlik doğrulaması başarısız oldu (CSRF). Sayfayı yenileyip tekrar deneyin.');
    }
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** Bu e-posta / IP kombinasyonu son LOGIN_LOCKOUT_MINUTES içinde kilitli mi? */
function is_locked_out(string $email): bool
{
    $cutoff = date('Y-m-d H:i:s', time() - LOGIN_LOCKOUT_MINUTES * 60);
    $stmt = db()->prepare(
        "SELECT COUNT(*) FROM login_attempts
         WHERE email = :email AND success = 0 AND attempted_at > :cutoff"
    );
    $stmt->execute(['email' => $email, 'cutoff' => $cutoff]);
    return (int) $stmt->fetchColumn() >= MAX_LOGIN_ATTEMPTS;
}

function record_login_attempt(string $email, bool $success): void
{
    $stmt = db()->prepare(
        "INSERT INTO login_attempts (email, ip_address, success, attempted_at) VALUES (:email, :ip, :success, :now)"
    );
    $stmt->execute([
        'email'   => $email,
        'ip'      => client_ip(),
        'success' => $success ? 1 : 0,
        'now'     => date('Y-m-d H:i:s'),
    ]);
}

/** Basit tek-mesajlık bildirim (redirect sonrası göstermek için). */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
