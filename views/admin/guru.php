<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/guruModel.php';
require_once '../../models/userModel.php';

// Check admin role
check_role(['admin']);

$guruModel = new GuruModel();
$userModel = new UserModel();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        // First create user account
        $userData = [
            'username' => sanitize_input($_POST['username']),
            'password' => $_POST['password'],
            'nama' => sanitize_input($_POST['nama']),
            'email' => sanitize_input($_POST['email']),
            'role' => 'guru',
            'status' => $_POST['status']
        ];
        
        if ($userModel->isUsernameExists($userData['username'])) {
            $error = 'Username sudah digunakan!';
        } else {
            if ($userModel->createUser($userData)) {
                $userId = $pdo->lastInsertId();
                
                // Then create guru profile
                $guruData = [
                    'id_user' => $userId,
                    'nip' => sanitize_input($_POST['nip']),
                    'alamat' => sanitize_input($_POST['alamat']),
                    'no_telp' => sanitize_input($_POST['no_telp']),
                    'foto' => null
                ];
                
                if ($guruModel->isNipExists($guruData['nip'])) {
                    $error = 'NIP sudah digunakan!';
                    // Delete user if guru creation fails
                    $userModel->deleteUser($userId);
                } else {
                    if ($guruModel->createGuru($guruData)) {
                        $success = 'Guru berhasil dibuat!';
                    } else {
                        $error = 'Gagal membuat profil guru!';
                        $userModel->deleteUser($userId);
                    }
                }
            } else {
                $error = 'Gagal membuat akun user!';
            }
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $guruData = [
            'nip' => sanitize_input($_POST['nip']),
            'alamat' => sanitize_input($_POST['alamat']),
            'no_telp' => sanitize_input($_POST['no_telp']),
            'foto' => null
        ];
        
        if ($guruModel->isNipExists($guruData['nip'], $id)) {
            $error = 'NIP sudah digunakan!';
        } else {
            if ($guruModel->updateGuru($id, $guruData)) {
                $success = 'Guru berhasil diperbarui!';
            } else {
                $error = 'Gagal memperbarui guru!';
            }
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($guruModel->deleteGuru($id)) {
            $success = 'Guru berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus guru!';
        }
    }
}

// Get all teachers
$guru = $guruModel->getAllGuru();

$page_title = 'Manajemen Guru';
$current_page = 'guru';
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Guru</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#guruModal">
                    <i class="fas fa-plus me-2"></i>Tambah Guru
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. Telp</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($guru as $index => $g): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($g['nip']) ?></td>
                                <td><?= htmlspecialchars($g['nama']) ?></td>
                                <td><?= htmlspecialchars($g['email']) ?: '-' ?></td>
                                <td><?= htmlspecialchars($g['no_telp']) ?: '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $g['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($g['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editGuru(<?= htmlspecialchars(json_encode($g)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteGuru(<?= $g['id_guru'] ?>, '<?= htmlspecialchars($g['nama']) ?>')">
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

<!-- Guru Modal -->
<div class="modal fade" id="guruModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="guruModalTitle">Tambah Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="guruForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="guruId">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nip" class="form-label">NIP *</label>
                            <input type="text" class="form-control" id="nip" name="nip" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="no_telp" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" id="no_telp" name="no_telp">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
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
                <p>Apakah Anda yakin ingin menghapus guru <strong id="deleteGuruName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteGuruId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editGuru(guru) {
    document.getElementById('guruModalTitle').textContent = 'Edit Guru';
    document.getElementById('action').value = 'update';
    document.getElementById('guruId').value = guru.id_guru;
    document.getElementById('nama').value = guru.nama;
    document.getElementById('nip').value = guru.nip;
    document.getElementById('email').value = guru.email || '';
    document.getElementById('no_telp').value = guru.no_telp || '';
    document.getElementById('status').value = guru.status;
    document.getElementById('alamat').value = guru.alamat || '';
    
    // Hide username and password fields for edit
    document.getElementById('username').parentElement.style.display = 'none';
    document.getElementById('password').parentElement.style.display = 'none';
    
    const modal = new bootstrap.Modal(document.getElementById('guruModal'));
    modal.show();
}

function deleteGuru(id, name) {
    document.getElementById('deleteGuruId').value = id;
    document.getElementById('deleteGuruName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('guruModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('guruForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('guruId').value = '';
    document.getElementById('guruModalTitle').textContent = 'Tambah Guru';
    
    // Show username and password fields for create
    document.getElementById('username').parentElement.style.display = 'block';
    document.getElementById('password').parentElement.style.display = 'block';
});
</script>

<?php include '../../includes/footer.php'; ?>
