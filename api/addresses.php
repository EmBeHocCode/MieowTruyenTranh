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
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    $db = new Database();
    $conn = $db->connect();
    
    switch ($action) {
        case 'get_all':
            // Lấy tất cả địa chỉ của user
            $sql = "SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $addresses = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'addresses' => $addresses
            ]);
            break;
            
        case 'add':
            // Thêm địa chỉ mới
            $full_name = sanitize($_POST['full_name'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $address_line = sanitize($_POST['address_line'] ?? '');
            $ward = sanitize($_POST['ward'] ?? '');
            $district = sanitize($_POST['district'] ?? '');
            $city = sanitize($_POST['city'] ?? '');
            $is_default = isset($_POST['is_default']) ? 1 : 0;
            
            // Validate
            if (empty($full_name) || empty($phone) || empty($address_line) || empty($city)) {
                throw new Exception('Vui lòng điền đầy đủ thông tin bắt buộc');
            }
            
            // Nếu set default, bỏ default của các địa chỉ khác
            if ($is_default) {
                $conn->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?")->execute([$user_id]);
            }
            
            // Thêm địa chỉ mới
            $sql = "INSERT INTO addresses (user_id, full_name, phone, address_line, ward, district, city, is_default) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id, $full_name, $phone, $address_line, $ward, $district, $city, $is_default]);
            
            $address_id = $conn->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Thêm địa chỉ thành công',
                'address_id' => $address_id
            ]);
            break;
            
        case 'update':
            // Cập nhật địa chỉ
            $address_id = intval($_POST['address_id'] ?? 0);
            $full_name = sanitize($_POST['full_name'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $address_line = sanitize($_POST['address_line'] ?? '');
            $ward = sanitize($_POST['ward'] ?? '');
            $district = sanitize($_POST['district'] ?? '');
            $city = sanitize($_POST['city'] ?? '');
            $is_default = isset($_POST['is_default']) ? 1 : 0;
            
            // Validate
            if ($address_id <= 0) {
                throw new Exception('Địa chỉ không hợp lệ');
            }
            
            if (empty($full_name) || empty($phone) || empty($address_line) || empty($city)) {
                throw new Exception('Vui lòng điền đầy đủ thông tin bắt buộc');
            }
            
            // Kiểm tra địa chỉ có thuộc về user không
            $check = $conn->prepare("SELECT id FROM addresses WHERE id = ? AND user_id = ?");
            $check->execute([$address_id, $user_id]);
            if (!$check->fetch()) {
                throw new Exception('Bạn không có quyền sửa địa chỉ này');
            }
            
            // Nếu set default, bỏ default của các địa chỉ khác
            if ($is_default) {
                $conn->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?")->execute([$user_id]);
            }
            
            // Cập nhật
            $sql = "UPDATE addresses SET 
                    full_name = ?, phone = ?, address_line = ?, 
                    ward = ?, district = ?, city = ?, is_default = ?
                    WHERE id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$full_name, $phone, $address_line, $ward, $district, $city, $is_default, $address_id, $user_id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Cập nhật địa chỉ thành công'
            ]);
            break;
            
        case 'delete':
            // Xóa địa chỉ
            $address_id = intval($_POST['address_id'] ?? 0);
            
            if ($address_id <= 0) {
                throw new Exception('Địa chỉ không hợp lệ');
            }
            
            // Kiểm tra địa chỉ có thuộc về user không
            $check = $conn->prepare("SELECT is_default FROM addresses WHERE id = ? AND user_id = ?");
            $check->execute([$address_id, $user_id]);
            $address = $check->fetch();
            
            if (!$address) {
                throw new Exception('Bạn không có quyền xóa địa chỉ này');
            }
            
            // Xóa
            $stmt = $conn->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
            $stmt->execute([$address_id, $user_id]);
            
            // Nếu xóa địa chỉ default, set địa chỉ đầu tiên làm default
            if ($address['is_default']) {
                $conn->prepare("UPDATE addresses SET is_default = 1 WHERE user_id = ? ORDER BY created_at LIMIT 1")->execute([$user_id]);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Xóa địa chỉ thành công'
            ]);
            break;
            
        case 'set_default':
            // Set địa chỉ mặc định
            $address_id = intval($_POST['address_id'] ?? 0);
            
            if ($address_id <= 0) {
                throw new Exception('Địa chỉ không hợp lệ');
            }
            
            // Kiểm tra địa chỉ có thuộc về user không
            $check = $conn->prepare("SELECT id FROM addresses WHERE id = ? AND user_id = ?");
            $check->execute([$address_id, $user_id]);
            if (!$check->fetch()) {
                throw new Exception('Bạn không có quyền thao tác địa chỉ này');
            }
            
            // Bỏ default của tất cả
            $conn->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?")->execute([$user_id]);
            
            // Set default cho địa chỉ được chọn
            $conn->prepare("UPDATE addresses SET is_default = 1 WHERE id = ? AND user_id = ?")->execute([$address_id, $user_id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Đã đặt làm địa chỉ mặc định'
            ]);
            break;
            
        default:
            throw new Exception('Hành động không hợp lệ');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
