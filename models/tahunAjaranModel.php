<?php
require_once __DIR__ . '/../config/database.php';

class TahunAjaranModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all academic years
    public function getAllTahunAjaran() {
        $stmt = $this->pdo->query("
            SELECT * FROM tahun_ajaran 
            ORDER BY tahun_ajaran DESC, semester DESC
        ");
        return $stmt->fetchAll();
    }
    
    // Get academic year by ID
    public function getTahunAjaranById($id) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM tahun_ajaran WHERE id_tahun_ajaran = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new academic year
    public function createTahunAjaran($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO tahun_ajaran (tahun_ajaran, semester, status, tanggal_mulai, tanggal_selesai) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['tahun_ajaran'],
            $data['semester'],
            $data['status'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai']
        ]);
    }
    
    // Update academic year
    public function updateTahunAjaran($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE tahun_ajaran 
            SET tahun_ajaran = ?, semester = ?, status = ?, tanggal_mulai = ?, tanggal_selesai = ?
            WHERE id_tahun_ajaran = ?
        ");
        return $stmt->execute([
            $data['tahun_ajaran'],
            $data['semester'],
            $data['status'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $id
        ]);
    }
    
    // Delete academic year
    public function deleteTahunAjaran($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tahun_ajaran WHERE id_tahun_ajaran = ?");
        return $stmt->execute([$id]);
    }
    
    // Check if academic year exists
    public function isTahunAjaranExists($tahunAjaran, $semester, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM tahun_ajaran WHERE tahun_ajaran = ? AND semester = ?";
        $params = [$tahunAjaran, $semester];
        
        if ($excludeId) {
            $sql .= " AND id_tahun_ajaran != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    // Get active academic year
    public function getActiveTahunAjaran() {
        $stmt = $this->pdo->prepare("
            SELECT * FROM tahun_ajaran WHERE status = 'aktif' LIMIT 1
        ");
        $stmt->execute();
        return $stmt->fetch();
    }
    
    // Alias for getActiveTahunAjaran
    public function getTahunAjaranAktif() {
        return $this->getActiveTahunAjaran();
    }
    
    // Set active academic year
    public function setActiveTahunAjaran($id) {
        // First, set all to nonaktif
        $this->pdo->query("UPDATE tahun_ajaran SET status = 'nonaktif'");
        
        // Then set the selected one to aktif
        $stmt = $this->pdo->prepare("UPDATE tahun_ajaran SET status = 'aktif' WHERE id_tahun_ajaran = ?");
        return $stmt->execute([$id]);
    }
    
    // Get academic year statistics
    public function getTahunAjaranStats() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_tahun_ajaran,
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END) as nonaktif,
                SUM(CASE WHEN semester = 'Ganjil' THEN 1 ELSE 0 END) as ganjil,
                SUM(CASE WHEN semester = 'Genap' THEN 1 ELSE 0 END) as genap
            FROM tahun_ajaran
        ");
        return $stmt->fetch();
    }
}
?>
