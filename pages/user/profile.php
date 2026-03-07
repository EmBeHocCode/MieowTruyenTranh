<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

// Ki?m tra dang nh?p
$current_user = getCurrentUser();
if (!$current_user) {
    redirect('?showLogin=1');
}

$user_id = $current_user['id'];
$user_coupons = [];
$coupon_counts = ['product' => 0, 'shipping' => 0];
$now = date('Y-m-d H:i:s');

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Lấy thông tin user đầy đủ
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    // Thống kê đơn hàng
    $sql_orders = "SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN TrangThai = 'completed' THEN 1 ELSE 0 END) as completed_orders,
        SUM(CASE WHEN TrangThai = 'pending' THEN 1 ELSE 0 END) as pending_orders,
        SUM(CASE WHEN TrangThai = 'shipping' THEN 1 ELSE 0 END) as shipping_orders,
        SUM(CASE WHEN TrangThai = 'completed' THEN TongTien ELSE 0 END) as total_spent
    FROM donhang WHERE user_id = ?";
    $stmt_orders = $conn->prepare($sql_orders);
    $stmt_orders->execute([$user_id]);
    $stats = $stmt_orders->fetch();
    
    // Lấy đơn hàng gần đây
    $sql_recent = "SELECT * FROM donhang WHERE user_id = ? ORDER BY NgayDat DESC LIMIT 5";
    $stmt_recent = $conn->prepare($sql_recent);
    $stmt_recent->execute([$user_id]);
    $recent_orders = $stmt_recent->fetchAll();

    $sql_coupons = "SELECT uc.id AS user_coupon_id, uc.status, c.*
        FROM user_coupons uc
        INNER JOIN discount_coupons c ON c.id = uc.coupon_id
        WHERE uc.user_id = ?
        ORDER BY c.end_date ASC";
    $stmt_coupons = $conn->prepare($sql_coupons);
    $stmt_coupons->execute([$user_id]);
    $user_coupons = $stmt_coupons->fetchAll();
    $coupon_counts = ['product' => 0, 'shipping' => 0];
    foreach ($user_coupons as &$coupon) {
        $is_valid = $coupon['status'] === 'unused'
            && (int)$coupon['is_active'] === 1
            && $coupon['start_date'] <= $now
            && $coupon['end_date'] >= $now;
        $coupon['is_valid'] = $is_valid;
        if ($coupon['status'] === 'unused') {
            if ($coupon['coupon_type'] === 'shipping') {
                $coupon_counts['shipping']++;
            } else {
                $coupon_counts['product']++;
            }
        }
    }
    unset($coupon);
    
} catch (Exception $e) {
    $error = "Có lỗi xảy ra: " . $e->getMessage();
}

$title = "Tài khoản của tôi - " . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="vi">
<?php include '../../in/head.php'; ?>
<body>
    <?php include '../../in/header.php'; ?>
    
    <main class="page-wrapper profile-page">
        <div class="container" style="padding-top: 20px; padding-bottom: 40px;">
            <div class="profile-container">
                <!-- Sidebar -->
                <div class="profile-sidebar">
                    <div class="user-card">
                        <div class="avatar-container">
                            <img src="<?php echo SITE_URL; ?>assets/images/avatars/<?php echo $user['avatar'] ?? 'default-avatar.png'; ?>" 
                                 alt="Avatar" 
                                 class="user-avatar"
                                 onerror="this.onerror=null;this.src='<?php echo SITE_URL; ?>assets/images/avatars/default-avatar.png'">
                            <button class="avatar-upload-btn" onclick="document.getElementById('avatarInput').click()">
                                <i class="fas fa-camera"></i>
                            </button>
                            <input type="file" id="avatarInput" accept="image/*" style="display: none;" onchange="uploadAvatar(this)">
                        </div>
                        <h2 class="user-name"><?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?></h2>
                        <p class="user-email"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                        <div class="user-badge">
                            <i class="fas fa-crown"></i>
                            <?php echo $user['role'] === 'admin' ? 'Quản trị viên' : 'Thành viên'; ?>
                        </div>
                    </div>
                    
                    <nav class="profile-menu">
    <a href="#overview" class="menu-item active" onclick="switchTab(event, 'overview')">
        <i class="fas fa-chart-line"></i>
        <span>Tổng quan</span>
    </a>
    <a href="#edit-profile" class="menu-item" onclick="switchTab(event, 'edit-profile')">
        <i class="fas fa-user-edit"></i>
        <span>Chỉnh sửa hồ sơ</span>
    </a>
    <a href="#orders" class="menu-item" onclick="switchTab(event, 'orders')">
        <i class="fas fa-shopping-bag"></i>
        <span>Đơn hàng của tôi</span>
        <?php if ($stats['pending_orders'] > 0): ?>
            <span class="badge-notify"><?php echo $stats['pending_orders']; ?></span>
        <?php endif; ?>
    </a>
    <a href="#addresses" class="menu-item" onclick="switchTab(event, 'addresses')">
        <i class="fas fa-map-marker-alt"></i>
        <span>Địa chỉ giao hàng</span>
    </a>
    <a href="#security" class="menu-item" onclick="switchTab(event, 'security')">
        <i class="fas fa-shield-alt"></i>
        <span>Bảo mật</span>
    </a>
    <?php if ($user['role'] === 'admin'): ?>
        <a href="<?php echo SITE_URL; ?>admin/" class="menu-item admin-link">
            <i class="fas fa-cog"></i>
            <span>Quản trị</span>
        </a>
    <?php endif; ?>
</nav>
                </div>
                
                <!-- Main Content -->
                <div class="profile-content">
                    <!-- Overview Tab -->
                    <div id="overview" class="tab-content active">
                        <div class="content-header">
                            <h1><i class="fas fa-chart-line"></i> Tổng quan tài khoản</h1>
                            <p>Xem các thông tin thống kê và hoạt động gần đây</p>
                        </div>
                        
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo number_format($stats['total_orders'] ?? 0); ?></h3>
                                    <p>Tổng đơn hàng</p>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo number_format($stats['completed_orders'] ?? 0); ?></h3>
                                    <p>Hoàn thành</p>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo number_format($stats['pending_orders'] ?? 0); ?></h3>
                                    <p>Chờ xác nhận</p>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #ec4899, #db2777);">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo number_format($stats['total_spent'] ?? 0); ?>đ</h3>
                                    <p>Tổng chi tiêu</p>
                                </div>
                            </div>
                        </div>
                        
                                                <div class="section-box coupon-section">
                            <div class="section-header">
                                <h2><i class="fas fa-tags"></i> Phiếu giảm giá của bạn</h2>
                                <div class="coupon-summary">
                                    <span>Sách: <?php echo number_format($coupon_counts['product'] ?? 0); ?></span>
                                    <span>Vận chuyển: <?php echo number_format($coupon_counts['shipping'] ?? 0); ?></span>
                                </div>
                            </div>
                            <?php if (!empty($user_coupons)): ?>
                                <div class="coupon-grid">
                                    <?php foreach ($user_coupons as $coupon): ?>
                                        <?php
                                        $status_text = 'Có thể dùng';
                                        if ($coupon['status'] === 'used') {
                                            $status_text = 'Đã dùng';
                                        } elseif ((int)$coupon['is_active'] !== 1 || $coupon['end_date'] < $now) {
                                            $status_text = 'Hết hạn';
                                        }
                                        ?>
                                        <div class="coupon-item <?php echo $coupon['is_valid'] ? '' : 'coupon-disabled'; ?>">
                                            <div class="coupon-top">
                                                <span class="coupon-type">
                                                    <?php echo $coupon['coupon_type'] === 'shipping' ? 'Vận chuyển' : 'Sách'; ?>
                                                </span>
                                                <span class="coupon-badge">
                                                    <?php if ($coupon['discount_type'] === 'fixed'): ?>
                                                        -<?php echo number_format($coupon['discount_value']); ?>đ
                                                    <?php else: ?>
                                                        -<?php echo number_format($coupon['discount_value']); ?>%
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <h3 class="coupon-title"><?php echo htmlspecialchars($coupon['title']); ?></h3>
                                            <div class="coupon-meta">
                                                <?php if ((float)$coupon['min_order_value'] > 0): ?>
                                                    Đơn từ <?php echo number_format($coupon['min_order_value']); ?>đ
                                                <?php else: ?>
                                                    Không yêu cầu đơn tối thiểu
                                                <?php endif; ?>
                                                <?php if ((int)$coupon['min_items'] > 0): ?>
                                                    &#183; SL từ <?php echo number_format($coupon['min_items']); ?>
                                                <?php endif; ?>
                                            </div>
                                            <div class="coupon-expire">HSD: <?php echo date('d/m/Y H:i', strtotime($coupon['end_date'])); ?></div>
                                            <div class="coupon-status"><?php echo $status_text; ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-ticket-alt"></i>
                                    <p>Bạn chưa có phiếu giảm giá nào.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Recent Orders -->
                        <div class="section-box">
                            <h2><i class="fas fa-history"></i> Đơn hàng gần đây</h2>
                            <?php if (count($recent_orders) > 0): ?>
                                <div class="orders-list">
                                    <?php foreach ($recent_orders as $order): ?>
                                        <div class="order-item">
                                            <div class="order-header">
                                                <div class="order-id">
                                                    <i class="fas fa-hashtag"></i>
                                                    <?php echo str_pad($order['MaDonHang'], 6, '0', STR_PAD_LEFT); ?>
                                                </div>
                                                <div class="order-date">
                                                    <i class="far fa-calendar"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?>
                                                </div>
                                            </div>
                                            <div class="order-body">
                                                <div class="order-status">
                                                    <span class="status-badge status-<?php echo $order['TrangThai']; ?>">
                                                        <?php 
                                                        $status_text = [
                                                            'pending' => 'Chờ xác nhận',
                                                            'confirmed' => 'Đã xác nhận',
                                                            'shipping' => 'Đang giao',
                                                            'completed' => 'Hoàn thành',
                                                            'cancelled' => 'Đã hủy'
                                                        ];
                                                        echo $status_text[$order['TrangThai']] ?? $order['TrangThai'];
                                                        ?>
                                                    </span>
                                                </div>
                                                <div class="order-total">
                                                    <?php echo number_format($order['TongTien']); ?>₫
                                                </div>
                                            </div>
                                            <div class="order-actions">
                                                <a href="<?php echo SITE_URL; ?>pages/user/order_detail.php?id=<?php echo $order['MaDonHang']; ?>" class="btn-view">
                                                    Xem chi tiết
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Bạn chưa có đơn hàng nào</p>
                                    <a href="<?php echo SITE_URL; ?>" class="btn-primary">Mua sắm ngay</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Edit Profile Tab -->
                    <div id="edit-profile" class="tab-content">
                        <div class="content-header">
                            <h1><i class="fas fa-user-edit"></i> Chỉnh sửa hồ sơ</h1>
                            <p>Cập nhật thông tin cá nhân của bạn</p>
                        </div>
                        
                        <form id="profileForm" class="profile-form" onsubmit="updateProfile(event)">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Tên đăng nhập</label>
                                    <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                                </div>
                                
                                <div class="form-group">
                                    <label><i class="fas fa-envelope"></i> Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><i class="fas fa-id-card"></i> Họ và tên</label>
                                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" placeholder="Nhập họ tên đầy đủ">
                                </div>
                                
                                <div class="form-group">
                                    <label><i class="fas fa-phone"></i> Số điện thoại</label>
                                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="0123456789">
                                </div>
                                
                                <div class="form-group full-width">
                                    <label><i class="fas fa-map-marker-alt"></i> Địa chỉ</label>
                                    <textarea name="address" rows="3" placeholder="Nhập địa chỉ chi tiết"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-save"></i> Lưu thay đổi
                                </button>
                                <button type="reset" class="btn-secondary">
                                    <i class="fas fa-undo"></i> Hủy bỏ
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Orders Tab -->
                    <div id="orders" class="tab-content">
                        <div class="content-header">
                            <h1><i class="fas fa-shopping-bag"></i> Đơn hàng của tôi</h1>
                            <p>Quản lý và theo dõi đơn hàng</p>
                        </div>
                        
                        <div class="order-filters">
                            <button class="filter-btn active" onclick="filterOrders('all')">
                                Tất cả (<?php echo $stats['total_orders'] ?? 0; ?>)
                            </button>
                            <button class="filter-btn" onclick="filterOrders('pending')">Chờ xác nhận (<?php echo $stats['pending_orders'] ?? 0; ?>)</button>
                            <button class="filter-btn" onclick="filterOrders('shipping')">
                                Đang giao (<?php echo $stats['shipping_orders'] ?? 0; ?>)
                            </button>
                            <button class="filter-btn" onclick="filterOrders('completed')">Hoàn thành (<?php echo $stats['completed_orders'] ?? 0; ?>)</button>
                        </div>
                        
                        <div id="ordersContainer">
                            <!-- Orders will be loaded here via AJAX -->
                            <div class="loading-state">
                                <i class="fas fa-spinner fa-spin"></i>
                                <p>Đang tải đơn hàng...</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Addresses Tab -->
                    <div id="addresses" class="tab-content">
                        <div class="content-header">
                            <h1><i class="fas fa-map-marker-alt"></i> Địa chỉ giao hàng</h1>
                            <p>Quản lý địa chỉ giao hàng của bạn</p>
                            <button class="btn-primary" onclick="showAddressModal()">
                                <i class="fas fa-plus"></i> Thêm địa chỉ mới</button>
                        </div>
                        
                        <div id="addressesContainer" class="address-grid">
                            <div class="loading-state">
                                <i class="fas fa-spinner fa-spin"></i>
                                <p>Đang tải đơn hàng...</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Security Tab -->
                    <div id="security" class="tab-content">
                        <div class="content-header">
                            <h1><i class="fas fa-shield-alt"></i> Bảo mật tài khoản</h1>
                            <p>Quản lý mật khẩu và bảo mật</p>
                        </div>
                        
                        <form id="passwordForm" class="profile-form" onsubmit="changePassword(event)">
                            <div class="security-info">
                                <i class="fas fa-info-circle"></i>
                                Để đảm bảo an toàn, vui lòng sử dụng mật khẩu mạnh có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường và số.</div>
                            
                            <div class="form-grid">
                                <div class="form-group full-width">
                                    <label><i class="fas fa-lock"></i> Mật khẩu hiện tại</label>
                                    <input type="password" name="current_password" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><i class="fas fa-key"></i> Mật khẩu mới</label>
                                    <input type="password" name="new_password" minlength="8" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><i class="fas fa-key"></i> Xác nhận mật khẩu mới</label>
                                    <input type="password" name="confirm_password" minlength="8" required>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-save"></i> Đổi mật khẩu
                                </button>
                            </div>
                        </form>
                        
                        <div class="security-section">
                            <h3><i class="fas fa-history"></i> Hoạt động gần đây</h3>
                            <div class="activity-list">
                                <div class="activity-item">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <div class="activity-info">
                                        <strong>Đăng nhập</strong>
                                        <span><?php echo $user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Chưa có dữ liệu'; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Address Modal -->
    <div id="addressModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="addressModalTitle">Thêm địa chỉ mới</h2>
                <button class="modal-close" onclick="closeAddressModal()">&times;</button>
            </div>
            <form id="addressForm" onsubmit="saveAddress(event)">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Họ và tên <span class="required">*</span></label>
                        <input type="text" id="address_full_name" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Số điện thoại <span class="required">*</span></label>
                        <input type="tel" id="address_phone" name="phone" required>
                    </div>
                    
                    <div class="form-group full-width">
                        <label><i class="fas fa-map-marker-alt"></i> Địa chỉ chi tiết <span class="required">*</span></label>
                        <input type="text" id="address_line" name="address_line" placeholder="Số nhà, tên đường..." required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-building"></i> Phường/Xã</label>
                        <input type="text" id="address_ward" name="ward" placeholder="Nhập phường/xã">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-city"></i> Quận/Huyện</label>
                        <input type="text" id="address_district" name="district" placeholder="Nhập quận/huyện">
                    </div>
                    
                    <div class="form-group full-width">
                        <label><i class="fas fa-map"></i> Tỉnh/Thành phố <span class="required">*</span></label>
                        <input type="text" id="address_city" name="city" placeholder="Nhập tỉnh/thành phố" required>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="checkbox-label">
                            <input type="checkbox" id="address_is_default" name="is_default">
                            <span>Đặt làm địa chỉ mặc định</span>
                        </label>
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Lưu địa chỉ
                    </button>
                    <button type="button" class="btn-secondary" onclick="closeAddressModal()">
                        <i class="fas fa-times"></i> Hủy
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.profile-page {\r\n    min-height: calc(100vh - 500px);\r\n}

.profile-container {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 30px;
    align-items: start;
}

/* Sidebar */
.profile-sidebar {
    position: sticky;
    top: 20px;
}

.user-card {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.6));
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-bottom: 20px;
}

.avatar-container {
    position: relative;
    width: 140px;
    height: 140px;
    margin: 0 auto 20px;
}

.user-avatar {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid rgba(124, 58, 237, 0.5);
    box-shadow: 0 0 30px rgba(124, 58, 237, 0.6);
}

.avatar-upload-btn {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border: 3px solid var(--galaxy-dark);
    color: white;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar-upload-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(236, 72, 153, 0.8);
}

.user-name {
    color: white;
    font-size: 24px;
    margin-bottom: 8px;
}

.user-email {
    color: var(--text-muted);
    font-size: 14px;
    margin-bottom: 15px;
}

.user-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    color: white;
}

.profile-menu {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.6));
    border-radius: 15px;
    overflow: hidden;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s;
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
    position: relative;
}

.menu-item:last-child {
    border-bottom: none;
}

.menu-item:hover {
    background: rgba(124, 58, 237, 0.2);
    color: white;
    padding-left: 25px;
}

.menu-item.active {
    background: rgba(124, 58, 237, 0.4);
    color: white;
    border-left: 4px solid var(--primary-purple);
}

.menu-item i {
    width: 20px;
    text-align: center;
    font-size: 18px;
}

.badge-notify {
    margin-left: auto;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 700;
}

.admin-link {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.3), rgba(236, 72, 153, 0.3));
}

/* Main Content */
.profile-content {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 20px;
    padding: 40px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    min-height: 600px;
}

.content-header {
    margin-bottom: 35px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.content-header h1 {
    color: white;
    font-size: 32px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.content-header p {
    color: var(--text-muted);
    font-size: 16px;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
    animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
    border-color: var(--primary-purple);
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: white;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
}

.stat-info h3 {
    color: white;
    font-size: 28px;
    margin-bottom: 5px;
}

.stat-info p {
    color: var(--text-muted);
    font-size: 14px;
}

/* Section Box */
.section-box {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.4), rgba(91, 33, 182, 0.2));
    border-radius: 15px;
    padding: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.coupon-section .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.coupon-summary {
    display: flex;
    gap: 12px;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.7);
}

.coupon-grid {
    margin-top: 20px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 16px;
}

.coupon-item {
    padding: 16px;
    border-radius: 14px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    background: rgba(30, 27, 75, 0.55);
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.coupon-item.coupon-disabled {
    opacity: 0.6;
}

.coupon-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.coupon-type {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.7);
}

.coupon-badge {
    font-size: 12px;
    font-weight: 600;
    color: #fff;
    padding: 4px 10px;
    border-radius: 999px;
    background: linear-gradient(135deg, #7c3aed, #ec4899);
}

.coupon-title {
    font-size: 15px;
    color: white;
    margin: 0;
}

.coupon-meta,
.coupon-expire {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.7);
}

.coupon-status {
    font-size: 12px;
    font-weight: 600;
    color: #f59e0b;
}

.section-box h2 {
    color: white;
    font-size: 24px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Orders List */
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.order-item {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 12px;
    padding: 20px;
    border: 2px solid rgba(124, 58, 237, 0.2);
    transition: all 0.3s;
}

.order-item:hover {
    border-color: var(--primary-purple);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.3);
}

.order-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
}

.order-id {
    color: var(--primary-purple);
    font-weight: 700;
    font-size: 16px;
}

.order-date {
    color: var(--text-muted);
    font-size: 14px;
}

.order-body {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.status-pending {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.status-confirmed {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.status-shipping {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    color: white;
}

.status-completed {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.status-cancelled {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.order-total {
    color: white;
    font-size: 20px;
    font-weight: 700;
}

.order-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn-view {
    padding: 10px 20px;
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-view:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(124, 58, 237, 0.5);
}

/* Form */
.profile-form {
    max-width: 800px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    margin-bottom: 30px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    color: white;
    font-weight: 600;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-group input,
.form-group textarea {
    background: rgba(30, 27, 75, 0.6);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 10px;
    padding: 12px 16px;
    color: white;
    font-size: 15px;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-purple);
    box-shadow: 0 0 15px rgba(124, 58, 237, 0.4);
}

.form-group input:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.form-actions {
    display: flex;
    gap: 15px;
}

.btn-primary,
.btn-secondary {
    padding: 14px 30px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.6);
}

.btn-secondary {
    background: transparent;
    color: rgba(255, 255, 255, 0.8);
    border: 2px solid rgba(124, 58, 237, 0.5);
}

.btn-secondary:hover {
    border-color: var(--primary-purple);
    color: white;
}

/* Order Filters */
.order-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 10px 20px;
    background: rgba(30, 27, 75, 0.6);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 10px;
    color: rgba(255, 255, 255, 0.8);
    cursor: pointer;
    transition: all 0.3s;
    font-weight: 600;
}

.filter-btn:hover,
.filter-btn.active {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border-color: var(--primary-purple);
    color: white;
}

/* Address Grid */
.address-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.address-card {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    padding: 25px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    position: relative;
    transition: all 0.3s;
}

.address-card:hover {
    border-color: var(--primary-purple);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.3);
}

.address-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
}

.address-card h3 {
    color: white;
    margin-bottom: 15px;
    font-size: 18px;
}

.address-phone,
.address-detail {
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 10px;
    display: flex;
    align-items: start;
    gap: 10px;
    font-size: 14px;
}

.address-actions {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(124, 58, 237, 0.2);
    display: flex;
    gap: 10px;
}

.btn-edit {
    padding: 8px 16px;
    background: rgba(124, 58, 237, 0.3);
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    transition: all 0.3s;
    font-weight: 600;
}

.btn-edit:hover {
    background: var(--primary-purple);
}

.add-new {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 15px;
    cursor: pointer;
    border-style: dashed;
}

.add-new:hover {
    background: rgba(124, 58, 237, 0.2);
}

.add-new i {
    font-size: 48px;
    color: var(--primary-purple);
}

.add-new p {
    color: rgba(255, 255, 255, 0.8);
    font-weight: 600;
}

/* Security */
.security-info {
    background: rgba(59, 130, 246, 0.2);
    padding: 15px 20px;
    border-radius: 10px;
    color: #93c5fd;
    margin-bottom: 30px;
    display: flex;
    align-items: start;
    gap: 12px;
    font-size: 14px;
    line-height: 1.6;
}

.security-section {
    margin-top: 40px;
    padding-top: 30px;
    border-top: 2px solid rgba(124, 58, 237, 0.3);
}

.security-section h3 {
    color: white;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.activity-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: rgba(30, 27, 75, 0.4);
    border-radius: 10px;
    border: 1px solid rgba(124, 58, 237, 0.2);
}

.activity-item i {
    font-size: 24px;
    color: var(--primary-purple);
}

.activity-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.activity-info strong {
    color: white;
}

.activity-info span {
    color: var(--text-muted);
    font-size: 13px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 80px;
    color: var(--text-muted);
    margin-bottom: 20px;
}

.empty-state p {
    color: var(--text-muted);
    font-size: 18px;
    margin-bottom: 25px;
}

.loading-state {
    text-align: center;
    padding: 60px 20px;
}

.loading-state i {
    font-size: 48px;
    color: var(--primary-purple);
    margin-bottom: 15px;
}

.loading-state p {
    color: var(--text-muted);
}

/* Responsive */
@media (max-width: 1024px) {
    .profile-container {
        grid-template-columns: 1fr;
    }
    
    .profile-sidebar {
        position: static;
    }
}

/* Address Cards */
.address-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.address-card {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 15px;
    padding: 25px;
    position: relative;
    transition: all 0.3s;
}

.address-card:hover {
    border-color: var(--primary-purple);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
    transform: translateY(-2px);
}

.address-card.default {
    border-color: #f59e0b;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(217, 119, 6, 0.2));
}

.address-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.address-card h3 {
    color: white;
    font-size: 18px;
    margin-bottom: 12px;
}

.address-phone,
.address-detail {
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
    margin-bottom: 10px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.address-phone i,
.address-detail i {
    color: var(--gold);
    margin-top: 3px;
}

.address-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.address-actions button {
    padding: 8px 15px;
    border-radius: 8px;
    border: none;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-edit {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.btn-edit:hover {
    box-shadow: 0 3px 15px rgba(59, 130, 246, 0.5);
}

.btn-default {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.btn-default:hover {
    box-shadow: 0 3px 15px rgba(16, 185, 129, 0.5);
}

.btn-delete {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.btn-delete:hover {
    box-shadow: 0 3px 15px rgba(239, 68, 68, 0.5);
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(10px);
    overflow-y: auto;
}

.modal-content {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.98), rgba(91, 33, 182, 0.95));
    margin: 50px auto;
    padding: 0;
    border: 2px solid rgba(124, 58, 237, 0.5);
    border-radius: 20px;
    width: 90%;
    max-width: 600px;
    box-shadow: 0 20px 60px rgba(124, 58, 237, 0.5);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 30px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.modal-header h2 {
    color: white;
    font-size: 24px;
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    color: white;
    font-size: 32px;
    cursor: pointer;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s;
}

.modal-close:hover {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
}

.modal-content form {
    padding: 30px;
}

.modal-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255, 255, 255, 0.9);
    cursor: pointer;
}

.checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.required {
    color: #ef4444;
}

.content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.content-header .btn-primary {
    margin-left: auto;
}

@media (max-width: 768px) {
    .profile-content {
        padding: 25px;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .content-header h1 {
        font-size: 24px;
    }
}
</style>

<script>
function switchTab(event, tabId) {
    event.preventDefault();
    
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Remove active from all menu items
    document.querySelectorAll('.menu-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(tabId).classList.add('active');
    
    // Add active to clicked menu item
    event.currentTarget.classList.add('active');
    
    // Scroll to top of page (header is fixed, body has padding-top)
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    // Load orders if orders tab
    if (tabId === 'orders') {
        loadOrders('all');
    }
    
    // Load addresses if addresses tab
    if (tabId === 'addresses') {
        loadAddresses();
    }
}

function uploadAvatar(input) {
    if (input.files && input.files[0]) {
        const formData = new FormData();
        formData.append('avatar', input.files[0]);
        
        fetch('<?php echo SITE_URL; ?>api/update_profile.php?action=avatar', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                playProfileSuccessSound();
                document.querySelector('.user-avatar').src = '<?php echo SITE_URL; ?>assets/images/avatars/' + data.avatar;
                showNotification('success', 'Cáº­p nháº­t avatar thÃ nh cÃ´ng!');
            } else {
                showNotification('error', data.message || 'CÃ³ lá»—i xáº£y ra');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Có lỗi xảy ra khi upload avatar');
        });
    }
}

function updateProfile(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('<?php echo SITE_URL; ?>api/update_profile.php?action=info', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            playProfileSuccessSound();
            showNotification('success', 'Cáº­p nháº­t thÃ´ng tin thÃ nh cÃ´ng!');
            // Update user name in sidebar
            if (formData.get('full_name')) {
                document.querySelector('.user-name').textContent = formData.get('full_name');
            }
        } else {
            playProfileErrorSound();
            showNotification('error', data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        playProfileErrorSound();
        showNotification('error', 'Có lỗi xảy ra khi cập nhật thông tin');
    });
}

function changePassword(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    if (formData.get('new_password') !== formData.get('confirm_password')) {
        playProfileErrorSound();
        showNotification('error', 'Mật khẩu xác nhận không khớp!');
        return;
    }
    
    fetch('<?php echo SITE_URL; ?>api/update_profile.php?action=password', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            playProfileSuccessSound();
            showNotification('success', 'Äá»•i máº­t kháº©u thÃ nh cÃ´ng!');
            event.target.reset();
        } else {
            showNotification('error', data.message || 'CÃ³ lá»—i xáº£y ra');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'CÃ³ lá»—i xáº£y ra khi ₫á»•i máº­t kháº©u');
    });
}

function loadOrders(status) {
    const container = document.getElementById('ordersContainer');
    container.innerHTML = '<div class="loading-state"><i class="fas fa-spinner fa-spin"></i><p>Đang tải đơn hàng...</p></div>';
    
    fetch(`<?php echo SITE_URL; ?>api/get_orders.php?status=${status}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.orders.length > 0) {
                container.innerHTML = '<div class="orders-list">' + data.orders.map(order => `
                    <div class="order-item">
                        <div class="order-header">
                            <div class="order-id"><i class="fas fa-hashtag"></i> ${String(order.MaDonHang).padStart(6, '0')}</div>
                            <div class="order-date"><i class="far fa-calendar"></i> ${formatDate(order.NgayDat)}</div>
                        </div>
                        <div class="order-body">
                            <div class="order-status">
                                <span class="status-badge status-${order.TrangThai}">${getStatusText(order.TrangThai)}</span>
                            </div>
                            <div class="order-total">${formatMoney(order.TongTien)}₫</div>
                        </div>
                        <div class="order-actions">
                            <a href="order_detail.php?id=${order.MaDonHang}" class="btn-view">Xem chi tiết</a>
                        </div>
                    </div>
                `).join('') + '</div>';
            } else {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>Không có đơn hàng nào</p></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Có lỗi xảy ra khi tải đơn hàng</p></div>';
        });
}

function filterOrders(status) {
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    loadOrders(status);
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('vi-VN') + ' ' + date.toLocaleTimeString('vi-VN', {hour: '2-digit', minute: '2-digit'});
}

function formatMoney(amount) {
    return new Intl.NumberFormat('vi-VN').format(amount);
}

function getStatusText(status) {
    const texts = {
        'pending': 'Chờ xác nhận',
        'confirmed': 'Đã xác nhận',
        'shipping': 'Đang giao',
        'completed': 'Hoàn thành',
        'cancelled': 'Đã hủy'
    };
    return texts[status] || status;
}

// Quáº£n lÃ½ ₫á»‹a chá»‰
let currentEditAddressId = null;

function loadAddresses() {
    const container = document.getElementById('addressesContainer');
    container.innerHTML = '<div class="loading-state"><i class="fas fa-spinner fa-spin"></i><p>Đang tải địa chỉ...</p></div>';
    
    fetch('<?php echo SITE_URL; ?>api/addresses.php?action=get_all')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.addresses.length > 0) {
                container.innerHTML = data.addresses.map(addr => `
                    <div class="address-card ${addr.is_default == 1 ? 'default' : ''}">
                        ${addr.is_default == 1 ? '<div class="address-badge">Máº·c ₫á»‹nh</div>' : ''}
                        <h3>${addr.full_name}</h3>
                        <p class="address-phone">
                            <i class="fas fa-phone"></i> ${addr.phone}
                        </p>
                        <p class="address-detail">
                            <i class="fas fa-map-marker-alt"></i> 
                            ${addr.address_line}${addr.ward ? ', ' + addr.ward : ''}${addr.district ? ', ' + addr.district : ''}, ${addr.city}
                        </p>
                        <div class="address-actions">
                            <button class="btn-edit" onclick="editAddress(${addr.id})">
                                <i class="fas fa-edit"></i> Sửa
                            </button>
                            ${addr.is_default != 1 ? `
                                <button class="btn-default" onclick="setDefaultAddress(${addr.id})">
                                    <i class="fas fa-check"></i> Äáº·t máº·c ₫á»‹nh
                                </button>
                            ` : ''}
                            <button class="btn-delete" onclick="deleteAddress(${addr.id})">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-map-marker-alt"></i><p>Chưa có địa chỉ nào. Thêm địa chỉ đầu tiên của bạn!</p></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Có lỗi xảy ra khi tải địa chỉ</p></div>';
        });
}

function showAddressModal(addressId = null) {
    currentEditAddressId = addressId;
    
    if (addressId) {
        // Load ₫á»‹a chá»‰ ₫á»ƒ edit
        fetch(`<?php echo SITE_URL; ?>api/addresses.php?action=get_all`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const addr = data.addresses.find(a => a.id == addressId);
                    if (addr) {
                        document.getElementById('address_full_name').value = addr.full_name;
                        document.getElementById('address_phone').value = addr.phone;
                        document.getElementById('address_line').value = addr.address_line;
                        document.getElementById('address_ward').value = addr.ward || '';
                        document.getElementById('address_district').value = addr.district || '';
                        document.getElementById('address_city').value = addr.city;
                        document.getElementById('address_is_default').checked = addr.is_default == 1;
                        document.getElementById('addressModalTitle').textContent = 'Sửa địa chỉ';
                    }
                }
            });
    } else {
        // Reset form for add new
        document.getElementById('addressForm').reset();
        document.getElementById('addressModalTitle').textContent = 'Thêm địa chỉ mới';
    }
    
    document.getElementById('addressModal').style.display = 'block';
}

function closeAddressModal() {
    document.getElementById('addressModal').style.display = 'none';
    currentEditAddressId = null;
}

function saveAddress(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const action = currentEditAddressId ? 'update' : 'add';
    
    if (currentEditAddressId) {
        formData.append('address_id', currentEditAddressId);
    }
    formData.append('action', action);
    
    fetch('<?php echo SITE_URL; ?>api/addresses.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            playProfileSuccessSound();
            showNotification('success', data.message);
            closeAddressModal();
            loadAddresses();
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
    });
}

function editAddress(addressId) {
    showAddressModal(addressId);
}

function deleteAddress(addressId) {
    if (!confirm('Bạn có chắc muốn xóa địa chỉ này?')) return;
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('address_id', addressId);
    
    fetch('<?php echo SITE_URL; ?>api/addresses.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            playProfileSuccessSound();
            showNotification('success', data.message);
            loadAddresses();
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
    });
}

function setDefaultAddress(addressId) {
    const formData = new FormData();
    formData.append('action', 'set_default');
    formData.append('address_id', addressId);
    
    fetch('<?php echo SITE_URL; ?>api/addresses.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            playProfileSuccessSound();
            showNotification('success', data.message);
            loadAddresses();
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Có lỗi xảy ra. Vui lòng thử lại!');
    });
}

function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `cart-notification ${type}`;
    notification.innerHTML = `
        <div class="notification-header">
            <i class="notification-icon fas fa-${type === "success" ? "check-circle" : "exclamation-circle"}"></i>
            <span>${type === "success" ? "Th\u00e0nh c\u00f4ng" : "L\u1ed7i"}</span>
        </div>
        <div class="notification-body">${message}</div>
        <button class="notification-close" onclick="this.parentElement.remove()">\u0110\u00f3ng</button>
    `;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.classList.add('show');
    }, 100);

    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ============================================
// NOTIFICATION SOUNDS
// ============================================
const profileSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
profileSuccessSound.volume = 0.5;

const profileErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
profileErrorSound.volume = 0.5;

function playProfileSuccessSound() {
    try {
        profileSuccessSound.currentTime = 0;
        profileSuccessSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

function playProfileErrorSound() {
    try {
        profileErrorSound.currentTime = 0;
        profileErrorSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

</script>






































