<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../in/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

$review_id = intval($_POST['review_id'] ?? 0);
if ($review_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Đánh giá không hợp lệ.']);
    exit;
}

if (!isset($_SESSION['shop_review_helpful_voted'])) {
    $_SESSION['shop_review_helpful_voted'] = [];
}

if (in_array($review_id, $_SESSION['shop_review_helpful_voted'], true)) {
    echo json_encode(['success' => false, 'message' => 'Bạn đã vote đánh giá này.']);
    exit;
}

try {
    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("UPDATE shop_reviews SET helpful_count = helpful_count + 1 WHERE id = ? AND status = 'approved'");
    $stmt->execute([$review_id]);

    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Đánh giá không tồn tại.']);
        exit;
    }

    $_SESSION['shop_review_helpful_voted'][] = $review_id;

    $stmt = $conn->prepare("SELECT helpful_count FROM shop_reviews WHERE id = ? LIMIT 1");
    $stmt->execute([$review_id]);
    $helpful_count = $stmt->fetchColumn();

    echo json_encode([
        'success' => true,
        'message' => 'Đã đánh dấu hữu ích.',
        'helpful_count' => intval($helpful_count)
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra.']);
}
