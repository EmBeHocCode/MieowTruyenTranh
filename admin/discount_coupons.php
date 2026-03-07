<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

if (!isAdmin()) {
    redirect('auth/login.php');
}

$db = new Database();
$conn = $db->connect();

$edit_coupon = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM discount_coupons WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_coupon = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $title = trim($_POST['title'] ?? '');
        $coupon_type = $_POST['coupon_type'] ?? 'product';
        $discount_type = $_POST['discount_type'] ?? 'fixed';
        $discount_value = (float)($_POST['discount_value'] ?? 0);
        $min_order_value = (float)($_POST['min_order_value'] ?? 0);
        $min_items = (int)($_POST['min_items'] ?? 0);
        $start_date = $_POST['start_date'] ?? '';
        $end_date = $_POST['end_date'] ?? '';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $assign_user_id = (int)($_POST['assign_user_id'] ?? 0);

        $errors = [];
        if ($title === '') $errors[] = 'Vui lòng nhập tên phiếu giảm giá.';
        if ($discount_value <= 0) $errors[] = 'Giá trị giảm phải lớn hơn 0.';
        if ($start_date === '' || $end_date === '') $errors[] = 'Vui lòng chọn thời gian áp dụng.';
        if ($start_date !== '' && $end_date !== '' && strtotime($end_date) < strtotime($start_date)) {
            $errors[] = 'Thời gian kết thúc phải sau thời gian bắt đầu.';
        }

        if (!empty($errors)) {
            setFlashMessage('error', implode('<br>', $errors));
            redirect('admin/discount_coupons.php' . ($id > 0 ? '?edit=' . $id : ''));
        }

        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE discount_coupons
                SET title = ?, coupon_type = ?, discount_type = ?, discount_value = ?, min_order_value = ?, min_items = ?, start_date = ?, end_date = ?, is_active = ?
                WHERE id = ?");
            $stmt->execute([$title, $coupon_type, $discount_type, $discount_value, $min_order_value, $min_items, $start_date, $end_date, $is_active, $id]);
            setFlashMessage('success', 'Cập nhật phiếu giảm giá thành công.');
        } else {
            $stmt = $conn->prepare("INSERT INTO discount_coupons (title, coupon_type, discount_type, discount_value, min_order_value, min_items, start_date, end_date, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $coupon_type, $discount_type, $discount_value, $min_order_value, $min_items, $start_date, $end_date, $is_active]);
            $id = (int)$conn->lastInsertId();
            setFlashMessage('success', 'Thêm phiếu giảm giá thành công.');
        }

        if ($assign_user_id > 0 && $id > 0) {
            $check = $conn->prepare("SELECT COUNT(*) FROM user_coupons WHERE user_id = ? AND coupon_id = ? AND status = 'unused'");
            $check->execute([$assign_user_id, $id]);
            $exists = (int)$check->fetchColumn() > 0;
            if (!$exists) {
                $stmt = $conn->prepare("INSERT INTO user_coupons (user_id, coupon_id) VALUES (?, ?)");
                $stmt->execute([$assign_user_id, $id]);
                setFlashMessage('success', 'Đã tặng phiếu cho người dùng.');
            } else {
                setFlashMessage('error', 'Người dùng đã có phiếu này chưa sử dụng.');
            }
        }

        redirect('admin/discount_coupons.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM discount_coupons WHERE id = ?");
            $stmt->execute([$id]);
            setFlashMessage('success', 'Xóa phiếu giảm giá thành công.');
        }
        redirect('admin/discount_coupons.php');
    }

    if ($action === 'toggle_status') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE discount_coupons SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$id]);
            setFlashMessage('success', 'Cập nhật trạng thái thành công.');
        }
        redirect('admin/discount_coupons.php');
    }
}

$users = $conn->query("SELECT id, username, full_name, email FROM users ORDER BY username ASC")->fetchAll();

$coupons = $conn->query("
    SELECT c.*,
        (SELECT COUNT(*) FROM user_coupons uc WHERE uc.coupon_id = c.id) AS assigned_count,
        (SELECT COUNT(*) FROM user_coupons uc WHERE uc.coupon_id = c.id AND uc.status = 'used') AS used_count
    FROM discount_coupons c
    ORDER BY c.id DESC
")->fetchAll();

startAdminLayout();
?>

<div class="admin-page-header">
    <div>
        <h2>Phiếu Giảm Giá</h2>
        <p class="text-muted">Tạo phiếu giảm giá cho sách và vận chuyển, sau đó tặng trực tiếp cho khách hàng.</p>
    </div>
</div>

<?php $flashMsg = getFlashMessage(); ?>
<?php if ($flashMsg): ?>
    <div class="alert alert-<?php echo $flashMsg['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php echo $flashMsg['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <?php if ($edit_coupon): ?>
            Cập nhật phiếu giảm giá
        <?php else: ?>
            Tạo phiếu giảm giá mới
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="save">
            <?php if ($edit_coupon): ?>
                <input type="hidden" name="id" value="<?php echo $edit_coupon['id']; ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Tên phiếu</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($edit_coupon['title'] ?? ''); ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Loại phiếu</label>
                    <select name="coupon_type" class="form-select">
                        <option value="product" <?php echo ($edit_coupon['coupon_type'] ?? '') === 'product' ? 'selected' : ''; ?>>Giảm giá sách</option>
                        <option value="shipping" <?php echo ($edit_coupon['coupon_type'] ?? '') === 'shipping' ? 'selected' : ''; ?>>Giảm giá vận chuyển</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Loại giảm</label>
                    <select name="discount_type" class="form-select">
                        <option value="fixed" <?php echo ($edit_coupon['discount_type'] ?? '') === 'fixed' ? 'selected' : ''; ?>>Số tiền (VND)</option>
                        <option value="percentage" <?php echo ($edit_coupon['discount_type'] ?? '') === 'percentage' ? 'selected' : ''; ?>>Phần trăm (%)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Giá trị giảm</label>
                    <input type="number" name="discount_value" class="form-control" min="0" step="0.01" value="<?php echo htmlspecialchars($edit_coupon['discount_value'] ?? ''); ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Đơn tối thiểu</label>
                    <input type="number" name="min_order_value" class="form-control" min="0" step="0.01" value="<?php echo htmlspecialchars($edit_coupon['min_order_value'] ?? 0); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Số lượng tối thiểu</label>
                    <input type="number" name="min_items" class="form-control" min="0" step="1" value="<?php echo htmlspecialchars($edit_coupon['min_items'] ?? 0); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bắt đầu</label>
                    <input type="datetime-local" name="start_date" class="form-control" value="<?php echo !empty($edit_coupon['start_date']) ? date('Y-m-d\\TH:i', strtotime($edit_coupon['start_date'])) : ''; ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kết thúc</label>
                    <input type="datetime-local" name="end_date" class="form-control" value="<?php echo !empty($edit_coupon['end_date']) ? date('Y-m-d\\TH:i', strtotime($edit_coupon['end_date'])) : ''; ?>" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?php echo ($edit_coupon['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Kích hoạt</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tặng cho khách hàng</label>
                    <select name="assign_user_id" class="form-select">
                        <option value="0">-- Chọn người dùng (không bắt buộc) --</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>">
                                <?php echo htmlspecialchars(($user['full_name'] ?: $user['username']) . ' (' . $user['email'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_coupon ? 'Cập nhật' : 'Tạo phiếu'; ?>
                </button>
                <?php if ($edit_coupon): ?>
                    <a href="discount_coupons.php" class="btn btn-outline-secondary">Hủy</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Danh sách phiếu giảm giá</div>
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên phiếu</th>
                    <th>Loại phiếu</th>
                    <th>Giá trị</th>
                    <th>Điều kiện</th>
                    <th>Hiệu lực</th>
                    <th>Đã tặng</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($coupons as $coupon): ?>
                    <tr>
                        <td>#<?php echo $coupon['id']; ?></td>
                        <td><?php echo htmlspecialchars($coupon['title']); ?></td>
                        <td><?php echo $coupon['coupon_type'] === 'shipping' ? 'Vận chuyển' : 'Sách'; ?></td>
                        <td>
                            <?php if ($coupon['discount_type'] === 'fixed'): ?>
                                <?php echo number_format($coupon['discount_value']); ?> VND
                            <?php else: ?>
                                <?php echo number_format($coupon['discount_value']); ?>%
                            <?php endif; ?>
                        </td>
                        <td>
                            Đơn &#8805; <?php echo number_format($coupon['min_order_value']); ?> VND<br>
                            SL &#8805; <?php echo number_format($coupon['min_items']); ?>
                        </td>
                        <td>
                            <?php echo date('d/m/Y H:i', strtotime($coupon['start_date'])); ?><br>
                            <?php echo date('d/m/Y H:i', strtotime($coupon['end_date'])); ?>
                        </td>
                        <td>
                            <?php echo number_format($coupon['assigned_count']); ?> tặng<br>
                            <?php echo number_format($coupon['used_count']); ?> đã dùng
                        </td>
                        <td>
                            <?php if ($coupon['is_active']): ?>
                                <span class="badge bg-success">Đang hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Tạm tắt</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="discount_coupons.php?edit=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Xóa phiếu giảm giá này?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $coupon['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="toggle_status">
                                <input type="hidden" name="id" value="<?php echo $coupon['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-info">
                                    <?php echo $coupon['is_active'] ? 'Tắt' : 'Bật'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($coupons)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">Chưa có phiếu giảm giá nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
renderAdminLayout('Phiếu Giảm Giá');
?>
