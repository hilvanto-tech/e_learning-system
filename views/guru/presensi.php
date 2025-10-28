<?php
session_start();
require_once '../../config/database.php';
require_once '../../controllers/presensiController.php';
require_once '../../models/guruModel.php';
require_once '../../models/siswaModel.php';
require_once '../../models/mataPelajaranModel.php';

// Check guru role
check_role(['guru']);

$presensiController = new PresensiController();
$guruModel = new GuruModel();
$siswaModel = new SiswaModel();
$mataPelajaranModel = new MataPelajaranModel();

// Get teacher data
$guru = $guruModel->getGuruByUserId($_SESSION['user_id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = $presensiController->handlePresensiManual();
    if ($result['success']) {
        echo "<script>showSuccess('" . $result['message'] . "');</script>";
    } else {
        echo "<script>showError('" . $result['message'] . "');</script>";
    }
}

// Get classes and subjects
$classes = $guruModel->getAllKelas(); // Get all classes for presensi
$subjects = $mataPelajaranModel->getAllMataPelajaran(); // Get all subjects

$page_title = 'Presensi Manual';
$current_page = 'presensi';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Presensi Manual Siswa</h6>
            </div>
            <div class="card-body">
                <form method="POST" id="presensiForm">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="id_kelas" class="form-label">Kelas</label>
                            <select class="form-select" id="id_kelas" name="id_kelas" required onchange="loadMapelByKelas()">
                                <option value="">Pilih Kelas</option>
                                <?php foreach ($classes as $kelas): ?>
                                    <option value="<?= $kelas['id_kelas'] ?>" data-tingkat="<?= $kelas['tingkat'] ?>">
                                        <?= htmlspecialchars($kelas['nama_kelas']) ?> (Kelas <?= $kelas['tingkat'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                            <select class="form-select" id="id_mapel" name="id_mapel" required>
                                <option value="">Pilih Mata Pelajaran</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary" onclick="loadStudents()">
                                <i class="fas fa-search me-2"></i>Load Data Siswa
                            </button>
                        </div>
                    </div>
                    
                    <div id="studentsList" style="display: none;">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Jam Masuk</th>
                                        <th>Jam Keluar</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody id="studentsTableBody">
                                    <!-- Students will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Simpan Presensi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Riwayat Presensi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Mapel</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Status</th>
                                <th>Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recentPresensi = $presensiController->getPresensiByGuru($guru['id_guru']);
                            foreach ($recentPresensi as $presensi): 
                            ?>
                            <tr>
                                <td><?= format_tanggal($presensi['tanggal']) ?></td>
                                <td><?= htmlspecialchars($presensi['nis']) ?></td>
                                <td><?= htmlspecialchars($presensi['nama_siswa']) ?></td>
                                <td><?= htmlspecialchars($presensi['nama_kelas']) ?></td>
                                <td><?= htmlspecialchars($presensi['nama_mapel']) ?></td>
                                <td><?= $presensi['jam_masuk'] ?: '-' ?></td>
                                <td><?= $presensi['jam_keluar'] ?: '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $presensi['status'] == 'hadir' ? 'success' : ($presensi['status'] == 'izin' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($presensi['status']) ?>
                                    </span>
                                </td>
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

<script>
function loadMapelByKelas() {
    const selectedKelas = document.getElementById('id_kelas');
    const mapelSelect = document.getElementById('id_mapel');
    const tingkat = selectedKelas.options[selectedKelas.selectedIndex].getAttribute('data-tingkat');
    
    // Reset mata pelajaran
    mapelSelect.innerHTML = '<option value="">Pilih Mata Pelajaran</option>';
    
    if (tingkat) {
        // Load mata pelajaran via AJAX
        fetch(`ajax/get_mapel_by_tingkat.php?tingkat=${tingkat}`)
            .then(response => response.text())
            .then(data => {
                mapelSelect.innerHTML = '<option value="">Pilih Mata Pelajaran</option>' + data;
            })
            .catch(error => {
                console.error('Error loading mata pelajaran:', error);
                mapelSelect.innerHTML = '<option value="">Error loading mata pelajaran</option>';
            });
    }
}

function loadStudents() {
    const idKelas = document.getElementById('id_kelas').value;
    const idMapel = document.getElementById('id_mapel').value;
    const tanggal = document.getElementById('tanggal').value;
    
    if (!idKelas || !idMapel || !tanggal) {
        alert('Pilih kelas, mata pelajaran, dan tanggal terlebih dahulu!');
        return;
    }
    
    // Show loading
    document.getElementById('studentsList').style.display = 'block';
    document.getElementById('studentsTableBody').innerHTML = '<tr><td colspan="6" class="text-center">Loading...</td></tr>';
    
    // Load students via AJAX
    fetch(`ajax/get_siswa_by_kelas.php?id_kelas=${idKelas}&tanggal=${tanggal}&id_mapel=${idMapel}`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('studentsTableBody').innerHTML = data;
        })
        .catch(error => {
            document.getElementById('studentsTableBody').innerHTML = 
                '<tr><td colspan="6" class="text-center text-danger">Gagal memuat data siswa!</td></tr>';
        });
}
</script>

<?php include '../../includes/footer.php'; ?>
