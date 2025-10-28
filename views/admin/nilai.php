<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/penilaianModel.php';
require_once '../../models/siswaModel.php';
require_once '../../models/mataPelajaranModel.php';
require_once '../../models/kelasModel.php';

// Check admin role
check_role(['admin']);

$penilaianModel = new PenilaianModel();
$siswaModel = new SiswaModel();
$mataPelajaranModel = new MataPelajaranModel();
$kelasModel = new KelasModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $data = [
            'id_siswa' => sanitize_input($_POST['id_siswa']),
            'id_mata_pelajaran' => sanitize_input($_POST['id_mata_pelajaran']),
            'id_guru' => sanitize_input($_POST['id_guru']),
            'jenis_penilaian' => sanitize_input($_POST['jenis_penilaian']),
            'nilai' => sanitize_input($_POST['nilai']),
            'tanggal_penilaian' => sanitize_input($_POST['tanggal_penilaian']),
            'keterangan' => sanitize_input($_POST['keterangan'])
        ];
        
        if ($penilaianModel->addPenilaian($data)) {
            $success = 'Nilai berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan nilai!';
        }
    } elseif ($action == 'edit') {
        $id = sanitize_input($_POST['id_penilaian']);
        $data = [
            'id_siswa' => sanitize_input($_POST['id_siswa']),
            'id_mata_pelajaran' => sanitize_input($_POST['id_mata_pelajaran']),
            'id_guru' => sanitize_input($_POST['id_guru']),
            'jenis_penilaian' => sanitize_input($_POST['jenis_penilaian']),
            'nilai' => sanitize_input($_POST['nilai']),
            'tanggal_penilaian' => sanitize_input($_POST['tanggal_penilaian']),
            'keterangan' => sanitize_input($_POST['keterangan'])
        ];
        
        if ($penilaianModel->updatePenilaian($id, $data)) {
            $success = 'Nilai berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui nilai!';
        }
    } elseif ($action == 'delete') {
        $id = sanitize_input($_POST['id_penilaian']);
        
        if ($penilaianModel->deletePenilaian($id)) {
            $success = 'Nilai berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus nilai!';
        }
    }
}

// Get filter parameters
$idMataPelajaran = $_GET['mapel'] ?? '';
$idKelas = $_GET['kelas'] ?? '';
$idSiswa = $_GET['siswa'] ?? '';

// Get all grades
$penilaian = $penilaianModel->getAllPenilaian();

// Filter by mata pelajaran if selected
if ($idMataPelajaran) {
    $penilaian = array_filter($penilaian, function($p) use ($idMataPelajaran) {
        return $p['id_mata_pelajaran'] == $idMataPelajaran;
    });
}

// Filter by kelas if selected
if ($idKelas) {
    $penilaian = array_filter($penilaian, function($p) use ($idKelas) {
        return $p['id_kelas'] == $idKelas;
    });
}

// Filter by siswa if selected
if ($idSiswa) {
    $penilaian = array_filter($penilaian, function($p) use ($idSiswa) {
        return $p['id_siswa'] == $idSiswa;
    });
}

// Get unique mata pelajaran for filter
$mataPelajaran = array_unique(array_column($penilaian, 'nama_mapel', 'id_mata_pelajaran'));

// Get unique kelas for filter
$kelas = array_unique(array_column($penilaian, 'nama_kelas', 'id_kelas'));

// Get unique siswa for filter
$siswa = array_unique(array_column($penilaian, 'nama_siswa', 'id_siswa'));

// Get all mata pelajaran for form
$allMataPelajaran = $mataPelajaranModel->getAllMataPelajaran();

// Get all kelas for form
$allKelas = $kelasModel->getAllKelas();

// Get all siswa for form
$allSiswa = $siswaModel->getAllSiswa();

// Get all guru for form
$allGuru = $guruModel->getAllGuru();

// Get statistics
$totalPenilaian = count($penilaian);
$rataRataNilai = $totalPenilaian > 0 ? array_sum(array_column($penilaian, 'nilai')) / $totalPenilaian : 0;
$distribusiNilai = $penilaianModel->getDistribusiNilai($idMataPelajaran, $idKelas);

$page_title = 'Kelola Nilai';
$current_page = 'nilai';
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

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Penilaian
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $totalPenilaian ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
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
                            Rata-rata Nilai
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= number_format($rataRataNilai, 2) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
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
                            Siswa dengan Nilai A
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $distribusiNilai['A']['jumlah'] ?? 0 ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-star fa-2x text-gray-300"></i>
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
                            Siswa dengan Nilai E
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $distribusiNilai['E']['jumlah'] ?? 0 ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Kelola Nilai
                </h6>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Nilai
                </button>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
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
                    <div class="col-md-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <select class="form-select" id="kelas" name="kelas">
                            <option value="">Semua Kelas</option>
                            <?php foreach ($kelas as $id => $nama): ?>
                            <option value="<?= $id ?>" <?= $idKelas == $id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($nama) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="siswa" class="form-label">Siswa</label>
                        <select class="form-select" id="siswa" name="siswa">
                            <option value="">Semua Siswa</option>
                            <?php foreach ($siswa as $id => $nama): ?>
                            <option value="<?= $id ?>" <?= $idSiswa == $id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($nama) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Detail Nilai -->
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>NIS</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Jenis</th>
                                <th>Nilai</th>
                                <th>Grade</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($penilaian as $index => $p): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($p['nama_siswa']) ?></td>
                                <td><?= htmlspecialchars($p['nis']) ?></td>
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
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editPenilaian(<?= htmlspecialchars(json_encode($p)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deletePenilaian(<?= $p['id_penilaian'] ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($penilaian)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada nilai</h5>
                    <p class="text-muted">Klik tombol "Tambah Nilai" untuk menambahkan nilai siswa.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Nilai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="id_siswa" class="form-label">Siswa *</label>
                        <select class="form-select" id="id_siswa" name="id_siswa" required>
                            <option value="">Pilih Siswa</option>
                            <?php foreach ($allSiswa as $s): ?>
                            <option value="<?= $s['id_siswa'] ?>">
                                <?= htmlspecialchars($s['nama_siswa']) ?> (<?= htmlspecialchars($s['nis']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_mata_pelajaran" class="form-label">Mata Pelajaran *</label>
                        <select class="form-select" id="id_mata_pelajaran" name="id_mata_pelajaran" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            <?php foreach ($allMataPelajaran as $mp): ?>
                            <option value="<?= $mp['id_mata_pelajaran'] ?>">
                                <?= htmlspecialchars($mp['nama_mapel']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_guru" class="form-label">Guru *</label>
                        <select class="form-select" id="id_guru" name="id_guru" required>
                            <option value="">Pilih Guru</option>
                            <?php foreach ($allGuru as $g): ?>
                            <option value="<?= $g['id_guru'] ?>">
                                <?= htmlspecialchars($g['nama_guru']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis_penilaian" class="form-label">Jenis Penilaian *</label>
                        <select class="form-select" id="jenis_penilaian" name="jenis_penilaian" required>
                            <option value="">Pilih Jenis</option>
                            <option value="tugas">Tugas</option>
                            <option value="ujian">Ujian</option>
                            <option value="quiz">Quiz</option>
                            <option value="praktikum">Praktikum</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nilai" class="form-label">Nilai *</label>
                        <input type="number" class="form-control" id="nilai" name="nilai" 
                               min="0" max="100" step="0.01" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_penilaian" class="form-label">Tanggal Penilaian *</label>
                        <input type="datetime-local" class="form-control" id="tanggal_penilaian" 
                               name="tanggal_penilaian" value="<?= date('Y-m-d\TH:i') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Nilai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id_penilaian" id="edit_id_penilaian">
                    
                    <div class="mb-3">
                        <label for="edit_id_siswa" class="form-label">Siswa *</label>
                        <select class="form-select" id="edit_id_siswa" name="id_siswa" required>
                            <option value="">Pilih Siswa</option>
                            <?php foreach ($allSiswa as $s): ?>
                            <option value="<?= $s['id_siswa'] ?>">
                                <?= htmlspecialchars($s['nama_siswa']) ?> (<?= htmlspecialchars($s['nis']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_id_mata_pelajaran" class="form-label">Mata Pelajaran *</label>
                        <select class="form-select" id="edit_id_mata_pelajaran" name="id_mata_pelajaran" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            <?php foreach ($allMataPelajaran as $mp): ?>
                            <option value="<?= $mp['id_mata_pelajaran'] ?>">
                                <?= htmlspecialchars($mp['nama_mapel']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_id_guru" class="form-label">Guru *</label>
                        <select class="form-select" id="edit_id_guru" name="id_guru" required>
                            <option value="">Pilih Guru</option>
                            <?php foreach ($allGuru as $g): ?>
                            <option value="<?= $g['id_guru'] ?>">
                                <?= htmlspecialchars($g['nama_guru']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_jenis_penilaian" class="form-label">Jenis Penilaian *</label>
                        <select class="form-select" id="edit_jenis_penilaian" name="jenis_penilaian" required>
                            <option value="">Pilih Jenis</option>
                            <option value="tugas">Tugas</option>
                            <option value="ujian">Ujian</option>
                            <option value="quiz">Quiz</option>
                            <option value="praktikum">Praktikum</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_nilai" class="form-label">Nilai *</label>
                        <input type="number" class="form-control" id="edit_nilai" name="nilai" 
                               min="0" max="100" step="0.01" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_tanggal_penilaian" class="form-label">Tanggal Penilaian *</label>
                        <input type="datetime-local" class="form-control" id="edit_tanggal_penilaian" 
                               name="tanggal_penilaian" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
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

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus nilai ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id_penilaian" id="delete_id_penilaian">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editPenilaian(penilaian) {
    document.getElementById('edit_id_penilaian').value = penilaian.id_penilaian;
    document.getElementById('edit_id_siswa').value = penilaian.id_siswa;
    document.getElementById('edit_id_mata_pelajaran').value = penilaian.id_mata_pelajaran;
    document.getElementById('edit_id_guru').value = penilaian.id_guru;
    document.getElementById('edit_jenis_penilaian').value = penilaian.jenis_penilaian;
    document.getElementById('edit_nilai').value = penilaian.nilai;
    document.getElementById('edit_tanggal_penilaian').value = penilaian.tanggal_penilaian.replace(' ', 'T');
    document.getElementById('edit_keterangan').value = penilaian.keterangan;
    
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

function deletePenilaian(id) {
    document.getElementById('delete_id_penilaian').value = id;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>

<?php include '../../includes/footer.php'; ?>
