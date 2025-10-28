<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/kalenderModel.php';

// Check siswa role
check_role(['siswa']);

$kalenderModel = new KalenderModel();

// Get upcoming events
$upcomingEvents = $kalenderModel->getUpcomingEvents(10);

$page_title = 'Kalender Akademik';
$current_page = 'kalender';
$dashboard_url = 'dashboard.php';
$profile_url = 'profile.php';

include '../../includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar me-2"></i>Kalender Akademik
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($upcomingEvents)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada event kalender</h5>
                        <p class="text-muted">Event kalender akan muncul di sini ketika admin menambahkan event baru.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($upcomingEvents as $event): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-left-<?= $event['tipe'] == 'libur' ? 'danger' : ($event['tipe'] == 'ujian' ? 'warning' : ($event['tipe'] == 'kegiatan' ? 'info' : 'secondary')) ?>">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title text-primary"><?= htmlspecialchars($event['judul']) ?></h6>
                                        <span class="badge bg-<?= $event['tipe'] == 'libur' ? 'danger' : ($event['tipe'] == 'ujian' ? 'warning' : ($event['tipe'] == 'kegiatan' ? 'info' : 'secondary')) ?>">
                                            <?= ucfirst($event['tipe']) ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= format_tanggal($event['tanggal_mulai']) ?>
                                            <?php if ($event['tanggal_mulai'] !== $event['tanggal_selesai']): ?>
                                                - <?= format_tanggal($event['tanggal_selesai']) ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    
                                    <?php if ($event['deskripsi']): ?>
                                    <p class="card-text text-muted small">
                                        <?= htmlspecialchars(substr($event['deskripsi'], 0, 100)) ?>
                                        <?php if (strlen($event['deskripsi']) > 100): ?>...<?php endif; ?>
                                    </p>
                                    <?php endif; ?>
                                    
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i>
                                        <?= htmlspecialchars($event['created_by_name']) ?>
                                    </small>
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
