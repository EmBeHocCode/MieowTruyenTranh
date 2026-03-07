<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

if (!isAdmin()) {
    redirect('auth/login.php');
}

$db = new Database();
$conn = $db->connect();

// Save settings
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_settings') {
    $is_enabled = isset($_POST['welcome_coupon_enabled']) ? 1 : 0;
    $coupon_type = $_POST['welcome_coupon_type'] ?? 'product';
    $discount_type = $_POST['welcome_coupon_discount_type'] ?? 'percentage';
    $discount_value = (float)($_POST['welcome_coupon_discount_value'] ?? 10);
    $min_order_value = (float)($_POST['welcome_coupon_min_order'] ?? 100000);
    $validity_days = (int)($_POST['welcome_coupon_validity_days'] ?? 30);
    
    // Check if record exists
    $stmt = $conn->query("SELECT COUNT(*) FROM coupon_newauto");
    $exists = (int)$stmt->fetchColumn() > 0;
    
    if ($exists) {
        // Update existing record
        $stmt = $conn->prepare("
            UPDATE coupon_newauto 
            SET is_enabled = ?, coupon_type = ?, discount_type = ?, 
                discount_value = ?, min_order_value = ?, validity_days = ?, updated_at = NOW()
            WHERE id = 1
        ");
        $stmt->execute([$is_enabled, $coupon_type, $discount_type, $discount_value, $min_order_value, $validity_days]);
    } else {
        // Insert new record
        $stmt = $conn->prepare("
            INSERT INTO coupon_newauto (is_enabled, coupon_type, discount_type, discount_value, min_order_value, validity_days)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$is_enabled, $coupon_type, $discount_type, $discount_value, $min_order_value, $validity_days]);
    }
    
    setFlashMessage('success', 'Cài đặt đã được lưu thành công!');
    redirect('admin/welcome_coupon_settings.php');
}

// Load current settings from coupon_newauto table
$settings = [
    'welcome_coupon_enabled' => 1,
    'welcome_coupon_discount_type' => 'percentage',
    'welcome_coupon_discount_value' => 10,
    'welcome_coupon_min_order' => 100000,
    'welcome_coupon_validity_days' => 30,
    'welcome_coupon_type' => 'product'
];

// Try to load from database
try {
    $stmt = $conn->query("SELECT * FROM coupon_newauto ORDER BY id DESC LIMIT 1");
    $row = $stmt->fetch();
    
    if ($row) {
        $settings = [
            'welcome_coupon_enabled' => (int)$row['is_enabled'],
            'welcome_coupon_discount_type' => $row['discount_type'],
            'welcome_coupon_discount_value' => (float)$row['discount_value'],
            'welcome_coupon_min_order' => (float)$row['min_order_value'],
            'welcome_coupon_validity_days' => (int)$row['validity_days'],
            'welcome_coupon_type' => $row['coupon_type']
        ];
    }
} catch (PDOException $e) {
    // Use default settings if table doesn't exist
}

// Get statistics
$stats = [
    'total_users' => 0,
    'users_with_coupon' => 0,
    'unused_coupons' => 0,
    'used_coupons' => 0,
    'total_discount_given' => 0
];

$stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
$stats['total_users'] = (int)$stmt->fetchColumn();

$stmt = $conn->query("
    SELECT COUNT(DISTINCT uc.user_id) as count
    FROM user_coupons uc
    JOIN discount_coupons dc ON uc.coupon_id = dc.id
    WHERE dc.title LIKE 'WELCOME%'
");
$stats['users_with_coupon'] = (int)$stmt->fetchColumn();

$stmt = $conn->query("
    SELECT 
        SUM(CASE WHEN uc.status = 'unused' THEN 1 ELSE 0 END) as unused,
        SUM(CASE WHEN uc.status = 'used' THEN 1 ELSE 0 END) as used,
        SUM(CASE WHEN uc.status = 'used' THEN uc.discount_amount ELSE 0 END) as total_discount
    FROM user_coupons uc
    JOIN discount_coupons dc ON uc.coupon_id = dc.id
    WHERE dc.title LIKE 'WELCOME%'
");
$statsRow = $stmt->fetch();
$stats['unused_coupons'] = (int)($statsRow['unused'] ?? 0);
$stats['used_coupons'] = (int)($statsRow['used'] ?? 0);
$stats['total_discount_given'] = (float)($statsRow['total_discount'] ?? 0);

// Recent welcome coupons
$recentCoupons = $conn->query("
    SELECT 
        dc.id,
        dc.title as coupon_code,
        dc.discount_type,
        dc.discount_value,
        dc.start_date,
        dc.end_date,
        u.username,
        u.email,
        uc.status,
        uc.assigned_at,
        uc.used_at,
        uc.discount_amount
    FROM discount_coupons dc
    JOIN user_coupons uc ON dc.id = uc.coupon_id
    JOIN users u ON uc.user_id = u.id
    WHERE dc.title LIKE 'WELCOME%'
    ORDER BY uc.assigned_at DESC
    LIMIT 20
")->fetchAll();

adminLayoutStart('Cài đặt Mã Giảm Giá Chào Mừng');
?>

<div class="page-header">
    <h1><i class="fas fa-gift"></i> Cài đặt Mã Giảm Giá Chào Mừng</h1>
    <p>Cấu hình tự động tặng mã giảm giá cho thành viên mới</p>
</div>

<?php
$flash = getFlashMessage();
if ($flash):
?>
    <div class="alert alert-<?php echo $flash['type']; ?>">
        <?php echo $flash['message']; ?>
    </div>
<?php endif; ?>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?php echo number_format($stats['total_users']); ?></div>
            <div class="stat-label">Tổng khách hàng</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
            <i class="fas fa-ticket-alt"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?php echo number_format($stats['users_with_coupon']); ?></div>
            <div class="stat-label">Đã nhận mã</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?php echo number_format($stats['unused_coupons']); ?></div>
            <div class="stat-label">Chưa sử dụng</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?php echo number_format($stats['used_coupons']); ?></div>
            <div class="stat-label">Đã sử dụng</div>
        </div>
    </div>
    
    <div class="stat-card stat-card-wide">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ec4899, #db2777);">
            <i class="fas fa-coins"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?php echo number_format($stats['total_discount_given'], 0, ',', '.'); ?> ₫</div>
            <div class="stat-label">Tổng giảm giá đã áp dụng</div>
        </div>
    </div>
</div>

<!-- Settings Form -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-cog"></i> Cấu hình mã giảm giá chào mừng</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="action" value="save_settings">
            
            <div class="form-group">
                <label class="switch-label">
                    <input type="checkbox" name="welcome_coupon_enabled" <?php echo $settings['welcome_coupon_enabled'] ? 'checked' : ''; ?>>
                    <span class="switch-slider"></span>
                    <span class="switch-text">Bật tự động tạo mã giảm giá cho thành viên mới</span>
                </label>
                <small class="form-text">Khi bật, mỗi tài khoản mới đăng ký sẽ tự động nhận một mã giảm giá riêng</small>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Loại phiếu <span class="required">*</span></label>
                        <select name="welcome_coupon_type" class="form-control" required>
                            <option value="product" <?php echo $settings['welcome_coupon_type'] === 'product' ? 'selected' : ''; ?>>
                                Giảm giá sản phẩm
                            </option>
                            <option value="shipping" <?php echo $settings['welcome_coupon_type'] === 'shipping' ? 'selected' : ''; ?>>
                                Giảm phí vận chuyển
                            </option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Loại giảm giá <span class="required">*</span></label>
                        <select name="welcome_coupon_discount_type" class="form-control" required>
                            <option value="percentage" <?php echo $settings['welcome_coupon_discount_type'] === 'percentage' ? 'selected' : ''; ?>>
                                Phần trăm (%)
                            </option>
                            <option value="fixed" <?php echo $settings['welcome_coupon_discount_type'] === 'fixed' ? 'selected' : ''; ?>>
                                Số tiền cố định (VND)
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Giá trị giảm <span class="required">*</span></label>
                        <input type="number" name="welcome_coupon_discount_value" 
                               class="form-control" 
                               value="<?php echo $settings['welcome_coupon_discount_value']; ?>" 
                               min="1" step="0.01" required>
                        <small class="form-text">Nhập % hoặc số tiền tùy loại giảm giá</small>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Giá trị đơn hàng tối thiểu</label>
                        <input type="number" name="welcome_coupon_min_order" 
                               class="form-control" 
                               value="<?php echo $settings['welcome_coupon_min_order']; ?>" 
                               min="0" step="1000">
                        <small class="form-text">VND (0 = không giới hạn)</small>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Thời hạn sử dụng <span class="required">*</span></label>
                        <input type="number" name="welcome_coupon_validity_days" 
                               class="form-control" 
                               value="<?php echo $settings['welcome_coupon_validity_days']; ?>" 
                               min="1" required>
                        <small class="form-text">Số ngày kể từ ngày đăng ký</small>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Lưu cài đặt
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Recent Coupons -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history"></i> Mã giảm giá chào mừng gần đây</h3>
    </div>
    <div class="card-body">
        <?php if (empty($recentCoupons)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Chưa có mã giảm giá chào mừng nào được tạo</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã coupon</th>
                            <th>Người dùng</th>
                            <th>Giá trị</th>
                            <th>Ngày tặng</th>
                            <th>Trạng thái</th>
                            <th>Đã giảm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentCoupons as $coupon): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($coupon['coupon_code']); ?></strong>
                                </td>
                                <td>
                                    <div><?php echo htmlspecialchars($coupon['username']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($coupon['email']); ?></small>
                                </td>
                                <td>
                                    <?php 
                                    if ($coupon['discount_type'] === 'percentage') {
                                        echo $coupon['discount_value'] . '%';
                                    } else {
                                        echo number_format($coupon['discount_value'], 0, ',', '.') . ' ₫';
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($coupon['assigned_at'])); ?></td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'unused' => 'warning',
                                        'used' => 'success',
                                        'expired' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'unused' => 'Chưa dùng',
                                        'used' => 'Đã dùng',
                                        'expired' => 'Hết hạn'
                                    ];
                                    $color = $statusColors[$coupon['status']] ?? 'secondary';
                                    $label = $statusLabels[$coupon['status']] ?? $coupon['status'];
                                    ?>
                                    <span class="badge badge-<?php echo $color; ?>"><?php echo $label; ?></span>
                                </td>
                                <td>
                                    <?php 
                                    if ($coupon['status'] === 'used' && $coupon['discount_amount'] > 0) {
                                        echo number_format($coupon['discount_amount'], 0, ',', '.') . ' ₫';
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.95) 0%, rgba(91, 33, 182, 0.95) 100%);
    border-radius: 15px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.2);
}

.stat-card-wide {
    grid-column: span 2;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
}

.stat-info {
    flex: 1;
}

.stat-value {
    font-size: 28px;
    font-weight: bold;
    color: white;
    margin-bottom: 5px;
}

.stat-label {
    color: #9ca3af;
    font-size: 14px;
}

.switch-label {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    font-weight: 500;
}

.switch-slider {
    position: relative;
    width: 50px;
    height: 26px;
    background: #4b5563;
    border-radius: 34px;
    transition: 0.3s;
}

.switch-label input[type="checkbox"] {
    display: none;
}

.switch-label input[type="checkbox"]:checked + .switch-slider {
    background: linear-gradient(135deg, #7c3aed, #ec4899);
}

.switch-slider::before {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    left: 3px;
    top: 3px;
    background: white;
    border-radius: 50%;
    transition: 0.3s;
}

.switch-label input[type="checkbox"]:checked + .switch-slider::before {
    transform: translateX(24px);
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #9ca3af;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .stat-card-wide {
        grid-column: span 1;
    }
}
</style>

<?php adminLayoutEnd(); ?>
