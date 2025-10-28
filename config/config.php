<?php
// Application Configuration
define('APP_NAME', 'E-Learning SMP Yapenthom II');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/e_learning');
define('APP_TIMEZONE', 'Asia/Makassar');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'e_learning_smp_yapenthom');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Security Configuration
define('SECRET_KEY', 'your-secret-key-here-change-this');
define('ENCRYPTION_METHOD', 'AES-256-CBC');
define('SESSION_LIFETIME', 3600); // 1 hour

// File Upload Configuration
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'ppt', 'pptx']);

// Pagination Configuration
define('ITEMS_PER_PAGE', 25);

// Email Configuration (if needed)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@smpyapenthom.sch.id');
define('SMTP_FROM_NAME', 'E-Learning SMP Yapenthom II');

// School Information
define('SCHOOL_NAME', 'SMP Yapenthom II Maumere');
define('SCHOOL_ADDRESS', 'Jl. Contoh No. 123, Maumere, NTT');
define('SCHOOL_PHONE', '+62-xxx-xxxx-xxxx');
define('SCHOOL_EMAIL', 'info@smpyapenthom.sch.id');

// Set timezone
date_default_timezone_set(APP_TIMEZONE);

// Error reporting (disable in production)
if (APP_URL === 'http://localhost/e_learning') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Helper functions
function app_url($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

function upload_path($file = '') {
    return UPLOAD_PATH . ltrim($file, '/');
}

function format_currency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function sanitize_filename($filename) {
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
    return $filename;
}

function get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

function is_valid_file_type($filename) {
    $extension = get_file_extension($filename);
    return in_array($extension, ALLOWED_EXTENSIONS);
}

function format_file_size($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, 2) . ' ' . $units[$pow];
}

function time_ago($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'baru saja';
    if ($time < 3600) return floor($time/60) . ' menit yang lalu';
    if ($time < 86400) return floor($time/3600) . ' jam yang lalu';
    if ($time < 2592000) return floor($time/86400) . ' hari yang lalu';
    if ($time < 31536000) return floor($time/2592000) . ' bulan yang lalu';
    return floor($time/31536000) . ' tahun yang lalu';
}

function generate_random_string($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone($phone) {
    return preg_match('/^[0-9+\-\s()]+$/', $phone);
}

function validate_nis($nis) {
    return preg_match('/^[0-9]{8,12}$/', $nis);
}

function validate_nisn($nisn) {
    return preg_match('/^[0-9]{10}$/', $nisn);
}

function validate_nip($nip) {
    return preg_match('/^[0-9]{18}$/', $nip);
}
?>
