<?php
require_once '../in/config.php';

if (isLoggedIn()) {
    redirect('');
}

$token = sanitize($_GET['token'] ?? '');

if (empty($token)) {
    setFlashMessage('error', 'Link không hợp lệ!');
    redirect('auth/login.php');
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Kiểm tra token
    $stmt = $conn->prepare("SELECT id, username, email FROM users WHERE reset_token = ? AND reset_token_expires > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    
    if (!$user) {
        setFlashMessage('error', 'Link đã hết hạn hoặc không hợp lệ!');
        redirect('auth/login.php');
    }
    
    // Xử lý form submit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        // Validate
        if (empty($password) || strlen($password) < 6) {
            $error = 'Mật khẩu phải có ít nhất 6 ký tự!';
        } elseif ($password !== $confirm) {
            $error = 'Mật khẩu xác nhận không khớp!';
        } else {
            // Cập nhật mật khẩu
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?");
            $stmt->execute([$hashed, $user['id']]);
            
            setFlashMessage('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
            redirect('auth/login.php');
        }
    }
    
} catch (Exception $e) {
    setFlashMessage('error', 'Có lỗi xảy ra!');
    redirect('auth/login.php');
}

$page_title = 'Đặt lại mật khẩu';
require_once '../in/head.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h2><i class="fas fa-lock"></i> Đặt lại mật khẩu</h2>
                <p>Nhập mật khẩu mới cho tài khoản <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="password"><i class="fas fa-key"></i> Mật khẩu mới</label>
                    <input type="password" id="password" name="password" required minlength="6" autofocus>
                    <small>Tối thiểu 6 ký tự</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-check-double"></i> Xác nhận mật khẩu</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Đặt lại mật khẩu
                </button>
            </form>
            
            <div class="auth-footer">
                <p><a href="login.php"><i class="fas fa-arrow-left"></i> Quay lại đăng nhập</a></p>
            </div>
        </div>
    </div>
</div>

<style>
.auth-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
    position: relative;
    overflow: hidden;
}

.auth-page::before {
    content: '';
    position: absolute;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(124, 58, 237, 0.3) 0%, transparent 70%);
    border-radius: 50%;
    top: -100px;
    left: -100px;
    animation: pulse 4s ease-in-out infinite;
}

.auth-page::after {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.2) 0%, transparent 70%);
    border-radius: 50%;
    bottom: -80px;
    right: -80px;
    animation: pulse 5s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.6; }
    50% { transform: scale(1.1); opacity: 0.8; }
}

.auth-container {
    max-width: 450px;
    width: 100%;
    position: relative;
    z-index: 10;
}

.auth-box {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.95) 0%, rgba(91, 33, 182, 0.95) 100%);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(124, 58, 237, 0.4);
    border: 2px solid rgba(124, 58, 237, 0.3);
    backdrop-filter: blur(20px);
}

.auth-header {
    text-align: center;
    margin-bottom: 30px;
}

.auth-header h2 {
    font-size: 32px;
    background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}

.auth-header p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
    line-height: 1.6;
}

.auth-header strong {
    color: #fbbf24;
}

.alert {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
    border: 1px solid;
}

.alert-error {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.5);
    color: #fca5a5;
}

.auth-form {
    margin-top: 30px;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    color: #e0e7ff;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-group label i {
    margin-right: 8px;
    color: #fbbf24;
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(167, 139, 250, 0.3);
    border-radius: 10px;
    color: white;
    font-size: 15px;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #a78bfa;
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 0 0 20px rgba(167, 139, 250, 0.3);
}

.form-group small {
    display: block;
    color: rgba(255, 255, 255, 0.6);
    font-size: 12px;
    margin-top: 5px;
}

.btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(124, 58, 237, 0.6);
}

.btn-submit i {
    margin-right: 8px;
}

.auth-footer {
    text-align: center;
    margin-top: 25px;
    padding-top: 25px;
    border-top: 1px solid rgba(167, 139, 250, 0.2);
}

.auth-footer a {
    color: #a78bfa;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s;
}

.auth-footer a:hover {
    color: #fbbf24;
}

.auth-footer i {
    margin-right: 5px;
}

@media (max-width: 768px) {
    .auth-box {
        padding: 30px 20px;
    }
    
    .auth-header h2 {
        font-size: 26px;
    }
}
</style>
