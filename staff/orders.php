<?php
require_once 'staff_layout.php';
startStaffLayout('Quản lý đơn hàng');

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
            $stmt = $conn->prepare("UPDATE donhang SET TrangThai = ?, NgayCapNhat = NOW() WHERE MaDonHang = ?");
            $stmt->execute([$new_status, $order_id]);
            echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Cập nhật trạng thái đơn hàng thành công.</div>';
        } catch (Exception $e) {
            echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Không thể cập nhật đơn hàng: ' . $e->getMessage() . '</div>';
        }
    } else {
        echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Dữ liệu không hợp lệ.</div>';
    }
}

// Order detail
$order_detail = null;
$order_items = [];
$show_detail = false;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $show_detail = true;
    $order_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT d.*, u.username, u.email as user_email
                            FROM donhang d 
                            LEFT JOIN users u ON d.user_id = u.id 
                            WHERE d.MaDonHang = ? 
                            LIMIT 1");
    $stmt->execute([$order_id]);
    $order_detail = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order_detail) {
        $stmt_items = $conn->prepare("SELECT ct.*, s.TenSach, s.GiaBan, s.AnhBia 
                                       FROM chitietdonhang ct
                                       LEFT JOIN sach s ON ct.MaSach = s.MaSach
                                       WHERE ct.MaDonHang = ? 
                                       ORDER BY ct.MaChiTiet ASC");
        $stmt_items->execute([$order_id]);
        $order_items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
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
$totalOrders = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalOrders / $limit);

// List
$query = "SELECT d.*, u.username, u.email as user_email
          FROM donhang d 
          LEFT JOIN users u ON d.user_id = u.id 
          $whereClause
          ORDER BY d.NgayDat DESC 
          LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Helper functions
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge badge-warning"><i class="fas fa-clock"></i> Chờ xử lý</span>',
        'confirmed' => '<span class="badge badge-info"><i class="fas fa-check"></i> Đã xác nhận</span>',
        'shipping' => '<span class="badge badge-info"><i class="fas fa-truck"></i> Đang giao</span>',
        'completed' => '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Hoàn thành</span>',
        'cancelled' => '<span class="badge badge-danger"><i class="fas fa-times"></i> Đã hủy</span>'
    ];
    return $badges[$status] ?? $status;
}
?>

<?php if ($show_detail && $order_detail): ?>
<!-- Order Detail View -->
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="fas fa-receipt"></i> Chi tiết đơn hàng #<?php echo $order_detail['MaDonHang']; ?></h3>
        <a href="orders.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <h6 style="color: #10b981; margin-bottom: 15px;">
                <i class="fas fa-info-circle"></i> Thông tin đơn hàng
            </h6>
            <table class="table table-sm">
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Khách hàng:</td>
                    <td><strong><?php echo htmlspecialchars($order_detail['username'] ?? 'Khách'); ?></strong></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Email:</td>
                    <td><?php echo htmlspecialchars($order_detail['user_email'] ?? $order_detail['Email']); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Ngày đặt:</td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order_detail['NgayDat'])); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Thanh toán:</td>
                    <td><?php echo $order_detail['PhuongThucThanhToan'] === 'COD' ? 'COD' : 'Chuyển khoản'; ?></td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <h6 style="color: #10b981; margin-bottom: 15px;">
                <i class="fas fa-shipping-fast"></i> Thông tin giao hàng
            </h6>
            <table class="table table-sm">
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Người nhận:</td>
                    <td><strong><?php echo htmlspecialchars($order_detail['TenNguoiNhan']); ?></strong></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Điện thoại:</td>
                    <td><?php echo htmlspecialchars($order_detail['SoDienThoai']); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Địa chỉ:</td>
                    <td><?php echo htmlspecialchars($order_detail['DiaChi']); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Trạng thái:</td>
                    <td><?php echo getStatusBadge($order_detail['TrangThai']); ?></td>
                </tr>
            </table>
        </div>
    </div>
    
    <h6 style="color: #10b981; margin-bottom: 15px;">
        <i class="fas fa-box"></i> Sản phẩm
    </h6>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if (!empty($item['AnhBia'])): ?>
                                <img src="<?php echo SITE_URL . 'assets/images/books/' . $item['AnhBia']; ?>" alt="" style="width: 40px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <?php endif; ?>
                            <div>
                                <strong><?php echo htmlspecialchars($item['TenSach'] ?? 'Sản phẩm'); ?></strong>
                            </div>
                        </div>
                    </td>
                    <td><?php echo number_format($item['DonGia']); ?>đ</td>
                    <td><?php echo $item['SoLuong']; ?></td>
                    <td><strong><?php echo number_format($item['ThanhTien']); ?>đ</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                    <td><strong style="color: #10b981; font-size: 18px;"><?php echo number_format($order_detail['TongTien']); ?>đ</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="mt-4">
        <h6 style="color: #10b981; margin-bottom: 15px;">
            <i class="fas fa-edit"></i> Cập nhật trạng thái
        </h6>
        <form method="POST" action="orders.php?id=<?php echo $order_detail['MaDonHang']; ?>">
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="order_id" value="<?php echo $order_detail['MaDonHang']; ?>">
            <div class="row g-3">
                <div class="col-md-8">
                    <select name="status" class="form-select" required>
                        <?php foreach ($status_options as $key => $label): ?>
                            <option value="<?php echo $key; ?>" <?php echo $order_detail['TrangThai'] === $key ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-save"></i> Cập nhật trạng thái
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php else: ?>

<!-- Filter Section -->
<div class="content-card mb-4">
    <form method="GET" action="" class="row g-3">
        <div class="col-md-4">
            <label class="form-label"><i class="fas fa-search"></i> Tìm kiếm</label>
            <input type="text" name="search" class="form-control" placeholder="Mã đơn, tên, SĐT, email..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label"><i class="fas fa-filter"></i> Trạng thái</label>
            <select name="status" class="form-select">
                <option value="">Tất cả</option>
                <?php foreach ($status_options as $key => $label): ?>
                    <option value="<?php echo $key; ?>" <?php echo $status === $key ? 'selected' : ''; ?>>
                        <?php echo $label; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search"></i> Lọc
            </button>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <a href="orders.php" class="btn btn-secondary w-100">
                <i class="fas fa-redo"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Orders List -->
<div class="content-card">
    <h3><i class="fas fa-list"></i> Danh sách đơn hàng (<?php echo $totalOrders; ?>)</h3>
    
    <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Không tìm thấy đơn hàng nào.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Người nhận</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo $order['MaDonHang']; ?></strong></td>
                        <td>
                            <?php echo htmlspecialchars($order['username'] ?? 'Khách'); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($order['user_email'] ?? ''); ?></small>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($order['TenNguoiNhan']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($order['SoDienThoai']); ?></small>
                        </td>
                        <td><strong><?php echo number_format($order['TongTien']); ?>đ</strong></td>
                        <td><?php echo getStatusBadge($order['TrangThai']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></td>
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a href="orders.php?id=<?php echo $order['MaDonHang']; ?>" class="btn-action" title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="order_id" value="<?php echo $order['MaDonHang']; ?>">
                                    <select name="status" class="status-select">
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
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status) ? '&status=' . urlencode($status) : ''; ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status) ? '&status=' . urlencode($status) : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($status) ? '&status=' . urlencode($status) : ''; ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php endif; // End if show_detail ?>

<!-- Modal removed - using direct page view instead -->

<style>
.alert {
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
    border: 1px solid;
}

.alert-success {
    background: rgba(16, 185, 129, 0.2);
    border-color: rgba(16, 185, 129, 0.3);
    color: #10b981;
}

.alert-danger {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.3);
    color: #f87171;
}

.alert-info {
    background: rgba(59, 130, 246, 0.2);
    border-color: rgba(59, 130, 246, 0.3);
    color: #60a5fa;
}

.form-control, .form-select {
    background: rgba(15, 10, 31, 0.4);
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: white;
    border-radius: 8px;
    padding: 10px 15px;
}

.form-control:focus, .form-select:focus {
    background: rgba(15, 10, 31, 0.6);
    border-color: #10b981;
    color: white;
    box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.4);
}

.form-select option {
    background: #1a1435;
    color: white;
}

.form-label {
    color: rgba(255, 255, 255, 0.8);
    font-weight: 500;
    margin-bottom: 8px;
}

.pagination .page-link {
    background: rgba(30, 27, 75, 0.6);
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: white;
    margin: 0 3px;
    border-radius: 8px;
}

.pagination .page-link:hover {
    background: rgba(16, 185, 129, 0.2);
    border-color: #10b981;
    color: #10b981;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-color: #10b981;
}

.text-muted {
    color: rgba(255, 255, 255, 0.5) !important;
}
</style>

<script>
function viewOrder(orderId) {
    const modal = new bootstrap.Modal(document.getElementById('orderModal'));
    const modalBody = document.getElementById('orderModalBody');
    
    // Show loading
    modalBody.innerHTML = '<div class="text-center"><div class="spinner-border text-success" role="status"></div></div>';
    modal.show();
    
    // Fetch order details
    fetch('?id=' + orderId)
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const orderData = doc.querySelector('#orderDetailData');
            
            if (orderData) {
                modalBody.innerHTML = orderData.innerHTML;
            } else {
                modalBody.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Đang tải thông tin đơn hàng...
                    </div>
                    <div class="text-center mt-3">
                        <a href="?id=${orderId}" class="btn btn-primary">
                            <i class="fas fa-external-link-alt"></i> Xem chi tiết đầy đủ
                        </a>
                    </div>
                `;
            }
        })
        .catch(error => {
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> Không thể tải thông tin đơn hàng.
                </div>
            `;
        });
}
</script>

<?php if ($order_detail): ?>
<div id="orderDetailData" style="display: none;">
    <div class="row mb-4">
        <div class="col-md-6">
            <h6 style="color: #10b981; margin-bottom: 15px;">
                <i class="fas fa-info-circle"></i> Thông tin đơn hàng
            </h6>
            <table class="table table-sm">
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Mã đơn:</td>
                    <td><strong>#<?php echo $order_detail['MaDonHang']; ?></strong></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Ngày đặt:</td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order_detail['NgayDat'])); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Khách hàng:</td>
                    <td><?php echo htmlspecialchars($order_detail['username'] ?? 'Khách'); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Trạng thái:</td>
                    <td><?php echo getStatusBadge($order_detail['TrangThai']); ?></td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <h6 style="color: #10b981; margin-bottom: 15px;">
                <i class="fas fa-shipping-fast"></i> Thông tin giao hàng
            </h6>
            <table class="table table-sm">
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Người nhận:</td>
                    <td><strong><?php echo htmlspecialchars($order_detail['TenNguoiNhan']); ?></strong></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Điện thoại:</td>
                    <td><?php echo htmlspecialchars($order_detail['SoDienThoai']); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Email:</td>
                    <td><?php echo htmlspecialchars($order_detail['Email']); ?></td>
                </tr>
                <tr>
                    <td style="color: rgba(255,255,255,0.6);">Địa chỉ:</td>
                    <td><?php echo htmlspecialchars($order_detail['DiaChi']); ?></td>
                </tr>
            </table>
        </div>
    </div>
    
    <h6 style="color: #10b981; margin-bottom: 15px;">
        <i class="fas fa-box"></i> Sản phẩm
    </h6>
    <table class="table table-sm">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>SL</th>
                <th>Tổng</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_items as $item): ?>
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <?php if (!empty($item['AnhBia'])): ?>
                            <img src="<?php echo SITE_URL . 'assets/images/books/' . $item['AnhBia']; ?>" alt="" style="width: 40px; height: 60px; object-fit: cover; border-radius: 4px;">
                        <?php endif; ?>
                        <div>
                            <strong><?php echo htmlspecialchars($item['TenSach'] ?? 'Sản phẩm'); ?></strong>
                        </div>
                    </div>
                </td>
                <td><?php echo number_format($item['DonGia']); ?>đ</td>
                <td><?php echo $item['SoLuong']; ?></td>
                <td><strong><?php echo number_format($item['ThanhTien']); ?>đ</strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                <td><strong style="color: #10b981; font-size: 18px;"><?php echo number_format($order_detail['TongTien']); ?>đ</strong></td>
            </tr>
        </tfoot>
    </table>
    
    <div class="mt-4">
        <h6 style="color: #10b981; margin-bottom: 15px;">
            <i class="fas fa-edit"></i> Cập nhật trạng thái
        </h6>
        <form method="POST" action="">
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="order_id" value="<?php echo $order_detail['MaDonHang']; ?>">
            <div class="row g-3">
                <div class="col-md-8">
                    <select name="status" class="form-select" required>
                        <?php foreach ($status_options as $key => $label): ?>
                            <option value="<?php echo $key; ?>" <?php echo $order_detail['TrangThai'] === $key ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php renderStaffLayout('Quản lý đơn hàng'); ?>
