<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/siswaModel.php';
require_once __DIR__ . '/../models/kelasModel.php';
require_once __DIR__ . '/../models/tahunAjaranModel.php';

class PembagianKelasController {
    private $siswaModel;
    private $kelasModel;
    private $tahunAjaranModel;
    
    public function __construct() {
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
        $this->tahunAjaranModel = new TahunAjaranModel();
    }
    
    // Get all students with their class assignments
    public function getAllSiswaWithKelas($idTahunAjaran = null) {
        global $pdo;
        
        $sql = "
            SELECT s.*, u.nama, u.email, u.status, u.username, 
                   k.nama_kelas, k.tingkat, pk.id_kelas, pk.id_tahun_ajaran,
                   ta.tahun_ajaran, ta.semester
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN kelas k ON pk.id_kelas = k.id_kelas
            LEFT JOIN tahun_ajaran ta ON pk.id_tahun_ajaran = ta.id_tahun_ajaran
        ";
        
        $params = [];
        if ($idTahunAjaran) {
            $sql .= " WHERE pk.id_tahun_ajaran = ? OR pk.id_tahun_ajaran IS NULL";
            $params[] = $idTahunAjaran;
        }
        
        $sql .= " ORDER BY u.nama";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get students by class
    public function getSiswaByKelas($idKelas, $idTahunAjaran = null) {
        return $this->siswaModel->getSiswaByKelas($idKelas, $idTahunAjaran);
    }
    
    // Get students without class assignment
    public function getSiswaTanpaKelas($idTahunAjaran = null) {
        global $pdo;
        
        $sql = "
            SELECT s.*, u.nama, u.email, u.status, u.username
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa AND pk.id_tahun_ajaran = ?
            WHERE pk.id_siswa IS NULL AND u.status = 'aktif'
            ORDER BY u.nama
        ";
        
        $params = [$idTahunAjaran];
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Assign student to class
    public function assignSiswaToKelas($idSiswa, $idKelas, $idTahunAjaran) {
        return $this->siswaModel->assignToKelas($idSiswa, $idKelas, $idTahunAjaran);
    }
    
    // Move student to different class
    public function moveSiswaToKelas($idSiswa, $idKelasBaru, $idTahunAjaran) {
        global $pdo;
        
        $stmt = $pdo->prepare("
            UPDATE pembagian_kelas 
            SET id_kelas = ? 
            WHERE id_siswa = ? AND id_tahun_ajaran = ?
        ");
        return $stmt->execute([$idKelasBaru, $idSiswa, $idTahunAjaran]);
    }
    
    // Remove student from class
    public function removeSiswaFromKelas($idSiswa, $idTahunAjaran) {
        global $pdo;
        
        $stmt = $pdo->prepare("
            DELETE FROM pembagian_kelas 
            WHERE id_siswa = ? AND id_tahun_ajaran = ?
        ");
        return $stmt->execute([$idSiswa, $idTahunAjaran]);
    }
    
    // Get class statistics
    public function getKelasStats($idTahunAjaran = null) {
        global $pdo;
        
        $sql = "
            SELECT 
                k.id_kelas,
                k.nama_kelas,
                k.tingkat,
                k.kapasitas,
                COUNT(pk.id_siswa) as jumlah_siswa,
                g.nip,
                u.nama as nama_wali_kelas
            FROM kelas k
            LEFT JOIN pembagian_kelas pk ON k.id_kelas = pk.id_kelas
            LEFT JOIN guru g ON k.wali_kelas = g.id_guru
            LEFT JOIN users u ON g.id_user = u.id_user
        ";
        
        $params = [];
        if ($idTahunAjaran) {
            $sql .= " WHERE pk.id_tahun_ajaran = ? OR pk.id_tahun_ajaran IS NULL";
            $params[] = $idTahunAjaran;
        }
        
        $sql .= " GROUP BY k.id_kelas ORDER BY k.tingkat, k.nama_kelas";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Bulk assign students to class
    public function bulkAssignSiswaToKelas($siswaIds, $idKelas, $idTahunAjaran) {
        global $pdo;
        
        try {
            $pdo->beginTransaction();
            
            foreach ($siswaIds as $idSiswa) {
                $stmt = $pdo->prepare("
                    INSERT INTO pembagian_kelas (id_siswa, id_kelas, id_tahun_ajaran) 
                    VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE id_kelas = ?, id_tahun_ajaran = ?
                ");
                $stmt->execute([$idSiswa, $idKelas, $idTahunAjaran, $idKelas, $idTahunAjaran]);
            }
            
            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }
}
?>
