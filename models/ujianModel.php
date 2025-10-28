<?php
require_once __DIR__ . '/../config/database.php';

class UjianModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all exams
    public function getAllUjian($filters = []) {
        $sql = "
            SELECT u.*, g.nip, gu.nama as nama_guru, mp.nama_mapel, k.nama_kelas
            FROM ujian u
            JOIN guru g ON u.id_guru = g.id_guru
            JOIN users gu ON g.id_user = gu.id_user
            JOIN mata_pelajaran mp ON u.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON u.id_kelas = k.id_kelas
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['id_guru'])) {
            $sql .= " AND u.id_guru = ?";
            $params[] = $filters['id_guru'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND u.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND u.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND u.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.judul LIKE ? OR u.deskripsi LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY u.tanggal_mulai ASC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get exam by ID
    public function getUjianById($id) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, g.nip, gu.nama as nama_guru, mp.nama_mapel, k.nama_kelas
            FROM ujian u
            JOIN guru g ON u.id_guru = g.id_guru
            JOIN users gu ON g.id_user = gu.id_user
            JOIN mata_pelajaran mp ON u.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON u.id_kelas = k.id_kelas
            WHERE u.id_ujian = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new exam
    public function createUjian($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO ujian (id_guru, id_mata_pelajaran, id_kelas, judul, deskripsi, durasi, tanggal_mulai, tanggal_selesai, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['id_guru'],
            $data['id_mata_pelajaran'],
            $data['id_kelas'],
            $data['judul'],
            $data['deskripsi'],
            $data['durasi'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $data['status']
        ]);
    }
    
    // Update exam
    public function updateUjian($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE ujian 
            SET judul = ?, deskripsi = ?, durasi = ?, tanggal_mulai = ?, tanggal_selesai = ?, status = ?
            WHERE id_ujian = ?
        ");
        return $stmt->execute([
            $data['judul'],
            $data['deskripsi'],
            $data['durasi'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $data['status'],
            $id
        ]);
    }
    
    // Delete exam
    public function deleteUjian($id) {
        $stmt = $this->pdo->prepare("DELETE FROM ujian WHERE id_ujian = ?");
        return $stmt->execute([$id]);
    }
    
    // Get exams by teacher
    public function getUjianByGuru($idGuru, $filters = []) {
        $filters['id_guru'] = $idGuru;
        return $this->getAllUjian($filters);
    }
    
    // Get exams by class and subject
    public function getUjianByKelasMapel($idKelas, $idMataPelajaran, $filters = []) {
        $filters['id_kelas'] = $idKelas;
        $filters['id_mata_pelajaran'] = $idMataPelajaran;
        return $this->getAllUjian($filters);
    }
    
    // Get student exams
    public function getUjianSiswa($idSiswa, $filters = []) {
        $sql = "
            SELECT u.*, g.nip, gu.nama as nama_guru, mp.nama_mapel, k.nama_kelas,
                   j.jawaban, j.nilai, j.waktu_mulai, j.waktu_selesai, j.status as status_ujian
            FROM ujian u
            JOIN guru g ON u.id_guru = g.id_guru
            JOIN users gu ON g.id_user = gu.id_user
            JOIN mata_pelajaran mp ON u.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON u.id_kelas = k.id_kelas
            LEFT JOIN jawaban_ujian j ON u.id_ujian = j.id_ujian AND j.id_siswa = ?
            WHERE u.id_kelas = (SELECT pk.id_kelas FROM pembagian_kelas pk WHERE pk.id_siswa = ? LIMIT 1)
        ";
        
        $params = [$idSiswa, $idSiswa];
        
        if (!empty($filters['status'])) {
            $sql .= " AND u.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY u.tanggal_mulai ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Start exam
    public function startUjian($idUjian, $idSiswa) {
        $stmt = $this->pdo->prepare("
            INSERT INTO jawaban_ujian (id_ujian, id_siswa, waktu_mulai, status) 
            VALUES (?, ?, NOW(), 'sedang_ujian')
            ON DUPLICATE KEY UPDATE 
            waktu_mulai = NOW(),
            status = 'sedang_ujian'
        ");
        return $stmt->execute([$idUjian, $idSiswa]);
    }
    
    // Submit exam
    public function submitUjian($idUjian, $idSiswa, $jawaban) {
        $stmt = $this->pdo->prepare("
            UPDATE jawaban_ujian 
            SET jawaban = ?, waktu_selesai = NOW(), status = 'selesai'
            WHERE id_ujian = ? AND id_siswa = ?
        ");
        return $stmt->execute([$jawaban, $idUjian, $idSiswa]);
    }
    
    // Get exam statistics
    public function getUjianStats($filters = []) {
        $sql = "
            SELECT 
                COUNT(*) as total_ujian,
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft,
                SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
                SUM(CASE WHEN tanggal_mulai > NOW() THEN 1 ELSE 0 END) as belum_mulai,
                SUM(CASE WHEN tanggal_mulai <= NOW() AND tanggal_selesai >= NOW() THEN 1 ELSE 0 END) as sedang_berlangsung
            FROM ujian u
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['id_guru'])) {
            $sql .= " AND u.id_guru = ?";
            $params[] = $filters['id_guru'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND u.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND u.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
}
?>