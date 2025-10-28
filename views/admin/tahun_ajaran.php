<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/tahunAjaranModel.php';

// Check admin role
check_role(['admin']);

$tahunAjaranModel = new TahunAjaranModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        $data = [
            'tahun_ajaran' => sanitize_input($_POST['tahun_ajaran']),
            'semester' => $_POST['semester'],
            'status' => $_POST['status'],
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai']
        ];
        
        if ($tahunAjaranModel->isTahunAjaranExists($data['tahun_ajaran'], $data['semester'])) {
            $error = 'Tahun ajaran dan semester sudah ada!';
        } else {
            if ($tahunAjaranModel->createTahunAjaran($data)) {
                $success = 'Tahun ajaran berhasil dibuat!';
            } else {
                $error = 'Gagal membuat tahun ajaran!';
            }
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $data = [
            'tahun_ajaran' => sanitize_input($_POST['tahun_ajaran']),
            'semester' => $_POST['semester'],
            'status' => $_POST['status'],
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai']
        ];
        
        if ($tahunAjaranModel->isTahunAjaranExists($data['tahun_ajaran'], $data['semester'], $id)) {
            $error = 'Tahun ajaran dan semester sudah ada!';
        } else {
            if ($tahunAjaranModel->updateTahunAjaran($id, $data)) {
                $success = 'Tahun ajaran berhasil diperbarui!';
            } else {
                $error = 'Gagal memperbarui tahun ajaran!';
            }
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($tahunAjaranModel->deleteTahunAjaran($id)) {
            $success = 'Tahun ajaran berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus tahun ajaran!';
        }
    } elseif ($action == 'set_active') {
        $id = $_POST['id'];
        if ($tahunAjaranModel->setActiveTahunAjaran($id)) {
            $success = 'Tahun ajaran berhasil diaktifkan!';
        } else {
            $error = 'Gagal mengaktifkan tahun ajaran!';
        }
    }
}

// Get all academic years
$tahunAjaran = $tahunAjaranModel->getAllTahunAjaran();

$page_title = 'Manajemen Tahun Ajaran';
$current_page = 'tahun_ajaran';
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

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Tahun Ajaran</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tahunAjaranModal">
                    <i class="fas fa-plus me-2"></i>Tambah Tahun Ajaran
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
                                <th>Semester</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tahunAjaran as $index => $ta): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($ta['tahun_ajaran']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $ta['semester'] == 'Ganjil' ? 'primary' : 'info' ?>">
                                        <?= $ta['semester'] ?>
                                    </span>
                                </td>
                                <td><?= format_tanggal($ta['tanggal_mulai']) ?></td>
                                <td><?= format_tanggal($ta['tanggal_selesai']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $ta['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($ta['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($ta['status'] == 'nonaktif'): ?>
                                    <button class="btn btn-sm btn-success" onclick="setActive(<?= $ta['id_tahun_ajaran'] ?>, '<?= htmlspecialchars($ta['tahun_ajaran']) ?> <?= $ta['semester'] ?>')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-warning" onclick="editTahunAjaran(<?= htmlspecialchars(json_encode($ta)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteTahunAjaran(<?= $ta['id_tahun_ajaran'] ?>, '<?= htmlspecialchars($ta['tahun_ajaran']) ?> <?= $ta['semester'] ?>')">
                                        <i class="fas fa-trash"></i>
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

<!-- Tahun Ajaran Modal -->
<div class="modal fade" id="tahunAjaranModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tahunAjaranModalTitle">Tambah Tahun Ajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="tahunAjaranForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="tahunAjaranId">
                    
                    <div class="mb-3">
                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran *</label>
                        <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                               placeholder="Contoh: 2024/2025" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester *</label>
                        <select class="form-select" id="semester" name="semester" required>
                            <option value="">Pilih Semester</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai *</label>
                            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="nonaktif">Nonaktif</option>
                            <option value="aktif">Aktif</option>
                        </select>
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

<!-- Set Active Modal -->
<div class="modal fade" id="setActiveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Aktifkan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mengaktifkan tahun ajaran <strong id="setActiveName"></strong>?</p>
                <p class="text-warning">Tahun ajaran yang sedang aktif akan dinonaktifkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="set_active">
                    <input type="hidden" name="id" id="setActiveId">
                    <button type="submit" class="btn btn-success">Aktifkan</button>
                </form>
            </div>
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
                <p>Apakah Anda yakin ingin menghapus tahun ajaran <strong id="deleteTahunAjaranName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteTahunAjaranId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editTahunAjaran(tahunAjaran) {
    document.getElementById('tahunAjaranModalTitle').textContent = 'Edit Tahun Ajaran';
    document.getElementById('action').value = 'update';
    document.getElementById('tahunAjaranId').value = tahunAjaran.id_tahun_ajaran;
    document.getElementById('tahun_ajaran').value = tahunAjaran.tahun_ajaran;
    document.getElementById('semester').value = tahunAjaran.semester;
    document.getElementById('tanggal_mulai').value = tahunAjaran.tanggal_mulai;
    document.getElementById('tanggal_selesai').value = tahunAjaran.tanggal_selesai;
    document.getElementById('status').value = tahunAjaran.status;
    
    const modal = new bootstrap.Modal(document.getElementById('tahunAjaranModal'));
    modal.show();
}

function setActive(id, name) {
    document.getElementById('setActiveId').value = id;
    document.getElementById('setActiveName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('setActiveModal'));
    modal.show();
}

function deleteTahunAjaran(id, name) {
    document.getElementById('deleteTahunAjaranId').value = id;
    document.getElementById('deleteTahunAjaranName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('tahunAjaranModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('tahunAjaranForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('tahunAjaranId').value = '';
    document.getElementById('tahunAjaranModalTitle').textContent = 'Tambah Tahun Ajaran';
});
</script>

<?php include '../../includes/footer.php'; ?>
