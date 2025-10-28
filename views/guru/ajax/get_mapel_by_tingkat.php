<?php
session_start();

// Use absolute path to avoid path issues
$root_path = dirname(dirname(dirname(__DIR__)));
require_once $root_path . '/config/database.php';
require_once $root_path . '/models/mataPelajaranModel.php';

// Check guru role
check_role(['guru']);

$mataPelajaranModel = new MataPelajaranModel();

$tingkat = $_GET['tingkat'] ?? null;

if (!$tingkat) {
    echo '<option value="">Parameter tingkat tidak valid</option>';
    exit;
}

// Get subjects by level
$subjects = $mataPelajaranModel->getMataPelajaranByTingkat($tingkat);

if (empty($subjects)) {
    echo '<option value="">Tidak ada mata pelajaran untuk tingkat ' . $tingkat . '</option>';
} else {
    foreach ($subjects as $mapel) {
        echo '<option value="' . $mapel['id_mata_pelajaran'] . '">';
        echo htmlspecialchars($mapel['nama_mapel']) . ' (' . htmlspecialchars($mapel['kode_mapel']) . ')';
        echo '</option>';
    }
}
?>
