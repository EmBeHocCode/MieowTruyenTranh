<?php
require_once '../../in/config.php';

header('Content-Type: application/json');

// Check if user is logged in
$current_user = getCurrentUser();
if (!$current_user) {
    echo json_encode([
        'success' => false,
        'message' => 'Vui lòng đăng nhập để thực hiện thao tác này.'
    ]);
    exit;
}

// Get review ID
$review_id = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;

if (!$review_id) {
    echo json_encode([
        'success' => false,
        'message' => 'ID đánh giá không hợp lệ.'
    ]);
    exit;
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Get review details
    $stmt = $conn->prepare("SELECT * FROM shop_reviews WHERE id = ?");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch();
    
    if (!$review) {
        echo json_encode([
            'success' => false,
            'message' => 'Đánh giá không tồn tại.'
        ]);
        exit;
    }
    
    // Check permission
    $can_delete = false;
    
    // Admin or staff can delete any review
    if ($current_user['role'] === 'admin' || $current_user['role'] === 'staff') {
        $can_delete = true;
    }
    // User can delete their own review
    elseif ($review['user_id'] == $current_user['id']) {
        $can_delete = true;
    }
    
    if (!$can_delete) {
        echo json_encode([
            'success' => false,
            'message' => 'Bạn không có quyền xóa đánh giá này.'
        ]);
        exit;
    }
    
    // Delete review
    $delete_stmt = $conn->prepare("DELETE FROM shop_reviews WHERE id = ?");
    $delete_stmt->execute([$review_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Đã xóa đánh giá thành công.'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
    ]);
}
