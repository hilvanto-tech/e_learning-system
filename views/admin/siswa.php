<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/siswaModel.php';
require_once '../../models/userModel.php';
require_once '../../models/kelasModel.php';

// Check admin role
check_role(['admin']);

$siswaModel = new SiswaModel();
$userModel = new UserModel();
$kelasModel = new KelasModel();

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
            'role' => 'siswa',
            'status' => $_POST['status']
        ];
        
        if ($userModel->isUsernameExists($userData['username'])) {
            $error = 'Username sudah digunakan!';
        } elseif ($siswaModel->isNisExists($_POST['nis'])) {
            $error = 'NIS sudah digunakan!';
        } elseif ($siswaModel->isNisnExists($_POST['nisn'])) {
            $error = 'NISN sudah digunakan!';
        } else {
            if ($userModel->createUser($userData)) {
                $userId = $pdo->lastInsertId();
                
                // Then create siswa profile
                $siswaData = [
                    'id_user' => $userId,
                    'nis' => sanitize_input($_POST['nis']),
                    'nisn' => sanitize_input($_POST['nisn']),
                    'tempat_lahir' => sanitize_input($_POST['tempat_lahir']),
                    'tanggal_lahir' => $_POST['tanggal_lahir'],
                    'jenis_kelamin' => $_POST['jenis_kelamin'],
                    'alamat' => sanitize_input($_POST['alamat']),
                    'no_telp' => sanitize_input($_POST['no_telp']),
                    'nama_ortu' => sanitize_input($_POST['nama_ortu']),
                    'no_telp_ortu' => sanitize_input($_POST['no_telp_ortu']),
                    'foto' => null
                ];
                
                if ($siswaModel->createSiswa($siswaData)) {
                    $success = 'Siswa berhasil dibuat!';
                } else {
                    $error = 'Gagal membuat profil siswa!';
                    $userModel->deleteUser($userId);
                }
            } else {
                $error = 'Gagal membuat akun user!';
            }
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $siswaData = [
            'nis' => sanitize_input($_POST['nis']),
            'nisn' => sanitize_input($_POST['nisn']),
            'tempat_lahir' => sanitize_input($_POST['tempat_lahir']),
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'alamat' => sanitize_input($_POST['alamat']),
            'no_telp' => sanitize_input($_POST['no_telp']),
            'nama_ortu' => sanitize_input($_POST['nama_ortu']),
            'no_telp_ortu' => sanitize_input($_POST['no_telp_ortu']),
            'foto' => null
        ];
        
        if ($siswaModel->isNisExists($siswaData['nis'], $id)) {
            $error = 'NIS sudah digunakan!';
        } elseif ($siswaModel->isNisnExists($siswaData['nisn'], $id)) {
            $error = 'NISN sudah digunakan!';
        } else {
            if ($siswaModel->updateSiswa($id, $siswaData)) {
                $success = 'Siswa berhasil diperbarui!';
            } else {
                $error = 'Gagal memperbarui siswa!';
            }
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($siswaModel->deleteSiswa($id)) {
            $success = 'Siswa berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus siswa!';
        }
    }
}

// Get all students
$siswa = $siswaModel->getAllSiswa();
$kelas = $kelasModel->getAllKelas();

$page_title = 'Manajemen Siswa';
$current_page = 'siswa';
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#siswaModal">
                    <i class="fas fa-plus me-2"></i>Tambah Siswa
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jenis Kelamin</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($siswa as $index => $s): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($s['nis']) ?></td>
                                <td><?= htmlspecialchars($s['nisn']) ?></td>
                                <td><?= htmlspecialchars($s['nama']) ?></td>
                                <td><?= htmlspecialchars($s['nama_kelas']) ?: '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $s['jenis_kelamin'] == 'L' ? 'primary' : 'info' ?>">
                                        <?= $s['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $s['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($s['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editSiswa(<?= htmlspecialchars(json_encode($s)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteSiswa(<?= $s['id_siswa'] ?>, '<?= htmlspecialchars($s['nama']) ?>')">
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

<!-- Siswa Modal -->
<div class="modal fade" id="siswaModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="siswaModalTitle">Tambah Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="siswaForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="siswaId">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nis" class="form-label">NIS *</label>
                            <input type="text" class="form-control" id="nis" name="nis" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nisn" class="form-label">NISN *</label>
                            <input type="text" class="form-control" id="nisn" name="nisn" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir *</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir *</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin *</label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="no_telp" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" id="no_telp" name="no_telp">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_ortu" class="form-label">Nama Orang Tua</label>
                            <input type="text" class="form-control" id="nama_ortu" name="nama_ortu">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="no_telp_ortu" class="form-label">No. Telepon Orang Tua</label>
                            <input type="text" class="form-control" id="no_telp_ortu" name="no_telp_ortu">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password *</label>
                        <input type="password" class="form-control" id="password" name="password" required>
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
                <p>Apakah Anda yakin ingin menghapus siswa <strong id="deleteSiswaName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteSiswaId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editSiswa(siswa) {
    document.getElementById('siswaModalTitle').textContent = 'Edit Siswa';
    document.getElementById('action').value = 'update';
    document.getElementById('siswaId').value = siswa.id_siswa;
    document.getElementById('nama').value = siswa.nama;
    document.getElementById('nis').value = siswa.nis;
    document.getElementById('nisn').value = siswa.nisn;
    document.getElementById('tempat_lahir').value = siswa.tempat_lahir || '';
    document.getElementById('tanggal_lahir').value = siswa.tanggal_lahir || '';
    document.getElementById('jenis_kelamin').value = siswa.jenis_kelamin || '';
    document.getElementById('email').value = siswa.email || '';
    document.getElementById('no_telp').value = siswa.no_telp || '';
    document.getElementById('status').value = siswa.status;
    document.getElementById('nama_ortu').value = siswa.nama_ortu || '';
    document.getElementById('no_telp_ortu').value = siswa.no_telp_ortu || '';
    document.getElementById('alamat').value = siswa.alamat || '';
    
    // Hide username and password fields for edit
    document.getElementById('username').parentElement.style.display = 'none';
    document.getElementById('password').parentElement.style.display = 'none';
    
    const modal = new bootstrap.Modal(document.getElementById('siswaModal'));
    modal.show();
}

function deleteSiswa(id, name) {
    document.getElementById('deleteSiswaId').value = id;
    document.getElementById('deleteSiswaName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('siswaModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('siswaForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('siswaId').value = '';
    document.getElementById('siswaModalTitle').textContent = 'Tambah Siswa';
    
    // Show username and password fields for create
    document.getElementById('username').parentElement.style.display = 'block';
    document.getElementById('password').parentElement.style.display = 'block';
});
</script>

<?php include '../../includes/footer.php'; ?>
