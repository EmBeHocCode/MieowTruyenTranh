<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../in/config.php';

// Kiá»ƒm tra Ä‘Äƒng nháº­p
$current_user = getCurrentUser();
if (!$current_user) {
    echo json_encode(['success' => false, 'message' => 'Vui lÃ²ng Ä‘Äƒng nháº­p']);
    exit;
}

$action = $_GET['action'] ?? '';
$user_id = $current_user['id'];

try {
    $db = new Database();
    $conn = $db->connect();
    
    switch ($action) {
        case 'avatar':
            // Upload avatar
            if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Vui lÃ²ng chá»n file áº£nh');
            }
            
            $file = $_FILES['avatar'];
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            
            if (!in_array($file['type'], $allowed)) {
                throw new Exception('Chá»‰ cháº¥p nháº­n file áº£nh JPG, PNG, GIF');
            }
            
            if ($file['size'] > 5 * 1024 * 1024) { // 5MB
                throw new Exception('KÃ­ch thÆ°á»›c file khÃ´ng Ä‘Æ°á»£c vÆ°á»£t quÃ¡ 5MB');
            }
            
            // Táº¡o tÃªn file unique
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path = '../assets/images/avatars/' . $filename;
            
            // Táº¡o thÆ° má»¥c náº¿u chÆ°a cÃ³
            if (!is_dir('../assets/images/avatars')) {
                mkdir('../assets/images/avatars', 0777, true);
            }
            
            // XÃ³a avatar cÅ© náº¿u cÃ³
            $sql = "SELECT avatar FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $old_avatar = $stmt->fetchColumn();
            if ($old_avatar && $old_avatar !== 'default-avatar.png' && file_exists('../assets/images/avatars/' . $old_avatar)) {
                unlink('../assets/images/avatars/' . $old_avatar);
            }
            
            // Upload file má»›i
            if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                throw new Exception('KhÃ´ng thá»ƒ upload file');
            }
            
            // Cáº­p nháº­t database
            $sql = "UPDATE users SET avatar = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$filename, $user_id]);
            
            // Cáº­p nháº­t session
            $_SESSION['user']['avatar'] = $filename;
            
            echo json_encode([
                'success' => true,
                'message' => 'Cáº­p nháº­t avatar thÃ nh cÃ´ng',
                'avatar' => $filename
            ]);
            break;
            
        case 'info':
            // Cáº­p nháº­t thÃ´ng tin cÃ¡ nhÃ¢n
            $email = sanitize($_POST['email'] ?? '');
            $full_name = sanitize($_POST['full_name'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $address = sanitize($_POST['address'] ?? '');
            
            if (empty($email)) {
                throw new Exception('Email khÃ´ng Ä‘Æ°á»£c Ä‘á»ƒ trá»‘ng');
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Email khÃ´ng há»£p lá»‡');
            }
            
            // Kiá»ƒm tra email Ä‘Ã£ tá»“n táº¡i (trá»« email cá»§a user hiá»‡n táº¡i)
            $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                throw new Exception('Email Ä‘Ã£ Ä‘Æ°á»£c sá»­ dá»¥ng bá»Ÿi tÃ i khoáº£n khÃ¡c');
            }
            
            // Cáº­p nháº­t
            $sql = "UPDATE users SET 
                    email = ?,
                    full_name = ?,
                    phone = ?,
                    address = ?
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$email, $full_name, $phone, $address, $user_id]);
            
            // Cáº­p nháº­t session
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['full_name'] = $full_name;
            $_SESSION['user']['phone'] = $phone;
            $_SESSION['user']['address'] = $address;
            
            echo json_encode([
                'success' => true,
                'message' => 'Cáº­p nháº­t thÃ´ng tin thÃ nh cÃ´ng'
            ]);
            break;
            
        case 'password':
            // Äá»•i máº­t kháº©u
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                throw new Exception('Vui lÃ²ng Ä‘iá»n Ä‘áº§y Ä‘á»§ thÃ´ng tin');
            }
            
            if ($new_password !== $confirm_password) {
                throw new Exception('Máº­t kháº©u xÃ¡c nháº­n khÃ´ng khá»›p');
            }
            
            if (strlen($new_password) < 8) {
                throw new Exception('Máº­t kháº©u má»›i pháº£i cÃ³ Ã­t nháº¥t 8 kÃ½ tá»±');
            }
            
            // Láº¥y máº­t kháº©u hiá»‡n táº¡i
            $sql = "SELECT password FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $current_hash = $stmt->fetchColumn();
            
            // Kiá»ƒm tra máº­t kháº©u hiá»‡n táº¡i
            if (!password_verify($current_password, $current_hash)) {
                throw new Exception('Máº­t kháº©u hiá»‡n táº¡i khÃ´ng Ä‘Ãºng');
            }
            
            // Cáº­p nháº­t máº­t kháº©u má»›i
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$new_hash, $user_id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Äá»•i máº­t kháº©u thÃ nh cÃ´ng'
            ]);
            break;
            
        default:
            throw new Exception('HÃ nh Ä‘á»™ng khÃ´ng há»£p lá»‡');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

