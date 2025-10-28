<?php
require_once __DIR__ . '/../config/database.php';

class PengumumanModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all announcements
    public function getAllPengumuman($filters = []) {
        $sql = "
            SELECT p.*, u.nama as created_by_name
            FROM pengumuman p
            JOIN users u ON p.created_by = u.id_user
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['tipe'])) {
            $sql .= " AND p.tipe = ?";
            $params[] = $filters['tipe'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (p.judul LIKE ? OR p.isi LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get announcement by ID
    public function getPengumumanById($id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, u.nama as created_by_name
            FROM pengumuman p
            JOIN users u ON p.created_by = u.id_user
            WHERE p.id_pengumuman = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new announcement
    public function createPengumuman($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO pengumuman (judul, isi, tipe, status, created_by) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['judul'],
            $data['isi'],
            $data['tipe'],
            $data['status'],
            $data['created_by']
        ]);
    }
    
    // Update announcement
    public function updatePengumuman($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE pengumuman 
            SET judul = ?, isi = ?, tipe = ?, status = ?
            WHERE id_pengumuman = ?
        ");
        return $stmt->execute([
            $data['judul'],
            $data['isi'],
            $data['tipe'],
            $data['status'],
            $id
        ]);
    }
    
    // Delete announcement
    public function deletePengumuman($id) {
        $stmt = $this->pdo->prepare("DELETE FROM pengumuman WHERE id_pengumuman = ?");
        return $stmt->execute([$id]);
    }
    
    // Get active announcements
    public function getActivePengumuman($tipe = null) {
        $sql = "
            SELECT p.*, u.nama as created_by_name
            FROM pengumuman p
            JOIN users u ON p.created_by = u.id_user
            WHERE p.status = 'aktif'
        ";
        
        $params = [];
        
        if ($tipe) {
            $sql .= " AND (p.tipe = ? OR p.tipe = 'umum')";
            $params[] = $tipe;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get announcement statistics
    public function getPengumumanStats() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_pengumuman,
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END) as nonaktif,
                SUM(CASE WHEN tipe = 'umum' THEN 1 ELSE 0 END) as umum,
                SUM(CASE WHEN tipe = 'guru' THEN 1 ELSE 0 END) as guru,
                SUM(CASE WHEN tipe = 'siswa' THEN 1 ELSE 0 END) as siswa
            FROM pengumuman
        ");
        return $stmt->fetch();
    }
}
?>
