<?php
require_once '../in/config.php';

// Clear remember me cookies
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
    setcookie('user_id', '', time() - 3600, '/');
    
    // Clear token from database
    if (isLoggedIn()) {
        try {
            $db = new Database();
            $conn = $db->connect();
            $stmt = $conn->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
        } catch (PDOException $e) {
            // Silent fail
        }
    }
}

// Destroy session
session_destroy();

setFlashMessage('success', 'Đăng xuất thành công!');
redirect('');
