<?php
require_once __DIR__ . '/../config/database.php';

class SiswaModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all students
    public function getAllSiswa() {
        $stmt = $this->pdo->query("
            SELECT s.*, u.nama, u.email, u.status, u.username, k.nama_kelas, ta.tahun_ajaran, ta.semester
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN kelas k ON pk.id_kelas = k.id_kelas
            LEFT JOIN tahun_ajaran ta ON pk.id_tahun_ajaran = ta.id_tahun_ajaran AND ta.status = 'aktif'
            ORDER BY u.nama
        ");
        return $stmt->fetchAll();
    }
    
    // Get student by ID
    public function getSiswaById($id) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, u.nama, u.email, u.status, u.username, k.nama_kelas, ta.tahun_ajaran, ta.semester
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN kelas k ON pk.id_kelas = k.id_kelas
            LEFT JOIN tahun_ajaran ta ON pk.id_tahun_ajaran = ta.id_tahun_ajaran AND ta.status = 'aktif'
            WHERE s.id_siswa = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Get student by user ID
    public function getSiswaByUserId($userId) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, u.nama, u.email, u.status, u.username, k.nama_kelas, ta.tahun_ajaran, ta.semester
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN kelas k ON pk.id_kelas = k.id_kelas
            LEFT JOIN tahun_ajaran ta ON pk.id_tahun_ajaran = ta.id_tahun_ajaran AND ta.status = 'aktif'
            WHERE s.id_user = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    // Create new student
    public function createSiswa($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO siswa (id_user, nis, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telp, nama_ortu, no_telp_ortu, foto) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['id_user'],
            $data['nis'],
            $data['nisn'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['jenis_kelamin'],
            $data['alamat'],
            $data['no_telp'],
            $data['nama_ortu'],
            $data['no_telp_ortu'],
            $data['foto'] ?? null
        ]);
    }
    
    // Update student
    public function updateSiswa($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE siswa 
            SET nis = ?, nisn = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?, 
                alamat = ?, no_telp = ?, nama_ortu = ?, no_telp_ortu = ?, foto = ?
            WHERE id_siswa = ?
        ");
        return $stmt->execute([
            $data['nis'],
            $data['nisn'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['jenis_kelamin'],
            $data['alamat'],
            $data['no_telp'],
            $data['nama_ortu'],
            $data['no_telp_ortu'],
            $data['foto'] ?? null,
            $id
        ]);
    }
    
    // Delete student
    public function deleteSiswa($id) {
        $stmt = $this->pdo->prepare("DELETE FROM siswa WHERE id_siswa = ?");
        return $stmt->execute([$id]);
    }
    
    // Check if NIS exists
    public function isNisExists($nis, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM siswa WHERE nis = ?";
        $params = [$nis];
        
        if ($excludeId) {
            $sql .= " AND id_siswa != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    // Check if NISN exists
    public function isNisnExists($nisn, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM siswa WHERE nisn = ?";
        $params = [$nisn];
        
        if ($excludeId) {
            $sql .= " AND id_siswa != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    // Get students by class
    public function getSiswaByKelas($idKelas, $idTahunAjaran = null) {
        $sql = "
            SELECT s.*, u.nama, u.email, u.status, u.username
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
            JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            WHERE pk.id_kelas = ?
        ";
        $params = [$idKelas];
        
        if ($idTahunAjaran) {
            $sql .= " AND pk.id_tahun_ajaran = ?";
            $params[] = $idTahunAjaran;
        }
        
        $sql .= " ORDER BY u.nama";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Assign student to class
    public function assignToKelas($idSiswa, $idKelas, $idTahunAjaran) {
        $stmt = $this->pdo->prepare("
            INSERT INTO pembagian_kelas (id_siswa, id_kelas, id_tahun_ajaran) 
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE id_kelas = ?, id_tahun_ajaran = ?
        ");
        return $stmt->execute([$idSiswa, $idKelas, $idTahunAjaran, $idKelas, $idTahunAjaran]);
    }
    
    // Get student statistics
    public function getSiswaStats() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_siswa,
                SUM(CASE WHEN u.status = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN s.jenis_kelamin = 'L' THEN 1 ELSE 0 END) as laki_laki,
                SUM(CASE WHEN s.jenis_kelamin = 'P' THEN 1 ELSE 0 END) as perempuan
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
        ");
        return $stmt->fetch();
    }
}
?>
