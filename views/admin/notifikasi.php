<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/notifikasiModel.php';
require_once '../../models/userModel.php';

// Check admin role
check_role(['admin']);

$notifikasiModel = new NotifikasiModel();
$userModel = new UserModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $data = [
            'id_user' => sanitize_input($_POST['id_user']),
            'judul' => sanitize_input($_POST['judul']),
            'pesan' => sanitize_input($_POST['pesan']),
            'jenis' => sanitize_input($_POST['jenis']),
            'status' => 'belum_dibaca',
            'tanggal_notifikasi' => date('Y-m-d H:i:s')
        ];
        
        if ($notifikasiModel->addNotifikasi($data)) {
            $success = 'Notifikasi berhasil dikirim!';
        } else {
            $error = 'Gagal mengirim notifikasi!';
        }
    } elseif ($action == 'send_to_all') {
        $judul = sanitize_input($_POST['judul']);
        $pesan = sanitize_input($_POST['pesan']);
        $jenis = sanitize_input($_POST['jenis']);
        
        if ($notifikasiModel->sendToAllUsers($judul, $pesan, $jenis)) {
            $success = 'Notifikasi berhasil dikirim ke semua pengguna!';
        } else {
            $error = 'Gagal mengirim notifikasi!';
        }
    } elseif ($action == 'send_to_role') {
        $role = sanitize_input($_POST['role']);
        $judul = sanitize_input($_POST['judul']);
        $pesan = sanitize_input($_POST['pesan']);
        $jenis = sanitize_input($_POST['jenis']);
        
        if ($notifikasiModel->sendToRole($role, $judul, $pesan, $jenis)) {
            $success = 'Notifikasi berhasil dikirim ke ' . ucfirst($role) . '!';
        } else {
            $error = 'Gagal mengirim notifikasi!';
        }
    } elseif ($action == 'mark_read') {
        $id = sanitize_input($_POST['id_notifikasi']);
        
        if ($notifikasiModel->markAsRead($id)) {
            $success = 'Notifikasi ditandai sebagai dibaca!';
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
$idUser = $_GET['user'] ?? '';
$jenis = $_GET['jenis'] ?? '';
$status = $_GET['status'] ?? '';

// Get notifications
$notifikasi = $notifikasiModel->getAllNotifikasi();

// Filter by user if selected
if ($idUser) {
    $notifikasi = array_filter($notifikasi, function($n) use ($idUser) {
        return $n['id_user'] == $idUser;
    });
}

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

// Get unique users for filter
$users = array_unique(array_column($notifikasi, 'username', 'id_user'));

// Get all users for form
$allUsers = $userModel->getAllUsers();

// Get statistics
$totalNotifikasi = count($notifikasi);
$belumDibaca = count(array_filter($notifikasi, function($n) { return $n['status'] == 'belum_dibaca'; }));
$dibaca = count(array_filter($notifikasi, function($n) { return $n['status'] == 'dibaca'; }));

$page_title = 'Kelola Notifikasi';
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
                            Pengguna Aktif
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($users) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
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
                    <i class="fas fa-bell me-2"></i>Kelola Notifikasi
                </h6>
                <div class="btn-group">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus me-2"></i>Kirim Notifikasi
                    </button>
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#sendToAllModal">
                        <i class="fas fa-broadcast-tower me-2"></i>Kirim ke Semua
                    </button>
                    <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#sendToRoleModal">
                        <i class="fas fa-users me-2"></i>Kirim ke Role
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label for="user" class="form-label">Pengguna</label>
                        <select class="form-select" id="user" name="user">
                            <option value="">Semua Pengguna</option>
                            <?php foreach ($users as $id => $username): ?>
                            <option value="<?= $id ?>" <?= $idUser == $id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($username) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="jenis" class="form-label">Jenis</label>
                        <select class="form-select" id="jenis" name="jenis">
                            <option value="">Semua Jenis</option>
                            <option value="info" <?= $jenis == 'info' ? 'selected' : '' ?>>Info</option>
                            <option value="warning" <?= $jenis == 'warning' ? 'selected' : '' ?>>Warning</option>
                            <option value="success" <?= $jenis == 'success' ? 'selected' : '' ?>>Success</option>
                            <option value="danger" <?= $jenis == 'danger' ? 'selected' : '' ?>>Danger</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="belum_dibaca" <?= $status == 'belum_dibaca' ? 'selected' : '' ?>>Belum Dibaca</option>
                            <option value="dibaca" <?= $status == 'dibaca' ? 'selected' : '' ?>>Sudah Dibaca</option>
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
                                            <?= format_tanggal_waktu($n['tanggal_notifikasi']) ?> • 
                                            <?= htmlspecialchars($n['username']) ?> (<?= ucfirst($n['role']) ?>)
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
                    <p class="text-muted">Klik tombol "Kirim Notifikasi" untuk mengirim notifikasi.</p>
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
                <h5 class="modal-title">Kirim Notifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Pengguna *</label>
                        <select class="form-select" id="id_user" name="id_user" required>
                            <option value="">Pilih Pengguna</option>
                            <?php foreach ($allUsers as $u): ?>
                            <option value="<?= $u['id_user'] ?>">
                                <?= htmlspecialchars($u['username']) ?> (<?= ucfirst($u['role']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul *</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan *</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis *</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="info">Info</option>
                            <option value="warning">Warning</option>
                            <option value="success">Success</option>
                            <option value="danger">Danger</option>
                        </select>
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

<!-- Send to All Modal -->
<div class="modal fade" id="sendToAllModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kirim ke Semua Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="send_to_all">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul *</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan *</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis *</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="info">Info</option>
                            <option value="warning">Warning</option>
                            <option value="success">Success</option>
                            <option value="danger">Danger</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Kirim ke Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Send to Role Modal -->
<div class="modal fade" id="sendToRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kirim ke Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="send_to_role">
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">Role *</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="guru">Guru</option>
                            <option value="siswa">Siswa</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul *</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan *</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis *</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="info">Info</option>
                            <option value="warning">Warning</option>
                            <option value="success">Success</option>
                            <option value="danger">Danger</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Kirim ke Role</button>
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
