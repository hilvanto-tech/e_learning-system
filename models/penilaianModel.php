<?php
require_once __DIR__ . '/../config/database.php';

class PenilaianModel {
    private $db;
    
    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }
    
    // Get all penilaian
    public function getAllPenilaian() {
        $query = "SELECT p.*, u_siswa.nama as nama_siswa, s.nis
                  FROM penilaian_otomatis p
                  JOIN siswa s ON p.id_siswa = s.id_siswa
                  JOIN users u_siswa ON s.id_user = u_siswa.id_user
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get penilaian by ID
    public function getPenilaianById($id) {
        $query = "SELECT p.*, u_siswa.nama as nama_siswa, s.nis
                  FROM penilaian_otomatis p
                  JOIN siswa s ON p.id_siswa = s.id_siswa
                  JOIN users u_siswa ON s.id_user = u_siswa.id_user
                  WHERE p.id_penilaian = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get penilaian by student
    public function getPenilaianBySiswa($idSiswa) {
        $query = "SELECT p.*
                  FROM penilaian_otomatis p
                  WHERE p.id_siswa = :id_siswa
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_siswa', $idSiswa);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get penilaian by tugas or ujian
    public function getPenilaianByTugas($idTugas) {
        $query = "SELECT p.*, u_siswa.nama as nama_siswa, s.nis
                  FROM penilaian_otomatis p
                  JOIN siswa s ON p.id_siswa = s.id_siswa
                  JOIN users u_siswa ON s.id_user = u_siswa.id_user
                  WHERE p.id_tugas = :id_tugas
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_tugas', $idTugas);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get penilaian by guru (for compatibility)
    public function getPenilaianByGuru($idGuru) {
        $query = "SELECT p.*, u_siswa.nama as nama_siswa, s.nis
                  FROM penilaian_otomatis p
                  JOIN siswa s ON p.id_siswa = s.id_siswa
                  JOIN users u_siswa ON s.id_user = u_siswa.id_user
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Add penilaian
    public function addPenilaian($data) {
        $query = "INSERT INTO penilaian_otomatis (id_siswa, id_tugas, id_ujian, nilai, status) 
                  VALUES (:id_siswa, :id_tugas, :id_ujian, :nilai, :status)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_siswa', $data['id_siswa']);
        $stmt->bindParam(':id_tugas', $data['id_tugas'] ?? null);
        $stmt->bindParam(':id_ujian', $data['id_ujian'] ?? null);
        $stmt->bindParam(':nilai', $data['nilai']);
        $stmt->bindParam(':status', $data['status'] ?? 'otomatis');
        
        return $stmt->execute();
    }
    
    // Update penilaian
    public function updatePenilaian($id, $data) {
        $query = "UPDATE penilaian_otomatis SET 
                  nilai = :nilai, 
                  status = :status
                  WHERE id_penilaian = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nilai', $data['nilai']);
        $stmt->bindParam(':status', $data['status'] ?? 'manual');
        
        return $stmt->execute();
    }
    
    // Delete penilaian
    public function deletePenilaian($id) {
        $query = "DELETE FROM penilaian_otomatis WHERE id_penilaian = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Calculate average score for a student
    public function getRataRataNilai($idSiswa) {
        $query = "SELECT AVG(nilai) as rata_rata, COUNT(*) as total_penilaian
                  FROM penilaian_otomatis 
                  WHERE id_siswa = :id_siswa";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_siswa', $idSiswa);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get grade distribution
    public function getDistribusiNilai() {
        $query = "SELECT 
                    CASE 
                        WHEN p.nilai >= 90 THEN 'A'
                        WHEN p.nilai >= 80 THEN 'B'
                        WHEN p.nilai >= 70 THEN 'C'
                        WHEN p.nilai >= 60 THEN 'D'
                        ELSE 'E'
                    END as grade,
                    COUNT(*) as jumlah
                  FROM penilaian_otomatis p
                  GROUP BY grade ORDER BY grade";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Auto grade based on exam/assignment
    public function autoGrade($idSiswa, $idTugas = null, $idUjian = null, $nilai) {
        $data = [
            'id_siswa' => $idSiswa,
            'id_tugas' => $idTugas,
            'id_ujian' => $idUjian,
            'nilai' => $nilai,
            'status' => 'otomatis'
        ];
        
        return $this->addPenilaian($data);
    }
}
?>
