<?php
// Konfigurasi Database
$host = 'localhost';
$dbname = 'e_learning_smp_yapenthom';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Fungsi helper untuk keamanan
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk cek session
function check_session() {
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

// Fungsi untuk cek role
function check_role($allowed_roles) {
    check_session();
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        redirect('login.php');
    }
}

// Fungsi untuk format tanggal Indonesia
function format_tanggal($tanggal, $format = 'd-m-Y') {
    return date($format, strtotime($tanggal));
}

// Fungsi untuk format tanggal dan waktu Indonesia
function format_tanggal_waktu($tanggal, $format = 'd-m-Y H:i') {
    return date($format, strtotime($tanggal));
}
?>
