<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../in/config.php';
require_once '../in/coupon_functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin!']);
        exit;
    }
    
    if (strlen($username) < 3) {
        echo json_encode(['success' => false, 'message' => 'Tên đăng nhập phải có ít nhất 3 ký tự!']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Email không hợp lệ!']);
        exit;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Mật khẩu phải có ít nhất 6 ký tự!']);
        exit;
    }
    
    if ($password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Mật khẩu xác nhận không khớp!']);
        exit;
    }
    
    try {
        $db = new Database();
        $conn = $db->connect();
        
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Tên đăng nhập đã tồn tại!']);
            exit;
        }
        
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Email đã được sử dụng!']);
            exit;
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, status, created_at) VALUES (?, ?, ?, 'customer', 'active', NOW())");
        $stmt->execute([$username, $email, $hashed_password]);
        
        // Get the new user ID
        $newUserId = (int)$conn->lastInsertId();
        
        // Create welcome coupon for new user
        $couponSettings = getWelcomeCouponSettings($conn);
        $couponResult = null;
        
        if ($couponSettings['enabled']) {
            $couponResult = createPersonalizedWelcomeCoupon($conn, $newUserId, $username, $couponSettings);
        }
        
        // Gửi email chào mừng
        sendWelcomeEmail($email, $username);
        
        // Prepare success message
        $message = 'Đăng ký thành công! Vui lòng đăng nhập để tiếp tục.';
        $couponInfo = null;
        
        if ($couponResult && $couponResult['success']) {
            $message .= ' 🎉 Bạn đã nhận được phiếu giảm giá chào mừng: ' . $couponResult['coupon_code'];
            $couponInfo = [
                'code' => $couponResult['coupon_code'],
                'discount' => $couponResult['discount_message'],
                'min_order' => $couponResult['min_order'],
                'validity_days' => $couponResult['validity_days']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'message' => $message,
            'coupon' => $couponInfo
        ]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ']);
}
