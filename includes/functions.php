<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'); }
function redirect(string $path): never { header('Location: ' . (preg_match('~^https?://~', $path) ? $path : url($path))); exit; }
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function verify_csrf(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419); exit('Invalid CSRF token.');
    }
}
function flash(string $key, ?string $value=null): ?string {
    if ($value !== null) { $_SESSION['_flash'][$key] = $value; return null; }
    $v = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $v;
}
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: bin2hex(random_bytes(4));
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function admin(): ?array { return $_SESSION['admin'] ?? null; }
function require_login(): void { if (!user()) redirect('login.php'); }
function require_admin(): void { if (!admin()) redirect('admin/login.php'); }
function old(string $key, string $default=''): string { return e($_POST[$key] ?? $default); }
function money(float|int|string $n): string {
    $n = (float)$n;
    return $n >= 10000000 ? '₹'.number_format($n/10000000, 2).' Cr' :
           ($n >= 100000 ? '₹'.number_format($n/100000, 2).' L' : '₹'.number_format($n));
}
function upload_image(array $file, string $folder): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? 1) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > MAX_UPLOAD_SIZE) return null;
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) return null;
    $dir = UPLOAD_DIR . trim($folder, '/') . '/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) return null;
    return trim($folder, '/') . '/' . $name;
}
function setting(string $key, string $default=''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try { foreach (db()->query("SELECT setting_key,setting_value FROM settings") as $r) $cache[$r['setting_key']] = $r['setting_value']; }
        catch (Throwable $e) {}
    }
    return $cache[$key] ?? $default;
}
