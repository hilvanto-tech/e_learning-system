<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is a teacher
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$idTugas = $_GET['id_tugas'] ?? '';

if (!$idTugas) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing id_tugas parameter']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            ts.id_tugas,
            ts.id_siswa,
            s.nis,
            u.nama as nama_siswa,
            ts.jawaban_text,
            ts.file_jawaban,
            ts.tanggal_submit,
            ts.status_submit,
            ts.nilai,
            ts.feedback
        FROM tugas_siswa ts
        JOIN siswa s ON ts.id_siswa = s.id_siswa
        JOIN users u ON s.id_user = u.id_user
        WHERE ts.id_tugas = ?
        ORDER BY u.nama
    ");
    
    $stmt->execute([$idTugas]);
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode($submissions);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>