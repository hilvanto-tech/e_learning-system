<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/ujianModel.php';
require_once '../../models/siswaModel.php';

// Check siswa role
check_role(['siswa']);

$ujianModel = new UjianModel();
$siswaModel = new SiswaModel();

// Get student data
$siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);

// Check if student data exists
if (!$siswa) {
    $error = 'Data siswa tidak ditemukan!';
    $ujian = [];
} else {
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $action = $_POST['action'] ?? '';
        
        if ($action == 'start') {
            $idUjian = $_POST['id_ujian'];
            if ($ujianModel->startUjian($idUjian, $siswa['id_siswa'])) {
                $success = 'Ujian dimulai!';
            } else {
                $error = 'Gagal memulai ujian!';
            }
        } elseif ($action == 'submit') {
            $idUjian = $_POST['id_ujian'];
            $jawaban = sanitize_input($_POST['jawaban']);
            
            if ($ujianModel->submitUjian($idUjian, $siswa['id_siswa'], $jawaban)) {
                $success = 'Ujian berhasil disubmit!';
            } else {
                $error = 'Gagal submit ujian!';
            }
        }
    }
    
    // Get exams for this student
    $ujian = $ujianModel->getUjianSiswa($siswa['id_siswa']);
}

$page_title = 'Ujian Saya';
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
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clipboard-list me-2"></i>Ujian Saya
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Ujian</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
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
                                <td><?= htmlspecialchars($u['nama_guru']) ?></td>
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
                                    
                                    if ($u['status_ujian']) {
                                        if ($u['status_ujian'] == 'sedang_ujian') {
                                            $statusClass = 'warning';
                                            $statusText = 'Sedang Mengerjakan';
                                        } elseif ($u['status_ujian'] == 'selesai') {
                                            $statusClass = 'success';
                                            $statusText = 'Sudah Selesai';
                                        }
                                    }
                                    ?>
                                    <span class="badge bg-<?= $statusClass ?>">
                                        <?= $statusText ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u['status_ujian'] == 'sedang_ujian'): ?>
                                    <button class="btn btn-sm btn-primary" onclick="continueUjian(<?= htmlspecialchars(json_encode($u)) ?>)">
                                        <i class="fas fa-play"></i> Lanjutkan
                                    </button>
                                    <?php elseif ($u['status_ujian'] == 'selesai'): ?>
                                    <button class="btn btn-sm btn-success" onclick="viewResult(<?= htmlspecialchars(json_encode($u)) ?>)">
                                        <i class="fas fa-eye"></i> Lihat Hasil
                                    </button>
                                    <?php elseif ($now >= $start && $now <= $end): ?>
                                    <button class="btn btn-sm btn-warning" onclick="startUjian(<?= htmlspecialchars(json_encode($u)) ?>)">
                                        <i class="fas fa-play"></i> Mulai
                                    </button>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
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

<!-- Start Ujian Modal -->
<div class="modal fade" id="startModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Mulai Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin memulai ujian <strong id="startUjianName"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Ujian akan dimulai dan waktu akan berjalan. Pastikan Anda siap untuk mengerjakan ujian.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="start">
                    <input type="hidden" name="id_ujian" id="startUjianId">
                    <button type="submit" class="btn btn-warning">Mulai Ujian</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Ujian Modal -->
<div class="modal fade" id="ujianModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ujian: <span id="ujianTitle"></span></h5>
                <div class="d-flex align-items-center">
                    <span class="badge bg-warning me-2" id="ujianTimer">00:00</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <form method="POST" id="ujianForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="submit">
                    <input type="hidden" name="id_ujian" id="ujianId">
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Ujian</label>
                        <div class="alert alert-info" id="ujianDeskripsi"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jawaban" class="form-label">Jawaban Anda *</label>
                        <textarea class="form-control" id="jawaban" name="jawaban" rows="10" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Submit Ujian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Result Modal -->
<div class="modal fade" id="resultModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hasil Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h4 id="resultTitle"></h4>
                    <div class="mb-3">
                        <span class="badge bg-<?= $u['nilai'] >= 80 ? 'success' : ($u['nilai'] >= 60 ? 'warning' : 'danger') ?> fs-4" id="resultNilai">
                            <?= $u['nilai'] ?? '-' ?>
                        </span>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Waktu Mulai</label>
                        <input type="text" class="form-control" id="resultWaktuMulai" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Waktu Selesai</label>
                        <input type="text" class="form-control" id="resultWaktuSelesai" readonly>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jawaban Anda</label>
                    <textarea class="form-control" id="resultJawaban" rows="6" readonly></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
let ujianTimer = null;
let ujianDuration = 0;
let ujianStartTime = null;

function startUjian(ujian) {
    document.getElementById('startUjianId').value = ujian.id_ujian;
    document.getElementById('startUjianName').textContent = ujian.judul;
    
    const modal = new bootstrap.Modal(document.getElementById('startModal'));
    modal.show();
}

function continueUjian(ujian) {
    showUjian(ujian);
}

function showUjian(ujian) {
    document.getElementById('ujianId').value = ujian.id_ujian;
    document.getElementById('ujianTitle').textContent = ujian.judul;
    document.getElementById('ujianDeskripsi').textContent = ujian.deskripsi;
    document.getElementById('jawaban').value = ujian.jawaban || '';
    
    // Start timer
    ujianDuration = ujian.durasi * 60; // Convert to seconds
    ujianStartTime = new Date();
    startTimer();
    
    const modal = new bootstrap.Modal(document.getElementById('ujianModal'));
    modal.show();
}

function viewResult(ujian) {
    document.getElementById('resultTitle').textContent = ujian.judul;
    document.getElementById('resultNilai').textContent = ujian.nilai || '-';
    document.getElementById('resultWaktuMulai').value = ujian.waktu_mulai ? 
        new Date(ujian.waktu_mulai).toLocaleString('id-ID') : '-';
    document.getElementById('resultWaktuSelesai').value = ujian.waktu_selesai ? 
        new Date(ujian.waktu_selesai).toLocaleString('id-ID') : '-';
    document.getElementById('resultJawaban').value = ujian.jawaban || '-';
    
    const modal = new bootstrap.Modal(document.getElementById('resultModal'));
    modal.show();
}

function startTimer() {
    ujianTimer = setInterval(function() {
        ujianDuration--;
        
        const minutes = Math.floor(ujianDuration / 60);
        const seconds = ujianDuration % 60;
        
        document.getElementById('ujianTimer').textContent = 
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        
        if (ujianDuration <= 0) {
            clearInterval(ujianTimer);
            alert('Waktu ujian habis! Ujian akan otomatis disubmit.');
            document.getElementById('ujianForm').submit();
        }
    }, 1000);
}

// Stop timer when modal is hidden
document.getElementById('ujianModal').addEventListener('hidden.bs.modal', function() {
    if (ujianTimer) {
        clearInterval(ujianTimer);
        ujianTimer = null;
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
