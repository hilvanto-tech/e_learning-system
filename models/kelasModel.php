<?php
require_once __DIR__ . '/../config/database.php';

class KelasModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all classes
    public function getAllKelas() {
        $stmt = $this->pdo->query("
            SELECT k.*, g.nip, u.nama as nama_wali_kelas
            FROM kelas k
            LEFT JOIN guru g ON k.wali_kelas = g.id_guru
            LEFT JOIN users u ON g.id_user = u.id_user
            ORDER BY k.tingkat, k.nama_kelas
        ");
        return $stmt->fetchAll();
    }
    
    // Get class by ID
    public function getKelasById($id) {
        $stmt = $this->pdo->prepare("
            SELECT k.*, g.nip, u.nama as nama_wali_kelas
            FROM kelas k
            LEFT JOIN guru g ON k.wali_kelas = g.id_guru
            LEFT JOIN users u ON g.id_user = u.id_user
            WHERE k.id_kelas = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new class
    public function createKelas($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO kelas (nama_kelas, tingkat, kapasitas, wali_kelas) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nama_kelas'],
            $data['tingkat'],
            $data['kapasitas'],
            $data['wali_kelas'] ?? null
        ]);
    }
    
    // Update class
    public function updateKelas($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE kelas 
            SET nama_kelas = ?, tingkat = ?, kapasitas = ?, wali_kelas = ?
            WHERE id_kelas = ?
        ");
        return $stmt->execute([
            $data['nama_kelas'],
            $data['tingkat'],
            $data['kapasitas'],
            $data['wali_kelas'] ?? null,
            $id
        ]);
    }
    
    // Delete class
    public function deleteKelas($id) {
        $stmt = $this->pdo->prepare("DELETE FROM kelas WHERE id_kelas = ?");
        return $stmt->execute([$id]);
    }
    
    // Check if class name exists
    public function isNamaKelasExists($namaKelas, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM kelas WHERE nama_kelas = ?";
        $params = [$namaKelas];
        
        if ($excludeId) {
            $sql .= " AND id_kelas != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    // Get classes by level
    public function getKelasByTingkat($tingkat) {
        $stmt = $this->pdo->prepare("
            SELECT k.*, g.nip, u.nama as nama_wali_kelas
            FROM kelas k
            LEFT JOIN guru g ON k.wali_kelas = g.id_guru
            LEFT JOIN users u ON g.id_user = u.id_user
            WHERE k.tingkat = ?
            ORDER BY k.nama_kelas
        ");
        $stmt->execute([$tingkat]);
        return $stmt->fetchAll();
    }
    
    // Get class statistics
    public function getKelasStats() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_kelas,
                SUM(CASE WHEN tingkat = 7 THEN 1 ELSE 0 END) as kelas_7,
                SUM(CASE WHEN tingkat = 8 THEN 1 ELSE 0 END) as kelas_8,
                SUM(CASE WHEN tingkat = 9 THEN 1 ELSE 0 END) as kelas_9,
                SUM(kapasitas) as total_kapasitas
            FROM kelas
        ");
        return $stmt->fetch();
    }
}
?>
