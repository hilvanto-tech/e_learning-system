<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/kalenderModel.php';

// Check admin role
check_role(['admin']);

$kalenderModel = new KalenderModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        $data = [
            'judul' => sanitize_input($_POST['judul']),
            'deskripsi' => sanitize_input($_POST['deskripsi']),
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai'] ?: $_POST['tanggal_mulai'],
            'tipe' => $_POST['tipe'],
            'created_by' => $_SESSION['user_id']
        ];
        
        if ($kalenderModel->createKalender($data)) {
            $success = 'Event kalender berhasil dibuat!';
        } else {
            $error = 'Gagal membuat event kalender!';
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $data = [
            'judul' => sanitize_input($_POST['judul']),
            'deskripsi' => sanitize_input($_POST['deskripsi']),
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai'] ?: $_POST['tanggal_mulai'],
            'tipe' => $_POST['tipe']
        ];
        
        if ($kalenderModel->updateKalender($id, $data)) {
            $success = 'Event kalender berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui event kalender!';
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($kalenderModel->deleteKalender($id)) {
            $success = 'Event kalender berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus event kalender!';
        }
    }
}

// Get all calendar events
$kalender = $kalenderModel->getAllKalender();

$page_title = 'Kalender Akademik';
$current_page = 'kalender';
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
                <h6 class="m-0 font-weight-bold text-primary">Kalender Akademik</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kalenderModal">
                    <i class="fas fa-plus me-2"></i>Tambah Event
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
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Dibuat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kalender as $index => $k): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($k['judul']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $k['tipe'] == 'libur' ? 'danger' : ($k['tipe'] == 'ujian' ? 'warning' : ($k['tipe'] == 'kegiatan' ? 'info' : 'secondary')) ?>">
                                        <?= ucfirst($k['tipe']) ?>
                                    </span>
                                </td>
                                <td><?= format_tanggal($k['tanggal_mulai']) ?></td>
                                <td><?= format_tanggal($k['tanggal_selesai']) ?></td>
                                <td><?= htmlspecialchars($k['created_by_name']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewKalender(<?= htmlspecialchars(json_encode($k)) ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="editKalender(<?= htmlspecialchars(json_encode($k)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteKalender(<?= $k['id_kalender'] ?>, '<?= htmlspecialchars($k['judul']) ?>')">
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

<!-- Kalender Modal -->
<div class="modal fade" id="kalenderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kalenderModalTitle">Tambah Event Kalender</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="kalenderForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="kalenderId">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Event *</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tipe" class="form-label">Tipe Event *</label>
                            <select class="form-select" id="tipe" name="tipe" required>
                                <option value="">Pilih Tipe</option>
                                <option value="libur">Libur</option>
                                <option value="ujian">Ujian</option>
                                <option value="kegiatan">Kegiatan</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai">
                        <div class="form-text">Kosongkan jika event hanya satu hari</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"></textarea>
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
                <h5 class="modal-title">Detail Event Kalender</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h4 id="viewJudul"></h4>
                <div class="mb-3">
                    <span class="badge bg-primary me-2" id="viewTipe"></span>
                </div>
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        <span id="viewTanggal"></span> | 
                        <i class="fas fa-user me-1"></i>
                        <span id="viewCreatedBy"></span>
                    </small>
                </div>
                <hr>
                <div id="viewDeskripsi"></div>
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
                <p>Apakah Anda yakin ingin menghapus event <strong id="deleteKalenderName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteKalenderId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewKalender(kalender) {
    document.getElementById('viewJudul').textContent = kalender.judul;
    document.getElementById('viewTipe').textContent = kalender.tipe.charAt(0).toUpperCase() + kalender.tipe.slice(1);
    
    const tanggalMulai = new Date(kalender.tanggal_mulai).toLocaleDateString('id-ID');
    const tanggalSelesai = new Date(kalender.tanggal_selesai).toLocaleDateString('id-ID');
    const tanggal = kalender.tanggal_mulai === kalender.tanggal_selesai ? 
        tanggalMulai : `${tanggalMulai} - ${tanggalSelesai}`;
    document.getElementById('viewTanggal').textContent = tanggal;
    
    document.getElementById('viewCreatedBy').textContent = kalender.created_by_name;
    document.getElementById('viewDeskripsi').innerHTML = kalender.deskripsi ? 
        kalender.deskripsi.replace(/\n/g, '<br>') : '<em>Tidak ada deskripsi</em>';
    
    const modal = new bootstrap.Modal(document.getElementById('viewModal'));
    modal.show();
}

function editKalender(kalender) {
    document.getElementById('kalenderModalTitle').textContent = 'Edit Event Kalender';
    document.getElementById('action').value = 'update';
    document.getElementById('kalenderId').value = kalender.id_kalender;
    document.getElementById('judul').value = kalender.judul;
    document.getElementById('tipe').value = kalender.tipe;
    document.getElementById('tanggal_mulai').value = kalender.tanggal_mulai;
    document.getElementById('tanggal_selesai').value = kalender.tanggal_selesai;
    document.getElementById('deskripsi').value = kalender.deskripsi || '';
    
    const modal = new bootstrap.Modal(document.getElementById('kalenderModal'));
    modal.show();
}

function deleteKalender(id, name) {
    document.getElementById('deleteKalenderId').value = id;
    document.getElementById('deleteKalenderName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('kalenderModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('kalenderForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('kalenderId').value = '';
    document.getElementById('kalenderModalTitle').textContent = 'Tambah Event Kalender';
});

// Auto-fill end date when start date changes
document.getElementById('tanggal_mulai').addEventListener('change', function() {
    const endDate = document.getElementById('tanggal_selesai');
    if (!endDate.value) {
        endDate.value = this.value;
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
