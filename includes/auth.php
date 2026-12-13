<?php
function start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('roadha_admin');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
function current_admin(): ?array {
    if (empty($_SESSION['admin_id'])) return null;
    $r = q('SELECT id, username, must_change FROM admins WHERE id = ?', [$_SESSION['admin_id']])->fetch();
    return $r ?: null;
}
function require_login(bool $allowForcedChange = false): array {
    $a = current_admin();
    if (!$a) redirect('login.php');
    if ($a['must_change'] && !$allowForcedChange) redirect('password.php');
    return $a;
}
function client_ip(): string { return substr($_SERVER['REMOTE_ADDR'] ?? 'unknown', 0, 45); }
function too_many_attempts(): bool {
    $since = date('Y-m-d H:i:s', time() - 900);
    return q('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at > ?', [client_ip(), $since])->fetchColumn() >= 8;
}
function record_failed_login(): void { q('INSERT INTO login_attempts (ip, created_at) VALUES (?, ?)', [client_ip(), now()]); }
function clear_attempts(): void { q('DELETE FROM login_attempts WHERE ip = ?', [client_ip()]); }
