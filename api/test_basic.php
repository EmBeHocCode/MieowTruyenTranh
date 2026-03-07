<?php
header('Content-Type: application/json; charset=utf-8');

try {
    require_once '../in/config.php';
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $db = new Database();
    $conn = $db->connect();
    
    echo json_encode([
        'success' => true,
        'message' => 'Connection OK',
        'session_id' => session_id()
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
