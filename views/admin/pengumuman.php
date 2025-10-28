<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/pengumumanModel.php';

// Check admin role
check_role(['admin']);

$pengumumanModel = new PengumumanModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        $data = [
            'judul' => sanitize_input($_POST['judul']),
            'isi' => sanitize_input($_POST['isi']),
            'tipe' => $_POST['tipe'],
            'status' => $_POST['status'],
            'created_by' => $_SESSION['user_id']
        ];
        
        if ($pengumumanModel->createPengumuman($data)) {
            $success = 'Pengumuman berhasil dibuat!';
        } else {
            $error = 'Gagal membuat pengumuman!';
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $data = [
            'judul' => sanitize_input($_POST['judul']),
            'isi' => sanitize_input($_POST['isi']),
            'tipe' => $_POST['tipe'],
            'status' => $_POST['status']
        ];
        
        if ($pengumumanModel->updatePengumuman($id, $data)) {
            $success = 'Pengumuman berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui pengumuman!';
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($pengumumanModel->deletePengumuman($id)) {
            $success = 'Pengumuman berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus pengumuman!';
        }
    }
}

// Get all announcements
$pengumuman = $pengumumanModel->getAllPengumuman();

$page_title = 'Manajemen Pengumuman';
$current_page = 'pengumuman';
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Pengumuman</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#pengumumanModal">
                    <i class="fas fa-plus me-2"></i>Tambah Pengumuman
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Dibuat Oleh</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pengumuman as $index => $p): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($p['judul']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $p['tipe'] == 'umum' ? 'primary' : ($p['tipe'] == 'guru' ? 'success' : 'info') ?>">
                                        <?= ucfirst($p['tipe']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $p['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($p['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($p['created_by_name']) ?></td>
                                <td><?= format_tanggal($p['created_at']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewPengumuman(<?= htmlspecialchars(json_encode($p)) ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="editPengumuman(<?= htmlspecialchars(json_encode($p)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deletePengumuman(<?= $p['id_pengumuman'] ?>, '<?= htmlspecialchars($p['judul']) ?>')">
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

<!-- Pengumuman Modal -->
<div class="modal fade" id="pengumumanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pengumumanModalTitle">Tambah Pengumuman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="pengumumanForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="pengumumanId">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Pengumuman *</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tipe" class="form-label">Tipe *</label>
                            <select class="form-select" id="tipe" name="tipe" required>
                                <option value="">Pilih Tipe</option>
                                <option value="umum">Umum</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="isi" class="form-label">Isi Pengumuman *</label>
                        <textarea class="form-control" id="isi" name="isi" rows="6" required></textarea>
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

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pengumuman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h4 id="viewJudul"></h4>
                <div class="mb-3">
                    <span class="badge bg-primary me-2" id="viewTipe"></span>
                    <span class="badge bg-success" id="viewStatus"></span>
                </div>
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-user me-1"></i>
                        <span id="viewCreatedBy"></span> | 
                        <i class="fas fa-calendar me-1"></i>
                        <span id="viewCreatedAt"></span>
                    </small>
                </div>
                <hr>
                <div id="viewIsi"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
                <p>Apakah Anda yakin ingin menghapus pengumuman <strong id="deletePengumumanName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deletePengumumanId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewPengumuman(pengumuman) {
    document.getElementById('viewJudul').textContent = pengumuman.judul;
    document.getElementById('viewTipe').textContent = pengumuman.tipe.charAt(0).toUpperCase() + pengumuman.tipe.slice(1);
    document.getElementById('viewStatus').textContent = pengumuman.status.charAt(0).toUpperCase() + pengumuman.status.slice(1);
    document.getElementById('viewCreatedBy').textContent = pengumuman.created_by_name;
    document.getElementById('viewCreatedAt').textContent = new Date(pengumuman.created_at).toLocaleDateString('id-ID');
    document.getElementById('viewIsi').innerHTML = pengumuman.isi.replace(/\n/g, '<br>');
    
    const modal = new bootstrap.Modal(document.getElementById('viewModal'));
    modal.show();
}

function editPengumuman(pengumuman) {
    document.getElementById('pengumumanModalTitle').textContent = 'Edit Pengumuman';
    document.getElementById('action').value = 'update';
    document.getElementById('pengumumanId').value = pengumuman.id_pengumuman;
    document.getElementById('judul').value = pengumuman.judul;
    document.getElementById('tipe').value = pengumuman.tipe;
    document.getElementById('status').value = pengumuman.status;
    document.getElementById('isi').value = pengumuman.isi;
    
    const modal = new bootstrap.Modal(document.getElementById('pengumumanModal'));
    modal.show();
}

function deletePengumuman(id, name) {
    document.getElementById('deletePengumumanId').value = id;
    document.getElementById('deletePengumumanName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('pengumumanModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('pengumumanForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('pengumumanId').value = '';
    document.getElementById('pengumumanModalTitle').textContent = 'Tambah Pengumuman';
});
</script>

<?php include '../../includes/footer.php'; ?>
