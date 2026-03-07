<?php
header('Content-Type: application/json; charset=utf-8');

try {
    require_once '../in/config.php';
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Config error']);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $db = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$review_id = isset($_POST['review_id']) ? (int)$_POST['review_id'] : (isset($_GET['review_id']) ? (int)$_GET['review_id'] : 0);

if (!$review_id) {
    echo json_encode(['success' => false, 'message' => 'Review ID không hợp lệ']);
    exit;
}

$current_user = getCurrentUser();
$user_id = $current_user ? $current_user['id'] : null;
$session_id = session_id();

if ($action === 'toggle') {
    $emoji_name = $_POST['emoji_name'] ?? '';
    if (empty($emoji_name)) {
        echo json_encode(['success' => false, 'message' => 'Emoji không hợp lệ']);
        exit;
    }
    
    try {
        // Kiểm tra đã react chưa
        if ($user_id) {
            $stmt = $conn->prepare("SELECT id FROM review_reactions WHERE review_id = ? AND user_id = ? AND emoji_name = ?");
            $stmt->execute([$review_id, $user_id, $emoji_name]);
        } else {
            $stmt = $conn->prepare("SELECT id FROM review_reactions WHERE review_id = ? AND session_id = ? AND emoji_name = ?");
            $stmt->execute([$review_id, $session_id, $emoji_name]);
        }
        
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Unreact
            $stmt = $conn->prepare("DELETE FROM review_reactions WHERE id = ?");
            $stmt->execute([$existing['id']]);
            $action_done = 'removed';
        } else {
            // React
            if ($user_id) {
                $stmt = $conn->prepare("INSERT INTO review_reactions (review_id, user_id, emoji_name) VALUES (?, ?, ?)");
                $stmt->execute([$review_id, $user_id, $emoji_name]);
            } else {
                $stmt = $conn->prepare("INSERT INTO review_reactions (review_id, session_id, emoji_name) VALUES (?, ?, ?)");
                $stmt->execute([$review_id, $session_id, $emoji_name]);
            }
            $action_done = 'added';
        }
        
        // Lấy số lượng reactions hiện tại
        $reactions = getReviewReactions($conn, $review_id, $user_id, $session_id);
        
        echo json_encode([
            'success' => true,
            'action' => $action_done,
            'reactions' => $reactions
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
} elseif ($action === 'get') {
    try {
        $reactions = getReviewReactions($conn, $review_id, $user_id, $session_id);
        echo json_encode([
            'success' => true,
            'reactions' => $reactions
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Action không hợp lệ']);
}

function getReviewReactions($conn, $review_id, $user_id, $session_id) {
    try {
        // Lấy tất cả reactions cho review này
        $stmt = $conn->prepare("SELECT emoji_name, COUNT(*) as count FROM review_reactions WHERE review_id = ? GROUP BY emoji_name ORDER BY count DESC");
        $stmt->execute([$review_id]);
        $reactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Kiểm tra emoji nào user đã react
        $user_reactions = [];
        if ($user_id) {
            $stmt = $conn->prepare("SELECT emoji_name FROM review_reactions WHERE review_id = ? AND user_id = ?");
            $stmt->execute([$review_id, $user_id]);
        } else {
            $stmt = $conn->prepare("SELECT emoji_name FROM review_reactions WHERE review_id = ? AND session_id = ?");
            $stmt->execute([$review_id, $session_id]);
        }
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $user_reactions[] = $row['emoji_name'];
        }
        
        return [
            'reactions' => $reactions,
            'user_reactions' => $user_reactions
        ];
    } catch (Exception $e) {
        return [
            'reactions' => [],
            'user_reactions' => []
        ];
    }
}
