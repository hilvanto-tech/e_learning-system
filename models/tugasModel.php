<?php
require_once __DIR__ . '/../config/database.php';

class TugasModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all assignments
    public function getAllTugas($filters = []) {
        $sql = "
            SELECT t.*, g.nip, u.nama as nama_guru, mp.nama_mapel, k.nama_kelas
            FROM tugas t
            JOIN guru g ON t.id_guru = g.id_guru
            JOIN users u ON g.id_user = u.id_user
            JOIN mata_pelajaran mp ON t.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON t.id_kelas = k.id_kelas
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['id_guru'])) {
            $sql .= " AND t.id_guru = ?";
            $params[] = $filters['id_guru'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND t.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND t.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND t.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (t.judul LIKE ? OR t.deskripsi LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY t.tanggal_deadline ASC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get assignment by ID
    public function getTugasById($id) {
        $stmt = $this->pdo->prepare("
            SELECT t.*, g.nip, u.nama as nama_guru, mp.nama_mapel, k.nama_kelas
            FROM tugas t
            JOIN guru g ON t.id_guru = g.id_guru
            JOIN users u ON g.id_user = u.id_user
            JOIN mata_pelajaran mp ON t.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON t.id_kelas = k.id_kelas
            WHERE t.id_tugas = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new assignment
    public function createTugas($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO tugas (id_guru, id_mata_pelajaran, id_kelas, judul, deskripsi, file_tugas, tanggal_deadline, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['id_guru'],
            $data['id_mata_pelajaran'],
            $data['id_kelas'],
            $data['judul'],
            $data['deskripsi'],
            $data['file_tugas'],
            $data['tanggal_deadline'],
            $data['status']
        ]);
    }
    
    // Update assignment
    public function updateTugas($id, $data) {
        // If no new file uploaded, keep existing file
        if (empty($data['file_tugas'])) {
            $stmt = $this->pdo->prepare("
                UPDATE tugas 
                SET judul = ?, deskripsi = ?, tanggal_deadline = ?, status = ?
                WHERE id_tugas = ?
            ");
            return $stmt->execute([
                $data['judul'],
                $data['deskripsi'],
                $data['tanggal_deadline'],
                $data['status'],
                $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("
                UPDATE tugas 
                SET judul = ?, deskripsi = ?, file_tugas = ?, tanggal_deadline = ?, status = ?
                WHERE id_tugas = ?
            ");
            return $stmt->execute([
                $data['judul'],
                $data['deskripsi'],
                $data['file_tugas'],
                $data['tanggal_deadline'],
                $data['status'],
                $id
            ]);
        }
    }
    
    // Delete assignment
    public function deleteTugas($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tugas WHERE id_tugas = ?");
        return $stmt->execute([$id]);
    }
    
    // Get assignments by teacher
    public function getTugasByGuru($idGuru, $filters = []) {
        $filters['id_guru'] = $idGuru;
        return $this->getAllTugas($filters);
    }
    
    // Get assignments by class and subject
    public function getTugasByKelasMapel($idKelas, $idMataPelajaran, $filters = []) {
        $filters['id_kelas'] = $idKelas;
        $filters['id_mata_pelajaran'] = $idMataPelajaran;
        return $this->getAllTugas($filters);
    }
    
    // Get student assignments
    public function getTugasSiswa($idSiswa, $filters = []) {
        $sql = "
            SELECT t.*, g.nip, u.nama as nama_guru, mp.nama_mapel, k.nama_kelas,
                   CASE WHEN t.id_siswa_submit = ? THEN t.jawaban_siswa END as jawaban_text,
                   CASE WHEN t.id_siswa_submit = ? THEN t.file_jawaban_siswa END as file_jawaban,
                   CASE WHEN t.id_siswa_submit = ? THEN t.tanggal_submit END as tanggal_submit,
                   CASE WHEN t.id_siswa_submit = ? THEN t.status_submit END as status_submit,
                   CASE WHEN t.id_siswa_submit = ? THEN t.nilai_siswa END as nilai
            FROM tugas t
            JOIN guru g ON t.id_guru = g.id_guru
            JOIN users u ON g.id_user = u.id_user
            JOIN mata_pelajaran mp ON t.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON t.id_kelas = k.id_kelas
            WHERE t.id_kelas = (SELECT pk.id_kelas FROM pembagian_kelas pk WHERE pk.id_siswa = ? LIMIT 1)
        ";
        
        $params = [$idSiswa, $idSiswa, $idSiswa, $idSiswa, $idSiswa, $idSiswa];
        
        if (!empty($filters['status'])) {
            $sql .= " AND t.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY t.tanggal_deadline ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Submit assignment - store in tugas table
    public function submitTugas($data) {
        $stmt = $this->pdo->prepare("
            UPDATE tugas 
            SET jawaban_siswa = ?, file_jawaban_siswa = ?, id_siswa_submit = ?, tanggal_submit = NOW(), status_submit = 'belum_dinilai'
            WHERE id_tugas = ?
        ");
        return $stmt->execute([
            $data['jawaban_text'],
            $data['file_jawaban'],
            $data['id_siswa'],
            $data['id_tugas']
        ]);
    }
    
    // Update student submission - update tugas table
    public function updateSubmission($data) {
        $stmt = $this->pdo->prepare("
            UPDATE tugas 
            SET jawaban_siswa = ?, file_jawaban_siswa = ?, tanggal_submit = NOW()
            WHERE id_tugas = ? AND id_siswa_submit = ?
        ");
        return $stmt->execute([
            $data['jawaban_text'],
            $data['file_jawaban'],
            $data['id_tugas'],
            $data['id_siswa']
        ]);
    }
    
    // Grade student submission - update tugas table
    public function gradeSubmission($data) {
        $stmt = $this->pdo->prepare("
            UPDATE tugas 
            SET nilai_siswa = ?, feedback_siswa = ?, status_submit = ?
            WHERE id_tugas = ? AND id_siswa_submit = ?
        ");
        return $stmt->execute([
            $data['nilai'],
            $data['feedback'],
            $data['status_submit'],
            $data['id_tugas'],
            $data['id_siswa']
        ]);
    }
    
    // Get assignment statistics
    public function getTugasStats($filters = []) {
        $sql = "
            SELECT 
                COUNT(*) as total_tugas,
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END) as nonaktif,
                SUM(CASE WHEN tanggal_deadline > NOW() THEN 1 ELSE 0 END) as belum_deadline,
                SUM(CASE WHEN tanggal_deadline <= NOW() THEN 1 ELSE 0 END) as sudah_deadline
            FROM tugas t
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['id_guru'])) {
            $sql .= " AND t.id_guru = ?";
            $params[] = $filters['id_guru'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND t.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND t.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
}
?>