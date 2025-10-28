<?php
session_start();

// Use absolute path to avoid path issues
$root_path = dirname(dirname(dirname(__DIR__)));
require_once $root_path . '/config/database.php';
require_once $root_path . '/controllers/pembagianKelasController.php';

// Check admin role
check_role(['admin']);

$pembagianController = new PembagianKelasController();

$idKelas = $_GET['id_kelas'] ?? null;
$idTahunAjaran = $_GET['id_tahun_ajaran'] ?? null;

if (!$idKelas || !$idTahunAjaran) {
    echo '<div class="alert alert-danger">Parameter tidak valid!</div>';
    exit;
}

$siswaKelas = $pembagianController->getSiswaByKelas($idKelas, $idTahunAjaran);

if (empty($siswaKelas)) {
    echo '<div class="text-center py-4">';
    echo '<i class="fas fa-users fa-3x text-muted mb-3"></i>';
    echo '<h5 class="text-muted">Belum ada siswa di kelas ini</h5>';
    echo '<p class="text-muted">Siswa belum ditempatkan ke kelas ini.</p>';
    echo '</div>';
} else {
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>No</th>';
    echo '<th>Nama</th>';
    echo '<th>NIS</th>';
    echo '<th>Jenis Kelamin</th>';
    echo '<th>Status</th>';
    echo '<th>Aksi</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    foreach ($siswaKelas as $index => $siswa) {
        echo '<tr>';
        echo '<td>' . ($index + 1) . '</td>';
        echo '<td>' . htmlspecialchars($siswa['nama']) . '</td>';
        echo '<td>' . htmlspecialchars($siswa['nis']) . '</td>';
        echo '<td>';
        echo '<span class="badge bg-' . ($siswa['jenis_kelamin'] == 'L' ? 'primary' : 'info') . '">';
        echo $siswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan';
        echo '</span>';
        echo '</td>';
        echo '<td>';
        echo '<span class="badge bg-' . ($siswa['status'] == 'aktif' ? 'success' : 'secondary') . '">';
        echo ucfirst($siswa['status']);
        echo '</span>';
        echo '</td>';
        echo '<td>';
        echo '<button class="btn btn-sm btn-warning" onclick="moveSiswa(' . $siswa['id_siswa'] . ', \'' . htmlspecialchars($siswa['nama']) . '\')">';
        echo '<i class="fas fa-exchange-alt"></i> Pindah';
        echo '</button>';
        echo '<button class="btn btn-sm btn-danger" onclick="removeSiswa(' . $siswa['id_siswa'] . ', \'' . htmlspecialchars($siswa['nama']) . '\')">';
        echo '<i class="fas fa-times"></i> Keluarkan';
        echo '</button>';
        echo '</td>';
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}
?>
