<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

$db = new Database();
$conn = $db->connect();

$status_options = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $order_id = intval($_POST['order_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';

    if ($order_id > 0 && isset($status_options[$new_status])) {
        try {
            $stmt = $conn->prepare("UPDATE donhang SET TrangThai = ? WHERE MaDonHang = ?");
            $stmt->execute([$new_status, $order_id]);
            setFlashMessage('success', 'Cập nhật trạng thái đơn hàng thành công.');
        } catch (Exception $e) {
            setFlashMessage('error', 'Không thể cập nhật đơn hàng: ' . $e->getMessage());
        }
    } else {
        setFlashMessage('error', 'Dữ liệu không hợp lệ.');
    }
    redirect('admin/orders.php' . (isset($_GET['id']) ? '?id=' . intval($_GET['id']) : ''));
}

// Order detail
$order_detail = null;
$order_items = [];
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $order_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT d.*, u.username 
                            FROM donhang d 
                            LEFT JOIN users u ON d.user_id = u.id 
                            WHERE d.MaDonHang = ? 
                            LIMIT 1");
    $stmt->execute([$order_id]);
    $order_detail = $stmt->fetch();

    if ($order_detail) {
        $stmt_items = $conn->prepare("SELECT * FROM chitietdonhang WHERE MaDonHang = ? ORDER BY MaChiTiet ASC");
        $stmt_items->execute([$order_id]);
        $order_items = $stmt_items->fetchAll();
    }
}

// Filters
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$where = [];
$params = [];

if (!empty($search)) {
    if (is_numeric($search)) {
        $where[] = "d.MaDonHang = ?";
        $params[] = intval($search);
    } else {
        $where[] = "(d.TenNguoiNhan LIKE ? OR d.SoDienThoai LIKE ? OR d.Email LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
}

if (!empty($status) && isset($status_options[$status])) {
    $where[] = "d.TrangThai = ?";
    $params[] = $status;
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Count
$countQuery = "SELECT COUNT(*) as total FROM donhang d $whereClause";
$countStmt = $conn->prepare($countQuery);
$countStmt->execute($params);
$totalOrders = $countStmt->fetch()['total'];
$totalPages = ceil($totalOrders / $limit);

// List
$query = "SELECT d.*, u.username 
          FROM donhang d 
          LEFT JOIN users u ON d.user_id = u.id 
          $whereClause
          ORDER BY d.NgayDat DESC 
          LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll();

startAdminLayout();
?>

<div class="filter-bar">
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Tìm theo mã đơn, tên, email, số điện thoại..." value="<?php echo htmlspecialchars($search); ?>">
        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <?php foreach ($status_options as $key => $label): ?>
                <option value="<?php echo $key; ?>" <?php echo $status === $key ? 'selected' : ''; ?>>
                    <?php echo $label; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">
            <i class="fas fa-search"></i> Lọc
        </button>
        <a href="orders.php" class="btn-secondary">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

<?php 
$flashMsg = getFlashMessage();
if ($flashMsg): 
?>
    <div class="alert alert-<?php echo $flashMsg['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php echo $flashMsg['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($order_detail): ?>
<div class="admin-section">
    <h2><i class="fas fa-receipt"></i> Chi tiết đơn hàng #<?php echo $order_detail['MaDonHang']; ?></h2>
    <div class="order-detail-grid">
        <div>
            <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($order_detail['username'] ?? $order_detail['TenNguoiNhan']); ?></p>
            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order_detail['SoDienThoai']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order_detail['Email'] ?? 'N/A'); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order_detail['DiaChi']); ?></p>
            <?php if (!empty($order_detail['GhiChu'])): ?>
                <p><strong>Ghi chú:</strong> <?php echo htmlspecialchars($order_detail['GhiChu']); ?></p>
            <?php endif; ?>
        </div>
        <div>
            <p><strong>Ngày đặt:</strong> <?php echo formatDate($order_detail['NgayDat']); ?></p>
            <p><strong>Thanh toán:</strong> <?php echo $order_detail['PhuongThucThanhToan'] === 'COD' ? 'COD' : 'Online'; ?></p>
            <p><strong>Tổng tiền:</strong> <?php echo formatPrice($order_detail['TongTien']); ?></p>
            <p><strong>Trạng thái:</strong>
                <span class="status-badge status-<?php echo $order_detail['TrangThai']; ?>">
                    <?php echo $status_options[$order_detail['TrangThai']] ?? $order_detail['TrangThai']; ?>
                </span>
            </p>
            <form method="POST" class="status-form">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="order_id" value="<?php echo $order_detail['MaDonHang']; ?>">
                <select name="status">
                    <?php foreach ($status_options as $key => $label): ?>
                        <option value="<?php echo $key; ?>" <?php echo $order_detail['TrangThai'] === $key ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
                <a href="print_invoice.php?id=<?php echo $order_detail['MaDonHang']; ?>" target="_blank" class="btn-print" title="In hóa đơn">
                    <i class="fas fa-print"></i> In hóa đơn
                </a>
            </form>
        </div>
    </div>

    <div class="table-container" style="margin-top: 20px;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên sách</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($order_items) > 0): ?>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?php echo $item['MaChiTiet']; ?></td>
                            <td><?php echo htmlspecialchars($item['TenSach']); ?></td>
                            <td><?php echo $item['SoLuong']; ?></td>
                            <td><?php echo formatPrice($item['DonGia']); ?></td>
                            <td><?php echo formatPrice($item['ThanhTien']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Không có sản phẩm</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Số điện thoại</th>
                <th>Thanh toán</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th style="width: 220px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo $order['MaDonHang']; ?></strong></td>
                        <td><?php echo htmlspecialchars($order['username'] ?? $order['TenNguoiNhan']); ?></td>
                        <td><?php echo htmlspecialchars($order['SoDienThoai']); ?></td>
                        <td><?php echo $order['PhuongThucThanhToan'] === 'COD' ? 'COD' : 'Online'; ?></td>
                        <td><?php echo formatPrice($order['TongTien']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $order['TrangThai']; ?>">
                                <?php echo $status_options[$order['TrangThai']] ?? $order['TrangThai']; ?>
                            </span>
                        </td>
                        <td><?php echo formatDate($order['NgayDat']); ?></td>
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a href="orders.php?id=<?php echo $order['MaDonHang']; ?>" class="btn-action" title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="print_invoice.php?id=<?php echo $order['MaDonHang']; ?>" target="_blank" class="btn-action btn-print" title="In hóa đơn">
                                    <i class="fas fa-print"></i>
                                </a>
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="order_id" value="<?php echo $order['MaDonHang']; ?>">
                                    <select name="status">
                                        <?php foreach ($status_options as $key => $label): ?>
                                            <option value="<?php echo $key; ?>" <?php echo $order['TrangThai'] === $key ? 'selected' : ''; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn-action btn-save" title="Cập nhật">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px;">Không tìm thấy đơn hàng</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status; ?>">
                <i class="fas fa-chevron-left"></i> Trước
            </a>
        <?php endif; ?>
        
        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status; ?>" 
               class="<?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
        
        <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status; ?>">
                Sau <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<style>
.table-container {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
    border-radius: 15px;
    padding: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-bottom: 30px;
    overflow-x: auto;
}

.alert-success {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(5, 150, 105, 0.2));
    border: 1px solid rgba(34, 197, 94, 0.4);
    color: #86efac;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(220, 38, 38, 0.2));
    border: 1px solid rgba(239, 68, 68, 0.4);
    color: #fca5a5;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.status-badge {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
}

.status-pending {
    background: rgba(251, 191, 36, 0.2);
    color: #fbbf24;
    border: 1px solid rgba(251, 191, 36, 0.5);
}

.status-confirmed {
    background: rgba(59, 130, 246, 0.2);
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.5);
}

.status-shipping {
    background: rgba(14, 165, 233, 0.2);
    color: #38bdf8;
    border: 1px solid rgba(14, 165, 233, 0.5);
}

.status-completed {
    background: rgba(34, 197, 94, 0.2);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.5);
}

.status-cancelled {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.5);
}

.btn-action {
    padding: 8px 10px;
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
}

.btn-save {
    background: linear-gradient(135deg, #22c55e, #16a34a);
}

.btn-print {
    padding: 8px 16px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6) !important;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    font-weight: 500;
    border: 1px solid rgba(139, 92, 246, 0.3);
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(139, 92, 246, 0.2);
}

.btn-print:hover {
    background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
}

.btn-print i {
    font-size: 13px;
}

.inline-form {
    display: flex;
    gap: 6px;
    align-items: center;
}

.inline-form select,
.status-form select {
    padding: 6px 8px;
    border-radius: 6px;
    background: rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(124, 58, 237, 0.4);
    color: #fff;
}

.status-form {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-top: 10px;
}

.order-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

@media (max-width: 900px) {
    .order-detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
renderAdminLayout('Quản lý đơn hàng');
?>
