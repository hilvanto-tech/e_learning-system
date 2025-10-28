<?php
session_start();
require_once 'config/database.php';

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header('Location: views/admin/dashboard.php');
            break;
        case 'guru':
            header('Location: views/guru/dashboard.php');
            break;
        case 'siswa':
            header('Location: views/siswa/dashboard.php');
            break;
    }
    exit();
}

// Redirect ke halaman login
header('Location: login.php');
exit();
?>
