<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/ujianModel.php';
require_once '../../models/guruModel.php';
require_once '../../models/kelasModel.php';
require_once '../../models/mataPelajaranModel.php';

// Check guru role
check_role(['guru']);

$ujianModel = new UjianModel();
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
            'durasi' => $_POST['durasi'],
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai'],
            'status' => $_POST['status']
        ];
        
        if ($ujianModel->createUjian($data)) {
            $success = 'Ujian berhasil dibuat!';
        } else {
            $error = 'Gagal membuat ujian!';
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $data = [
            'judul' => sanitize_input($_POST['judul']),
            'deskripsi' => sanitize_input($_POST['deskripsi']),
            'durasi' => $_POST['durasi'],
            'tanggal_mulai' => $_POST['tanggal_mulai'],
            'tanggal_selesai' => $_POST['tanggal_selesai'],
            'status' => $_POST['status']
        ];
        
        if ($ujianModel->updateUjian($id, $data)) {
            $success = 'Ujian berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui ujian!';
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($ujianModel->deleteUjian($id)) {
            $success = 'Ujian berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus ujian!';
        }
    }
}

// Get exams by this teacher
$ujian = $ujianModel->getUjianByGuru($guru['id_guru']);
$kelas = $kelasModel->getAllKelas();
$mapel = $mapelModel->getAllMataPelajaran();

$page_title = 'Ujian';
$current_page = 'ujian';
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Ujian</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ujianModal">
                    <i class="fas fa-plus me-2"></i>Tambah Ujian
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
                                <th>Durasi</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ujian as $index => $u): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($u['judul']) ?></td>
                                <td><?= htmlspecialchars($u['nama_mapel']) ?></td>
                                <td><?= htmlspecialchars($u['nama_kelas']) ?></td>
                                <td><?= $u['durasi'] ?> menit</td>
                                <td><?= format_tanggal_waktu($u['tanggal_mulai']) ?></td>
                                <td><?= format_tanggal_waktu($u['tanggal_selesai']) ?></td>
                                <td>
                                    <?php
                                    $now = time();
                                    $start = strtotime($u['tanggal_mulai']);
                                    $end = strtotime($u['tanggal_selesai']);
                                    
                                    if ($now < $start) {
                                        $statusClass = 'info';
                                        $statusText = 'Belum Dimulai';
                                    } elseif ($now >= $start && $now <= $end) {
                                        $statusClass = 'warning';
                                        $statusText = 'Sedang Berlangsung';
                                    } else {
                                        $statusClass = 'success';
                                        $statusText = 'Selesai';
                                    }
                                    ?>
                                    <span class="badge bg-<?= $statusClass ?>">
                                        <?= $statusText ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewUjian(<?= htmlspecialchars(json_encode($u)) ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="editUjian(<?= htmlspecialchars(json_encode($u)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteUjian(<?= $u['id_ujian'] ?>, '<?= htmlspecialchars($u['judul']) ?>')">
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

<!-- Ujian Modal -->
<div class="modal fade" id="ujianModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ujianModalTitle">Tambah Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="ujianForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="ujianId">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Ujian *</label>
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
                        <label for="deskripsi" class="form-label">Deskripsi Ujian *</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="durasi" class="form-label">Durasi (menit) *</label>
                            <input type="number" class="form-control" id="durasi" name="durasi" min="1" max="300" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="draft">Draft</option>
                                <option value="aktif">Aktif</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                            <input type="datetime-local" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai *</label>
                            <input type="datetime-local" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                        </div>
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
                <h5 class="modal-title">Detail Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Judul Ujian</label>
                    <input type="text" class="form-control" id="viewJudul" readonly>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Mata Pelajaran</label>
                        <input type="text" class="form-control" id="viewMapel" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="viewKelas" readonly>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="viewDeskripsi" rows="4" readonly></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Durasi</label>
                        <input type="text" class="form-control" id="viewDurasi" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="text" class="form-control" id="viewTanggalMulai" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="text" class="form-control" id="viewTanggalSelesai" readonly>
                    </div>
                </div>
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
                <p>Apakah Anda yakin ingin menghapus ujian <strong id="deleteUjianName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteUjianId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewUjian(ujian) {
    document.getElementById('viewJudul').value = ujian.judul;
    document.getElementById('viewMapel').value = ujian.nama_mapel;
    document.getElementById('viewKelas').value = ujian.nama_kelas;
    document.getElementById('viewDeskripsi').value = ujian.deskripsi;
    document.getElementById('viewDurasi').value = ujian.durasi + ' menit';
    document.getElementById('viewTanggalMulai').value = new Date(ujian.tanggal_mulai).toLocaleString('id-ID');
    document.getElementById('viewTanggalSelesai').value = new Date(ujian.tanggal_selesai).toLocaleString('id-ID');
    
    const modal = new bootstrap.Modal(document.getElementById('viewModal'));
    modal.show();
}

function editUjian(ujian) {
    document.getElementById('ujianModalTitle').textContent = 'Edit Ujian';
    document.getElementById('action').value = 'update';
    document.getElementById('ujianId').value = ujian.id_ujian;
    document.getElementById('judul').value = ujian.judul;
    document.getElementById('id_mapel').value = ujian.id_mapel;
    document.getElementById('id_kelas').value = ujian.id_kelas;
    document.getElementById('deskripsi').value = ujian.deskripsi;
    document.getElementById('durasi').value = ujian.durasi;
    document.getElementById('status').value = ujian.status;
    
    // Format datetime for input
    const startDate = new Date(ujian.tanggal_mulai);
    const endDate = new Date(ujian.tanggal_selesai);
    const formattedStart = startDate.toISOString().slice(0, 16);
    const formattedEnd = endDate.toISOString().slice(0, 16);
    
    document.getElementById('tanggal_mulai').value = formattedStart;
    document.getElementById('tanggal_selesai').value = formattedEnd;
    
    const modal = new bootstrap.Modal(document.getElementById('ujianModal'));
    modal.show();
}

function deleteUjian(id, name) {
    document.getElementById('deleteUjianId').value = id;
    document.getElementById('deleteUjianName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('ujianModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('ujianForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('ujianId').value = '';
    document.getElementById('ujianModalTitle').textContent = 'Tambah Ujian';
});

// Auto-fill end date when start date changes
document.getElementById('tanggal_mulai').addEventListener('change', function() {
    const endDate = document.getElementById('tanggal_selesai');
    if (!endDate.value) {
        const startDate = new Date(this.value);
        startDate.setHours(startDate.getHours() + 2); // Add 2 hours by default
        endDate.value = startDate.toISOString().slice(0, 16);
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
