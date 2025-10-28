<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/mataPelajaranModel.php';

// Check admin role
check_role(['admin']);

$mapelModel = new MataPelajaranModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        $data = [
            'kode_mapel' => strtoupper(sanitize_input($_POST['kode_mapel'])),
            'nama_mapel' => sanitize_input($_POST['nama_mapel']),
            'tingkat' => $_POST['tingkat'],
            'deskripsi' => sanitize_input($_POST['deskripsi'])
        ];
        
        if ($mapelModel->isKodeMapelExists($data['kode_mapel'])) {
            $error = 'Kode mata pelajaran sudah digunakan!';
        } else {
            if ($mapelModel->createMataPelajaran($data)) {
                $success = 'Mata pelajaran berhasil dibuat!';
            } else {
                $error = 'Gagal membuat mata pelajaran!';
            }
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $data = [
            'kode_mapel' => strtoupper(sanitize_input($_POST['kode_mapel'])),
            'nama_mapel' => sanitize_input($_POST['nama_mapel']),
            'tingkat' => $_POST['tingkat'],
            'deskripsi' => sanitize_input($_POST['deskripsi'])
        ];
        
        if ($mapelModel->isKodeMapelExists($data['kode_mapel'], $id)) {
            $error = 'Kode mata pelajaran sudah digunakan!';
        } else {
            if ($mapelModel->updateMataPelajaran($id, $data)) {
                $success = 'Mata pelajaran berhasil diperbarui!';
            } else {
                $error = 'Gagal memperbarui mata pelajaran!';
            }
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($mapelModel->deleteMataPelajaran($id)) {
            $success = 'Mata pelajaran berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus mata pelajaran!';
        }
    }
}

// Get all subjects
$mapel = $mapelModel->getAllMataPelajaran();

$page_title = 'Manajemen Mata Pelajaran';
$current_page = 'mapel';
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mapelModal">
                    <i class="fas fa-plus me-2"></i>Tambah Mata Pelajaran
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Mata Pelajaran</th>
                                <th>Tingkat</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mapel as $index => $m): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($m['kode_mapel']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($m['nama_mapel']) ?></td>
                                <td>
                                    <span class="badge bg-info">Kelas <?= $m['tingkat'] ?></span>
                                </td>
                                <td><?= htmlspecialchars($m['deskripsi']) ?: '-' ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editMapel(<?= htmlspecialchars(json_encode($m)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteMapel(<?= $m['id_mata_pelajaran'] ?>, '<?= htmlspecialchars($m['nama_mapel']) ?>')">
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

<!-- Mapel Modal -->
<div class="modal fade" id="mapelModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mapelModalTitle">Tambah Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="mapelForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="mapelId">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kode_mapel" class="form-label">Kode Mata Pelajaran *</label>
                            <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" 
                                   placeholder="Contoh: MTK" required maxlength="10">
                            <div class="form-text">Maksimal 10 karakter</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tingkat" class="form-label">Tingkat *</label>
                            <select class="form-select" id="tingkat" name="tingkat" required>
                                <option value="">Pilih Tingkat</option>
                                <option value="7">Kelas 7</option>
                                <option value="8">Kelas 8</option>
                                <option value="9">Kelas 9</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_mapel" class="form-label">Nama Mata Pelajaran *</label>
                        <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" 
                               placeholder="Contoh: Matematika" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" 
                                  placeholder="Deskripsi mata pelajaran (opsional)"></textarea>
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
                <p>Apakah Anda yakin ingin menghapus mata pelajaran <strong id="deleteMapelName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteMapelId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editMapel(mapel) {
    document.getElementById('mapelModalTitle').textContent = 'Edit Mata Pelajaran';
    document.getElementById('action').value = 'update';
    document.getElementById('mapelId').value = mapel.id_mapel;
    document.getElementById('kode_mapel').value = mapel.kode_mapel;
    document.getElementById('nama_mapel').value = mapel.nama_mapel;
    document.getElementById('tingkat').value = mapel.tingkat;
    document.getElementById('deskripsi').value = mapel.deskripsi || '';
    
    const modal = new bootstrap.Modal(document.getElementById('mapelModal'));
    modal.show();
}

function deleteMapel(id, name) {
    document.getElementById('deleteMapelId').value = id;
    document.getElementById('deleteMapelName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('mapelModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('mapelForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('mapelId').value = '';
    document.getElementById('mapelModalTitle').textContent = 'Tambah Mata Pelajaran';
});

// Auto-uppercase kode mapel
document.getElementById('kode_mapel').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
</script>

<?php include '../../includes/footer.php'; ?>
