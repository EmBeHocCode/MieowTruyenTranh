<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../in/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

$current_user = getCurrentUser();
if (!$current_user) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để đánh giá.']);
    exit;
}

$rating = intval($_POST['rating'] ?? 0);
$title = sanitize($_POST['title'] ?? '');
$comment = sanitize($_POST['comment'] ?? '');

if ($rating < 1 || $rating > 5 || empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ.']);
    exit;
}

try {
    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("SELECT id FROM shop_reviews WHERE user_id = ? LIMIT 1");
    $stmt->execute([$current_user['id']]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Bạn đã đánh giá shop.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO shop_reviews (user_id, rating, title, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$current_user['id'], $rating, $title, $comment]);

    echo json_encode(['success' => true, 'message' => 'Đánh giá thành công.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra.']);
}
