<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/presensiModel.php';
require_once __DIR__ . '/../models/siswaModel.php';
require_once __DIR__ . '/../models/guruModel.php';

class PresensiController {
    private $presensiModel;
    private $siswaModel;
    private $guruModel;
    
    public function __construct() {
        $this->presensiModel = new PresensiModel();
        $this->siswaModel = new SiswaModel();
        $this->guruModel = new GuruModel();
    }
    
    // Handle presensi manual by teacher
    public function handlePresensiManual() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idKelas = $_POST['id_kelas'] ?? '';
            $idMapel = $_POST['id_mapel'] ?? '';
            $tanggal = $_POST['tanggal'] ?? '';
            $presensiData = $_POST['presensi'] ?? [];
            
            if (!$idKelas || !$idMapel || !$tanggal) {
                return ['success' => false, 'message' => 'Data tidak lengkap!'];
            }
            
            try {
                // Get teacher ID from session
                $guru = $this->guruModel->getGuruByUserId($_SESSION['user_id']);
                if (!$guru) {
                    return ['success' => false, 'message' => 'Data guru tidak ditemukan!'];
                }
                
                $successCount = 0;
                $errorCount = 0;
                
                foreach ($presensiData as $idSiswa => $data) {
                    // Check if attendance already exists
                    if ($this->presensiModel->isPresensiExists($idSiswa, $idMapel, $tanggal)) {
                        // Update existing record
                        $updateData = [
                            'jam_masuk' => $data['jam_masuk'] ?? null,
                            'jam_keluar' => $data['jam_keluar'] ?? null,
                            'status' => $data['status'] ?? 'hadir',
                            'keterangan' => $data['keterangan'] ?? ''
                        ];
                        
                        if ($this->presensiModel->updatePresensi($idSiswa, $updateData)) {
                            $successCount++;
                        } else {
                            $errorCount++;
                        }
                    } else {
                        // Create new record
                        $presensiData = [
                            'id_siswa' => $idSiswa,
                            'id_mata_pelajaran' => $idMapel,
                            'id_guru' => $guru['id_guru'],
                            'tanggal' => $tanggal,
                            'jam_masuk' => $data['jam_masuk'] ?? null,
                            'jam_keluar' => $data['jam_keluar'] ?? null,
                            'status' => $data['status'] ?? 'hadir',
                            'keterangan' => $data['keterangan'] ?? '',
                            'tipe' => 'manual'
                        ];
                        
                        if ($this->presensiModel->createPresensi($presensiData)) {
                            $successCount++;
                        } else {
                            $errorCount++;
                        }
                    }
                }
                
                if ($errorCount == 0) {
                    return ['success' => true, 'message' => "Presensi berhasil disimpan! ($successCount siswa)"];
                } else {
                    return ['success' => false, 'message' => "Presensi disimpan dengan beberapa error! ($successCount berhasil, $errorCount error)"];
                }
                
            } catch (Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }
        
        return ['success' => false, 'message' => 'Invalid request method!'];
    }
    
    // Handle presensi mandiri by student
    public function handlePresensiMandiri() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idMapel = $_POST['id_mapel'] ?? '';
            $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
            $status = $_POST['status'] ?? 'hadir';
            $keterangan = $_POST['keterangan'] ?? '';
            
            if (!$idMapel) {
                return ['success' => false, 'message' => 'Mata pelajaran harus dipilih!'];
            }
            
            try {
                // Get student ID from session
                $siswa = $this->siswaModel->getSiswaByUserId($_SESSION['user_id']);
                if (!$siswa) {
                    return ['success' => false, 'message' => 'Data siswa tidak ditemukan!'];
                }
                
                // Check if attendance already exists
                if ($this->presensiModel->isPresensiExists($siswa['id_siswa'], $idMapel, $tanggal)) {
                    return ['success' => false, 'message' => 'Presensi untuk mata pelajaran ini sudah ada!'];
                }
                
                // Get teacher for this subject (you might need to implement this based on your class assignment logic)
                $guru = $this->guruModel->getGuruByUserId(1); // Default teacher, adjust as needed
                
                $presensiData = [
                    'id_siswa' => $siswa['id_siswa'],
                    'id_mata_pelajaran' => $idMapel,
                    'id_guru' => $guru['id_guru'],
                    'tanggal' => $tanggal,
                    'jam_masuk' => date('H:i:s'),
                    'jam_keluar' => null,
                    'status' => $status,
                    'keterangan' => $keterangan,
                    'tipe' => 'mandiri'
                ];
                
                if ($this->presensiModel->createPresensi($presensiData)) {
                    return ['success' => true, 'message' => 'Presensi mandiri berhasil disimpan!'];
                } else {
                    return ['success' => false, 'message' => 'Gagal menyimpan presensi!'];
                }
                
            } catch (Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }
        
        return ['success' => false, 'message' => 'Invalid request method!'];
    }
    
    // Get presensi data for display
    public function getPresensiData($filters = []) {
        return $this->presensiModel->getAllPresensi($filters);
    }
    
    // Get presensi by student
    public function getPresensiBySiswa($idSiswa, $filters = []) {
        return $this->presensiModel->getPresensiBySiswa($idSiswa, $filters);
    }
    
    // Get presensi by teacher
    public function getPresensiByGuru($idGuru, $filters = []) {
        return $this->presensiModel->getPresensiByGuru($idGuru, $filters);
    }
    
    // Get presensi summary for class and subject
    public function getPresensiSummary($idKelas, $idMapel, $tanggal) {
        return $this->presensiModel->getPresensiSummaryByKelasMapel($idKelas, $idMapel, $tanggal);
    }
    
    // Get presensi statistics
    public function getPresensiStats($filters = []) {
        return $this->presensiModel->getPresensiStats($filters);
    }
}
?>
