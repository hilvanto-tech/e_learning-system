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
$idSiswa = $_GET['id_siswa'] ?? '';

if (!$idTugas || !$idSiswa) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            jawaban_text,
            file_jawaban,
            nilai,
            feedback,
            status_submit,
            tanggal_submit
        FROM tugas_siswa 
        WHERE id_tugas = ? AND id_siswa = ?
    ");
    
    $stmt->execute([$idTugas, $idSiswa]);
    $answer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$answer) {
        http_response_code(404);
        echo json_encode(['error' => 'Answer not found']);
        exit;
    }
    
    header('Content-Type: application/json');
    echo json_encode($answer);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>