<?php
require_once __DIR__ . '/../config/database.php';

class UserModel {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    // Get all users
    public function getAllUsers() {
        $stmt = $this->pdo->query("
            SELECT u.*, 
                   CASE 
                       WHEN u.role = 'guru' THEN g.nip
                       WHEN u.role = 'siswa' THEN s.nis
                       ELSE NULL
                   END as nomor_induk
            FROM users u
            LEFT JOIN guru g ON u.id_user = g.id_user
            LEFT JOIN siswa s ON u.id_user = s.id_user
            ORDER BY u.created_at DESC
        ");
        return $stmt->fetchAll();
    }
    
    // Get user by ID
    public function getUserById($id) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, 
                   CASE 
                       WHEN u.role = 'guru' THEN g.nip
                       WHEN u.role = 'siswa' THEN s.nis
                       ELSE NULL
                   END as nomor_induk
            FROM users u
            LEFT JOIN guru g ON u.id_user = g.id_user
            LEFT JOIN siswa s ON u.id_user = s.id_user
            WHERE u.id_user = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Get user by ID (simple version for profile)
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id_user = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Get user by username
    public function getUserByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
    // Create new user
    public function createUser($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (username, password, nama, email, role, status) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['nama'],
            $data['email'],
            $data['role'],
            $data['status'] ?? 'aktif'
        ]);
    }
    
    // Update user
    public function updateUser($id, $data) {
        $sql = "UPDATE users SET nama = ?, email = ?, role = ?, status = ?";
        $params = [$data['nama'], $data['email'], $data['role'], $data['status']];
        
        // Update password if provided
        if (!empty($data['password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $sql .= " WHERE id_user = ?";
        $params[] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Update user profile (for profile page)
    public function updateUserProfile($id, $data) {
        $sql = "UPDATE users SET username = ?, email = ?, nama = ?";
        $params = [$data['username'], $data['email'], $data['nama']];
        
        $sql .= " WHERE id_user = ?";
        $params[] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Update password
    public function updatePassword($id, $password) {
        $stmt = $this->pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id_user = ?");
        return $stmt->execute([$password, $id]);
    }
    
    // Delete user
    public function deleteUser($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id_user = ?");
        return $stmt->execute([$id]);
    }
    
    // Get users by role
    public function getUsersByRole($role) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, 
                   CASE 
                       WHEN u.role = 'guru' THEN g.nip
                       WHEN u.role = 'siswa' THEN s.nis
                       ELSE NULL
                   END as nomor_induk
            FROM users u
            LEFT JOIN guru g ON u.id_user = g.id_user
            LEFT JOIN siswa s ON u.id_user = s.id_user
            WHERE u.role = ?
            ORDER BY u.nama
        ");
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }
    
    // Check if username exists
    public function isUsernameExists($username, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM users WHERE username = ?";
        $params = [$username];
        
        if ($excludeId) {
            $sql .= " AND id_user != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    // Get user statistics
    public function getUserStats() {
        $stmt = $this->pdo->query("
            SELECT 
                role,
                COUNT(*) as total,
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END) as nonaktif
            FROM users 
            GROUP BY role
        ");
        return $stmt->fetchAll();
    }
}
?>
