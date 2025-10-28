<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/guruModel.php';
require_once '../../models/presensiModel.php';

// Check guru role
check_role(['guru']);

$guruModel = new GuruModel();
$presensiModel = new PresensiModel();
require_once '../../models/tugasModel.php';
$tugasModel = new TugasModel();

// Get teacher data
$guru = $guruModel->getGuruByUserId($_SESSION['user_id']);

// Get presensi statistics for this teacher
$presensiStats = $presensiModel->getPresensiStats(['id_guru' => $guru['id_guru']]);

// Get recent presensi
$recentPresensi = $presensiModel->getPresensiByGuru($guru['id_guru'], ['limit' => 10]);

// Get recent assignments
$recentTugas = $tugasModel->getTugasByGuru($guru['id_guru'], ['limit' => 5]);

$page_title = 'Dashboard Guru';
$current_page = 'dashboard';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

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
                            NIP: <?= htmlspecialchars($guru['nip']) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard-teacher fa-3x text-gray-300"></i>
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
                            <i class="fas fa-file-alt me-2"></i>Upload Materi
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="tugas.php" class="btn btn-success btn-block">
                            <i class="fas fa-tasks me-2"></i>Buat Tugas
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="ujian.php" class="btn btn-info btn-block">
                            <i class="fas fa-clipboard-list me-2"></i>Buat Ujian
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="presensi.php" class="btn btn-warning btn-block">
                            <i class="fas fa-user-check me-2"></i>Presensi Manual
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Assignments -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Tugas Terbaru</h6>
                <a href="tugas.php" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i>Tambah
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kelas</th>
                                <th>Deadline</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentTugas as $tugas): ?>
                            <tr>
                                <td><?= htmlspecialchars($tugas['judul']) ?></td>
                                <td><?= htmlspecialchars($tugas['nama_kelas']) ?></td>
                                <td>
                                    <?= format_tanggal($tugas['tanggal_deadline']) ?>
                                    <?php if (strtotime($tugas['tanggal_deadline']) < time()): ?>
                                        <span class="badge bg-danger ms-1">Lewat</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editTugas(<?= htmlspecialchars(json_encode($tugas)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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
                                <th>Siswa</th>
                                <th>Mapel</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($recentPresensi, 0, 5) as $presensi): ?>
                            <tr>
                                <td><?= htmlspecialchars($presensi['nama_siswa']) ?></td>
                                <td><?= htmlspecialchars($presensi['nama_mapel']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $presensi['status'] == 'hadir' ? 'success' : ($presensi['status'] == 'izin' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($presensi['status']) ?>
                                    </span>
                                </td>
                                <td><?= format_tanggal($presensi['tanggal']) ?></td>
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
                <h6 class="m-0 font-weight-bold text-primary">Grafik Presensi</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="presensiChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Tugas Modal -->
<div class="modal fade" id="editTugasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Tugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="tugas.php">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="editTugasId">
                    
                    <div class="mb-3">
                        <label for="editJudul" class="form-label">Judul Tugas *</label>
                        <input type="text" class="form-control" id="editJudul" name="judul" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDeskripsi" class="form-label">Deskripsi *</label>
                        <textarea class="form-control" id="editDeskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDeadline" class="form-label">Deadline *</label>
                        <input type="datetime-local" class="form-control" id="editDeadline" name="tanggal_deadline" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editStatus" class="form-label">Status *</label>
                        <select class="form-select" id="editStatus" name="status" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editTugas(tugas) {
    document.getElementById('editTugasId').value = tugas.id_tugas;
    document.getElementById('editJudul').value = tugas.judul;
    document.getElementById('editDeskripsi').value = tugas.deskripsi;
    document.getElementById('editStatus').value = tugas.status;
    
    // Format datetime for input
    const deadline = new Date(tugas.tanggal_deadline);
    const formattedDeadline = deadline.toISOString().slice(0, 16);
    document.getElementById('editDeadline').value = formattedDeadline;
    
    const modal = new bootstrap.Modal(document.getElementById('editTugasModal'));
    modal.show();
}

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
