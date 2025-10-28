<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/materiModel.php';
require_once '../../models/guruModel.php';
require_once '../../models/kelasModel.php';
require_once '../../models/mataPelajaranModel.php';

// Check guru role
check_role(['guru']);

$materiModel = new MateriModel();
$guruModel = new GuruModel();
$kelasModel = new KelasModel();
$mapelModel = new MataPelajaranModel();

// Get teacher data
$guru = $guruModel->getGuruByUserId($_SESSION['user_id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        $data = [
            'id_guru' => $guru['id_guru'],
            'id_mata_pelajaran' => $_POST['id_mata_pelajaran'],
            'id_kelas' => $_POST['id_kelas'],
            'judul' => sanitize_input($_POST['judul']),
            'deskripsi' => sanitize_input($_POST['deskripsi']),
            'file_materi' => $_POST['file_materi'] ?? null,
            'tipe_file' => $_POST['tipe_file'] ?? null,
            'status' => $_POST['status']
        ];
        
        if ($materiModel->createMateri($data)) {
            $success = 'Materi ajar berhasil dibuat!';
        } else {
            $error = 'Gagal membuat materi ajar!';
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $data = [
            'judul' => sanitize_input($_POST['judul']),
            'deskripsi' => sanitize_input($_POST['deskripsi']),
            'file_materi' => $_POST['file_materi'] ?? null,
            'tipe_file' => $_POST['tipe_file'] ?? null,
            'status' => $_POST['status']
        ];
        
        if ($materiModel->updateMateri($id, $data)) {
            $success = 'Materi ajar berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui materi ajar!';
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($materiModel->deleteMateri($id)) {
            $success = 'Materi ajar berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus materi ajar!';
        }
    }
}

// Get materials by this teacher
$materi = $materiModel->getMateriByGuru($guru['id_guru']);
$kelas = $kelasModel->getAllKelas();
$mapel = $mapelModel->getAllMataPelajaran();

$page_title = 'Materi Ajar';
$current_page = 'materi';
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Materi Ajar</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#materiModal">
                    <i class="fas fa-plus me-2"></i>Tambah Materi
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>File</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materi as $index => $m): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($m['judul']) ?></td>
                                <td><?= htmlspecialchars($m['nama_mapel']) ?></td>
                                <td><?= htmlspecialchars($m['nama_kelas']) ?></td>
                                <td>
                                    <?php if ($m['file_materi']): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-file me-1"></i>
                                            <?= strtoupper($m['tipe_file']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $m['status'] == 'publish' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($m['status']) ?>
                                    </span>
                                </td>
                                <td><?= format_tanggal($m['created_at']) ?></td>
                                <td>
                                    <?php if ($m['file_materi']): ?>
                                    <a href="../../uploads/<?= $m['file_materi'] ?>" class="btn btn-sm btn-info" target="_blank">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-warning" onclick="editMateri(<?= htmlspecialchars(json_encode($m)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteMateri(<?= $m['id_materi'] ?>, '<?= htmlspecialchars($m['judul']) ?>')">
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

<!-- Materi Modal -->
<div class="modal fade" id="materiModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="materiModalTitle">Tambah Materi Ajar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="materiForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="materiId">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Materi *</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_mata_pelajaran" class="form-label">Mata Pelajaran *</label>
                            <select class="form-select" id="id_mata_pelajaran" name="id_mata_pelajaran" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                <?php foreach ($mapel as $mp): ?>
                                <option value="<?= $mp['id_mata_pelajaran'] ?>">
                                    <?= htmlspecialchars($mp['nama_mapel']) ?> (Kelas <?= $mp['tingkat'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_kelas" class="form-label">Kelas *</label>
                            <select class="form-select" id="id_kelas" name="id_kelas" required>
                                <option value="">Pilih Kelas</option>
                                <?php foreach ($kelas as $k): ?>
                                <option value="<?= $k['id_kelas'] ?>">
                                    <?= htmlspecialchars($k['nama_kelas']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="file_materi" class="form-label">File Materi</label>
                        <input type="file" class="form-control" id="file_materi" name="file_materi" 
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.mp4,.avi,.mov">
                        <div class="form-text">Format yang didukung: PDF, DOC, DOCX, PPT, PPTX, MP4, AVI, MOV (Max 10MB)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="draft">Draft</option>
                            <option value="publish">Publish</option>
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

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus materi <strong id="deleteMateriName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteMateriId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editMateri(materi) {
    document.getElementById('materiModalTitle').textContent = 'Edit Materi Ajar';
    document.getElementById('action').value = 'update';
    document.getElementById('materiId').value = materi.id_materi;
    document.getElementById('judul').value = materi.judul;
    document.getElementById('id_mapel').value = materi.id_mapel;
    document.getElementById('id_kelas').value = materi.id_kelas;
    document.getElementById('deskripsi').value = materi.deskripsi || '';
    document.getElementById('status').value = materi.status;
    
    // Hide file input for edit
    document.getElementById('file_materi').parentElement.style.display = 'none';
    
    const modal = new bootstrap.Modal(document.getElementById('materiModal'));
    modal.show();
}

function deleteMateri(id, name) {
    document.getElementById('deleteMateriId').value = id;
    document.getElementById('deleteMateriName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('materiModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('materiForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('materiId').value = '';
    document.getElementById('materiModalTitle').textContent = 'Tambah Materi Ajar';
    
    // Show file input for create
    document.getElementById('file_materi').parentElement.style.display = 'block';
});

// File upload preview
document.getElementById('file_materi').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const fileSize = file.size / 1024 / 1024; // Convert to MB
        if (fileSize > 10) {
            alert('File terlalu besar! Maksimal 10MB.');
            this.value = '';
            return;
        }
        
        const fileName = file.name;
        const fileExt = fileName.split('.').pop().toLowerCase();
        const allowedExts = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'mp4', 'avi', 'mov'];
        
        if (!allowedExts.includes(fileExt)) {
            alert('Format file tidak didukung!');
            this.value = '';
            return;
        }
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
