<?php
require_once '../in/config.php';

if (isLoggedIn()) {
    redirect('');
}

$page_title = 'Quên mật khẩu';
require_once '../in/head.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h2><i class="fas fa-key"></i> Quên mật khẩu</h2>
                <p>Nhập email để đặt lại mật khẩu</p>
            </div>
            
            <?php
            $flash = getFlashMessage();
            if ($flash):
            ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo $flash['message']; ?>
                </div>
            <?php endif; ?>
            
            <form action="process_forgot_password.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" required autofocus>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Gửi yêu cầu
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
}

.auth-container {
    max-width: 450px;
    width: 100%;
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
    color: var(--text-muted);
}

.alert {
    padding: 12px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-success {
    background: rgba(34, 197, 94, 0.2);
    border: 1px solid rgba(34, 197, 94, 0.5);
    color: #4ade80;
}

.alert-error {
    background: rgba(239, 68, 68, 0.2);
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #f87171;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--text-light);
    font-weight: 500;
}

.form-group input {
    width: 100%;
    padding: 14px 18px;
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 12px;
    color: var(--text-light);
    font-size: 15px;
    transition: all 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: var(--primary-purple);
    box-shadow: 0 0 20px rgba(124, 58, 237, 0.4);
}

.btn-submit {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(124, 58, 237, 0.6);
}

.auth-footer {
    text-align: center;
    margin-top: 25px;
    padding-top: 25px;
    border-top: 1px solid rgba(124, 58, 237, 0.2);
}

.auth-footer a {
    color: var(--light-purple);
    text-decoration: none;
}

.auth-footer a:hover {
    color: var(--galaxy-pink);
}
</style>

<?php require_once '../in/footer.php'; ?>
