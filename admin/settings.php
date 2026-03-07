<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

// Set timeout để tránh Cloudflare 522
set_time_limit(30);
ini_set('max_execution_time', 30);

// Kết nối database
$db = new Database();
$conn = $db->connect();

// Xử lý khi submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    try {
        // Cập nhật từng setting
        $settings = [
            'site_name' => $_POST['site_name'] ?? '',
            'site_description' => $_POST['site_description'] ?? '',
            'site_keywords' => $_POST['site_keywords'] ?? '',
            'contact_email' => $_POST['contact_email'] ?? '',
            'contact_email_secondary' => $_POST['contact_email_secondary'] ?? '',
            'contact_hotline' => $_POST['contact_hotline'] ?? '',
            'contact_mobile' => $_POST['contact_mobile'] ?? '',
            'contact_address' => $_POST['contact_address'] ?? '',
            'working_hours_weekday' => $_POST['working_hours_weekday'] ?? '',
            'working_hours_weekend' => $_POST['working_hours_weekend'] ?? '',
            'facebook_url' => $_POST['facebook_url'] ?? '',
            'instagram_url' => $_POST['instagram_url'] ?? '',
            'tiktok_url' => $_POST['tiktok_url'] ?? '',
            'youtube_url' => $_POST['youtube_url'] ?? '',
            'default_shipping_partner' => $_POST['default_shipping_partner'] ?? '',
            'shipping_fee' => $_POST['shipping_fee'] ?? 0,
            'free_shipping_threshold' => $_POST['free_shipping_threshold'] ?? 0,
            'enable_cart' => isset($_POST['enable_cart']) ? 1 : 0,
            'maintenance_mode' => isset($_POST['maintenance_mode']) ? 1 : 0
        ];

        $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
        
        foreach ($settings as $key => $value) {
            $stmt->execute([$value, $key]);
        }

        setFlashMessage('Cập nhật cài đặt thành công!', 'success');
        redirect('admin/settings.php');
    } catch (Exception $e) {
        setFlashMessage('Có lỗi xảy ra: ' . $e->getMessage(), 'error');
    }
}

// Lấy tất cả settings với timeout protection
try {
    $stmt = $conn->prepare("SELECT * FROM site_settings ORDER BY id LIMIT 100");
    $stmt->execute();
    $all_settings = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Settings query error: " . $e->getMessage());
    $all_settings = [];
}
$settings = [];
foreach ($all_settings as $setting) {
    $settings[$setting['setting_key']] = $setting['setting_value'];
}

// Lấy danh sách đối tác vận chuyển
try {
    $stmt = $conn->prepare("SELECT * FROM shipping_partners WHERE is_active = 1 ORDER BY display_order LIMIT 50");
    $stmt->execute();
    $shipping_partners = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Shipping partners query error: " . $e->getMessage());
    $shipping_partners = [];
}

// Bắt đầu nội dung trang
startAdminLayout();
?>

<style>
.settings-section {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 1.5rem;
    border: 2px solid rgba(124, 58, 237, 0.3);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.settings-section h3 {
    color: #fbbf24;
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.settings-section h3 i {
    font-size: 1.1rem;
}

.form-label {
    color: #e2e8f0;
    font-weight: 500;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.form-control,
.form-select {
    background: rgba(15, 10, 31, 0.6);
    border: 1px solid rgba(124, 58, 237, 0.3);
    color: #e2e8f0;
    padding: 0.625rem 0.875rem;
    border-radius: 8px;
    transition: all 0.2s;
}

.form-control:focus,
.form-select:focus {
    background: rgba(15, 10, 31, 0.8);
    border-color: #7c3aed;
    color: #fff;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
}

.form-control::placeholder {
    color: #94a3b8;
}

textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

.form-check {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: rgba(15, 10, 31, 0.4);
    border-radius: 10px;
    border: 1px solid rgba(124, 58, 237, 0.2);
    margin-bottom: 0.75rem;
    transition: all 0.2s;
}

.form-check:hover {
    border-color: rgba(124, 58, 237, 0.4);
    background: rgba(15, 10, 31, 0.6);
}

.form-check-input {
    width: 20px;
    height: 20px;
    margin-right: 10px;
    cursor: pointer;
    border: 2px solid rgba(124, 58, 237, 0.5);
    background: rgba(15, 10, 31, 0.6);
}

.form-check-input:checked {
    background-color: #7c3aed;
    border-color: #7c3aed;
}

.form-check-label {
    color: #e2e8f0;
    font-weight: 500;
    cursor: pointer;
    flex: 1;
}

.form-text {
    color: #94a3b8;
    font-size: 0.8rem;
    margin-top: 0.25rem;
}

.btn-save {
    background: linear-gradient(135deg, #7c3aed, #a855f7);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(124, 58, 237, 0.6);
    background: linear-gradient(135deg, #6d28d9, #9333ea);
}

.btn-cancel {
    background: rgba(100, 116, 139, 0.3);
    border: 1px solid rgba(100, 116, 139, 0.5);
    color: #e2e8f0;
    padding: 0.75rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-cancel:hover {
    background: rgba(100, 116, 139, 0.5);
    border-color: rgba(100, 116, 139, 0.7);
    color: #fff;
}

.alert-warning {
    background: linear-gradient(135deg, rgba(251, 191, 36, 0.2), rgba(245, 158, 11, 0.2));
    border: 1px solid rgba(251, 191, 36, 0.4);
    color: #fef3c7;
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
}

.alert-warning i {
    color: #fbbf24;
    margin-right: 8px;
}

.shipping-note {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.3);
    padding: 0.875rem;
    border-radius: 8px;
    color: #bfdbfe;
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

select option {
    background: #1e1b4b;
    color: #e2e8f0;
}
</style>

<?php 
$flashMsg = getFlashMessage();
if ($flashMsg): 
?>
    <div class="alert alert-<?php echo $flashMsg['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php echo $flashMsg['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <!-- Thông tin chung -->
    <div class="settings-section">
        <h3><i class="fas fa-info-circle"></i> Thông tin chung</h3>
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Tên website</label>
                <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Mô tả website</label>
                <textarea name="site_description" class="form-control" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label">Từ khóa SEO</label>
                <input type="text" name="site_keywords" class="form-control" value="<?php echo htmlspecialchars($settings['site_keywords'] ?? ''); ?>" placeholder="truyện tranh, manga, comic, sách">
                <small class="form-text">Cách nhau bởi dấu phấy</small>
            </div>
        </div>
    </div>

    <!-- Logo -->
    <div class="settings-section">
        <h3><i class="fas fa-image"></i> Logo</h3>
        <button type="button" class="btn btn-outline-light">
            <i class="fas fa-upload"></i> Upload logo mới
        </button>
        <small class="form-text d-block mt-2">Chức năng upload logo sẽ được bổ sung sau</small>
    </div>

    <!-- Thông tin liên hệ -->
    <div class="settings-section">
        <h3><i class="fas fa-phone"></i> Thông tin liên hệ</h3>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Email chính</label>
                <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email phụ</label>
                <input type="email" name="contact_email_secondary" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email_secondary'] ?? ''); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Hotline</label>
                <input type="text" name="contact_hotline" class="form-control" value="<?php echo htmlspecialchars($settings['contact_hotline'] ?? ''); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Số điện thoại di động</label>
                <input type="text" name="contact_mobile" class="form-control" value="<?php echo htmlspecialchars($settings['contact_mobile'] ?? ''); ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="contact_address" class="form-control" value="<?php echo htmlspecialchars($settings['contact_address'] ?? ''); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Giờ làm việc (Thứ 2-6)</label>
                <input type="text" name="working_hours_weekday" class="form-control" value="<?php echo htmlspecialchars($settings['working_hours_weekday'] ?? ''); ?>" placeholder="Thứ 2 - Thứ 6: 8:00 - 22:00">
            </div>
            <div class="col-md-6">
                <label class="form-label">Giờ làm việc (Cuối tuần)</label>
                <input type="text" name="working_hours_weekend" class="form-control" value="<?php echo htmlspecialchars($settings['working_hours_weekend'] ?? ''); ?>" placeholder="Thứ 7 - CN: 9:00 - 21:00">
            </div>
        </div>
    </div>

    <!-- Mạng xã hội -->
    <div class="settings-section">
        <h3><i class="fas fa-share-alt"></i> Mạng xã hội</h3>
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label"><i class="fab fa-facebook"></i> Facebook URL</label>
                <input type="url" name="facebook_url" class="form-control" value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label"><i class="fab fa-instagram"></i> Instagram URL</label>
                <input type="url" name="instagram_url" class="form-control" value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label"><i class="fab fa-tiktok"></i> TikTok URL</label>
                <input type="url" name="tiktok_url" class="form-control" value="<?php echo htmlspecialchars($settings['tiktok_url'] ?? ''); ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label"><i class="fab fa-youtube"></i> YouTube URL</label>
                <input type="url" name="youtube_url" class="form-control" value="<?php echo htmlspecialchars($settings['youtube_url'] ?? ''); ?>">
            </div>
        </div>
    </div>

    <!-- Vận chuyển -->
    <div class="settings-section">
        <h3><i class="fas fa-shipping-fast"></i> Vận chuyển</h3>
        <div class="alert-warning">
            <i class="fas fa-lightbulb"></i>
            <strong>Lưu ý:</strong> Để thêm, sửa, xóa đối tác vận chuyển (GHN, GHTK, J&T...), vui lòng 
            <a href="shipping_partners.php" class="alert-link" style="color: #fbbf24; text-decoration: underline;">
                <i class="fas fa-external-link-alt"></i> Bấm vào đây
            </a>
        </div>
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Đối tác vận chuyển mặc định</label>
                <select name="default_shipping_partner" class="form-select">
                    <option value="" <?php echo empty($settings['default_shipping_partner']) ? 'selected' : ''; ?>>
                        -- Không chọn đối tác (Tự quản lý phí ship) --
                    </option>
                    <?php foreach ($shipping_partners as $partner): ?>
                        <option value="<?php echo $partner['partner_code']; ?>" 
                            <?php echo ($settings['default_shipping_partner'] ?? '') == $partner['partner_code'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($partner['partner_name']); ?> 
                            (<?php echo number_format($partner['base_fee']); ?>đ - Freeship từ <?php echo number_format($partner['free_shipping_threshold']); ?>đ)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="shipping-note">
                    Nếu chọn đối tác, phí ship sẽ tự theo đối tác. Nếu không chọn đối tác sẽ tùy chọn đặt phí riêng.
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phí ship tự quản lý (VNĐ)</label>
                <input type="number" name="shipping_fee" class="form-control" value="<?php echo $settings['shipping_fee'] ?? 0; ?>" min="0">
                <small class="form-text">Áp dụng khi không chọn đối tác</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Freeship từ (VNĐ)</label>
                <input type="number" name="free_shipping_threshold" class="form-control" value="<?php echo $settings['free_shipping_threshold'] ?? 0; ?>" min="0">
                <small class="form-text">Áp dụng khi không chọn đối tác</small>
            </div>
        </div>
    </div>

    <!-- Tính năng -->
    <div class="settings-section">
        <h3><i class="fas fa-sliders-h"></i> Tính năng</h3>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="enable_cart" name="enable_cart" 
                <?php echo ($settings['enable_cart'] ?? 0) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="enable_cart">
                <strong>Bật giỏ hàng</strong><br>
                <small>Cho phép khách hàng mua hàng online</small>
            </label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="maintenance_mode" name="maintenance_mode" 
                <?php echo ($settings['maintenance_mode'] ?? 0) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="maintenance_mode">
                <strong>Chế độ bảo trì</strong><br>
                <small style="color: #fca5a5;">Website sẽ không thể truy cập (chỉ admin)</small>
            </label>
        </div>
    </div>

    <!-- Buttons -->
    <div class="d-flex gap-2 justify-content-end">
        <button type="button" class="btn btn-cancel" onclick="window.location.href='index.php'">
            <i class="fas fa-times"></i> Khôi phục
        </button>
        <button type="submit" name="save_settings" class="btn btn-save">
            <i class="fas fa-save"></i> Lưu cài đặt
        </button>
    </div>
</form>

<?php
renderAdminLayout('Cài đặt Website');
?>
