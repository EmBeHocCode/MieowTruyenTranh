<?php
// Lấy tên file hiện tại để set active menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar">
    <!-- Mobile Close Button -->
    <button class="admin-sidebar-close" onclick="toggleAdminSidebar()">
        <i class="fas fa-times"></i>
    </button>
    
    <div class="sidebar-header">
        <h5 class="mb-0">
            <i class="fas fa-store me-2"></i>Cửa Hàng Truyện
        </h5>
    </div>
    
    <nav class="sidebar-nav">
        <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="books.php" class="nav-link <?php echo ($current_page == 'books.php' || $current_page == 'book-edit.php') ? 'active' : ''; ?>">
            <i class="fas fa-book"></i>
            <span>Quản lý Sách</span>
        </a>
        <a href="users.php" class="nav-link <?php echo ($current_page == 'users.php' || $current_page == 'user-edit.php') ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Quản lý Người dùng</span>
        </a>
        <a href="orders.php" class="nav-link <?php echo ($current_page == 'orders.php') ? 'active' : ''; ?>">
            <i class="fas fa-shopping-bag"></i>
            <span>Quản lý Đơn hàng</span>
        </a>
        <a href="vouchers.php" class="nav-link <?php echo ($current_page == 'vouchers.php') ? 'active' : ''; ?>">
            <i class="fas fa-ticket-alt"></i>
            <span>Quản lý Voucher</span>
        </a>
        <a href="discount_coupons.php" class="nav-link <?php echo ($current_page == 'discount_coupons.php') ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i>
            <span>Phiếu Giảm Giá</span>
        </a>
        <a href="send_email.php" class="nav-link <?php echo ($current_page == 'send_email.php') ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i>
            <span>Gửi Email</span>
        </a>
        <a href="music_manager.php" class="nav-link <?php echo ($current_page == 'music_manager.php') ? 'active' : ''; ?>">
            <i class="fas fa-music"></i>
            <span>Quản lý Nhạc</span>
        </a>
        <a href="settings.php" class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i>
            <span>Cài đặt</span>
        </a>
        <hr>
        <a href="<?php echo SITE_URL; ?>" class="nav-link" target="_blank">
            <i class="fas fa-globe"></i>
            <span>Xem trang chủ</span>
        </a>
        <a href="<?php echo SITE_URL; ?>auth/logout.php" class="nav-link">
            <i class="fas fa-sign-out-alt"></i>
            <span>Đăng xuất</span>
        </a>
    </nav>
</div>










