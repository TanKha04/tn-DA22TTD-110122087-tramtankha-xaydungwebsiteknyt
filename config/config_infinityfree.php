<?php
// config.php - Cấu hình dành riêng cho InfinityFree
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cấu hình InfinityFree
define('DB_HOST', 'sql302.infinityfree.com');
define('DB_NAME', 'if0_41797527_db');
define('DB_USER', 'if0_41797527');
define('DB_PASS', 'P1ToZXnPT7C3b');

// Tự động nhận diện IP/Domain và thư mục gốc
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
$basePath = $scriptDir === '/' || $scriptDir === '\\' ? '' : str_replace('\\', '/', $scriptDir);
define('SITE_URL', $scheme . '://' . $host . $basePath);

define('APP_NAME', 'Kết nối Y tế');
define('MAIL_FROM_ADDRESS', 'tramtankhatv@gmail.com');
define('MAIL_FROM_NAME', 'Kết nối Y tế');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_USERNAME', 'tramtankhatv@gmail.com');
define('SMTP_PASSWORD', 'bghf tohu ppff vkea');

// Hugging Face AI Configuration
define('HUGGINGFACE_API_KEY', getenv('HUGGINGFACE_API_KEY') ?: '');

// Google Gemini AI Configuration
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: 'AIzaSyBxF_20QmJsyBRr-65K1wgQ21l6L8tLodA');
define('GEMINI_MODEL', 'gemini-flash-latest');
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/' . GEMINI_MODEL . ':generateContent');

try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die('Database connection failed: '.$e->getMessage());
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function is_admin_user() {
    if (!empty($_SESSION['is_admin'])) {
        return true;
    }
    if (!empty($_SESSION['user_id'])) {
        global $pdo;
        $stmt = $pdo->prepare('SELECT is_admin FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$_SESSION['user_id']]);
        $isAdmin = $stmt->fetchColumn();
        if ($isAdmin) {
            $_SESSION['is_admin'] = 1;
            return true;
        }
    }
    return false;
}

function require_admin() {
    require_login();
    if (!is_admin_user()) {
        header('Location: index.php');
        exit;
    }
}

function refresh_student_verification_flag() {
    if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'student') {
        global $pdo;
        $stmt = $pdo->prepare('SELECT verified FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$_SESSION['user_id']]);
        $verified = $stmt->fetchColumn();
        $_SESSION['verified'] = $verified ? 1 : 0;
        return !empty($verified);
    }
    return false;
}

function is_student_verified() {
    if (($_SESSION['role'] ?? '') !== 'student') {
        return false;
    }
    if (isset($_SESSION['verified'])) {
        return (bool)$_SESSION['verified'];
    }
    return refresh_student_verification_flag();
}

function update_user_activity() {
    if (!empty($_SESSION['user_id'])) {
        global $pdo;
        $lastUpdate = $_SESSION['last_activity_update'] ?? 0;
        if (time() - $lastUpdate > 60) {
            try {
                $stmt = $pdo->prepare('UPDATE users SET last_activity = NOW() WHERE id = ?');
                $stmt->execute([$_SESSION['user_id']]);
                $_SESSION['last_activity_update'] = time();
            } catch (Exception $e) {
                // ignore
            }
        }
    }
}

function is_user_online($lastActivity) {
    if (empty($lastActivity)) return false;
    $lastTime = strtotime($lastActivity);
    return (time() - $lastTime) < 300;
}

// Auto-update activity
update_user_activity();

function find_upload(string $path): ?string {
    $path = trim($path);
    if ($path === '') return null;
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $candidates = [];
    if (preg_match('#^(?:/)?uploads/#i', $path)) {
        $candidates[] = ltrim($path, '/');
    } else {
        $candidates[] = 'uploads/verification_docs/' . $path;
        $candidates[] = 'uploads/student_cards/' . $path;
        $candidates[] = 'uploads/' . $path;
        $candidates[] = ltrim($path, '/');
    }
    foreach ($candidates as $candidate) {
        $fs = dirname(__DIR__) . '/' . $candidate;
        if (file_exists($fs)) {
            return $candidate;
        }
    }
    return null;
}

function public_url_for(?string $path): string {
    if (empty($path)) return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    $resolved = find_upload($path);
    $rel = $resolved ?? ltrim($path, '/');
    $scheme = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') == '443') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $urlPath = $base . '/' . ltrim($rel, '/');
    return $scheme . '://' . $host . $urlPath;
}

function site_url(string $path = ''): string {
    if (defined('SITE_URL') && SITE_URL !== '') {
        $base = rtrim(SITE_URL, '/');
        $trimmedPath = ltrim($path, '/\\');
        return $trimmedPath !== '' ? $base . '/' . $trimmedPath : $base;
    }
    $scheme = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') == '443')) ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/') ?: '/';
    $base = $scriptDir === '/' ? '' : trim($scriptDir, '/');
    $segments = [];
    if ($base !== '') $segments[] = $base;
    $trimmedPath = ltrim($path, '/\\');
    if ($trimmedPath !== '') $segments[] = $trimmedPath;
    $uri = implode('/', $segments);
    $suffix = $uri === '' ? '' : '/' . $uri;
    return $scheme . '://' . $host . $suffix;
}

function upload_exists(?string $path): bool {
    if (empty($path)) return false;
    if (preg_match('#^https?://#i', $path)) return true;
    return find_upload($path) !== null;
}
