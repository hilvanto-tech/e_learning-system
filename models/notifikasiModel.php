<?php
require_once __DIR__ . '/../config/database.php';

class notifikasiModel {
    private $db;
    
    public function __construct() {
        global $pdo; // ambil koneksi global dari database.php
        $this->db = $pdo;
    }
    
    // Get all notifications
    public function getAllNotifikasi() {
        $query = "SELECT n.*, u.username, u.nama, u.role
                  FROM notifikasi n
                  JOIN users u ON n.id_user = u.id_user
                  ORDER BY n.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get notification by ID
    public function getNotifikasiById($id) {
        $query = "SELECT n.*, u.username, u.nama, u.role
                  FROM notifikasi n
                  JOIN users u ON n.id_user = u.id_user
                  WHERE n.id_notifikasi = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get notifications by user
    public function getNotifikasiByUser($idUser) {
        $query = "SELECT n.*
                  FROM notifikasi n
                  WHERE n.id_user = :id_user
                  ORDER BY n.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $idUser);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get unread notifications by user
    public function getNotifikasiBelumDibaca($idUser) {
        $query = "SELECT n.*
                  FROM notifikasi n
                  WHERE n.id_user = :id_user AND n.status = 'belum_dibaca'
                  ORDER BY n.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $idUser);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Add notification
    public function addNotifikasi($data) {
        $query = "INSERT INTO notifikasi (id_user, judul, pesan, jenis, status) 
                  VALUES (:id_user, :judul, :pesan, :jenis, :status)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $data['id_user']);
        $stmt->bindParam(':judul', $data['judul']);
        $stmt->bindParam(':pesan', $data['pesan']);
        $stmt->bindParam(':jenis', $data['jenis'] ?? 'info');
        $stmt->bindParam(':status', $data['status'] ?? 'belum_dibaca');
        
        return $stmt->execute();
    }
    
    // Update notification
    public function updateNotifikasi($id, $data) {
        $query = "UPDATE notifikasi SET 
                  judul = :judul, 
                  pesan = :pesan, 
                  jenis = :jenis, 
                  status = :status
                  WHERE id_notifikasi = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':judul', $data['judul']);
        $stmt->bindParam(':pesan', $data['pesan']);
        $stmt->bindParam(':jenis', $data['jenis']);
        $stmt->bindParam(':status', $data['status']);
        
        return $stmt->execute();
    }
    
    // Mark notification as read
    public function markAsRead($id) {
        $query = "UPDATE notifikasi SET status = 'dibaca' WHERE id_notifikasi = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Mark all notifications as read for user
    public function markAllAsRead($idUser) {
        $query = "UPDATE notifikasi SET status = 'dibaca' WHERE id_user = :id_user AND status = 'belum_dibaca'";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $idUser);
        return $stmt->execute();
    }
    
    // Delete notification
    public function deleteNotifikasi($id) {
        $query = "DELETE FROM notifikasi WHERE id_notifikasi = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Get notification count by user
    public function getNotifikasiCount($idUser) {
        $query = "SELECT COUNT(*) as total, 
                         SUM(CASE WHEN status = 'belum_dibaca' THEN 1 ELSE 0 END) as belum_dibaca
                  FROM notifikasi 
                  WHERE id_user = :id_user";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $idUser);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Send notification to all users
    public function sendToAllUsers($judul, $pesan, $jenis = 'info') {
        $query = "INSERT INTO notifikasi (id_user, judul, pesan, jenis, status)
                  SELECT id_user, :judul, :pesan, :jenis, 'belum_dibaca'
                  FROM users WHERE status = 'aktif'";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':judul', $judul);
        $stmt->bindParam(':pesan', $pesan);
        $stmt->bindParam(':jenis', $jenis);
        
        return $stmt->execute();
    }
    
    // Send notification to users by role
    public function sendToRole($role, $judul, $pesan, $jenis = 'info') {
        $query = "INSERT INTO notifikasi (id_user, judul, pesan, jenis, status)
                  SELECT u.id_user, :judul, :pesan, :jenis, 'belum_dibaca'
                  FROM users u WHERE u.role = :role AND u.status = 'aktif'";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':judul', $judul);
        $stmt->bindParam(':pesan', $pesan);
        $stmt->bindParam(':jenis', $jenis);
        $stmt->bindParam(':role', $role);
        
        return $stmt->execute();
    }
    
    // Get recent notifications (for dashboard)
    public function getRecentNotifikasi($idUser, $limit = 5) {
        $query = "SELECT n.*
                  FROM notifikasi n
                  WHERE n.id_user = :id_user
                  ORDER BY n.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_user', $idUser);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
