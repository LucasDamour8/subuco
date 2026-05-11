<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;
$type = $_POST['type'] ?? '';

if($id && $status) {
    try {
        // Dynamic table selection based on type
        $table = ($type == 'blog') ? 'content' : 'interactions';
        
        $stmt = $pdo->prepare("UPDATE $table SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}