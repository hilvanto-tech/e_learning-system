<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/notifikasiModel.php';

// Check siswa role
check_role(['siswa']);

$notifikasiModel = new NotifikasiModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'mark_read') {
        $id = sanitize_input($_POST['id_notifikasi']);
        
        if ($notifikasiModel->markAsRead($id)) {
            $success = 'Notifikasi ditandai sebagai dibaca!';
        } else {
            $error = 'Gagal memperbarui status notifikasi!';
        }
    } elseif ($action == 'mark_all_read') {
        if ($notifikasiModel->markAllAsRead($_SESSION['user_id'])) {
            $success = 'Semua notifikasi ditandai sebagai dibaca!';
        } else {
            $error = 'Gagal memperbarui status notifikasi!';
        }
    } elseif ($action == 'delete') {
        $id = sanitize_input($_POST['id_notifikasi']);
        
        if ($notifikasiModel->deleteNotifikasi($id)) {
            $success = 'Notifikasi berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus notifikasi!';
        }
    }
}

// Get filter parameters
$jenis = $_GET['jenis'] ?? '';
$status = $_GET['status'] ?? '';

// Get notifications for this user
$notifikasi = $notifikasiModel->getNotifikasiByUser($_SESSION['user_id']);

// Filter by jenis if selected
if ($jenis) {
    $notifikasi = array_filter($notifikasi, function($n) use ($jenis) {
        return $n['jenis'] == $jenis;
    });
}

// Filter by status if selected
if ($status) {
    $notifikasi = array_filter($notifikasi, function($n) use ($status) {
        return $n['status'] == $status;
    });
}

// Get statistics
$totalNotifikasi = count($notifikasi);
$belumDibaca = count(array_filter($notifikasi, function($n) { return $n['status'] == 'belum_dibaca'; }));
$dibaca = count(array_filter($notifikasi, function($n) { return $n['status'] == 'dibaca'; }));

$page_title = 'Notifikasi Saya';
$current_page = 'notifikasi';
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
                            Total Notifikasi
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $totalNotifikasi ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bell fa-2x text-gray-300"></i>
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
                            Belum Dibaca
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $belumDibaca ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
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
                            Sudah Dibaca
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $dibaca ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                            Notifikasi Hari Ini
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count(array_filter($notifikasi, function($n) { 
                                return date('Y-m-d', strtotime($n['tanggal_notifikasi'])) == date('Y-m-d'); 
                            })) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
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
                    <i class="fas fa-bell me-2"></i>Notifikasi Saya
                </h6>
                <?php if ($belumDibaca > 0): ?>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="mark_all_read">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-check-double me-2"></i>Tandai Semua Dibaca
                    </button>
                </form>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="jenis" class="form-label">Jenis</label>
                        <select class="form-select" id="jenis" name="jenis">
                            <option value="">Semua Jenis</option>
                            <option value="info" <?= $jenis == 'info' ? 'selected' : '' ?>>Info</option>
                            <option value="warning" <?= $jenis == 'warning' ? 'selected' : '' ?>>Warning</option>
                            <option value="success" <?= $jenis == 'success' ? 'selected' : '' ?>>Success</option>
                            <option value="danger" <?= $jenis == 'danger' ? 'selected' : '' ?>>Danger</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="belum_dibaca" <?= $status == 'belum_dibaca' ? 'selected' : '' ?>>Belum Dibaca</option>
                            <option value="dibaca" <?= $status == 'dibaca' ? 'selected' : '' ?>>Sudah Dibaca</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Notifications List -->
                <div class="row">
                    <?php foreach ($notifikasi as $n): ?>
                    <div class="col-lg-12 mb-3">
                        <div class="card border-left-<?= $n['jenis'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">
                                            <?= htmlspecialchars($n['judul']) ?>
                                            <span class="badge bg-<?= $n['jenis'] ?> ms-2">
                                                <?= ucfirst($n['jenis']) ?>
                                            </span>
                                            <?php if ($n['status'] == 'belum_dibaca'): ?>
                                            <span class="badge bg-warning ms-2">Belum Dibaca</span>
                                            <?php else: ?>
                                            <span class="badge bg-success ms-2">Sudah Dibaca</span>
                                            <?php endif; ?>
                                        </h6>
                                        <small class="text-muted">
                                            <?= format_tanggal_waktu($n['tanggal_notifikasi']) ?>
                                        </small>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <?php if ($n['status'] == 'belum_dibaca'): ?>
                                            <li>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="mark_read">
                                                    <input type="hidden" name="id_notifikasi" value="<?= $n['id_notifikasi'] ?>">
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-check me-2"></i>Tandai Dibaca
                                                    </button>
                                                </form>
                                            </li>
                                            <?php endif; ?>
                                            <li>
                                                <button class="dropdown-item text-danger" onclick="deleteNotifikasi(<?= $n['id_notifikasi'] ?>)">
                                                    <i class="fas fa-trash me-2"></i>Hapus
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($n['pesan'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($notifikasi)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-bell fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada notifikasi</h5>
                    <p class="text-muted">Notifikasi akan muncul di sini ketika ada informasi penting.</p>
                </div>
                <?php endif; ?>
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
                <p>Apakah Anda yakin ingin menghapus notifikasi ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id_notifikasi" id="delete_id_notifikasi">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteNotifikasi(id) {
    document.getElementById('delete_id_notifikasi').value = id;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>

<?php include '../../includes/footer.php'; ?>
