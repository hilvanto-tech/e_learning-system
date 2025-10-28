<?php
require_once __DIR__ . '/../config/database.php';

class MataPelajaranModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all subjects
    public function getAllMataPelajaran() {
        $stmt = $this->pdo->query("
            SELECT * FROM mata_pelajaran 
            ORDER BY tingkat, nama_mapel
        ");
        return $stmt->fetchAll();
    }
    
    // Get subject by ID
    public function getMataPelajaranById($id) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM mata_pelajaran WHERE id_mata_pelajaran = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new subject
    public function createMataPelajaran($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, tingkat, deskripsi) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['kode_mapel'],
            $data['nama_mapel'],
            $data['tingkat'],
            $data['deskripsi'] ?? null
        ]);
    }
    
    // Update subject
    public function updateMataPelajaran($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE mata_pelajaran 
            SET kode_mapel = ?, nama_mapel = ?, tingkat = ?, deskripsi = ?
            WHERE id_mata_pelajaran = ?
        ");
        return $stmt->execute([
            $data['kode_mapel'],
            $data['nama_mapel'],
            $data['tingkat'],
            $data['deskripsi'] ?? null,
            $id
        ]);
    }
    
    // Delete subject
    public function deleteMataPelajaran($id) {
        $stmt = $this->pdo->prepare("DELETE FROM mata_pelajaran WHERE id_mata_pelajaran = ?");
        return $stmt->execute([$id]);
    }
    
    // Check if subject code exists
    public function isKodeMapelExists($kodeMapel, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM mata_pelajaran WHERE kode_mapel = ?";
        $params = [$kodeMapel];
        
        if ($excludeId) {
            $sql .= " AND id_mata_pelajaran != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    // Get subjects by level
    public function getMataPelajaranByTingkat($tingkat) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM mata_pelajaran 
            WHERE tingkat = ?
            ORDER BY nama_mapel
        ");
        $stmt->execute([$tingkat]);
        return $stmt->fetchAll();
    }
    
    // Get subject statistics
    public function getMataPelajaranStats() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_mapel,
                SUM(CASE WHEN tingkat = 7 THEN 1 ELSE 0 END) as mapel_7,
                SUM(CASE WHEN tingkat = 8 THEN 1 ELSE 0 END) as mapel_8,
                SUM(CASE WHEN tingkat = 9 THEN 1 ELSE 0 END) as mapel_9
            FROM mata_pelajaran
        ");
        return $stmt->fetch();
    }
    
    // Get subjects by class level
    public function getMapelByKelas($idKelas) {
        $stmt = $this->pdo->prepare("
            SELECT mp.*, k.tingkat
            FROM mata_pelajaran mp
            JOIN kelas k ON mp.tingkat = k.tingkat
            WHERE k.id_kelas = ?
            ORDER BY mp.nama_mapel
        ");
        $stmt->execute([$idKelas]);
        return $stmt->fetchAll();
    }
}
?>
