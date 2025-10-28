<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/userModel.php';
require_once '../../models/siswaModel.php';

// Check siswa role
check_role(['siswa']);

$userModel = new UserModel();
$siswaModel = new SiswaModel();

// Get user and student data
$user = $userModel->getById($_SESSION['user_id']);
$siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);

// Check if data exists
if (!$user) {
    $error = 'Data user tidak ditemukan!';
    $user = ['username' => '', 'email' => '', 'nama' => ''];
}
if (!$siswa) {
    $error = 'Data siswa tidak ditemukan!';
    $siswa = ['nama' => '', 'nis' => '', 'jenis_kelamin' => '', 'tanggal_lahir' => '', 'alamat' => '', 'no_telepon' => '', 'nama_orang_tua' => '', 'no_telepon_orang_tua' => '', 'nama_kelas' => '', 'id_siswa' => 0];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $user && $siswa && $siswa['id_siswa']) {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'update_profile') {
        $userData = [
            'username' => sanitize_input($_POST['username']),
            'email' => sanitize_input($_POST['email']),
            'nama' => sanitize_input($_POST['nama'])
        ];
        
        $siswaData = [
            'nama' => sanitize_input($_POST['nama']),
            'nis' => sanitize_input($_POST['nis']),
            'jenis_kelamin' => sanitize_input($_POST['jenis_kelamin']),
            'tanggal_lahir' => sanitize_input($_POST['tanggal_lahir']),
            'alamat' => sanitize_input($_POST['alamat']),
            'no_telepon' => sanitize_input($_POST['no_telepon']),
            'nama_orang_tua' => sanitize_input($_POST['nama_orang_tua']),
            'no_telepon_orang_tua' => sanitize_input($_POST['no_telepon_orang_tua'])
        ];
        
        if ($userModel->updateUserProfile($_SESSION['user_id'], $userData) && 
            $siswaModel->updateSiswa($siswa['id_siswa'], $siswaData)) {
            $success = 'Profile berhasil diperbarui!';
            // Refresh data
            $user = $userModel->getById($_SESSION['user_id']);
            $siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);
        } else {
            $error = 'Gagal memperbarui profile!';
        }
    } elseif ($action == 'change_password') {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        // Verify current password
        if (!password_verify($currentPassword, $user['password'])) {
            $error = 'Password lama tidak sesuai!';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Password baru dan konfirmasi password tidak sesuai!';
        } elseif (strlen($newPassword) < 6) {
            $error = 'Password baru minimal 6 karakter!';
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            if ($userModel->updatePassword($_SESSION['user_id'], $hashedPassword)) {
                $success = 'Password berhasil diubah!';
            } else {
                $error = 'Gagal mengubah password!';
            }
        }
    }
}

$page_title = 'Profile Saya';
$current_page = 'profile';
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
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user me-2"></i>Informasi Profile
                </h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?= htmlspecialchars($user['username']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       value="<?= htmlspecialchars($siswa['nama'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nis" class="form-label">NIS *</label>
                                <input type="text" class="form-control" id="nis" name="nis" 
                                       value="<?= htmlspecialchars($siswa['nis'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin *</label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="laki-laki" <?= ($siswa['jenis_kelamin'] ?? '') == 'laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="perempuan" <?= ($siswa['jenis_kelamin'] ?? '') == 'perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir *</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                                       value="<?= $siswa['tanggal_lahir'] ?? '' ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_telepon" class="form-label">No. Telepon *</label>
                                <input type="text" class="form-control" id="no_telepon" name="no_telepon" 
                                       value="<?= htmlspecialchars($siswa['no_telepon'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($siswa['nama_kelas'] ?? '') ?>" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat *</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($siswa['alamat'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_orang_tua" class="form-label">Nama Orang Tua *</label>
                                <input type="text" class="form-control" id="nama_orang_tua" name="nama_orang_tua" 
                                       value="<?= htmlspecialchars($siswa['nama_orang_tua']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_telepon_orang_tua" class="form-label">No. Telepon Orang Tua *</label>
                                <input type="text" class="form-control" id="no_telepon_orang_tua" name="no_telepon_orang_tua" 
                                       value="<?= htmlspecialchars($siswa['no_telepon_orang_tua']) ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" readonly>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-key me-2"></i>Ubah Password
                </h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Lama *</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru *</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru *</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-key me-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle me-2"></i>Informasi Sistem
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Versi Sistem:</strong><br>
                    <span class="text-muted">E-Learning v1.0</span>
                </div>
                
                <div class="mb-3">
                    <strong>Role:</strong><br>
                    <span class="badge bg-info">Siswa</span>
                </div>
                
                <div class="mb-3">
                    <strong>Hak Akses:</strong><br>
                    <ul class="list-unstyled text-muted">
                        <li>• Lihat materi ajar</li>
                        <li>• Kerjakan tugas</li>
                        <li>• Ikuti ujian</li>
                        <li>• Presensi mandiri</li>
                        <li>• Lihat nilai</li>
                        <li>• Forum diskusi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Password confirmation validation
document.getElementById('confirm_password').addEventListener('input', function() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    
    if (newPassword !== confirmPassword) {
        this.setCustomValidity('Password tidak sesuai');
    } else {
        this.setCustomValidity('');
    }
});

document.getElementById('new_password').addEventListener('input', function() {
    const confirmPassword = document.getElementById('confirm_password');
    if (confirmPassword.value) {
        confirmPassword.dispatchEvent(new Event('input'));
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
