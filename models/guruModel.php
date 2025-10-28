<?php
require_once __DIR__ . '/../config/database.php';

class GuruModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all teachers
    public function getAllGuru() {
        $stmt = $this->pdo->query("
            SELECT g.*, u.nama, u.email, u.status, u.username
            FROM guru g
            JOIN users u ON g.id_user = u.id_user
            ORDER BY u.nama
        ");
        return $stmt->fetchAll();
    }
    
    // Get teacher by ID
    public function getGuruById($id) {
        $stmt = $this->pdo->prepare("
            SELECT g.*, u.nama, u.email, u.status, u.username
            FROM guru g
            JOIN users u ON g.id_user = u.id_user
            WHERE g.id_guru = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Get teacher by user ID
    public function getGuruByUserId($userId) {
        $stmt = $this->pdo->prepare("
            SELECT g.*, u.nama, u.email, u.status, u.username
            FROM guru g
            JOIN users u ON g.id_user = u.id_user
            WHERE g.id_user = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    // Create new teacher
    public function createGuru($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO guru (id_user, nip, alamat, no_telp, foto) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['id_user'],
            $data['nip'],
            $data['alamat'],
            $data['no_telp'],
            $data['foto'] ?? null
        ]);
    }
    
    // Update teacher
    public function updateGuru($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE guru 
            SET nip = ?, alamat = ?, no_telp = ?, foto = ?
            WHERE id_guru = ?
        ");
        return $stmt->execute([
            $data['nip'],
            $data['alamat'],
            $data['no_telp'],
            $data['foto'] ?? null,
            $id
        ]);
    }
    
    // Delete teacher
    public function deleteGuru($id) {
        $stmt = $this->pdo->prepare("DELETE FROM guru WHERE id_guru = ?");
        return $stmt->execute([$id]);
    }
    
    // Check if NIP exists
    public function isNipExists($nip, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM guru WHERE nip = ?";
        $params = [$nip];
        
        if ($excludeId) {
            $sql .= " AND id_guru != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    // Get teachers with their classes
    public function getGuruWithClasses() {
        $stmt = $this->pdo->query("
            SELECT g.*, u.nama, u.email, k.nama_kelas
            FROM guru g
            JOIN users u ON g.id_user = u.id_user
            LEFT JOIN kelas k ON g.id_guru = k.wali_kelas
            ORDER BY u.nama
        ");
        return $stmt->fetchAll();
    }
    
    // Get teacher statistics
    public function getGuruStats() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_guru,
                SUM(CASE WHEN u.status = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN k.wali_kelas IS NOT NULL THEN 1 ELSE 0 END) as wali_kelas
            FROM guru g
            JOIN users u ON g.id_user = u.id_user
            LEFT JOIN kelas k ON g.id_guru = k.wali_kelas
        ");
        return $stmt->fetch();
    }
    
    // Get classes taught by teacher (as homeroom teacher)
    public function getKelasByGuru($idGuru) {
        $stmt = $this->pdo->prepare("
            SELECT k.*, ta.tahun_ajaran, ta.semester
            FROM kelas k
            LEFT JOIN tahun_ajaran ta ON ta.status = 'aktif'
            WHERE k.wali_kelas = ?
            ORDER BY k.tingkat, k.nama_kelas
        ");
        $stmt->execute([$idGuru]);
        return $stmt->fetchAll();
    }
    
    // Get all classes (for general presensi)
    public function getAllKelas() {
        $stmt = $this->pdo->query("
            SELECT k.*, ta.tahun_ajaran, ta.semester
            FROM kelas k
            LEFT JOIN tahun_ajaran ta ON ta.status = 'aktif'
            ORDER BY k.tingkat, k.nama_kelas
        ");
        return $stmt->fetchAll();
    }
}
?>
