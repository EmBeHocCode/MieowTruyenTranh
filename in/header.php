<?php
$current_user = getCurrentUser();
$flash = getFlashMessage();
$wishlist_count = 0;
if ($current_user) {
    try {
        $db = new Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
        $stmt->execute([(int)$current_user['id']]);
        $wishlist_count = (int)($stmt->fetch()['total'] ?? 0);
    } catch (Exception $e) {
        $wishlist_count = 0;
    }
} else {
    $wishlist_count = isset($_SESSION['wishlist_items']) && is_array($_SESSION['wishlist_items'])
        ? count($_SESSION['wishlist_items'])
        : 0;
}

// Lấy danh sách chủ đề cho menu dropdown (cache trong session)
if (!isset($_SESSION['categories_menu']) || !isset($_SESSION['categories_cache_time']) || 
    (time() - $_SESSION['categories_cache_time'] > 3600)) {
    try {
        $db = new Database();
        $conn = $db->connect();
        $_SESSION['categories_menu'] = $conn->query("SELECT MaCD, TenChuDe, Icon FROM chude ORDER BY MaCD ASC")->fetchAll(PDO::FETCH_ASSOC);
        $_SESSION['categories_cache_time'] = time();
    } catch (Exception $e) {
        $_SESSION['categories_menu'] = [];
    }
}
$categories_menu = $_SESSION['categories_menu'];
?>

<!-- Flash Messages -->
<?php if ($flash): ?>
<div class="flash-message flash-<?php echo $flash['type']; ?>" id="flashMessage">
    <i class="fas fa-<?php echo $flash['type'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
    <span><?php echo $flash['message']; ?></span>
    <button onclick="closeFlash()" class="close-flash"><i class="fas fa-times"></i></button>
</div>
<?php endif; ?>

<!-- Header -->
<header class="header">
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="language">
                    <i class="fas fa-globe"></i> Tiếng Việt
                </div>
                <div class="top-links">
                    <a href="<?php echo SITE_URL; ?>pages/info/contact.php"><i class="fas fa-newspaper"></i> Tin tức</a>
                    <a href="<?php echo SITE_URL; ?>pages/info/recruitment.php"><i class="fas fa-briefcase"></i> Tuyển dụng</a>
                    <a href="<?php echo SITE_URL; ?>pages/info/guide.php"><i class="fas fa-book"></i> Hướng dẫn</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" onclick="toggleMobileMenu()" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="logo">
                    <a href="<?php echo SITE_URL; ?>">
                        <img src="<?php echo SITE_URL; ?>assets/images/system/logo.png" alt="<?php echo SITE_NAME; ?>" class="logo-img">
                        <h1><?php echo SITE_NAME; ?></h1>
                    </a>
                </div>
                
                <div class="search-box">
                    <form action="<?php echo SITE_URL; ?>" method="GET">
                        <input type="text" name="q" placeholder="Tìm truyện tranh yêu thích..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                
                <div class="header-actions">
                    <!-- Cart Button -->
                    <a href="<?php echo SITE_URL; ?>pages/shop/cart.php" class="cart-btn">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" style="display: <?php echo getCartTotalItems() > 0 ? 'flex' : 'none'; ?>">
                            <?php echo getCartTotalItems(); ?>
                        </span>
                    </a>

                    <!-- Wishlist Button -->
                    <a href="<?php echo SITE_URL; ?>pages/user/wishlist.php" class="wishlist-link" aria-label="Yêu thích">
                        <i class="fas fa-heart"></i>
                        <span class="wishlist-count" id="wishlistCount" data-count="<?php echo $wishlist_count; ?>" style="display: <?php echo $wishlist_count > 0 ? 'flex' : 'none'; ?>;">
                            <?php echo $wishlist_count; ?>
                        </span>
                    </a>
                    
                    <?php if ($current_user): ?>
                        <div class="user-dropdown" id="userDropdown">
                            <button class="user-btn" onclick="toggleUserMenu(event)">
                                <i class="fas fa-user"></i> 
                                <span><?php echo $current_user['username']; ?></span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu" id="userDropdownMenu">
                                <a href="<?php echo SITE_URL; ?>pages/user/profile.php"><i class="fas fa-user-circle"></i> Tài khoản</a>
                                <a href="<?php echo SITE_URL; ?>pages/user/profile.php#orders"><i class="fas fa-shopping-bag"></i> Đơn hàng</a>
                                <?php if (isAdmin()): ?>
                                    <a href="<?php echo SITE_URL; ?>admin/"><i class="fas fa-cog"></i> Quản trị</a>
                                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'staff'): ?>
                                    <a href="<?php echo SITE_URL; ?>staff/"><i class="fas fa-user-tie"></i> Quản lý đơn hàng</a>
                                <?php endif; ?>
                                <hr>
                                <a href="<?php echo SITE_URL; ?>auth/logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                            </div>
                        </div>
                        
                        <style>
                        .user-dropdown {
                            position: relative;
                            z-index: 10000;
                        }
                        
                        .user-dropdown .dropdown-menu {
                            display: none;
                            position: absolute;
                            top: 100%;
                            right: 0;
                            margin-top: 10px;
                            background: linear-gradient(135deg, rgba(30, 27, 75, 0.98), rgba(91, 33, 182, 0.98));
                            border-radius: 12px;
                            padding: 10px 0;
                            min-width: 220px;
                            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
                            border: 2px solid rgba(124, 58, 237, 0.5);
                            z-index: 999999;
                            animation: slideDown 0.3s ease;
                            backdrop-filter: blur(10px);
                        }
                        
                        .user-dropdown .dropdown-menu.show {
                            display: block;
                        }
                        
                        @keyframes slideDown {
                            from {
                                opacity: 0;
                                transform: translateY(-10px);
                            }
                            to {
                                opacity: 1;
                                transform: translateY(0);
                            }
                        }
                        
                        .dropdown-menu a {
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            padding: 12px 20px;
                            color: white !important;
                            text-decoration: none;
                            transition: all 0.3s;
                            font-size: 14px;
                        }
                        
                        .dropdown-menu a:hover {
                            background: rgba(124, 58, 237, 0.4);
                            padding-left: 25px;
                        }
                        
                        .dropdown-menu hr {
                            margin: 8px 0;
                            border: none;
                            border-top: 1px solid rgba(255, 255, 255, 0.1);
                        }
                        
                        .dropdown-menu i {
                            width: 20px;
                            text-align: center;
                        }
                        </style>
                        
                        <script>
                        function toggleUserMenu(event) {
                            event.stopPropagation();
                            const menu = document.getElementById('userDropdownMenu');
                            menu.classList.toggle('show');
                        }
                        
                        // Đóng menu khi click bên ngoài
                        document.addEventListener('click', function(event) {
                            const dropdown = document.getElementById('userDropdown');
                            const menu = document.getElementById('userDropdownMenu');
                            
                            if (dropdown && menu && !dropdown.contains(event.target)) {
                                menu.classList.remove('show');
                            }
                        });
                        </script>
                    <?php else: ?>
                        <button onclick="openLoginModal()" class="user-btn">
                            <i class="fas fa-user"></i> Đăng nhập/Đăng ký
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" onclick="closeMobileMenu()"></div>

    <nav class="main-nav">
        <div class="container">
            <!-- Mobile Menu Close Button -->
            <button class="mobile-menu-close" onclick="closeMobileMenu()">
                <i class="fas fa-times"></i>
            </button>
            
            <ul class="nav-menu">
                <li><a href="<?php echo SITE_URL; ?>"><i class="fas fa-fire"></i> Trang chủ</a></li>
                <li><a href="<?php echo SITE_URL; ?>pages/shop/products.php"><i class="fas fa-book"></i> Sản phẩm</a></li>
                <li class="has-dropdown">
                    <a href="#"><i class="fas fa-th-large"></i> Danh mục <i class="fas fa-chevron-down"></i></a>
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-section">
                                <h4><i class="fas fa-list"></i> Thể loại truyện</h4>
                                <ul>
                                    <?php foreach ($categories_menu as $cat): 
                                        $icon = !empty($cat['Icon']) ? $cat['Icon'] : 'fas fa-book';
                                    ?>
                                        <li>
                                            <a href="<?php echo SITE_URL; ?>?category=<?php echo $cat['MaCD']; ?>">
                                                <i class="<?php echo $icon; ?>"></i> <?php echo htmlspecialchars($cat['TenChuDe']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
                <li><a href="<?php echo SITE_URL; ?>pages/shop/deals.php"><i class="fas fa-tags"></i> Khuyến mãi</a></li>
                <li><a href="<?php echo SITE_URL; ?>pages/info/shop-review.php"><i class="fas fa-star"></i> Đánh giá shop</a></li>
                <li><a href="<?php echo SITE_URL; ?>pages/info/contact.php"><i class="fas fa-headset"></i> Liên hệ</a></li>
            </ul>
        </div>
    </nav>
</header>

<!-- Login/Register Modal -->
<div id="authModal" class="auth-modal">
    <div class="auth-modal-content">
        <button class="auth-modal-close" onclick="closeAuthModal()">
            <i class="fas fa-times"></i>
        </button>
        
        <!-- Login Form -->
        <div id="loginForm" class="auth-form-container active">
            <div class="auth-modal-header">
                <h2>Đăng nhập</h2>
                <p>Đăng nhập với tài khoản mạng xã hội</p>
            </div>
            
            <div class="social-login">
                <button class="social-btn facebook"><i class="fab fa-facebook"></i></button>
                <button class="social-btn google"><i class="fab fa-google"></i></button>
                <button class="social-btn tiktok"><i class="fab fa-tiktok"></i></button>
                <button class="social-btn discord"><i class="fab fa-discord"></i></button>
            </div>
            
            <div class="divider">
                <span>Hoặc</span>
            </div>
            
            <form id="ajaxLoginForm" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label for="login_username">Email hoặc tên đăng nhập</label>
                    <input type="text" id="login_username" name="username" placeholder="Nhập email hoặc tên đăng nhập" required>
                </div>
                
                <div class="form-group">
                    <label for="login_password">Mật khẩu</label>
                    <div class="password-input">
                        <input type="password" id="login_password" name="password" placeholder="Nhập mật khẩu" required>
                        <button type="button" onclick="togglePassword('login_password')" class="toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1">
                        <span>Lưu mật khẩu</span>
                    </label>
                    <a href="#" onclick="switchToForgotPassword(); return false;" class="forgot-link">Quên mật khẩu?</a>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-sign-in-alt"></i> Đăng nhập
                </button>
            </form>
            
            <div class="auth-switch">
                Bạn chưa có tài khoản? <a href="#" onclick="switchToRegister(); return false;">Đăng ký</a>
            </div>
        </div>
        
        <!-- Register Form -->
        <div id="registerForm" class="auth-form-container">
            <div class="auth-modal-header">
                <h2>Đăng ký</h2>
                <p>Đăng nhập với tài khoản mạng xã hội</p>
            </div>
            
            <div class="social-login">
                <button class="social-btn facebook"><i class="fab fa-facebook"></i></button>
                <button class="social-btn google"><i class="fab fa-google"></i></button>
                <button class="social-btn tiktok"><i class="fab fa-tiktok"></i></button>
                <button class="social-btn discord"><i class="fab fa-discord"></i></button>
            </div>
            
            <div class="divider">
                <span>Hoặc</span>
            </div>
            
            <form id="ajaxRegisterForm" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label for="register_username">Tên đăng nhập</label>
                    <input type="text" id="register_username" name="username" placeholder="Nhập tên đăng nhập" required minlength="3">
                </div>
                
                <div class="form-group">
                    <label for="register_email">Email</label>
                    <input type="email" id="register_email" name="email" placeholder="Nhập email của bạn" required>
                </div>
                
                <div class="form-group">
                    <label for="register_password">Mật khẩu</label>
                    <div class="password-input">
                        <input type="password" id="register_password" name="password" placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)" required minlength="6">
                        <button type="button" onclick="togglePassword('register_password')" class="toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="register_confirm_password">Xác nhận mật khẩu</label>
                    <div class="password-input">
                        <input type="password" id="register_confirm_password" name="confirm_password" placeholder="Nhập lại mật khẩu" required>
                        <button type="button" onclick="togglePassword('register_confirm_password')" class="toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="checkbox-wrapper">
                        <label class="checkbox">
                            <input type="checkbox" name="agree" required>
                            <span>Tôi đồng ý với </span>
                        </label>
                        <a href="<?php echo SITE_URL; ?>pages/info/terms.php" target="_blank" class="terms-link" onclick="event.stopPropagation();">Điều khoản dịch vụ</a>
                        <span> và </span>
                        <a href="<?php echo SITE_URL; ?>pages/info/privacy.php" target="_blank" class="terms-link" onclick="event.stopPropagation();">Chính sách bảo mật</a>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus"></i> Đăng ký ngay
                </button>
            </form>
            
            <div class="auth-switch">
                Bạn đã có tài khoản? <a href="#" onclick="switchToLogin(); return false;">Đăng nhập</a>
            </div>
        </div>
        
        <!-- Forgot Password Form -->
        <div id="forgotPasswordForm" class="auth-form-container" style="display: none;">
            <div class="auth-modal-header">
                <h2><i class="fas fa-key"></i> Quên mật khẩu</h2>
                <p>Nhập email để lấy lại mật khẩu</p>
            </div>
            
            <form id="ajaxForgotPasswordForm" onsubmit="handleForgotPassword(event)">
                <div class="form-group">
                    <label for="forgot_email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="forgot_email" name="email" placeholder="Nhập email của bạn" required>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Gửi yêu cầu
                </button>
            </form>
            
            <div class="auth-switch">
                <a href="#" onclick="switchToLogin(); return false;"><i class="fas fa-arrow-left"></i> Quay lại đăng nhập</a>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --purple: #7c3aed;
    --pink: #ec4899;
    --light-purple: #a78bfa;
}

.auth-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.85);
    z-index: 10000;
    backdrop-filter: blur(10px);
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
}

.auth-modal.active {
    display: flex;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.auth-modal-content {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.95), rgba(22, 20, 60, 0.95));
    border-radius: 30px;
    padding: 40px;
    max-width: 450px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    border: 1px solid rgba(124, 58, 237, 0.3);
    box-shadow: 0 20px 60px rgba(124, 58, 237, 0.4);
    animation: slideUp 0.4s ease;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.auth-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.3s;
}

.auth-modal-close:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: rotate(90deg);
}

.auth-form-container {
    display: none;
}

.auth-form-container.active {
    display: block;
}

.auth-modal-header {
    text-align: center;
    margin-bottom: 30px;
}

.auth-modal-header h2 {
    color: white;
    font-size: 28px;
    margin-bottom: 10px;
}

.auth-modal-header p {
    color: rgba(255, 255, 255, 0.6);
    font-size: 14px;
}

.social-login {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
}

.social-btn {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 18px;
    color: white;
    transition: 0.3s;
    background: rgba(255, 255, 255, 0.1);
}

.social-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.social-btn.facebook { background: linear-gradient(135deg, #1877f2, #0d5dbf); }
.social-btn.google { background: linear-gradient(135deg, #db4437, #c1351d); }
.social-btn.tiktok { background: linear-gradient(135deg, #000000, #333333); }
.social-btn.discord { background: linear-gradient(135deg, #5865f2, #4752c4); }

.divider {
    text-align: center;
    position: relative;
    margin: 25px 0;
}

.divider::before,
.divider::after {
    content: '';
    position: absolute;
    top: 50%;
    width: 40%;
    height: 1px;
    background: rgba(255, 255, 255, 0.2);
}

.divider::before { left: 0; }
.divider::after { right: 0; }

.divider span {
    color: rgba(255, 255, 255, 0.6);
    font-size: 14px;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.95), rgba(22, 20, 60, 0.95));
    padding: 0 15px;
}

.auth-modal .form-group {
    margin-bottom: 20px;
}

.auth-modal .form-group label {
    display: block;
    color: white;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 500;
}

.auth-modal .form-group input[type="text"],
.auth-modal .form-group input[type="email"],
.auth-modal .form-group input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.05);
    color: white;
    font-size: 14px;
    transition: 0.3s;
}

.auth-modal .form-group input:focus {
    outline: none;
    border-color: var(--light-purple);
    background: rgba(255, 255, 255, 0.08);
}

.password-input {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: 0.3s;
}

.toggle-password:hover {
    color: white;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
    cursor: pointer;
}

.checkbox-wrapper {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
    color: rgba(255, 255, 255, 0.7);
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
    color: var(--light-purple) !important;
    text-decoration: underline !important;
    cursor: pointer !important;
    position: relative;
    z-index: 9999 !important;
    pointer-events: auto !important;
}

.terms-link:hover {
    color: var(--galaxy-pink) !important;
}

.checkbox input {
    cursor: pointer;
}

.forgot-link {
    color: var(--light-purple);
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.forgot-link:hover {
    color: var(--pink);
}

.auth-modal .btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--purple), var(--pink));
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.auth-modal .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
}

.auth-modal .btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.auth-switch {
    text-align: center;
    margin-top: 25px;
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
}

.auth-switch a {
    color: var(--light-purple);
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.auth-switch a:hover {
    color: var(--pink);
}

.auth-notification {
    position: relative;
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    font-weight: 500;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
}

.auth-notification.show {
    opacity: 1;
    transform: translateY(0);
}

.auth-notification.success {
    background: rgba(16, 185, 129, 0.2);
    border: 1px solid rgba(16, 185, 129, 0.5);
    color: #10b981;
}

.auth-notification.error {
    background: rgba(239, 68, 68, 0.2);
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #ef4444;
}

.auth-notification i {
    font-size: 20px;
}
</style>

<script>
function closeFlash() {
    document.getElementById('flashMessage').style.display = 'none';
}

// Auto hide flash message after 5 seconds
setTimeout(() => {
    const flash = document.getElementById('flashMessage');
    if (flash) {
        flash.style.opacity = '0';
        setTimeout(() => flash.style.display = 'none', 300);
    }
}, 5000);

// Auth Modal Functions
function openLoginModal() {
    document.getElementById('authModal').classList.add('active');
    document.getElementById('loginForm').classList.add('active');
    document.getElementById('registerForm').classList.remove('active');
    document.body.style.overflow = 'hidden';
}

function closeAuthModal() {
    document.getElementById('authModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function switchToRegister() {
    document.getElementById('loginForm').style.display = 'none';
    document.getElementById('registerForm').style.display = 'block';
    document.getElementById('forgotPasswordForm').style.display = 'none';
}

function switchToLogin() {
    document.getElementById('registerForm').style.display = 'none';
    document.getElementById('loginForm').style.display = 'block';
    document.getElementById('forgotPasswordForm').style.display = 'none';
}

function switchToForgotPassword() {
    document.getElementById('loginForm').style.display = 'none';
    document.getElementById('registerForm').style.display = 'none';
    document.getElementById('forgotPasswordForm').style.display = 'block';
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = event.currentTarget.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Handle Login with AJAX
function handleLogin(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('.btn-submit');
    const formData = new FormData(form);
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang đăng nhập...';
    
    fetch('<?php echo SITE_URL; ?>auth/process_login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            playSuccessSound(); // Play sound on successful login
            showAuthNotification('success', data.message || 'Đăng nhập thành công!');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            playErrorSound();
            showAuthNotification('error', data.message || 'Đăng nhập thất bại!');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Đăng nhập';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAuthNotification('error', 'Có lỗi xảy ra, vui lòng thử lại!');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Đăng nhập';
    });
}

// Handle Register with AJAX
function handleRegister(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('.btn-submit');
    const formData = new FormData(form);
    
    // Validate password match
    const password = form.querySelector('#register_password').value;
    const confirmPassword = form.querySelector('#register_confirm_password').value;
    
    if (password !== confirmPassword) {
        showAuthNotification('error', 'Mật khẩu xác nhận không khớp!');
        return;
    }
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang đăng ký...';
    
    fetch('<?php echo SITE_URL; ?>auth/process_register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            playSuccessSound(); // Play sound on successful registration
            showAuthNotification('success', data.message || 'Đăng ký thành công!');
            setTimeout(() => {
                switchToLogin();
                form.reset();
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Đăng ký ngay';
            }, 1500);
        } else {
            playErrorSound();
            showAuthNotification('error', data.message || 'Đăng ký thất bại!');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Đăng ký ngay';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAuthNotification('error', 'Có lỗi xảy ra, vui lòng thử lại!');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Đăng ký ngay';
    });
}

// Show notification in modal
function showAuthNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `auth-notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    
    const modalContent = document.querySelector('.auth-modal-content');
    modalContent.insertBefore(notification, modalContent.firstChild);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

function validateRegister() {
    const password = document.getElementById('register_password').value;
    const confirmPassword = document.getElementById('register_confirm_password').value;
    
    if (password !== confirmPassword) {
        alert('Mật khẩu xác nhận không khớp!');
        return false;
    }
    
    return true;
}

// Close modal when clicking outside
document.getElementById('authModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeAuthModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAuthModal();
    }
});

// ============================================
// NOTIFICATION SOUNDS
// ============================================
// Create audio elements for notifications
const successSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
successSound.volume = 0.5;

const errorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
errorSound.volume = 0.5;

// Helper functions to play sounds
function playSuccessSound() {
    try {
        successSound.currentTime = 0;
        successSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

function playErrorSound() {
    try {
        errorSound.currentTime = 0;
        errorSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

// Handle Forgot Password
function handleForgotPassword(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('<?php echo SITE_URL; ?>auth/process_forgot_password.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            playSuccessSound(); // Play sound on success
            showAuthNotification('success', data.message);
            event.target.reset();
            setTimeout(() => {
                switchToLogin();
            }, 3000);
        } else {
            playErrorSound();
            showAuthNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAuthNotification('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
    });
}

// Auto open login modal if showLogin parameter is present
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('showLogin') === '1') {
        openLoginModal();
        // Clean URL without reload
        window.history.replaceState({}, '', window.location.pathname);
    }
});
</script>
