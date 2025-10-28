<?php
require_once __DIR__ . '/../config/database.php';

class presensiModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all attendance records
    public function getAllPresensi($filters = []) {
        $sql = "
            SELECT p.*, 
                   s.nis, u.nama as nama_siswa, k.nama_kelas,
                   mp.nama_mapel, g.nip, gu.nama as nama_guru
            FROM presensi p
            JOIN siswa s ON p.id_siswa = s.id_siswa
            JOIN users u ON s.id_user = u.id_user
            JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN guru g ON p.id_guru = g.id_guru
            JOIN users gu ON g.id_user = gu.id_user
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN kelas k ON pk.id_kelas = k.id_kelas
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['tanggal'])) {
            $sql .= " AND p.tanggal = ?";
            $params[] = $filters['tanggal'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND p.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND pk.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['tipe'])) {
            $sql .= " AND p.tipe = ?";
            $params[] = $filters['tipe'];
        }
        
        $sql .= " ORDER BY p.tanggal DESC, u.nama";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get attendance by ID
    public function getPresensiById($id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, 
                   s.nis, u.nama as nama_siswa, k.nama_kelas,
                   mp.nama_mapel, g.nip, gu.nama as nama_guru
            FROM presensi p
            JOIN siswa s ON p.id_siswa = s.id_siswa
            JOIN users u ON s.id_user = u.id_user
            JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN guru g ON p.id_guru = g.id_guru
            JOIN users gu ON g.id_user = gu.id_user
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN kelas k ON pk.id_kelas = k.id_kelas
            WHERE p.id_presensi = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create attendance record
    public function createPresensi($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO presensi (id_siswa, id_mata_pelajaran, id_guru, tanggal, jam_masuk, jam_keluar, status, keterangan, tipe) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['id_siswa'],
            $data['id_mata_pelajaran'],
            $data['id_guru'],
            $data['tanggal'],
            $data['jam_masuk'],
            $data['jam_keluar'],
            $data['status'],
            $data['keterangan'],
            $data['tipe']
        ]);
    }
    
    // Update attendance record
    public function updatePresensi($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE presensi 
            SET jam_masuk = ?, jam_keluar = ?, status = ?, keterangan = ?
            WHERE id_presensi = ?
        ");
        return $stmt->execute([
            $data['jam_masuk'],
            $data['jam_keluar'],
            $data['status'],
            $data['keterangan'],
            $id
        ]);
    }
    
    // Delete attendance record
    public function deletePresensi($id) {
        $stmt = $this->pdo->prepare("DELETE FROM presensi WHERE id_presensi = ?");
        return $stmt->execute([$id]);
    }
    
    // Check if attendance already exists for student, subject, and date
    public function isPresensiExists($idSiswa, $idMataPelajaran, $tanggal) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM presensi 
            WHERE id_siswa = ? AND id_mata_pelajaran = ? AND tanggal = ?
        ");
        $stmt->execute([$idSiswa, $idMataPelajaran, $tanggal]);
        return $stmt->fetchColumn() > 0;
    }
    
    // Get attendance by student
    public function getPresensiBySiswa($idSiswa, $filters = []) {
        $sql = "
            SELECT p.*, mp.nama_mapel, g.nip, gu.nama as nama_guru
            FROM presensi p
            JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
            JOIN guru g ON p.id_guru = g.id_guru
            JOIN users gu ON g.id_user = gu.id_user
            WHERE p.id_siswa = ?
        ";
        
        $params = [$idSiswa];
        
        if (!empty($filters['tanggal_mulai'])) {
            $sql .= " AND p.tanggal >= ?";
            $params[] = $filters['tanggal_mulai'];
        }
        
        if (!empty($filters['tanggal_selesai'])) {
            $sql .= " AND p.tanggal <= ?";
            $params[] = $filters['tanggal_selesai'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND p.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        $sql .= " ORDER BY p.tanggal DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get attendance by teacher
    public function getPresensiByGuru($idGuru, $filters = []) {
        $sql = "
            SELECT p.*, s.nis, u.nama as nama_siswa, k.nama_kelas, mp.nama_mapel
            FROM presensi p
            JOIN siswa s ON p.id_siswa = s.id_siswa
            JOIN users u ON s.id_user = u.id_user
            JOIN mata_pelajaran mp ON p.id_mata_pelajaran = mp.id_mata_pelajaran
            LEFT JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN kelas k ON pk.id_kelas = k.id_kelas
            WHERE p.id_guru = ?
        ";
        
        $params = [$idGuru];
        
        if (!empty($filters['tanggal'])) {
            $sql .= " AND p.tanggal = ?";
            $params[] = $filters['tanggal'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND p.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        if (!empty($filters['id_kelas'])) {
            $sql .= " AND pk.id_kelas = ?";
            $params[] = $filters['id_kelas'];
        }
        
        $sql .= " ORDER BY p.tanggal DESC, u.nama";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get attendance statistics
    public function getPresensiStats($filters = []) {
        $sql = "
            SELECT 
                COUNT(*) as total_presensi,
                SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'alpa' THEN 1 ELSE 0 END) as alpa,
                SUM(CASE WHEN tipe = 'manual' THEN 1 ELSE 0 END) as manual,
                SUM(CASE WHEN tipe = 'mandiri' THEN 1 ELSE 0 END) as mandiri
            FROM presensi p
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['tanggal_mulai'])) {
            $sql .= " AND p.tanggal >= ?";
            $params[] = $filters['tanggal_mulai'];
        }
        
        if (!empty($filters['tanggal_selesai'])) {
            $sql .= " AND p.tanggal <= ?";
            $params[] = $filters['tanggal_selesai'];
        }
        
        if (!empty($filters['id_siswa'])) {
            $sql .= " AND p.id_siswa = ?";
            $params[] = $filters['id_siswa'];
        }
        
        if (!empty($filters['id_mata_pelajaran'])) {
            $sql .= " AND p.id_mata_pelajaran = ?";
            $params[] = $filters['id_mata_pelajaran'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    // Get attendance summary by class and subject
    public function getPresensiSummaryByKelasMapel($idKelas, $idMataPelajaran, $tanggal) {
        $stmt = $this->pdo->prepare("
            SELECT 
                s.id_siswa, s.nis, u.nama as nama_siswa,
                p.status, p.jam_masuk, p.keterangan, p.tipe
            FROM siswa s
            JOIN users u ON s.id_user = u.id_user
            JOIN pembagian_kelas pk ON s.id_siswa = pk.id_siswa
            LEFT JOIN presensi p ON s.id_siswa = p.id_siswa AND p.id_mata_pelajaran = ? AND p.tanggal = ?
            WHERE pk.id_kelas = ? AND u.status = 'aktif'
            ORDER BY u.nama
        ");
        $stmt->execute([$idMataPelajaran, $tanggal, $idKelas]);
        return $stmt->fetchAll();
    }
}
?>
