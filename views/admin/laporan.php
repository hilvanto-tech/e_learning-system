<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/siswaModel.php';
require_once '../../models/presensiModel.php';
require_once '../../models/penilaianModel.php';
require_once '../../models/kelasModel.php';
require_once '../../models/mataPelajaranModel.php';

// Check admin role
check_role(['admin']);

$siswaModel = new SiswaModel();
$presensiModel = new PresensiModel();
$penilaianModel = new PenilaianModel();
$kelasModel = new KelasModel();
$mataPelajaranModel = new MataPelajaranModel();

// Get filter parameters
$idKelas = $_GET['kelas'] ?? '';
$idMataPelajaran = $_GET['mapel'] ?? '';
$tanggalAwal = $_GET['tanggal_awal'] ?? '';
$tanggalAkhir = $_GET['tanggal_akhir'] ?? '';
$jenisLaporan = $_GET['jenis'] ?? '';

// Get data for filters
$allKelas = $kelasModel->getAllKelas();
$allMataPelajaran = $mataPelajaranModel->getAllMataPelajaran();

// Get data based on report type
$laporanData = [];
$laporanTitle = '';

if ($jenisLaporan == 'siswa') {
    $laporanTitle = 'Laporan Data Siswa';
    $laporanData = $siswaModel->getAllSiswa();
    
    if ($idKelas) {
        $laporanData = array_filter($laporanData, function($s) use ($idKelas) {
            return $s['id_kelas'] == $idKelas;
        });
    }
} elseif ($jenisLaporan == 'presensi') {
    $laporanTitle = 'Laporan Presensi Siswa';
    $laporanData = $presensiModel->getAllPresensi();
    
    if ($idKelas) {
        $laporanData = array_filter($laporanData, function($p) use ($idKelas) {
            return $p['id_kelas'] == $idKelas;
        });
    }
    
    if ($tanggalAwal && $tanggalAkhir) {
        $laporanData = array_filter($laporanData, function($p) use ($tanggalAwal, $tanggalAkhir) {
            $tanggal = date('Y-m-d', strtotime($p['tanggal_presensi']));
            return $tanggal >= $tanggalAwal && $tanggal <= $tanggalAkhir;
        });
    }
} elseif ($jenisLaporan == 'nilai') {
    $laporanTitle = 'Laporan Nilai Siswa';
    $laporanData = $penilaianModel->getAllPenilaian();
    
    if ($idKelas) {
        $laporanData = array_filter($laporanData, function($p) use ($idKelas) {
            return $p['id_kelas'] == $idKelas;
        });
    }
    
    if ($idMataPelajaran) {
        $laporanData = array_filter($laporanData, function($p) use ($idMataPelajaran) {
            return $p['id_mata_pelajaran'] == $idMataPelajaran;
        });
    }
}

// Get statistics
$totalSiswa = count($siswaModel->getAllSiswa());
$totalKelas = count($allKelas);
$totalMataPelajaran = count($allMataPelajaran);
$totalPresensi = count($presensiModel->getAllPresensi());
$totalNilai = count($penilaianModel->getAllPenilaian());

$page_title = 'Kelola Laporan';
$current_page = 'laporan';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Siswa
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $totalSiswa ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Kelas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $totalKelas ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-door-open fa-2x text-gray-300"></i>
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
                            Total Presensi
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $totalPresensi ?>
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
                            Total Nilai
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $totalNilai ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar me-2"></i>Kelola Laporan
                </h6>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label for="jenis" class="form-label">Jenis Laporan *</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="">Pilih Jenis Laporan</option>
                            <option value="siswa" <?= $jenisLaporan == 'siswa' ? 'selected' : '' ?>>Data Siswa</option>
                            <option value="presensi" <?= $jenisLaporan == 'presensi' ? 'selected' : '' ?>>Presensi Siswa</option>
                            <option value="nilai" <?= $jenisLaporan == 'nilai' ? 'selected' : '' ?>>Nilai Siswa</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <select class="form-select" id="kelas" name="kelas">
                            <option value="">Semua Kelas</option>
                            <?php foreach ($allKelas as $k): ?>
                            <option value="<?= $k['id_kelas'] ?>" <?= $idKelas == $k['id_kelas'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['nama_kelas']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="mapel" class="form-label">Mata Pelajaran</label>
                        <select class="form-select" id="mapel" name="mapel">
                            <option value="">Semua Mata Pelajaran</option>
                            <?php foreach ($allMataPelajaran as $mp): ?>
                            <option value="<?= $mp['id_mata_pelajaran'] ?>" <?= $idMataPelajaran == $mp['id_mata_pelajaran'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($mp['nama_mapel']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Date Range Filter (for presensi) -->
                <?php if ($jenisLaporan == 'presensi'): ?>
                <form method="GET" class="row g-3 mb-4">
                    <input type="hidden" name="jenis" value="presensi">
                    <input type="hidden" name="kelas" value="<?= htmlspecialchars($idKelas) ?>">
                    <input type="hidden" name="mapel" value="<?= htmlspecialchars($idMataPelajaran) ?>">
                    
                    <div class="col-md-4">
                        <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" 
                               value="<?= htmlspecialchars($tanggalAwal) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" 
                               value="<?= htmlspecialchars($tanggalAkhir) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-calendar me-2"></i>Filter Tanggal
                            </button>
                        </div>
                    </div>
                </form>
                <?php endif; ?>

                <!-- Report Actions -->
                <?php if (!empty($laporanData)): ?>
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="d-flex gap-2">
                            <button class="btn btn-success" onclick="exportToExcel()">
                                <i class="fas fa-file-excel me-2"></i>Export Excel
                            </button>
                            <button class="btn btn-danger" onclick="exportToPDF()">
                                <i class="fas fa-file-pdf me-2"></i>Export PDF
                            </button>
                            <button class="btn btn-info" onclick="printReport()">
                                <i class="fas fa-print me-2"></i>Print
                            </button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Report Content -->
                <?php if (!empty($laporanData)): ?>
                <div class="table-responsive">
                    <h5 class="mb-3"><?= $laporanTitle ?></h5>
                    
                    <?php if ($jenisLaporan == 'siswa'): ?>
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                                <th>Alamat</th>
                                <th>No. Telepon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($laporanData as $index => $s): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($s['nis']) ?></td>
                                <td><?= htmlspecialchars($s['nama_siswa']) ?></td>
                                <td><?= htmlspecialchars($s['nama_kelas']) ?></td>
                                <td><?= ucfirst($s['jenis_kelamin']) ?></td>
                                <td><?= format_tanggal($s['tanggal_lahir']) ?></td>
                                <td><?= htmlspecialchars($s['alamat']) ?></td>
                                <td><?= htmlspecialchars($s['no_telepon']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <?php elseif ($jenisLaporan == 'presensi'): ?>
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($laporanData as $index => $p): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($p['nama_siswa']) ?></td>
                                <td><?= htmlspecialchars($p['nama_kelas']) ?></td>
                                <td><?= htmlspecialchars($p['nama_mapel']) ?></td>
                                <td><?= htmlspecialchars($p['nama_guru']) ?></td>
                                <td><?= format_tanggal($p['tanggal_presensi']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $p['status'] == 'hadir' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($p['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($p['keterangan']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <?php elseif ($jenisLaporan == 'nilai'): ?>
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Jenis</th>
                                <th>Nilai</th>
                                <th>Grade</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($laporanData as $index => $p): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($p['nama_siswa']) ?></td>
                                <td><?= htmlspecialchars($p['nama_kelas']) ?></td>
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
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Pilih jenis laporan untuk melihat data</h5>
                    <p class="text-muted">Gunakan filter di atas untuk memilih jenis laporan yang ingin Anda lihat.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function exportToExcel() {
    // Create a simple Excel export
    const table = document.querySelector('.data-table');
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = [], cols = rows[i].querySelectorAll('td, th');
        
        for (let j = 0; j < cols.length; j++) {
            row.push(cols[j].innerText);
        }
        
        csv.push(row.join(','));
    }
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = '<?= $laporanTitle ?>_' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

function exportToPDF() {
    // Simple PDF export using window.print()
    window.print();
}

function printReport() {
    window.print();
}

// Print styles
window.addEventListener('beforeprint', function() {
    document.body.classList.add('printing');
});

window.addEventListener('afterprint', function() {
    document.body.classList.remove('printing');
});
</script>

<style>
@media print {
    .btn, .card-header, .navbar, .sidebar {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table {
        font-size: 12px;
    }
    
    body {
        font-size: 12px;
    }
}
</style>

<?php include '../../includes/footer.php'; ?>