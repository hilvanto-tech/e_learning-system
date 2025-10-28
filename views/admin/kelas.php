<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/kelasModel.php';
require_once '../../models/guruModel.php';

// Check admin role
check_role(['admin']);

$kelasModel = new KelasModel();
$guruModel = new GuruModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        $data = [
            'nama_kelas' => sanitize_input($_POST['nama_kelas']),
            'tingkat' => $_POST['tingkat'],
            'kapasitas' => $_POST['kapasitas'],
            'wali_kelas' => $_POST['wali_kelas'] ?: null
        ];
        
        if ($kelasModel->isNamaKelasExists($data['nama_kelas'])) {
            $error = 'Nama kelas sudah digunakan!';
        } else {
            if ($kelasModel->createKelas($data)) {
                $success = 'Kelas berhasil dibuat!';
            } else {
                $error = 'Gagal membuat kelas!';
            }
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $data = [
            'nama_kelas' => sanitize_input($_POST['nama_kelas']),
            'tingkat' => $_POST['tingkat'],
            'kapasitas' => $_POST['kapasitas'],
            'wali_kelas' => $_POST['wali_kelas'] ?: null
        ];
        
        if ($kelasModel->isNamaKelasExists($data['nama_kelas'], $id)) {
            $error = 'Nama kelas sudah digunakan!';
        } else {
            if ($kelasModel->updateKelas($id, $data)) {
                $success = 'Kelas berhasil diperbarui!';
            } else {
                $error = 'Gagal memperbarui kelas!';
            }
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($kelasModel->deleteKelas($id)) {
            $success = 'Kelas berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus kelas!';
        }
    }
}

// Get all classes
$kelas = $kelasModel->getAllKelas();
$guru = $guruModel->getAllGuru();

$page_title = 'Manajemen Kelas';
$current_page = 'kelas';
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Kelas</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kelasModal">
                    <i class="fas fa-plus me-2"></i>Tambah Kelas
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Kapasitas</th>
                                <th>Wali Kelas</th>
                                <th>Jumlah Siswa</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kelas as $index => $k): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($k['nama_kelas']) ?></td>
                                <td>
                                    <span class="badge bg-info">Kelas <?= $k['tingkat'] ?></span>
                                </td>
                                <td><?= $k['kapasitas'] ?> siswa</td>
                                <td><?= $k['nama_wali_kelas'] ?: '-' ?></td>
                                <td>
                                    <span class="badge bg-success">0</span>
                                    <!-- Implement get student count -->
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editKelas(<?= htmlspecialchars(json_encode($k)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteKelas(<?= $k['id_kelas'] ?>, '<?= htmlspecialchars($k['nama_kelas']) ?>')">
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

<!-- Kelas Modal -->
<div class="modal fade" id="kelasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kelasModalTitle">Tambah Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="kelasForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="kelasId">
                    
                    <div class="mb-3">
                        <label for="nama_kelas" class="form-label">Nama Kelas *</label>
                        <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" 
                               placeholder="Contoh: VII A" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tingkat" class="form-label">Tingkat *</label>
                        <select class="form-select" id="tingkat" name="tingkat" required>
                            <option value="">Pilih Tingkat</option>
                            <option value="7">Kelas 7</option>
                            <option value="8">Kelas 8</option>
                            <option value="9">Kelas 9</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas *</label>
                        <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                               min="1" max="50" value="30" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="wali_kelas" class="form-label">Wali Kelas</label>
                        <select class="form-select" id="wali_kelas" name="wali_kelas">
                            <option value="">Pilih Wali Kelas (Opsional)</option>
                            <?php foreach ($guru as $g): ?>
                            <option value="<?= $g['id_guru'] ?>">
                                <?= htmlspecialchars($g['nama']) ?> (<?= $g['nip'] ?>)
                            </option>
                            <?php endforeach; ?>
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
                <p>Apakah Anda yakin ingin menghapus kelas <strong id="deleteKelasName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteKelasId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editKelas(kelas) {
    document.getElementById('kelasModalTitle').textContent = 'Edit Kelas';
    document.getElementById('action').value = 'update';
    document.getElementById('kelasId').value = kelas.id_kelas;
    document.getElementById('nama_kelas').value = kelas.nama_kelas;
    document.getElementById('tingkat').value = kelas.tingkat;
    document.getElementById('kapasitas').value = kelas.kapasitas;
    document.getElementById('wali_kelas').value = kelas.wali_kelas || '';
    
    const modal = new bootstrap.Modal(document.getElementById('kelasModal'));
    modal.show();
}

function deleteKelas(id, name) {
    document.getElementById('deleteKelasId').value = id;
    document.getElementById('deleteKelasName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('kelasModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('kelasForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('kelasId').value = '';
    document.getElementById('kelasModalTitle').textContent = 'Tambah Kelas';
});
</script>

<?php include '../../includes/footer.php'; ?>
