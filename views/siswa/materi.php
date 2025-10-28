<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/materiModel.php';
require_once '../../models/siswaModel.php';

// Check siswa role
check_role(['siswa']);

$materiModel = new MateriModel();
$siswaModel = new SiswaModel();

// Get student data
$siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);

// Check if student data exists
if (!$siswa) {
    $error = 'Data siswa tidak ditemukan!';
    $materi = [];
} else {
    // Get materials for this student's class
    $materi = $materiModel->getMateriByKelasMapel($siswa['id_kelas'] ?? null, null, ['status' => 'publish']);
}

$page_title = 'Materi Ajar';
$current_page = 'materi';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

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
                    <i class="fas fa-book-open me-2"></i>Materi Ajar Kelas <?= htmlspecialchars($siswa['nama_kelas'] ?? 'Tidak Diketahui') ?>
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($materi)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada materi ajar</h5>
                        <p class="text-muted">Materi ajar akan muncul di sini ketika guru mengupload materi baru.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($materi as $m): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-left-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title text-primary"><?= htmlspecialchars($m['judul']) ?></h6>
                                        <span class="badge bg-info">
                                            <i class="fas fa-file me-1"></i>
                                            <?= strtoupper($m['tipe_file']) ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-book me-1"></i>
                                            <?= htmlspecialchars($m['nama_mapel']) ?>
                                        </small>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-chalkboard-teacher me-1"></i>
                                            <?= htmlspecialchars($m['nama_guru']) ?>
                                        </small>
                                    </div>
                                    
                                    <?php if ($m['deskripsi']): ?>
                                    <p class="card-text text-muted small">
                                        <?= htmlspecialchars(substr($m['deskripsi'], 0, 100)) ?>
                                        <?php if (strlen($m['deskripsi']) > 100): ?>...<?php endif; ?>
                                    </p>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= format_tanggal($m['created_at']) ?>
                                        </small>
                                        
                                        <?php if ($m['file_materi']): ?>
                                        <a href="../../uploads/<?= $m['file_materi'] ?>" 
                                           class="btn btn-sm btn-primary" target="_blank">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
