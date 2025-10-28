<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/tugasModel.php';
require_once '../../models/guruModel.php';
require_once '../../models/kelasModel.php';
require_once '../../models/mataPelajaranModel.php';

// Check guru role
check_role(['guru']);

$tugasModel = new TugasModel();
$guruModel = new GuruModel();
$kelasModel = new KelasModel();
$mapelModel = new MataPelajaranModel();

// Get teacher data
$guru = $guruModel->getGuruByUserId($_SESSION['user_id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'create') {
        // Handle file upload
        $fileName = null;
        if (isset($_FILES['file_tugas']) && $_FILES['file_tugas']['error'] == 0) {
            $uploadDir = '../../uploads/';
            $fileName = time() . '_' . $_FILES['file_tugas']['name'];
            $uploadPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['file_tugas']['tmp_name'], $uploadPath)) {
                // File uploaded successfully
            } else {
                $fileName = null;
            }
        }
        
        $data = [
            'id_guru' => $guru['id_guru'],
            'id_mata_pelajaran' => $_POST['id_mata_pelajaran'],
            'id_kelas' => $_POST['id_kelas'],
            'judul' => sanitize_input($_POST['judul']),
            'deskripsi' => sanitize_input($_POST['deskripsi']),
            'file_tugas' => $fileName,
            'tanggal_deadline' => $_POST['tanggal_deadline'],
            'status' => $_POST['status']
        ];
        
        if ($tugasModel->createTugas($data)) {
            $success = 'Tugas berhasil dibuat!';
        } else {
            $error = 'Gagal membuat tugas!';
        }
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        
        // Handle file upload for update
        $fileName = null;
        if (isset($_FILES['file_tugas']) && $_FILES['file_tugas']['error'] == 0) {
            $uploadDir = '../../uploads/';
            $fileName = time() . '_' . $_FILES['file_tugas']['name'];
            $uploadPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['file_tugas']['tmp_name'], $uploadPath)) {
                // File uploaded successfully
            } else {
                $fileName = null;
            }
        }
        
        $data = [
            'judul' => sanitize_input($_POST['judul']),
            'deskripsi' => sanitize_input($_POST['deskripsi']),
            'file_tugas' => $fileName,
            'tanggal_deadline' => $_POST['tanggal_deadline'],
            'status' => $_POST['status']
        ];
        
        if ($tugasModel->updateTugas($id, $data)) {
            $success = 'Tugas berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui tugas!';
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        if ($tugasModel->deleteTugas($id)) {
            $success = 'Tugas berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus tugas!';
        }
    } elseif ($action == 'grade') {
        $data = [
            'id_tugas' => $_POST['id_tugas'],
            'id_siswa' => $_POST['id_siswa'],
            'nilai' => $_POST['nilai'],
            'feedback' => sanitize_input($_POST['feedback']),
            'status_submit' => $_POST['status_submit']
        ];
        
        if ($tugasModel->gradeSubmission($data)) {
            $success = 'Nilai berhasil disimpan!';
        } else {
            $error = 'Gagal menyimpan nilai!';
        }
    }
}

// Get assignments by this teacher
$tugas = $tugasModel->getTugasByGuru($guru['id_guru']);
$kelas = $kelasModel->getAllKelas();
$mapel = $mapelModel->getAllMataPelajaran();

$page_title = 'Tugas';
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
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Tugas</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tugasModal">
                    <i class="fas fa-plus me-2"></i>Tambah Tugas
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tugas as $index => $t): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($t['judul']) ?></td>
                                <td><?= htmlspecialchars($t['nama_mapel']) ?></td>
                                <td><?= htmlspecialchars($t['nama_kelas']) ?></td>
                                <td>
                                    <?= format_tanggal_waktu($t['tanggal_deadline']) ?>
                                    <?php if (strtotime($t['tanggal_deadline']) < time()): ?>
                                        <span class="badge bg-danger ms-1">Terlambat</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $t['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($t['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success" onclick="viewSubmissions(<?= $t['id_tugas'] ?>, '<?= htmlspecialchars($t['judul']) ?>')">
                                        <i class="fas fa-eye"></i> Jawaban
                                    </button>
                                    
                                    <?php if ($t['file_tugas']): ?>
                                    <a href="../../uploads/<?= $t['file_tugas'] ?>" class="btn btn-sm btn-info" target="_blank">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <button class="btn btn-sm btn-warning" onclick="editTugas(<?= htmlspecialchars(json_encode($t)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteTugas(<?= $t['id_tugas'] ?>, '<?= htmlspecialchars($t['judul']) ?>')">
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

<!-- Tugas Modal -->
<div class="modal fade" id="tugasModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tugasModalTitle">Tambah Tugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="tugasForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id" id="tugasId">
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Tugas *</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_mata_pelajaran" class="form-label">Mata Pelajaran *</label>
                            <select class="form-select" id="id_mata_pelajaran" name="id_mata_pelajaran" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                <?php foreach ($mapel as $mp): ?>
                                <option value="<?= $mp['id_mata_pelajaran'] ?>">
                                    <?= htmlspecialchars($mp['nama_mapel']) ?> (Kelas <?= $mp['tingkat'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_kelas" class="form-label">Kelas *</label>
                            <select class="form-select" id="id_kelas" name="id_kelas" required>
                                <option value="">Pilih Kelas</option>
                                <?php foreach ($kelas as $k): ?>
                                <option value="<?= $k['id_kelas'] ?>">
                                    <?= htmlspecialchars($k['nama_kelas']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Tugas *</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="file_tugas" class="form-label">File Tugas</label>
                        <input type="file" class="form-control" id="file_tugas" name="file_tugas" 
                               accept=".pdf,.doc,.docx,.ppt,.pptx">
                        <div class="form-text">Format yang didukung: PDF, DOC, DOCX, PPT, PPTX (Max 10MB)</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_deadline" class="form-label">Deadline *</label>
                            <input type="datetime-local" class="form-control" id="tanggal_deadline" name="tanggal_deadline" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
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

<!-- View Submissions Modal -->
<div class="modal fade" id="submissionsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Jawaban Siswa - <span id="submissionTugasTitle"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="submissionsContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Grade Modal -->
<div class="modal fade" id="gradeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Beri Nilai - <span id="gradeStudentName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="gradeForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="grade">
                    <input type="hidden" name="id_tugas" id="gradeIdTugas">
                    <input type="hidden" name="id_siswa" id="gradeIdSiswa">
                    
                    <div id="studentAnswerContent"></div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <label for="nilai" class="form-label">Nilai (0-100) *</label>
                            <input type="number" class="form-control" id="nilai" name="nilai" 
                                   min="0" max="100" step="0.1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="status_submit" class="form-label">Status *</label>
                            <select class="form-select" id="status_submit" name="status_submit" required>
                                <option value="sudah_dinilai">Sudah Dinilai</option>
                                <option value="belum_dinilai">Belum Dinilai</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label for="feedback" class="form-label">Feedback</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="3" 
                                  placeholder="Berikan feedback untuk siswa..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Nilai</button>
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
                <p>Apakah Anda yakin ingin menghapus tugas <strong id="deleteTugasName"></strong>?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteTugasId">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewSubmissions(idTugas, judulTugas) {
    document.getElementById('submissionTugasTitle').textContent = judulTugas;
    
    // Show loading
    document.getElementById('submissionsContent').innerHTML = `
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    // Load submissions via AJAX
    fetch(`../../api/get_submissions.php?id_tugas=${idTugas}`)
        .then(response => response.json())
        .then(data => {
            let html = '';
            
            if (!Array.isArray(data) || data.length === 0) {
                html = '<div class="alert alert-info">Belum ada siswa yang mengumpulkan tugas ini.</div>';
            } else {
                html = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Tanggal Submit</th>
                                    <th>Status</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                data.forEach((submission, index) => {
                    const statusBadge = submission.status_submit === 'sudah_dinilai' ? 
                        '<span class="badge bg-success">Sudah Dinilai</span>' : 
                        '<span class="badge bg-warning">Belum Dinilai</span>';
                    
                    const nilai = submission.nilai ? 
                        `<span class="badge bg-${submission.nilai >= 80 ? 'success' : submission.nilai >= 60 ? 'warning' : 'danger'}">${submission.nilai}</span>` : 
                        '<span class="text-muted">-</span>';
                    
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${submission.nama_siswa}</td>
                            <td>${submission.nis}</td>
                            <td>${new Date(submission.tanggal_submit).toLocaleString('id-ID')}</td>
                            <td>${statusBadge}</td>
                            <td>${nilai}</td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="viewAnswer('${submission.id_tugas}', '${submission.id_siswa}')">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                                <button class="btn btn-sm btn-success" onclick="gradeAnswer('${submission.id_tugas}', '${submission.id_siswa}', '${submission.nama_siswa}')">
                                    <i class="fas fa-star"></i> Nilai
                                </button>
                            </td>
                        </tr>
                    `;
                });
                
                html += `
                            </tbody>
                        </table>
                    </div>
                `;
            }
            
            document.getElementById('submissionsContent').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('submissionsContent').innerHTML = 
                '<div class="alert alert-danger">Error loading submissions: ' + error.message + '</div>';
        });
    
    const modal = new bootstrap.Modal(document.getElementById('submissionsModal'));
    modal.show();
}

function gradeAnswer(idTugas, idSiswa, namaSiswa) {
    document.getElementById('gradeStudentName').textContent = namaSiswa;
    document.getElementById('gradeIdTugas').value = idTugas;
    document.getElementById('gradeIdSiswa').value = idSiswa;
    
    // Load student answer
    fetch(`../../api/get_student_answer.php?id_tugas=${idTugas}&id_siswa=${idSiswa}`)
        .then(response => response.json())
        .then(data => {
            let html = `
                <div class="mb-3">
                    <label class="form-label"><strong>Jawaban Siswa:</strong></label>
                    <div class="border p-3 bg-light">
                        ${data.jawaban_text ? data.jawaban_text.replace(/\n/g, '<br>') : 'Tidak ada jawaban text'}
                    </div>
                </div>
            `;
            
            if (data.file_jawaban) {
                html += `
                    <div class="mb-3">
                        <label class="form-label"><strong>File Jawaban:</strong></label>
                        <div>
                            <a href="../../uploads/${data.file_jawaban}" class="btn btn-sm btn-primary" target="_blank">
                                <i class="fas fa-download me-1"></i>Download ${data.file_jawaban}
                            </a>
                        </div>
                    </div>
                `;
            }
            
            // Pre-fill current grade if exists
            if (data.nilai) {
                document.getElementById('nilai').value = data.nilai;
            }
            if (data.feedback) {
                document.getElementById('feedback').value = data.feedback;
            }
            if (data.status_submit) {
                document.getElementById('status_submit').value = data.status_submit;
            }
            
            document.getElementById('studentAnswerContent').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('studentAnswerContent').innerHTML = 
                '<div class="alert alert-danger">Error loading answer: ' + error.message + '</div>';
        });
    
    const modal = new bootstrap.Modal(document.getElementById('gradeModal'));
    modal.show();
}

function editTugas(tugas) {
    document.getElementById('tugasModalTitle').textContent = 'Edit Tugas';
    document.getElementById('action').value = 'update';
    document.getElementById('tugasId').value = tugas.id_tugas;
    document.getElementById('judul').value = tugas.judul;
    document.getElementById('id_mata_pelajaran').value = tugas.id_mata_pelajaran;
    document.getElementById('id_kelas').value = tugas.id_kelas;
    document.getElementById('deskripsi').value = tugas.deskripsi;
    document.getElementById('status').value = tugas.status;
    
    // Format datetime for input
    const deadline = new Date(tugas.tanggal_deadline);
    const formattedDeadline = deadline.toISOString().slice(0, 16);
    document.getElementById('tanggal_deadline').value = formattedDeadline;
    
    // Show file input for edit and display current file
    document.getElementById('file_tugas').parentElement.style.display = 'block';
    
    // Show current file info
    if (tugas.file_tugas) {
        const currentFileDiv = document.createElement('div');
        currentFileDiv.className = 'alert alert-info mt-2';
        currentFileDiv.innerHTML = `
            <i class="fas fa-file me-2"></i>File saat ini: ${tugas.file_tugas}
            <br><small>Upload file baru untuk mengganti file yang ada</small>
        `;
        document.getElementById('file_tugas').parentElement.appendChild(currentFileDiv);
    }
    
    const modal = new bootstrap.Modal(document.getElementById('tugasModal'));
    modal.show();
}

function deleteTugas(id, name) {
    document.getElementById('deleteTugasId').value = id;
    document.getElementById('deleteTugasName').textContent = name;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Reset form when modal is hidden
document.getElementById('tugasModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('tugasForm').reset();
    document.getElementById('action').value = 'create';
    document.getElementById('tugasId').value = '';
    document.getElementById('tugasModalTitle').textContent = 'Tambah Tugas';
    
    // Show file input for create and remove any current file info
    document.getElementById('file_tugas').parentElement.style.display = 'block';
    
    // Remove current file info if exists
    const alertDiv = document.getElementById('file_tugas').parentElement.querySelector('.alert');
    if (alertDiv) {
        alertDiv.remove();
    }
});

// File upload validation
document.getElementById('file_tugas').addEventListener('change', function() {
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
        const allowedExts = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];
        
        if (!allowedExts.includes(fileExt)) {
            alert('Format file tidak didukung!');
            this.value = '';
            return;
        }
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
