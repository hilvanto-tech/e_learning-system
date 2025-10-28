<?php
require_once __DIR__ . '/../config/database.php';

class PesanModel {
    private $db;
    
    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }
    
    // Get all pesan
    public function getAllPesan() {
        $query = "SELECT p.*, u.username, u.nama as nama_pengirim, u.role, mp.nama_mapel
                  FROM pesan_diskusi p
                  JOIN users u ON p.id_pengirim = u.id_user
                  JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get pesan by ID
    public function getPesanById($id) {
        $query = "SELECT p.*, u.username, u.nama as nama_pengirim, u.role, mp.nama_mapel
                  FROM pesan_diskusi p
                  JOIN users u ON p.id_pengirim = u.id_user
                  JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
                  WHERE p.id_pesan = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get pesan by mata pelajaran
    public function getPesanByMataPelajaran($idMataPelajaran) {
        $query = "SELECT p.*, u.username, u.nama as nama_pengirim, u.role
                  FROM pesan_diskusi p
                  JOIN users u ON p.id_pengirim = u.id_user
                  WHERE p.id_mata_pelajaran = :id_mata_pelajaran
                  ORDER BY p.created_at ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_mata_pelajaran', $idMataPelajaran);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get pesan by user
    public function getPesanByUser($idUser) {
        $query = "SELECT p.*, u.username, u.nama as nama_pengirim, u.role, mp.nama_mapel
                  FROM pesan_diskusi p
                  JOIN users u ON p.id_pengirim = u.id_user
                  JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
                  WHERE p.id_pengirim = :id_user
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $idUser);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Add pesan
    public function addPesan($data) {
        $query = "INSERT INTO pesan_diskusi (id_pengirim, id_mata_pelajaran, judul, isi, status) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['id_user'],
            $data['id_mata_pelajaran'],
            'Forum Diskusi',
            $data['pesan'],
            $data['status'] ?? 'aktif'
        ]);
    }
    
    // Update pesan
    public function updatePesan($id, $data) {
        $query = "UPDATE pesan_diskusi SET 
                  judul = :judul, 
                  isi = :isi, 
                  status = :status
                  WHERE id_pesan = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':judul', $data['judul']);
        $stmt->bindParam(':isi', $data['isi']);
        $stmt->bindParam(':status', $data['status']);
        
        return $stmt->execute();
    }
    
    // Delete pesan
    public function deletePesan($id) {
        $query = "DELETE FROM pesan_diskusi WHERE id_pesan = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Get recent pesan (for dashboard)
    public function getRecentPesan($limit = 10) {
        $query = "SELECT p.*, u.username, u.nama as nama_pengirim, u.role, mp.nama_mapel
                  FROM pesan_diskusi p
                  JOIN users u ON p.id_pengirim = u.id_user
                  JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
                  ORDER BY p.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get pesan count by mata pelajaran
    public function getPesanCountByMataPelajaran() {
        $query = "SELECT mp.id_mata_pelajaran, mp.nama_mapel, COUNT(p.id_pesan) as jumlah_pesan
                  FROM mata_pelajaran mp
                  LEFT JOIN pesan_diskusi p ON mp.id_mata_pelajaran = p.id_mata_pelajaran
                  GROUP BY mp.id_mata_pelajaran, mp.nama_mapel
                  ORDER BY jumlah_pesan DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Search pesan
    public function searchPesan($keyword, $idMataPelajaran = null) {
        $query = "SELECT p.*, u.username, u.nama as nama_pengirim, u.role, mp.nama_mapel
                  FROM pesan_diskusi p
                  JOIN users u ON p.id_pengirim = u.id_user
                  JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
                  WHERE (p.judul LIKE :keyword OR p.isi LIKE :keyword)";
        
        $params = [':keyword' => '%' . $keyword . '%'];
        
        if ($idMataPelajaran) {
            $query .= " AND p.id_mata_pelajaran = :id_mata_pelajaran";
            $params[':id_mata_pelajaran'] = $idMataPelajaran;
        }
        
        $query .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>