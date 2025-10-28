<?php
require_once __DIR__ . '/../config/database.php';

class KalenderModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all academic calendar events
    public function getAllKalender($filters = []) {
        $sql = "
            SELECT k.*, u.nama as created_by_name
            FROM kalender_akademik k
            JOIN users u ON k.created_by = u.id_user
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($filters['tipe'])) {
            $sql .= " AND k.tipe = ?";
            $params[] = $filters['tipe'];
        }
        
        if (!empty($filters['tanggal_mulai'])) {
            $sql .= " AND k.tanggal_mulai >= ?";
            $params[] = $filters['tanggal_mulai'];
        }
        
        if (!empty($filters['tanggal_selesai'])) {
            $sql .= " AND k.tanggal_selesai <= ?";
            $params[] = $filters['tanggal_selesai'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (k.judul LIKE ? OR k.deskripsi LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY k.tanggal_mulai ASC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get calendar event by ID
    public function getKalenderById($id) {
        $stmt = $this->pdo->prepare("
            SELECT k.*, u.nama as created_by_name
            FROM kalender_akademik k
            JOIN users u ON k.created_by = u.id_user
            WHERE k.id_kalender = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Create new calendar event
    public function createKalender($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO kalender_akademik (judul, deskripsi, tanggal_mulai, tanggal_selesai, tipe, created_by) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['judul'],
            $data['deskripsi'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $data['tipe'],
            $data['created_by']
        ]);
    }
    
    // Update calendar event
    public function updateKalender($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE kalender_akademik 
            SET judul = ?, deskripsi = ?, tanggal_mulai = ?, tanggal_selesai = ?, tipe = ?
            WHERE id_kalender = ?
        ");
        return $stmt->execute([
            $data['judul'],
            $data['deskripsi'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $data['tipe'],
            $id
        ]);
    }
    
    // Delete calendar event
    public function deleteKalender($id) {
        $stmt = $this->pdo->prepare("DELETE FROM kalender_akademik WHERE id_kalender = ?");
        return $stmt->execute([$id]);
    }
    
    // Get upcoming events
    public function getUpcomingEvents($limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT k.*, u.nama as created_by_name
            FROM kalender_akademik k
            JOIN users u ON k.created_by = u.id_user
            WHERE k.tanggal_mulai >= CURDATE()
            ORDER BY k.tanggal_mulai ASC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    // Get events by month
    public function getEventsByMonth($year, $month) {
        $stmt = $this->pdo->prepare("
            SELECT k.*, u.nama as created_by_name
            FROM kalender_akademik k
            JOIN users u ON k.created_by = u.id_user
            WHERE YEAR(k.tanggal_mulai) = ? AND MONTH(k.tanggal_mulai) = ?
            ORDER BY k.tanggal_mulai ASC
        ");
        $stmt->execute([$year, $month]);
        return $stmt->fetchAll();
    }
    
    // Get calendar statistics
    public function getKalenderStats() {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total_events,
                SUM(CASE WHEN tipe = 'libur' THEN 1 ELSE 0 END) as libur,
                SUM(CASE WHEN tipe = 'ujian' THEN 1 ELSE 0 END) as ujian,
                SUM(CASE WHEN tipe = 'kegiatan' THEN 1 ELSE 0 END) as kegiatan,
                SUM(CASE WHEN tipe = 'lainnya' THEN 1 ELSE 0 END) as lainnya
            FROM kalender_akademik
        ");
        return $stmt->fetch();
    }
}
?>
