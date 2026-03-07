<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

if (!isAdmin()) {
    redirect('auth/login.php');
}

$db = new Database();
$conn = $db->connect();

$edit_voucher = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM vouchers WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_voucher = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $discount_type = $_POST['discount_type'] ?? 'percentage';
        $discount_value = (float)($_POST['discount_value'] ?? 0);
        $min_order_value = (float)($_POST['min_order_value'] ?? 0);
        $max_uses = trim($_POST['max_uses'] ?? '');
        $max_uses = $max_uses === '' ? null : (int)$max_uses;
        $start_date = $_POST['start_date'] ?? '';
        $end_date = $_POST['end_date'] ?? '';
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $errors = [];
        if ($code === '') $errors[] = 'Vui lòng nhập mã voucher.';
        if ($discount_value <= 0) $errors[] = 'Giá trị giảm phải lớn hơn 0.';
        if ($start_date === '' || $end_date === '') $errors[] = 'Vui lòng chọn thời gian áp dụng.';

        if (!empty($errors)) {
            setFlashMessage('error', implode('<br>', $errors));
            redirect('admin/vouchers.php' . ($id > 0 ? '?edit=' . $id : ''));
        }

        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE vouchers 
                SET code = ?, discount_type = ?, discount_value = ?, min_order_value = ?, max_uses = ?, start_date = ?, end_date = ?, is_active = ?
                WHERE id = ?");
            $stmt->execute([$code, $discount_type, $discount_value, $min_order_value, $max_uses, $start_date, $end_date, $is_active, $id]);
            setFlashMessage('success', 'Cập nhật voucher thành công.');
        } else {
            $stmt = $conn->prepare("INSERT INTO vouchers (code, discount_type, discount_value, min_order_value, max_uses, start_date, end_date, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$code, $discount_type, $discount_value, $min_order_value, $max_uses, $start_date, $end_date, $is_active]);
            setFlashMessage('success', 'Thêm voucher thành công.');
        }

        redirect('admin/vouchers.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM vouchers WHERE id = ?");
            $stmt->execute([$id]);
            setFlashMessage('success', 'Xóa voucher thành công.');
        }
        redirect('admin/vouchers.php');
    }

    if ($action === 'toggle_status') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE vouchers SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$id]);
            setFlashMessage('success', 'Cập nhật trạng thái thành công.');
        }
        redirect('admin/vouchers.php');
    }
}

$vouchers = $conn->query("SELECT * FROM vouchers ORDER BY id DESC")->fetchAll();

startAdminLayout();
?>

<div class="admin-page-header">
    <div>
        <h2>Quản lý Voucher</h2>
        <p class="text-muted">Tạo và quản lý mã giảm giá cho đơn hàng.</p>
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
        <?php if ($edit_voucher): ?>
            Cập nhật voucher
        <?php else: ?>
            Tạo voucher mới
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="save">
            <?php if ($edit_voucher): ?>
                <input type="hidden" name="id" value="<?php echo $edit_voucher['id']; ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Mã voucher</label>
                    <input type="text" name="code" class="form-control" value="<?php echo htmlspecialchars($edit_voucher['code'] ?? ''); ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Loại giảm</label>
                    <select name="discount_type" class="form-select">
                        <option value="percentage" <?php echo ($edit_voucher['discount_type'] ?? '') === 'percentage' ? 'selected' : ''; ?>>Phần trăm (%)</option>
                        <option value="fixed" <?php echo ($edit_voucher['discount_type'] ?? '') === 'fixed' ? 'selected' : ''; ?>>Số tiền (VND)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Giá trị giảm</label>
                    <input type="number" name="discount_value" class="form-control" min="0" step="0.01" value="<?php echo htmlspecialchars($edit_voucher['discount_value'] ?? ''); ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Đơn tối thiểu</label>
                    <input type="number" name="min_order_value" class="form-control" min="0" step="0.01" value="<?php echo htmlspecialchars($edit_voucher['min_order_value'] ?? 0); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Lượt dùng tối đa</label>
                    <input type="number" name="max_uses" class="form-control" min="1" value="<?php echo htmlspecialchars($edit_voucher['max_uses'] ?? ''); ?>">
                    <div class="form-text">Để trống nếu không giới hạn.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bắt đầu</label>
                    <input type="datetime-local" name="start_date" class="form-control" value="<?php echo !empty($edit_voucher['start_date']) ? date('Y-m-d\TH:i', strtotime($edit_voucher['start_date'])) : ''; ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kết thúc</label>
                    <input type="datetime-local" name="end_date" class="form-control" value="<?php echo !empty($edit_voucher['end_date']) ? date('Y-m-d\TH:i', strtotime($edit_voucher['end_date'])) : ''; ?>" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?php echo ($edit_voucher['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Kích hoạt</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_voucher ? 'Cập nhật' : 'Tạo voucher'; ?>
                </button>
                <?php if ($edit_voucher): ?>
                    <a href="vouchers.php" class="btn btn-outline-secondary">Hủy</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Danh sách voucher</div>
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Mã</th>
                    <th>Loại</th>
                    <th>Giá trị</th>
                    <th>Đơn tối thiểu</th>
                    <th>Lượt dùng</th>
                    <th>Hiệu lực</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vouchers as $voucher): ?>
                    <tr>
                        <td>#<?php echo $voucher['id']; ?></td>
                        <td><?php echo htmlspecialchars($voucher['code']); ?></td>
                        <td><?php echo $voucher['discount_type'] === 'fixed' ? 'Số tiền' : 'Phần trăm'; ?></td>
                        <td>
                            <?php if ($voucher['discount_type'] === 'fixed'): ?>
                                <?php echo number_format($voucher['discount_value']); ?> VND
                            <?php else: ?>
                                <?php echo number_format($voucher['discount_value']); ?>%
                            <?php endif; ?>
                        </td>
                        <td><?php echo number_format($voucher['min_order_value']); ?> VND</td>
                        <td>
                            <?php echo number_format($voucher['used_count']); ?>
                            <?php if (!empty($voucher['max_uses'])): ?>
                                / <?php echo number_format($voucher['max_uses']); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo date('d/m/Y H:i', strtotime($voucher['start_date'])); ?><br>
                            <?php echo date('d/m/Y H:i', strtotime($voucher['end_date'])); ?>
                        </td>
                        <td>
                            <?php if ($voucher['is_active']): ?>
                                <span class="badge bg-success">Đang hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Tạm tắt</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="vouchers.php?edit=<?php echo $voucher['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Xóa voucher này?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $voucher['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="toggle_status">
                                <input type="hidden" name="id" value="<?php echo $voucher['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-info">
                                    <?php echo $voucher['is_active'] ? 'Tắt' : 'Bật'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($vouchers)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">Chưa có voucher nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
renderAdminLayout('Quản lý Voucher');
?>
