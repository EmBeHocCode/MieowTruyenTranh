<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

$db = new Database();
$conn = $db->connect();

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id <= 0) {
    setFlashMessage('error', 'ID người dùng không hợp lệ!');
    redirect('admin/users.php');
}

// Xu ly form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $role = sanitize($_POST['role']);
    $status = sanitize($_POST['status']);
    $ban = isset($_POST['ban']) ? 1 : 0;
    
    try {
        // Kiem tra email trung (ngoai tru user hien tai)
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkEmail->execute([$email, $user_id]);
        if ($checkEmail->fetch()) {
            setFlashMessage('error', 'Email đã tồn tại!');
            redirect('admin/user-edit.php?id=' . $user_id);
        }
        
        // Cap nhat thong tin
        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?, status = ?, ban = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$full_name, $email, $phone, $role, $status, $ban, $user_id]);
        
        // Neu co thay doi mat khau
        if (!empty($_POST['new_password'])) {
            $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$newPassword, $user_id]);
        }
        
        setFlashMessage('success', 'Cập nhật thông tin người dùng thành công!');
        redirect('admin/users.php');
        
    } catch (Exception $e) {
        setFlashMessage('error', 'Lỗi: ' . $e->getMessage());
        redirect('admin/user-edit.php?id=' . $user_id);
    }
}

// Lay thong tin nguoi dung
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    setFlashMessage('error', 'Không tìm thấy người dùng!');
    redirect('admin/users.php');
}

startAdminLayout();
?>

<div class="page-header">
    <h2><i class="fas fa-user-edit"></i> Chỉnh sửa người dùng #<?php echo $user_id; ?></h2>
    <a href="users.php" class="btn-back"><i class="fas fa-arrow-left"></i> Quay lại</a>
</div>

<div class="form-container">
    <form method="POST" class="edit-form">
        <div class="form-grid">
            <div class="form-section">
                <h3><i class="fas fa-user"></i> Thông tin cơ bản</h3>
                
                <div class="form-group">
                    <label>Username <span class="text-muted">(Không thể thay đổi)</span></label>
                    <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="full_name">Họ và tên</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="form-control">
                </div>
            </div>
            
            <div class="form-section">
                <h3><i class="fas fa-shield-alt"></i> Phân quyền & Trạng thái</h3>
                
                <div class="form-group">
                    <label for="role">Vai trò</label>
                    <select id="role" name="role" class="form-control">
                        <option value="customer" <?php echo $user['role'] === 'customer' ? 'selected' : ''; ?>>Khách hàng</option>
                        <option value="staff" <?php echo $user['role'] === 'staff' ? 'selected' : ''; ?>>Nhân viên</option>
                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="status">Trạng thái</label>
                    <select id="status" name="status" class="form-control">
                        <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Hoạt động</option>
                        <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Không hoạt động</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="ban" value="1" <?php echo $user['ban'] == 1 ? 'checked' : ''; ?>>
                        <span>Khóa tài khoản</span>
                    </label>
                </div>
                
                <div class="info-box">
                    <p><strong>Ngày tạo:</strong> <?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></p>
                    <p><strong>Đăng nhập cuối:</strong> <?php echo $user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Chưa đăng nhập'; ?></p>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h3><i class="fas fa-key"></i> Đổi mật khẩu (Tùy chọn)</h3>
            
            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <input type="password" id="new_password" name="new_password" placeholder="Để trống nếu không đổi" class="form-control">
                <small class="form-text">Chỉ nhập nếu muốn thay đổi mật khẩu</small>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Lưu thay đổi
            </button>
            <a href="users.php" class="btn-cancel">
                <i class="fas fa-times"></i> Hủy
            </a>
        </div>
    </form>
</div>

<?php renderAdminLayout('Chỉnh sửa người dùng'); ?>
