<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/siswaModel.php';
require_once '../../models/presensiModel.php';

// Check siswa role
check_role(['siswa']);

$siswaModel = new SiswaModel();
$presensiModel = new PresensiModel();

// Get student data
$siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);

// Check if student data exists
if (!$siswa) {
    $error = 'Data siswa tidak ditemukan!';
    $presensiStats = ['total_presensi' => 0, 'hadir' => 0, 'izin' => 0, 'alpa' => 0];
    $recentPresensi = [];
} else {
    // Get presensi statistics for this student
    $presensiStats = $presensiModel->getPresensiStats(['id_siswa' => $siswa['id_siswa']]);
    
    // Get recent presensi
    $recentPresensi = $presensiModel->getPresensiBySiswa($siswa['id_siswa'], ['limit' => 10]);
}

$page_title = 'Dashboard Siswa';
$current_page = 'dashboard';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Welcome Card -->
    <div class="col-lg-12 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Selamat Datang</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= htmlspecialchars($_SESSION['nama']) ?>
                        </div>
                        <div class="text-muted">
                            <i class="fas fa-id-badge me-1"></i>
                            NIS: <?= htmlspecialchars($siswa['nis'] ?? 'Tidak tersedia') ?>
                            <span class="ms-3">
                                <i class="fas fa-door-open me-1"></i>
                                Kelas: <?= htmlspecialchars($siswa['nama_kelas'] ?? 'Belum ditentukan') ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-graduate fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Presensi Statistics -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Presensi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $presensiStats['total_presensi'] ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Hadir</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $presensiStats['hadir'] ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Izin</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $presensiStats['izin'] ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-times fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Alpa</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $presensiStats['alpa'] ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Actions -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="materi.php" class="btn btn-primary btn-block">
                            <i class="fas fa-book-open me-2"></i>Lihat Materi
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="tugas.php" class="btn btn-success btn-block">
                            <i class="fas fa-tasks me-2"></i>Tugas Saya
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="ujian.php" class="btn btn-info btn-block">
                            <i class="fas fa-clipboard-list me-2"></i>Ujian Saya
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="presensi.php" class="btn btn-warning btn-block">
                            <i class="fas fa-user-check me-2"></i>Presensi Mandiri
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Presensi -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Presensi Terbaru</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Mapel</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($recentPresensi, 0, 5) as $presensi): ?>
                            <tr>
                                <td><?= htmlspecialchars($presensi['nama_mapel']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $presensi['status'] == 'hadir' ? 'success' : ($presensi['status'] == 'izin' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($presensi['status']) ?>
                                    </span>
                                </td>
                                <td><?= format_tanggal($presensi['tanggal']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $presensi['tipe'] == 'manual' ? 'primary' : 'info' ?>">
                                        <?= ucfirst($presensi['tipe']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Presensi Chart -->
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Presensi Saya</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="presensiChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Presensi Chart
const presensiCtx = document.getElementById('presensiChart').getContext('2d');
const presensiChart = new Chart(presensiCtx, {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
        datasets: [{
            data: [
                <?= $presensiStats['hadir'] ?? 0 ?>,
                <?= $presensiStats['izin'] ?? 0 ?>,
                <?= $presensiStats['sakit'] ?? 0 ?>,
                <?= $presensiStats['alpa'] ?? 0 ?>
            ],
            backgroundColor: ['#27ae60', '#f39c12', '#e67e22', '#e74c3c'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
