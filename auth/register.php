<?php
require_once '../in/config.php';

// If already logged in, redirect to home
if (isLoggedIn()) {
    redirect('');
}

$page_title = 'Đăng ký';
require_once '../in/head.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h2><i class="fas fa-user-plus"></i> Đăng ký</h2>
                <p>Tạo tài khoản mới để mua sắm</p>
            </div>
            
            <?php
            $flash = getFlashMessage();
            if ($flash):
            ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo $flash['message']; ?>
                </div>
            <?php endif; ?>
            
            <form action="process_register.php" method="POST" class="auth-form" id="registerForm">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Tên đăng nhập</label>
                    <input type="text" id="username" name="username" required minlength="3" autofocus>
                    <small>Tối thiểu 3 ký tự</small>
                </div>
                
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Mật khẩu</label>
                    <input type="password" id="password" name="password" required minlength="6">
                    <small>Tối thiểu 6 ký tự</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-lock"></i> Xác nhận mật khẩu</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="form-group">
                    <div class="checkbox-wrapper">
                        <label class="checkbox">
                            <input type="checkbox" name="agree" required>
                            <span>Tôi đồng ý với </span>
                        </label>
                        <a href="../pages/info/terms.php" target="_blank" class="terms-link">Điều khoản dịch vụ</a>
                        <span> và </span>
                        <a href="../pages/info/privacy.php" target="_blank" class="terms-link">Chính sách bảo mật</a>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus"></i> Đăng ký
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
            </div>
        </div>
        
        <div class="auth-decoration">
            <div class="decoration-circle"></div>
            <div class="decoration-circle"></div>
            <div class="decoration-circle"></div>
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
    position: relative;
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
    position: relative;
    z-index: 2;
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

.form-group small {
    display: block;
    margin-top: 5px;
    color: var(--text-muted);
    font-size: 13px;
}

.checkbox {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    color: var(--text-muted);
    cursor: pointer;
    font-size: 14px;
}

.checkbox-wrapper {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 4px;
    color: var(--text-muted);
    font-size: 14px;
    line-height: 1.6;
}

.checkbox-wrapper .checkbox {
    margin: 0;
}

.checkbox-wrapper span {
    line-height: 1.6;
}

.terms-link {
    color: var(--light-purple);
    text-decoration: underline;
    cursor: pointer;
    position: relative;
    z-index: 10;
    pointer-events: auto;
}

.terms-link:hover {
    color: var(--galaxy-pink);
    text-decoration: underline;
}

.checkbox input {
    width: auto;
    margin-top: 2px;
}

.checkbox a {
    color: var(--light-purple);
    text-decoration: none;
}

.checkbox a:hover {
    color: var(--galaxy-pink);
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
    color: var(--text-muted);
}

.auth-footer a {
    color: var(--light-purple);
    text-decoration: none;
    font-weight: 600;
}

.auth-footer a:hover {
    color: var(--galaxy-pink);
}

.auth-decoration {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.decoration-circle {
    position: absolute;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(124, 58, 237, 0.3) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
}

.decoration-circle:nth-child(1) {
    width: 300px;
    height: 300px;
    top: -100px;
    right: -100px;
}

.decoration-circle:nth-child(2) {
    width: 200px;
    height: 200px;
    bottom: -50px;
    left: -50px;
    animation-delay: 2s;
}

.decoration-circle:nth-child(3) {
    width: 150px;
    height: 150px;
    top: 50%;
    left: -75px;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}
</style>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        alert('Mật khẩu xác nhận không khớp!');
        return false;
    }
    
    // Get form data
    const formData = new FormData(this);
    
    // Disable submit button
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
    
    // Send AJAX request
    fetch('process_register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Play success sound
            const registerSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
            registerSuccessSound.volume = 0.5;
            registerSuccessSound.play().catch(err => console.log('Sound prevented:', err));
            
            // Show success message with coupon info
            let message = data.message;
            
            if (data.coupon) {
                message = `
                    <div style="text-align: center;">
                        <div style="font-size: 48px; margin-bottom: 15px;">🎉</div>
                        <h3 style="color: #10b981; margin-bottom: 15px;">Đăng ký thành công!</h3>
                        <div style="background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%); 
                                    padding: 20px; border-radius: 15px; margin: 20px 0;">
                            <div style="font-size: 16px; color: white; margin-bottom: 10px;">
                                🎁 Bạn đã nhận được mã giảm giá chào mừng:
                            </div>
                            <div style="font-size: 28px; font-weight: bold; color: #fbbf24; 
                                        letter-spacing: 2px; margin: 10px 0; 
                                        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                                ${data.coupon.code}
                            </div>
                            <div style="color: #e5e7eb; margin-top: 15px; font-size: 14px;">
                                💰 Giảm: <strong style="color: #fbbf24;">${data.coupon.discount}</strong><br>
                                📦 Đơn tối thiểu: <strong>${data.coupon.min_order} VND</strong><br>
                                ⏰ Có hiệu lực: <strong>${data.coupon.validity_days} ngày</strong>
                            </div>
                        </div>
                        <p style="color: #9ca3af; margin-top: 15px; font-size: 14px;">
                            Vui lòng đăng nhập để bắt đầu mua sắm!
                        </p>
                    </div>
                `;
            }
            
            // Show modal or alert with styled message
            showCouponModal(message, data.coupon);
            
            // Redirect to login after 5 seconds
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 5000);
        } else {
            alert(data.message || 'Có lỗi xảy ra, vui lòng thử lại!');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại!');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

function showCouponModal(message, coupon) {
    // Create modal overlay
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    `;
    
    // Create modal content
    const modal = document.createElement('div');
    modal.style.cssText = `
        background: linear-gradient(135deg, rgba(30, 27, 75, 0.98) 0%, rgba(91, 33, 182, 0.98) 100%);
        padding: 40px;
        border-radius: 20px;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 25px 80px rgba(124, 58, 237, 0.6);
        border: 2px solid rgba(124, 58, 237, 0.5);
        animation: slideUp 0.5s ease;
        position: relative;
    `;
    
    modal.innerHTML = message + `
        <button onclick="this.closest('[style*=fixed]').remove()" 
                style="width: 100%; padding: 14px; margin-top: 20px;
                       background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
                       border: none; border-radius: 10px; color: white;
                       font-weight: 600; cursor: pointer; font-size: 16px;
                       transition: transform 0.2s;">
            Đóng (tự động chuyển sau 5s)
        </button>
    `;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);
    
    // Add CSS animations
    const registerModalStyle = document.createElement('style');
    registerModalStyle.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    `;
    document.head.appendChild(registerModalStyle);
}
</script>

<?php require_once '../in/footer.php'; ?>
