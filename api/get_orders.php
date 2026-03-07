<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../in/config.php';

// Kiểm tra đăng nhập
$current_user = getCurrentUser();
if (!$current_user) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit;
}

$user_id = $current_user['id'];
$status = $_GET['status'] ?? 'all';

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Build query
    $sql = "SELECT * FROM donhang WHERE user_id = ?";
    $params = [$user_id];
    
    if ($status !== 'all') {
        $sql .= " AND TrangThai = ?";
        $params[] = $status;
    }
    
    $sql .= " ORDER BY NgayDat DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'orders' => $orders,
        'count' => count($orders)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
