<?php
declare(strict_types=1);

// Production values must be supplied as environment variables in cPanel.
define('DB_HOST', getenv('TRANSIT_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('TRANSIT_DB_NAME') ?: 'transit_db');
define('DB_USER', getenv('TRANSIT_DB_USER') ?: 'transit_user');
define('DB_PASS', getenv('TRANSIT_DB_PASS') ?: '');
define('SITE_URL', rtrim(getenv('TRANSIT_SITE_URL') ?: '', '/'));
define('ADMIN_URL', SITE_URL ? SITE_URL . '/admin' : '/admin');
define('APP_ENV', getenv('TRANSIT_APP_ENV') ?: 'production');

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Permissions-Policy: geolocation=(self), camera=(), microphone=()");
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
session_name('transit_admin');
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true, 'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verifyCsrf(): void {
    $token = (string)($_POST['csrf_token'] ?? '');
    if (!$token || !hash_equals((string)($_SESSION['csrf_token'] ?? ''), $token)) {
        http_response_code(403); exit('تعذر التحقق من الطلب. أعد تحميل الصفحة وحاول مجددًا.');
    }
}
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function requireLogin(): void {
    if (empty($_SESSION['admin_id'])) { header('Location: ' . ADMIN_URL . '/index.php'); exit; }
    if (!empty($_SESSION['last_activity']) && time() - (int)$_SESSION['last_activity'] > 3600) {
        $_SESSION = []; session_regenerate_id(true); header('Location: ' . ADMIN_URL . '/index.php?expired=1'); exit;
    }
    $_SESSION['last_activity'] = time();
}
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    if (DB_PASS === '' && APP_ENV !== 'development') throw new RuntimeException('Database is not configured.');
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function jsonResponse(array $payload, int $status = 200): never {
    http_response_code($status); header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit;
}
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type]; }
function getFlash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function allowedValue(string $value, array $allowed, string $fallback): string { return in_array($value,$allowed,true)?$value:$fallback; }
function handleImageUpload(array $file, ?string $current = null): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $current;
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 5*1024*1024) throw new RuntimeException('تعذر رفع الصورة أو تجاوز حجمها 5MB.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
    if(!$ext) throw new RuntimeException('صيغة الصورة غير مدعومة. استخدم JPG أو PNG أو WebP.');
    $dir=dirname(__DIR__).'/uploads'; if(!is_dir($dir)&&!mkdir($dir,0755,true)) throw new RuntimeException('تعذر إنشاء مجلد الصور.');
    $name=bin2hex(random_bytes(16)).'.'.$ext;
    if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('تعذر حفظ الصورة.');
    if($current && str_starts_with($current,'uploads/')) { $old=dirname(__DIR__).'/'.$current; if(is_file($old)) @unlink($old); }
    return 'uploads/'.$name;
}
