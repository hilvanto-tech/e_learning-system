<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/penilaianModel.php';
require_once '../../models/siswaModel.php';

// Check siswa role
check_role(['siswa']);

$penilaianModel = new PenilaianModel();
$siswaModel = new SiswaModel();

// Get student data
$siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);

// Get filter parameters
$idMataPelajaran = $_GET['mapel'] ?? '';
$jenisPenilaian = $_GET['jenis'] ?? '';

// Check if student data exists
if (!$siswa) {
    $penilaian = [];
    $mataPelajaran = [];
    $rataRata = [];
} else {
    
    // Get student's grades
    $penilaian = $penilaianModel->getPenilaianBySiswa($siswa['id_siswa']);

    // Filter by mata pelajaran if selected
    if ($idMataPelajaran) {
        $penilaian = array_filter($penilaian, function($p) use ($idMataPelajaran) {
            return $p['id_mata_pelajaran'] == $idMataPelajaran;
        });
    }
    
    // Filter by jenis penilaian if selected
    if ($jenisPenilaian) {
        $penilaian = array_filter($penilaian, function($p) use ($jenisPenilaian) {
            return $p['jenis_penilaian'] == $jenisPenilaian;
        });
    }
    
    // Get unique mata pelajaran for filter
    $mataPelajaran = array_unique(array_column($penilaian, 'nama_mapel', 'id_mata_pelajaran'));
    
    // Get average scores by mata pelajaran
    $rataRata = [];
    foreach ($mataPelajaran as $id => $nama) {
        $avg = $penilaianModel->getRataRataNilai($siswa['id_siswa'], $id);
        $rataRata[$id] = $avg;
    }
}

$page_title = 'Nilai Saya';
$current_page = 'nilai';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Nilai Saya
                </h6>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="mapel" class="form-label">Mata Pelajaran</label>
                        <select class="form-select" id="mapel" name="mapel">
                            <option value="">Semua Mata Pelajaran</option>
                            <?php foreach ($mataPelajaran as $id => $nama): ?>
                            <option value="<?= $id ?>" <?= $idMataPelajaran == $id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($nama) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="jenis" class="form-label">Jenis Penilaian</label>
                        <select class="form-select" id="jenis" name="jenis">
                            <option value="">Semua Jenis</option>
                            <option value="tugas" <?= $jenisPenilaian == 'tugas' ? 'selected' : '' ?>>Tugas</option>
                            <option value="ujian" <?= $jenisPenilaian == 'ujian' ? 'selected' : '' ?>>Ujian</option>
                            <option value="quiz" <?= $jenisPenilaian == 'quiz' ? 'selected' : '' ?>>Quiz</option>
                            <option value="praktikum" <?= $jenisPenilaian == 'praktikum' ? 'selected' : '' ?>>Praktikum</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Rata-rata per Mata Pelajaran -->
                <div class="row mb-4">
                    <?php foreach ($rataRata as $id => $avg): ?>
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-primary">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    <?= htmlspecialchars($mataPelajaran[$id]) ?>
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($avg['rata_rata'], 2) ?>
                                </div>
                                <div class="text-xs text-muted">
                                    <?= $avg['total_penilaian'] ?> penilaian
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Detail Nilai -->
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Jenis Penilaian</th>
                                <th>Nilai</th>
                                <th>Grade</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($penilaian as $index => $p): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($p['nama_mapel']) ?></td>
                                <td><?= htmlspecialchars($p['nama_guru']) ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= ucfirst($p['jenis_penilaian']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold <?= $p['nilai'] >= 80 ? 'text-success' : ($p['nilai'] >= 60 ? 'text-warning' : 'text-danger') ?>">
                                        <?= $p['nilai'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $grade = '';
                                    $gradeClass = '';
                                    if ($p['nilai'] >= 90) {
                                        $grade = 'A';
                                        $gradeClass = 'success';
                                    } elseif ($p['nilai'] >= 80) {
                                        $grade = 'B';
                                        $gradeClass = 'primary';
                                    } elseif ($p['nilai'] >= 70) {
                                        $grade = 'C';
                                        $gradeClass = 'warning';
                                    } elseif ($p['nilai'] >= 60) {
                                        $grade = 'D';
                                        $gradeClass = 'danger';
                                    } else {
                                        $grade = 'E';
                                        $gradeClass = 'danger';
                                    }
                                    ?>
                                    <span class="badge bg-<?= $gradeClass ?>"><?= $grade ?></span>
                                </td>
                                <td><?= format_tanggal_waktu($p['tanggal_penilaian']) ?></td>
                                <td><?= htmlspecialchars($p['keterangan']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($penilaian)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada nilai</h5>
                    <p class="text-muted">Nilai akan muncul setelah guru melakukan penilaian.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart Modal -->
<div class="modal fade" id="chartModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Grafik Nilai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <canvas id="nilaiChart" width="400" height="200"></canvas>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
// Chart functionality
function showChart() {
    const modal = new bootstrap.Modal(document.getElementById('chartModal'));
    modal.show();
    
    // Create chart after modal is shown
    setTimeout(() => {
        createChart();
    }, 500);
}

function createChart() {
    const ctx = document.getElementById('nilaiChart').getContext('2d');
    
    // Sample data - replace with actual data from PHP
    const data = {
        labels: ['Tugas 1', 'Tugas 2', 'Ujian 1', 'Quiz 1', 'Ujian 2'],
        datasets: [{
            label: 'Nilai',
            data: [85, 90, 78, 92, 88],
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            tension: 0.1
        }]
    };
    
    const config = {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    };
    
    new Chart(ctx, config);
}
</script>

<?php include '../../includes/footer.php'; ?>
