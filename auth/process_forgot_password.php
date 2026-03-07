<?php
require_once '../in/config.php';

// Check if AJAX request
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

function generateTemporaryPassword($length = 10) {
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $max_index = strlen($alphabet) - 1;
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $alphabet[random_int(0, $max_index)];
    }
    return $password;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($is_ajax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Email không hợp lệ!']);
            exit;
        } else {
            setFlashMessage('error', 'Email không hợp lệ!');
            redirect('auth/forgot_password.php');
        }
    }
    
    try {
        $db = new Database();
        $conn = $db->connect();
        
        // Check if email exists
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        $email_sent = true;
        if ($user) {
            $old_password_hash = $user['password'];
            $new_password = generateTemporaryPassword();
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?");
            $stmt->execute([$hashed_password, $user['id']]);

            $email_sent = sendNewPasswordEmail($email, $user['username'], $new_password);
            if (!$email_sent) {
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$old_password_hash, $user['id']]);
            }
        }

        if ($user && !$email_sent) {
            $message = 'Khong gui duoc email. Vui long thu lai sau.';
            if ($is_ajax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => $message]);
                exit;
            } else {
                setFlashMessage('error', $message);
                redirect('auth/forgot_password.php');
            }
        }

        // Return generic success message to avoid revealing if email exists
        $message = 'Mat khau moi da duoc gui ve email cua ban. Vui long kiem tra hop thu.';
        
        if ($is_ajax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => $message]);
            exit;
        } else {
            setFlashMessage('success', $message);
            redirect('auth/login.php');
        }
        
    } catch (PDOException $e) {
        if ($is_ajax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống! Vui lòng thử lại sau.']);
            exit;
        } else {
            setFlashMessage('error', 'Lỗi hệ thống!');
            redirect('auth/forgot_password.php');
        }
    }
} else {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    } else {
        redirect('auth/forgot_password.php');
    }
}
