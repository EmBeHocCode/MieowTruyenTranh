<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="staff-sidebar">
    <div class="logo">
        <img src="<?php echo SITE_URL; ?>assets/images/system/logo.png" alt="Logo">
        <h2><i class="fas fa-user-tie"></i> Staff Panel</h2>
    </div>
    
    <nav class="staff-nav">
        <div class="staff-nav-item">
            <a href="<?php echo SITE_URL; ?>staff/index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="staff-nav-item">
            <a href="<?php echo SITE_URL; ?>staff/orders.php" class="<?php echo $current_page == 'orders.php' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-bag"></i>
                <span>Quản lý đơn hàng</span>
            </a>
        </div>
        
        <div class="staff-nav-item">
            <a href="<?php echo SITE_URL; ?>staff/send_email.php" class="<?php echo $current_page == 'send_email.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i>
                <span>Gửi Email</span>
            </a>
        </div>
        
        <hr style="margin: 15px; border-color: rgba(16, 185, 129, 0.2);">
        
        <div class="staff-nav-item">
            <a href="<?php echo SITE_URL; ?>">
                <i class="fas fa-globe"></i>
                <span>Xem Website</span>
            </a>
        </div>
        
        <div class="staff-nav-item">
            <a href="<?php echo SITE_URL; ?>pages/user/profile.php">
                <i class="fas fa-user-circle"></i>
                <span>Tài khoản</span>
            </a>
        </div>
        
        <div class="staff-nav-item">
            <a href="<?php echo SITE_URL; ?>auth/logout.php">
                <i class="fas fa-sign-out-alt"></i>
                <span>Đăng xuất</span>
            </a>
        </div>
    </nav>
</div>

