<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/pengumumanModel.php';

// Check guru role
check_role(['guru']);

$pengumumanModel = new PengumumanModel();

// Get active announcements for teachers
$pengumuman = $pengumumanModel->getActivePengumuman('guru');

$page_title = 'Pengumuman';
$current_page = 'pengumuman';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bullhorn me-2"></i>Pengumuman Terbaru
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($pengumuman)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada pengumuman</h5>
                        <p class="text-muted">Pengumuman akan muncul di sini ketika admin membuat pengumuman baru.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($pengumuman as $p): ?>
                    <div class="card mb-3 border-left-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h5 class="card-title text-primary"><?= htmlspecialchars($p['judul']) ?></h5>
                                    <p class="card-text"><?= nl2br(htmlspecialchars($p['isi'])) ?></p>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i>
                                        <?= htmlspecialchars($p['created_by_name']) ?> | 
                                        <i class="fas fa-calendar me-1"></i>
                                        <?= format_tanggal_waktu($p['created_at']) ?>
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <span class="badge bg-<?= $p['tipe'] == 'umum' ? 'primary' : 'success' ?>">
                                        <?= ucfirst($p['tipe']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
