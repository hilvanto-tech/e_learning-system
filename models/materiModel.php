<?php
require_once __DIR__ . '/../config/database.php';

class MateriModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all teaching materials
    public function getAllMateri($filters = []) {
        $sql = "
            SELECT m.*, g.nip, u.nama as nama_guru, mp.nama_mapel, k.nama_kelas
            FROM materi_ajar m
            JOIN guru g ON m.id_guru = g.id_guru
            JOIN users u ON g.id_user = u.id_user
            JOIN mata_pelajaran mp ON m.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON m.id_kelas = k.id_kelas
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['id_guru'])) {
            $sql .= " AND m.id_guru = ?";
            $params[] = $filters['id_guru'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND m.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND m.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND m.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (m.judul LIKE ? OR m.deskripsi LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY m.created_at DESC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get material by ID
    public function getMateriById($id) {
        $stmt = $this->pdo->prepare("
            SELECT m.*, g.nip, u.nama as nama_guru, mp.nama_mapel, k.nama_kelas
            FROM materi_ajar m
            JOIN guru g ON m.id_guru = g.id_guru
            JOIN users u ON g.id_user = u.id_user
            JOIN mata_pelajaran mp ON m.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN kelas k ON m.id_kelas = k.id_kelas
            WHERE m.id_materi = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new material
    public function createMateri($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO materi_ajar (id_guru, id_mata_pelajaran, id_kelas, judul, deskripsi, file_materi, tipe_file, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['id_guru'],
            $data['id_mata_pelajaran'],
            $data['id_kelas'],
            $data['judul'],
            $data['deskripsi'],
            $data['file_materi'],
            $data['tipe_file'],
            $data['status']
        ]);
    }
    
    // Update material
    public function updateMateri($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE materi_ajar 
            SET judul = ?, deskripsi = ?, file_materi = ?, tipe_file = ?, status = ?
            WHERE id_materi = ?
        ");
        return $stmt->execute([
            $data['judul'],
            $data['deskripsi'],
            $data['file_materi'],
            $data['tipe_file'],
            $data['status'],
            $id
        ]);
    }
    
    // Delete material
    public function deleteMateri($id) {
        $stmt = $this->pdo->prepare("DELETE FROM materi_ajar WHERE id_materi = ?");
        return $stmt->execute([$id]);
    }
    
    // Get materials by teacher
    public function getMateriByGuru($idGuru, $filters = []) {
        $filters['id_guru'] = $idGuru;
        return $this->getAllMateri($filters);
    }
    
    // Get materials by class and subject
    public function getMateriByKelasMapel($idKelas, $idMataPelajaran, $filters = []) {
        $filters['id_kelas'] = $idKelas;
        $filters['id_mata_pelajaran'] = $idMataPelajaran;
        return $this->getAllMateri($filters);
    }
    
    // Get material statistics
    public function getMateriStats($filters = []) {
        $sql = "
            SELECT 
                COUNT(*) as total_materi,
                SUM(CASE WHEN status = 'publish' THEN 1 ELSE 0 END) as publish,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft,
                SUM(CASE WHEN tipe_file = 'pdf' THEN 1 ELSE 0 END) as pdf,
                SUM(CASE WHEN tipe_file = 'video' THEN 1 ELSE 0 END) as video,
                SUM(CASE WHEN tipe_file = 'doc' OR tipe_file = 'docx' THEN 1 ELSE 0 END) as doc
            FROM materi_ajar m
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['id_guru'])) {
            $sql .= " AND m.id_guru = ?";
            $params[] = $filters['id_guru'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND m.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND m.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
}
?>