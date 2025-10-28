<?php
session_start();
require_once '../../config/database.php';
require_once '../../controllers/pembagianKelasController.php';
require_once '../../models/tahunAjaranModel.php';

// Check admin role
check_role(['admin']);

$pembagianController = new PembagianKelasController();
$tahunAjaranModel = new TahunAjaranModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $idTahunAjaran = $_POST['id_tahun_ajaran'] ?? null;
    
    if ($action == 'assign') {
        $idSiswa = $_POST['id_siswa'];
        $idKelas = $_POST['id_kelas'];
        
        if ($pembagianController->assignSiswaToKelas($idSiswa, $idKelas, $idTahunAjaran)) {
            $success = 'Siswa berhasil ditempatkan ke kelas!';
        } else {
            $error = 'Gagal menempatkan siswa ke kelas!';
        }
    } elseif ($action == 'move') {
        $idSiswa = $_POST['id_siswa'];
        $idKelasBaru = $_POST['id_kelas_baru'];
        
        if ($pembagianController->moveSiswaToKelas($idSiswa, $idKelasBaru, $idTahunAjaran)) {
            $success = 'Siswa berhasil dipindahkan ke kelas baru!';
        } else {
            $error = 'Gagal memindahkan siswa!';
        }
    } elseif ($action == 'remove') {
        $idSiswa = $_POST['id_siswa'];
        
        if ($pembagianController->removeSiswaFromKelas($idSiswa, $idTahunAjaran)) {
            $success = 'Siswa berhasil dikeluarkan dari kelas!';
        } else {
            $error = 'Gagal mengeluarkan siswa dari kelas!';
        }
    } elseif ($action == 'bulk_assign') {
        $siswaIds = $_POST['siswa_ids'] ?? [];
        $idKelas = $_POST['id_kelas'];
        
        if (!empty($siswaIds) && $pembagianController->bulkAssignSiswaToKelas($siswaIds, $idKelas, $idTahunAjaran)) {
            $success = 'Siswa berhasil ditempatkan ke kelas secara massal!';
        } else {
            $error = 'Gagal menempatkan siswa ke kelas!';
        }
    }
}

// Get current academic year
$tahunAjaranAktif = $tahunAjaranModel->getTahunAjaranAktif();
$idTahunAjaranAktif = $tahunAjaranAktif['id_tahun_ajaran'] ?? null;

// Get all academic years
$tahunAjaranList = $tahunAjaranModel->getAllTahunAjaran();

// Get data based on selected academic year
$selectedTahunAjaran = $_GET['tahun_ajaran'] ?? $idTahunAjaranAktif;
$kelasStats = $pembagianController->getKelasStats($selectedTahunAjaran);
$siswaTanpaKelas = $pembagianController->getSiswaTanpaKelas($selectedTahunAjaran);

$page_title = 'Pembagian Kelas Siswa';
$current_page = 'pembagian_kelas';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filter Tahun Ajaran -->
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Filter Tahun Ajaran</h6>
            </div>
            <div class="card-body">
                <form method="GET" class="d-flex gap-3 align-items-end">
                    <div class="flex-grow-1">
                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                        <select class="form-select" id="tahun_ajaran" name="tahun_ajaran" onchange="this.form.submit()">
                            <?php foreach ($tahunAjaranList as $ta): ?>
                                <option value="<?= $ta['id_tahun_ajaran'] ?>" 
                                        <?= $selectedTahunAjaran == $ta['id_tahun_ajaran'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ta['tahun_ajaran']) ?> - <?= $ta['semester'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Statistik Kelas -->
    <div class="col-lg-12 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Pembagian Kelas</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkAssignModal">
                    <i class="fas fa-users me-2"></i>Penempatan Massal
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Kapasitas</th>
                                <th>Jumlah Siswa</th>
                                <th>Wali Kelas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kelasStats as $index => $kelas): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($kelas['nama_kelas']) ?></td>
                                <td>
                                    <span class="badge bg-info">Kelas <?= $kelas['tingkat'] ?></span>
                                </td>
                                <td><?= $kelas['kapasitas'] ?> siswa</td>
                                <td>
                                    <span class="badge bg-<?= $kelas['jumlah_siswa'] >= $kelas['kapasitas'] ? 'danger' : 'success' ?>">
                                        <?= $kelas['jumlah_siswa'] ?> siswa
                                    </span>
                                </td>
                                <td><?= $kelas['nama_wali_kelas'] ?: '-' ?></td>
                                <td>
                                    <?php if ($kelas['jumlah_siswa'] >= $kelas['kapasitas']): ?>
                                        <span class="badge bg-danger">Penuh</span>
                                    <?php elseif ($kelas['jumlah_siswa'] == 0): ?>
                                        <span class="badge bg-secondary">Kosong</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Tersedia</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewKelasSiswa(<?= $kelas['id_kelas'] ?>, '<?= htmlspecialchars($kelas['nama_kelas']) ?>')">
                                        <i class="fas fa-eye"></i> Lihat Siswa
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
</div>

<div class="row">
    <!-- Siswa Tanpa Kelas -->
    <div class="col-lg-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Siswa Belum Ditempatkan</h6>
                <span class="badge bg-warning"><?= count($siswaTanpaKelas) ?> siswa</span>
            </div>
            <div class="card-body">
                <?php if (empty($siswaTanpaKelas)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="text-success">Semua siswa sudah ditempatkan!</h5>
                        <p class="text-muted">Tidak ada siswa yang belum ditempatkan ke kelas.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIS</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($siswaTanpaKelas as $index => $siswa): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($siswa['nama']) ?></td>
                                    <td><?= htmlspecialchars($siswa['nis']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $siswa['jenis_kelamin'] == 'L' ? 'primary' : 'info' ?>">
                                            <?= $siswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $siswa['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                            <?= ucfirst($siswa['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="assignSiswa(<?= $siswa['id_siswa'] ?>, '<?= htmlspecialchars($siswa['nama']) ?>')">
                                            <i class="fas fa-plus"></i> Tempatkan
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Assign Siswa -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tempatkan Siswa ke Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="assignForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="assign">
                    <input type="hidden" name="id_tahun_ajaran" value="<?= $selectedTahunAjaran ?>">
                    <input type="hidden" name="id_siswa" id="assignSiswaId">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" id="assignSiswaName" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="assignKelas" class="form-label">Pilih Kelas *</label>
                        <select class="form-select" id="assignKelas" name="id_kelas" required>
                            <option value="">Pilih Kelas</option>
                            <?php foreach ($kelasStats as $kelas): ?>
                                <?php if ($kelas['jumlah_siswa'] < $kelas['kapasitas']): ?>
                                    <option value="<?= $kelas['id_kelas'] ?>">
                                        <?= htmlspecialchars($kelas['nama_kelas']) ?> 
                                        (<?= $kelas['jumlah_siswa'] ?>/<?= $kelas['kapasitas'] ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tempatkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bulk Assign -->
<div class="modal fade" id="bulkAssignModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Penempatan Massal Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="bulkAssignForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="bulk_assign">
                    <input type="hidden" name="id_tahun_ajaran" value="<?= $selectedTahunAjaran ?>">
                    
                    <div class="mb-3">
                        <label for="bulkKelas" class="form-label">Pilih Kelas *</label>
                        <select class="form-select" id="bulkKelas" name="id_kelas" required>
                            <option value="">Pilih Kelas</option>
                            <?php foreach ($kelasStats as $kelas): ?>
                                <option value="<?= $kelas['id_kelas'] ?>">
                                    <?= htmlspecialchars($kelas['nama_kelas']) ?> 
                                    (<?= $kelas['jumlah_siswa'] ?>/<?= $kelas['kapasitas'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">Pilih Siswa</label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" onclick="selectAllStudents()">
                                    <i class="fas fa-check-square"></i> Pilih Semua
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="unselectAllStudents()">
                                    <i class="fas fa-square"></i> Batal Pilih
                                </button>
                            </div>
                        </div>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            <?php if (empty($siswaTanpaKelas)): ?>
                                <div class="text-center py-3">
                                    <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Tidak ada siswa yang belum ditempatkan</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($siswaTanpaKelas as $siswa): ?>
                                    <div class="form-check">
                                        <input class="form-check-input student-checkbox" type="checkbox" 
                                               name="siswa_ids[]" value="<?= $siswa['id_siswa'] ?>" 
                                               id="siswa_<?= $siswa['id_siswa'] ?>">
                                        <label class="form-check-label" for="siswa_<?= $siswa['id_siswa'] ?>">
                                            <?= htmlspecialchars($siswa['nama']) ?> (<?= $siswa['nis'] ?>)
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" onclick="return validateBulkAssign()">Tempatkan Massal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal View Kelas Siswa -->
<div class="modal fade" id="viewKelasModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Daftar Siswa Kelas <span id="viewKelasName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="kelasSiswaContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Move Siswa -->
<div class="modal fade" id="moveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pindahkan Siswa ke Kelas Lain</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="moveForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="move">
                    <input type="hidden" name="id_tahun_ajaran" value="<?= $selectedTahunAjaran ?>">
                    <input type="hidden" name="id_siswa" id="moveSiswaId">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" id="moveSiswaName" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="moveKelas" class="form-label">Pindahkan ke Kelas *</label>
                        <select class="form-select" id="moveKelas" name="id_kelas_baru" required>
                            <option value="">Pilih Kelas</option>
                            <?php foreach ($kelasStats as $kelas): ?>
                                <option value="<?= $kelas['id_kelas'] ?>">
                                    <?= htmlspecialchars($kelas['nama_kelas']) ?> 
                                    (<?= $kelas['jumlah_siswa'] ?>/<?= $kelas['kapasitas'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Pindahkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Remove Siswa -->
<div class="modal fade" id="removeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Keluarkan Siswa dari Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mengeluarkan siswa <strong id="removeSiswaName"></strong> dari kelas?</p>
                <p class="text-warning">Siswa akan dikembalikan ke daftar siswa yang belum ditempatkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="id_tahun_ajaran" value="<?= $selectedTahunAjaran ?>">
                    <input type="hidden" name="id_siswa" id="removeSiswaId">
                    <button type="submit" class="btn btn-danger">Keluarkan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function assignSiswa(idSiswa, namaSiswa) {
    document.getElementById('assignSiswaId').value = idSiswa;
    document.getElementById('assignSiswaName').value = namaSiswa;
    
    const modal = new bootstrap.Modal(document.getElementById('assignModal'));
    modal.show();
}

function viewKelasSiswa(idKelas, namaKelas) {
    document.getElementById('viewKelasName').textContent = namaKelas;
    
    // Load siswa data via AJAX
    fetch(`ajax/get_kelas_siswa.php?id_kelas=${idKelas}&id_tahun_ajaran=<?= $selectedTahunAjaran ?>`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('kelasSiswaContent').innerHTML = data;
        })
        .catch(error => {
            document.getElementById('kelasSiswaContent').innerHTML = 
                '<div class="alert alert-danger">Gagal memuat data siswa!</div>';
        });
    
    const modal = new bootstrap.Modal(document.getElementById('viewKelasModal'));
    modal.show();
}

function moveSiswa(idSiswa, namaSiswa) {
    document.getElementById('moveSiswaId').value = idSiswa;
    document.getElementById('moveSiswaName').value = namaSiswa;
    
    const modal = new bootstrap.Modal(document.getElementById('moveModal'));
    modal.show();
}

function removeSiswa(idSiswa, namaSiswa) {
    document.getElementById('removeSiswaId').value = idSiswa;
    document.getElementById('removeSiswaName').textContent = namaSiswa;
    
    const modal = new bootstrap.Modal(document.getElementById('removeModal'));
    modal.show();
}

function selectAllStudents() {
    document.querySelectorAll('.student-checkbox').forEach(checkbox => {
        checkbox.checked = true;
    });
}

function unselectAllStudents() {
    document.querySelectorAll('.student-checkbox').forEach(checkbox => {
        checkbox.checked = false;
    });
}

function validateBulkAssign() {
    const selectedStudents = document.querySelectorAll('.student-checkbox:checked');
    const selectedClass = document.getElementById('bulkKelas').value;
    
    if (!selectedClass) {
        alert('Pilih kelas terlebih dahulu!');
        return false;
    }
    
    if (selectedStudents.length === 0) {
        alert('Pilih minimal satu siswa untuk ditempatkan!');
        return false;
    }
    
    return confirm(`Apakah Anda yakin ingin menempatkan ${selectedStudents.length} siswa ke kelas yang dipilih?`);
}

// Reset forms when modals are hidden
document.getElementById('assignModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('assignForm').reset();
});

document.getElementById('moveModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('moveForm').reset();
});

document.getElementById('bulkAssignModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('bulkAssignForm').reset();
    // Uncheck all checkboxes
    document.querySelectorAll('.student-checkbox').forEach(cb => {
        cb.checked = false;
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
