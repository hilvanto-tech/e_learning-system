<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/tugasModel.php';
require_once '../../models/siswaModel.php';

// Check siswa role
check_role(['siswa']);

$tugasModel = new TugasModel();
$siswaModel = new SiswaModel();

// Get student data
$siswa = $siswaModel->getSiswaByUserId($_SESSION['user_id']);

// Check if student data exists
if (!$siswa) {
    $error = 'Data siswa tidak ditemukan!';
    $tugas = [];
} else {
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $action = $_POST['action'] ?? '';
        
        if ($action == 'submit') {
            $data = [
                'id_tugas' => $_POST['id_tugas'],
                'id_siswa' => $siswa['id_siswa'],
                'file_jawaban' => $_POST['file_jawaban'] ?? null,
                'jawaban_text' => sanitize_input($_POST['jawaban_text'])
            ];
            
            if ($tugasModel->submitTugas($data)) {
                $success = 'Tugas berhasil disubmit!';
            } else {
                $error = 'Gagal submit tugas!';
            }
        } elseif ($action == 'edit') {
            $data = [
                'id_tugas' => $_POST['id_tugas'],
                'id_siswa' => $siswa['id_siswa'],
                'file_jawaban' => $_POST['file_jawaban'] ?? null,
                'jawaban_text' => sanitize_input($_POST['jawaban_text'])
            ];
            
            if ($tugasModel->updateSubmission($data)) {
                $success = 'Jawaban berhasil diperbarui!';
            } else {
                $error = 'Gagal memperbarui jawaban!';
            }
        }
    }
    
    // Get assignments for this student
    $tugas = $tugasModel->getTugasSiswa($siswa['id_siswa']);
}

$page_title = 'Tugas Saya';
$current_page = 'tugas';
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
                    <i class="fas fa-tasks me-2"></i>Tugas Saya
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Tugas</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Deadline</th>
                                <th>Status Submit</th>
                                <th>Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tugas as $index => $t): ?>
                            <!-- Debug: <?= isset($t['file_tugas']) ? 'File: ' . $t['file_tugas'] : 'No file field' ?> -->
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($t['judul']) ?></td>
                                <td><?= htmlspecialchars($t['nama_mapel']) ?></td>
                                <td><?= htmlspecialchars($t['nama_guru']) ?></td>
                                <td>
                                    <?= format_tanggal_waktu($t['tanggal_deadline']) ?>
                                    <?php if (strtotime($t['tanggal_deadline']) < time()): ?>
                                        <span class="badge bg-danger ms-1">Terlambat</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($t['status_submit']): ?>
                                        <span class="badge bg-<?= $t['status_submit'] == 'sudah_dinilai' ? 'success' : 'warning' ?>">
                                            <?= $t['status_submit'] == 'sudah_dinilai' ? 'Sudah Dinilai' : 'Belum Dinilai' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Belum Submit</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($t['nilai']): ?>
                                        <span class="badge bg-<?= $t['nilai'] >= 80 ? 'success' : ($t['nilai'] >= 60 ? 'warning' : 'danger') ?>">
                                            <?= $t['nilai'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewTask(<?= htmlspecialchars(json_encode($t)) ?>)">
                                        <i class="fas fa-eye"></i> Lihat
                                    </button>
                                    
                                    <?php if (!$t['status_submit'] && strtotime($t['tanggal_deadline']) > time()): ?>
                                    <button class="btn btn-sm btn-primary" onclick="submitTugas(<?= htmlspecialchars(json_encode($t)) ?>)">
                                        <i class="fas fa-upload"></i> Submit
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if ($t['status_submit']): ?>
                                    <button class="btn btn-sm btn-success" onclick="viewSubmission(<?= htmlspecialchars(json_encode($t)) ?>)">
                                        <i class="fas fa-clipboard-check"></i> Jawaban
                                    </button>
                                    
                                    <?php if ($t['status_submit'] == 'belum_dinilai' && strtotime($t['tanggal_deadline']) > time()): ?>
                                    <button class="btn btn-sm btn-warning" onclick="editSubmission(<?= htmlspecialchars(json_encode($t)) ?>)">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <?php endif; ?>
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

<!-- Submit Modal -->
<div class="modal fade" id="submitModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Tugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="submitForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="submit">
                    <input type="hidden" name="id_tugas" id="submitTugasId">
                    
                    <div class="mb-3">
                        <label class="form-label">Judul Tugas</label>
                        <input type="text" class="form-control" id="submitJudul" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Tugas</label>
                        <textarea class="form-control" id="submitDeskripsi" rows="4" readonly></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jawaban_text" class="form-label">Jawaban Text *</label>
                        <textarea class="form-control" id="jawaban_text" name="jawaban_text" rows="6" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="file_jawaban" class="form-label">File Jawaban</label>
                        <input type="file" class="form-control" id="file_jawaban" name="file_jawaban" 
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png">
                        <div class="form-text">Format yang didukung: PDF, DOC, DOCX, PPT, PPTX, JPG, JPEG, PNG (Max 10MB)</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Task Modal -->
<div class="modal fade" id="viewTaskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Tugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><strong>Judul Tugas</strong></label>
                    <input type="text" class="form-control" id="taskJudul" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label"><strong>Mata Pelajaran</strong></label>
                    <input type="text" class="form-control" id="taskMapel" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label"><strong>Guru</strong></label>
                    <input type="text" class="form-control" id="taskGuru" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label"><strong>Deskripsi Tugas</strong></label>
                    <textarea class="form-control" id="taskDeskripsi" rows="4" readonly></textarea>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label"><strong>Tanggal Dibuat</strong></label>
                        <input type="text" class="form-control" id="taskTanggal" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><strong>Deadline</strong></label>
                        <input type="text" class="form-control" id="taskDeadline" readonly>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label"><strong>File Tugas</strong></label>
                    <div id="taskFile"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Submission Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Jawaban Tugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id_tugas" id="editTugasId">
                    
                    <div class="mb-3">
                        <label class="form-label">Judul Tugas</label>
                        <input type="text" class="form-control" id="editJudul" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_jawaban_text" class="form-label">Jawaban Text *</label>
                        <textarea class="form-control" id="edit_jawaban_text" name="jawaban_text" rows="6" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_file_jawaban" class="form-label">File Jawaban</label>
                        <input type="file" class="form-control" id="edit_file_jawaban" name="file_jawaban" 
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png">
                        <div class="form-text">Format yang didukung: PDF, DOC, DOCX, PPT, PPTX, JPG, JPEG, PNG (Max 10MB)</div>
                        <div id="currentFile" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Jawaban</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Submission Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Submission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Judul Tugas</label>
                    <input type="text" class="form-control" id="viewJudul" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jawaban Text</label>
                    <textarea class="form-control" id="viewJawaban" rows="6" readonly></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">File Jawaban</label>
                    <div id="viewFile"></div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Submit</label>
                        <input type="text" class="form-control" id="viewTanggal" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-control" id="viewStatus" readonly>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Nilai</label>
                        <input type="text" class="form-control" id="viewNilai" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Feedback</label>
                        <input type="text" class="form-control" id="viewFeedback" readonly>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewTask(tugas) {
    document.getElementById('taskJudul').value = tugas.judul;
    document.getElementById('taskMapel').value = tugas.nama_mapel;
    document.getElementById('taskGuru').value = tugas.nama_guru;
    document.getElementById('taskDeskripsi').value = tugas.deskripsi || 'Tidak ada deskripsi';
    document.getElementById('taskTanggal').value = tugas.tanggal_dibuat ? 
        new Date(tugas.tanggal_dibuat).toLocaleString('id-ID') : '-';
    document.getElementById('taskDeadline').value = tugas.tanggal_deadline ? 
        new Date(tugas.tanggal_deadline).toLocaleString('id-ID') : '-';
    
    // Debug: log tugas data
    console.log('Tugas data:', tugas);
    
    // Show file if exists
    if (tugas.file_tugas && tugas.file_tugas.trim() !== '') {
        const fileName = tugas.file_tugas;
        const fileExt = fileName.split('.').pop().toLowerCase();
        let fileIcon = 'fas fa-file';
        
        if (['pdf'].includes(fileExt)) fileIcon = 'fas fa-file-pdf';
        else if (['doc', 'docx'].includes(fileExt)) fileIcon = 'fas fa-file-word';
        else if (['ppt', 'pptx'].includes(fileExt)) fileIcon = 'fas fa-file-powerpoint';
        else if (['jpg', 'jpeg', 'png'].includes(fileExt)) fileIcon = 'fas fa-file-image';
        
        document.getElementById('taskFile').innerHTML = `
            <div class="d-flex align-items-center">
                <i class="${fileIcon} text-primary me-2"></i>
                <span class="me-3">${fileName}</span>
                <a href="../../uploads/${fileName}" class="btn btn-sm btn-primary" target="_blank">
                    <i class="fas fa-download me-1"></i>Download
                </a>
            </div>
        `;
    } else {
        document.getElementById('taskFile').innerHTML = '<span class="text-muted">Tidak ada file tugas</span>';
    }
    
    const modal = new bootstrap.Modal(document.getElementById('viewTaskModal'));
    modal.show();
}

function submitTugas(tugas) {
    document.getElementById('submitTugasId').value = tugas.id_tugas;
    document.getElementById('submitJudul').value = tugas.judul;
    document.getElementById('submitDeskripsi').value = tugas.deskripsi;
    
    const modal = new bootstrap.Modal(document.getElementById('submitModal'));
    modal.show();
}

function editSubmission(tugas) {
    document.getElementById('editTugasId').value = tugas.id_tugas;
    document.getElementById('editJudul').value = tugas.judul;
    document.getElementById('edit_jawaban_text').value = tugas.jawaban_text || '';
    
    // Show current file if exists
    if (tugas.file_jawaban) {
        document.getElementById('currentFile').innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-file me-2"></i>File saat ini: ${tugas.file_jawaban}
                <br><small>Upload file baru untuk mengganti file yang ada</small>
            </div>
        `;
    } else {
        document.getElementById('currentFile').innerHTML = '';
    }
    
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

function viewSubmission(tugas) {
    document.getElementById('viewJudul').value = tugas.judul;
    document.getElementById('viewJawaban').value = tugas.jawaban_text || '';
    document.getElementById('viewTanggal').value = tugas.tanggal_submit ? 
        new Date(tugas.tanggal_submit).toLocaleString('id-ID') : '-';
    document.getElementById('viewStatus').value = tugas.status_submit ? 
        (tugas.status_submit == 'sudah_dinilai' ? 'Sudah Dinilai' : 'Belum Dinilai') : 'Belum Submit';
    document.getElementById('viewNilai').value = tugas.nilai || '-';
    document.getElementById('viewFeedback').value = tugas.feedback || '-';
    
    // Show file if exists
    if (tugas.file_jawaban) {
        document.getElementById('viewFile').innerHTML = `
            <a href="../../uploads/${tugas.file_jawaban}" class="btn btn-sm btn-info" target="_blank">
                <i class="fas fa-download me-1"></i>Download File
            </a>
        `;
    } else {
        document.getElementById('viewFile').innerHTML = '<span class="text-muted">Tidak ada file</span>';
    }
    
    const modal = new bootstrap.Modal(document.getElementById('viewModal'));
    modal.show();
}

// File upload validation
document.getElementById('file_jawaban').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const fileSize = file.size / 1024 / 1024; // Convert to MB
        if (fileSize > 10) {
            alert('File terlalu besar! Maksimal 10MB.');
            this.value = '';
            return;
        }
        
        const fileName = file.name;
        const fileExt = fileName.split('.').pop().toLowerCase();
        const allowedExts = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png'];
        
        if (!allowedExts.includes(fileExt)) {
            alert('Format file tidak didukung!');
            this.value = '';
            return;
        }
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
