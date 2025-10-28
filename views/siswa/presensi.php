<?php
session_start();
require_once '../../config/database.php';
require_once '../../controllers/presensiController.php';
require_once '../../models/siswaModel.php';

// Check siswa role
check_role(['siswa']);

$presensiController = new PresensiController();
$siswaModel = new SiswaModel();

// Get student data
$siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);

// Check if student data exists
if (!$siswa) {
    echo "<script>showError('Data siswa tidak ditemukan!');</script>";
    $siswa = ['nis' => '', 'nama' => '', 'nama_kelas' => '', 'id_siswa' => 0];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $siswa['id_siswa']) {
    $result = $presensiController->handlePresensiMandiri();
    if ($result['success']) {
        echo "<script>showSuccess('" . $result['message'] . "');</script>";
    } else {
        echo "<script>showError('" . $result['message'] . "');</script>";
    }
}

// Get subjects for this student (implement based on class assignment)
$subjects = []; // Implement getSubjectsBySiswa method

$page_title = 'Presensi Mandiri';
$current_page = 'presensi';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Presensi Mandiri</h6>
            </div>
            <div class="card-body">
                <form method="POST" id="presensiForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                            <select class="form-select" id="id_mapel" name="id_mapel" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                <!-- Populate with actual subjects -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status Kehadiran</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" 
                                   placeholder="Keterangan (opsional)">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Perhatian:</strong> Presensi mandiri hanya bisa dilakukan sekali per mata pelajaran per hari. 
                                Pastikan data yang diisi sudah benar sebelum menyimpan.
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Presensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Siswa</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-graduate fa-3x text-primary"></i>
                </div>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>NIS:</strong></td>
                        <td><?= htmlspecialchars($siswa['nis']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td><?= htmlspecialchars($siswa['nama']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Kelas:</strong></td>
                        <td><?= htmlspecialchars($siswa['nama_kelas']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Waktu:</strong></td>
                        <td><?= date('d M Y H:i') ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Riwayat Presensi Saya</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Mata Pelajaran</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Status</th>
                                <th>Tipe</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recentPresensi = $siswa['id_siswa'] ? $presensiController->getPresensiBySiswa($siswa['id_siswa']) : [];
                            foreach ($recentPresensi as $presensi): 
                            ?>
                            <tr>
                                <td><?= format_tanggal($presensi['tanggal']) ?></td>
                                <td><?= htmlspecialchars($presensi['nama_mapel']) ?></td>
                                <td><?= $presensi['jam_masuk'] ?: '-' ?></td>
                                <td><?= $presensi['jam_keluar'] ?: '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $presensi['status'] == 'hadir' ? 'success' : ($presensi['status'] == 'izin' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($presensi['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $presensi['tipe'] == 'manual' ? 'primary' : 'info' ?>">
                                        <?= ucfirst($presensi['tipe']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($presensi['keterangan']) ?: '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-fill current time when status changes
document.getElementById('status').addEventListener('change', function() {
    if (this.value === 'hadir') {
        const now = new Date();
        const timeString = now.toTimeString().slice(0, 5);
        // You can auto-fill time here if needed
    }
});

// Form validation
document.getElementById('presensiForm').addEventListener('submit', function(e) {
    const status = document.getElementById('status').value;
    const keterangan = document.getElementById('keterangan').value;
    
    if ((status === 'izin' || status === 'sakit') && !keterangan.trim()) {
        e.preventDefault();
        showError('Keterangan wajib diisi untuk status Izin atau Sakit!');
        return false;
    }
    
    if (!confirm('Apakah Anda yakin ingin menyimpan presensi ini?')) {
        e.preventDefault();
        return false;
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
