<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/pesanModel.php';
require_once '../../models/guruModel.php';
require_once '../../models/mataPelajaranModel.php';

// Check guru role
check_role(['guru']);

$pesanModel = new PesanModel();
$guruModel = new GuruModel();
$mataPelajaranModel = new MataPelajaranModel();

// Get teacher data
$guru = $guruModel->getGuruByUserId($_SESSION['user_id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $data = [
            'id_user' => $_SESSION['user_id'],
            'id_mata_pelajaran' => sanitize_input($_POST['id_mata_pelajaran']),
            'pesan' => sanitize_input($_POST['pesan']),
            'tanggal_pesan' => date('Y-m-d H:i:s')
        ];
        
        if ($pesanModel->addPesan($data)) {
            $success = 'Pesan berhasil dikirim!';
        } else {
            $error = 'Gagal mengirim pesan!';
        }
    } elseif ($action == 'edit') {
        $id = sanitize_input($_POST['id_pesan']);
        $data = [
            'id_mata_pelajaran' => sanitize_input($_POST['id_mata_pelajaran']),
            'pesan' => sanitize_input($_POST['pesan']),
            'tanggal_pesan' => date('Y-m-d H:i:s')
        ];
        
        if ($pesanModel->updatePesan($id, $data)) {
            $success = 'Pesan berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui pesan!';
        }
    } elseif ($action == 'delete') {
        $id = sanitize_input($_POST['id_pesan']);
        
        if ($pesanModel->deletePesan($id)) {
            $success = 'Pesan berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus pesan!';
        }
    }
}

// Get filter parameters
$idMataPelajaran = $_GET['mapel'] ?? '';
$keyword = $_GET['keyword'] ?? '';

// Get pesan
if ($keyword) {
    $pesan = $pesanModel->searchPesan($keyword, $idMataPelajaran);
} elseif ($idMataPelajaran) {
    $pesan = $pesanModel->getPesanByMataPelajaran($idMataPelajaran);
} else {
    $pesan = $pesanModel->getAllPesan();
}

// Get unique mata pelajaran for filter
$mataPelajaran = array_unique(array_column($pesan, 'nama_mapel', 'id_mata_pelajaran'));

// Get all mata pelajaran for form
$allMataPelajaran = $mataPelajaranModel->getAllMataPelajaran();

// Get pesan count by mata pelajaran
$pesanCount = $pesanModel->getPesanCountByMataPelajaran();

$page_title = 'Forum Diskusi';
$current_page = 'diskusi';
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
                            Total Pesan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($pesan) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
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
                            Mata Pelajaran Aktif
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($mataPelajaran) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-gray-300"></i>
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
                            Pesan Saya
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count(array_filter($pesan, function($p) { return $p['id_pengirim'] == $_SESSION['user_id']; })) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user fa-2x text-gray-300"></i>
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
                            Pesan Siswa
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count(array_filter($pesan, function($p) { return $p['role'] == 'siswa'; })) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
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
                    <i class="fas fa-comments me-2"></i>Forum Diskusi
                </h6>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Kirim Pesan
                </button>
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
                        <label for="keyword" class="form-label">Cari Pesan</label>
                        <input type="text" class="form-control" id="keyword" name="keyword" 
                               value="<?= htmlspecialchars($keyword) ?>" placeholder="Ketik kata kunci...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Cari
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Pesan List -->
                <div class="row">
                    <?php foreach ($pesan as $p): ?>
                    <div class="col-lg-12 mb-3">
                        <div class="card border-left-<?= $p['role'] == 'guru' ? 'success' : 'info' ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">
                                            <?= htmlspecialchars($p['nama_pengirim']) ?>
                                            <span class="badge bg-<?= $p['role'] == 'guru' ? 'success' : 'info' ?> ms-2">
                                                <?= ucfirst($p['role']) ?>
                                            </span>
                                        </h6>
                                        <small class="text-muted">
                                            <?= format_tanggal_waktu($p['created_at']) ?> • 
                                            <?= htmlspecialchars($p['nama_mapel']) ?>
                                        </small>
                                    </div>
                                    <?php if ($p['id_pengirim'] == $_SESSION['user_id']): ?>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <button class="dropdown-item" onclick="editPesan(<?= htmlspecialchars(json_encode($p)) ?>)">
                                                    <i class="fas fa-edit me-2"></i>Edit
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item text-danger" onclick="deletePesan(<?= $p['id_pesan'] ?>)">
                                                    <i class="fas fa-trash me-2"></i>Hapus
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($p['isi'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($pesan)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada pesan</h5>
                    <p class="text-muted">Klik tombol "Kirim Pesan" untuk memulai diskusi.</p>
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
                <h5 class="modal-title">Kirim Pesan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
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
                        <label for="pesan" class="form-label">Pesan *</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="5" 
                                  placeholder="Tulis pesan Anda di sini..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim</button>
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
                <h5 class="modal-title">Edit Pesan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id_pesan" id="edit_id_pesan">
                    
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
                        <label for="edit_pesan" class="form-label">Pesan *</label>
                        <textarea class="form-control" id="edit_pesan" name="pesan" rows="5" required></textarea>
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
                <p>Apakah Anda yakin ingin menghapus pesan ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id_pesan" id="delete_id_pesan">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editPesan(pesan) {
    document.getElementById('edit_id_pesan').value = pesan.id_pesan;
    document.getElementById('edit_id_mata_pelajaran').value = pesan.id_mata_pelajaran;
    document.getElementById('edit_pesan').value = pesan.pesan;
    
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

function deletePesan(id) {
    document.getElementById('delete_id_pesan').value = id;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>

<?php include '../../includes/footer.php'; ?>
