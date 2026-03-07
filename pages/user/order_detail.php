<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

// Kiểm tra đăng nhập
$current_user = getCurrentUser();
if (!$current_user) {
    redirect('?showLogin=1');
}

$order_id = intval($_GET['id'] ?? 0);
$user_id = $current_user['id'];

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Lấy thông tin đơn hàng
    $sql = "SELECT * FROM donhang WHERE MaDonHang = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();
    
    if (!$order) {
        redirect('pages/user/profile.php');
    }
    
    // Lấy chi tiết đơn hàng
    $sql_detail = "SELECT * FROM chitietdonhang WHERE MaDonHang = ?";
    $stmt_detail = $conn->prepare($sql_detail);
    $stmt_detail->execute([$order_id]);
    $order_items = $stmt_detail->fetchAll();

    $transfer_content = buildTransferCode($order_id);
    $qr_info = null;
    if ($order['PhuongThucThanhToan'] === 'online') {
        $qr_info = generateBankQRCode([
            'order_id' => $order_id,
            'customer_name' => $order['TenNguoiNhan'],
            'amount' => $order['TongTien'],
            'description' => $transfer_content
        ]);
    }
    
} catch (Exception $e) {
    $error = "Có lỗi xảy ra: " . $e->getMessage();
    redirect('pages/user/profile.php');
}

$title = "Chi tiết đơn hàng #" . str_pad($order_id, 6, '0', STR_PAD_LEFT) . " - " . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="vi">
<?php include '../../in/head.php'; ?>
<body>
    <?php include '../../in/header.php'; ?>
    
    <main class="page-wrapper">
        <div class="container" style="padding: 40px 20px;">
            <div class="order-detail-container">
                <!-- Header -->
                <div class="detail-header">
                    <div>
                        <a href="<?php echo SITE_URL; ?>pages/user/profile.php#orders" class="back-link">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                        <h1>Chi tiết đơn hàng #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></h1>
                        <p>Đặt ngày <?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></p>
                    </div>
                    <div class="header-status">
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
                </div>
                
                <!-- Order Progress -->
                <div class="order-progress">
                    <div class="progress-item <?php echo in_array($order['TrangThai'], ['pending', 'confirmed', 'shipping', 'completed']) ? 'active' : ''; ?>">
                        <div class="progress-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="progress-info">
                            <strong>Đơn hàng đã đặt</strong>
                            <span><?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></span>
                        </div>
                    </div>
                    
                    <div class="progress-line <?php echo in_array($order['TrangThai'], ['confirmed', 'shipping', 'completed']) ? 'active' : ''; ?>"></div>
                    
                    <div class="progress-item <?php echo in_array($order['TrangThai'], ['confirmed', 'shipping', 'completed']) ? 'active' : ''; ?>">
                        <div class="progress-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="progress-info">
                            <strong>Đã xác nhận</strong>
                            <span><?php echo $order['TrangThai'] !== 'pending' ? 'Đã xác nhận' : 'Chờ xác nhận'; ?></span>
                        </div>
                    </div>
                    
                    <div class="progress-line <?php echo in_array($order['TrangThai'], ['shipping', 'completed']) ? 'active' : ''; ?>"></div>
                    
                    <div class="progress-item <?php echo in_array($order['TrangThai'], ['shipping', 'completed']) ? 'active' : ''; ?>">
                        <div class="progress-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="progress-info">
                            <strong>Đang giao hàng</strong>
                            <span><?php echo $order['TrangThai'] === 'shipping' || $order['TrangThai'] === 'completed' ? 'Đang vận chuyển' : 'Chưa giao'; ?></span>
                        </div>
                    </div>
                    
                    <div class="progress-line <?php echo $order['TrangThai'] === 'completed' ? 'active' : ''; ?>"></div>
                    
                    <div class="progress-item <?php echo $order['TrangThai'] === 'completed' ? 'active' : ''; ?>">
                        <div class="progress-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="progress-info">
                            <strong>Đã giao</strong>
                            <span><?php echo $order['TrangThai'] === 'completed' ? 'Hoàn thành' : 'Chưa hoàn thành'; ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-grid">
                    <!-- Thông tin đơn hàng -->
                    <div class="detail-section">
                        <h2><i class="fas fa-info-circle"></i> Thông tin đơn hàng</h2>
                        
                        <div class="info-list">
                            <div class="info-row">
                                <span class="label">Người nhận:</span>
                                <span class="value"><?php echo htmlspecialchars($order['TenNguoiNhan']); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="label">Số điện thoại:</span>
                                <span class="value"><?php echo htmlspecialchars($order['SoDienThoai']); ?></span>
                            </div>
                            <?php if ($order['Email']): ?>
                                <div class="info-row">
                                    <span class="label">Email:</span>
                                    <span class="value"><?php echo htmlspecialchars($order['Email']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="info-row">
                                <span class="label">Địa chỉ giao hàng:</span>
                                <span class="value"><?php echo htmlspecialchars($order['DiaChi']); ?></span>
                            </div>
                            <?php if ($order['GhiChu']): ?>
                                <div class="info-row">
                                    <span class="label">Ghi chú:</span>
                                    <span class="value"><?php echo htmlspecialchars($order['GhiChu']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="info-row">
                                <span class="label">Phương thức thanh toán:</span>
                                <span class="value">
                                    <?php if ($order['PhuongThucThanhToan'] === 'COD'): ?>
                                        <span class="payment-badge cod">
                                            <i class="fas fa-money-bill-wave"></i> Thanh toán khi nhận hàng
                                        </span>
                                    <?php else: ?>
                                        <span class="payment-badge online">
                                            <i class="fas fa-credit-card"></i> Chuyển khoản ngân hàng
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sản phẩm -->
                    <div class="detail-section products-section">
                        <h2><i class="fas fa-box"></i> Sản phẩm đã đặt</h2>
                        
                        <div class="products-list">
                            <?php foreach ($order_items as $item): ?>
                                <div class="product-row">
                                    <div class="product-name">
                                        <i class="fas fa-book"></i>
                                        <div>
                                            <div><?php echo htmlspecialchars($item['TenSach']); ?></div>
                                            <small style="color: #94a3b8; font-size: 12px;"><i class="fas fa-barcode"></i> Mã: <?php echo htmlspecialchars($item['MaSach']); ?></small>
                                        </div>
                                    </div>
                                    <div class="product-quantity">
                                        x<?php echo $item['SoLuong']; ?>
                                    </div>
                                    <div class="product-price">
                                        <?php echo number_format($item['ThanhTien']); ?>đ
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="order-summary">
                            <div class="summary-row">
                                <span>Tạm tính:</span>
                                <span><?php echo number_format($order['TongTien'] - 30000); ?>đ</span>
                            </div>
                            <div class="summary-row">
                                <span>Phí vận chuyển:</span>
                                <span><?php echo $order['TongTien'] >= 300000 ? 'Miễn phí' : number_format(30000) . 'đ'; ?></span>
                            </div>
                            <div class="summary-row total">
                                <span>Tổng cộng:</span>
                                <span><?php echo number_format($order['TongTien']); ?>đ</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if ($order['PhuongThucThanhToan'] === 'online' && $order['TrangThai'] === 'pending'): ?>
                    <div class="payment-reminder">
                        <h3><i class="fas fa-exclamation-triangle"></i> Vui lòng hoàn tất thanh toán</h3>
                        <p>Đơn hàng của bạn sẽ được xử lý sau khi chúng tôi nhận được chuyển khoản.</p>
                        <div class="qr-section">
                            <img src="<?php echo $qr_info['qr_url']; ?>" alt="QR Code VietQR" class="qr-code">
                                                        <div class="bank-info">
                                <p><strong>Ngân hàng:</strong> <?php echo htmlspecialchars($qr_info['bank_name']); ?></p>
                                <p><strong>Số tài khoản:</strong> <?php echo htmlspecialchars($qr_info['account_number']); ?></p>
                                <p><strong>Chủ tài khoản:</strong> <?php echo htmlspecialchars($qr_info['account_name']); ?></p>
                                <p><strong>Số tiền:</strong> <span class="highlight"><?php echo number_format($qr_info['amount']); ?> VND</span></p>
                                <p><strong>Nội dung:</strong> <span class="highlight"><?php echo htmlspecialchars($qr_info['description']); ?></span></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="order-actions">
                    <?php if ($order['TrangThai'] === 'pending'): ?>
                        <button class="btn-cancel" onclick="cancelOrder(<?php echo $order_id; ?>)">
                            <i class="fas fa-times"></i> Hủy đơn hàng
                        </button>
                    <?php endif; ?>
                    <a href="<?php echo SITE_URL; ?>pages/user/profile.php#orders" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.order-detail-container {
    max-width: 1200px;
    margin: 0 auto;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 40px;
    padding-bottom: 25px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary-purple);
    text-decoration: none;
    margin-bottom: 15px;
    transition: all 0.3s;
}

.back-link:hover {
    gap: 12px;
    color: var(--light-purple);
}

.detail-header h1 {
    color: white;
    font-size: 32px;
    margin-bottom: 8px;
}

.detail-header p {
    color: var(--text-muted);
    font-size: 15px;
}

.header-status .status-badge {
    font-size: 16px;
    padding: 10px 20px;
}

/* Order Progress */
.order-progress {
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 40px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    overflow-x: auto;
}

.progress-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    min-width: 140px;
    opacity: 0.5;
    transition: all 0.3s;
}

.progress-item.active {
    opacity: 1;
}

.progress-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(30, 27, 75, 0.8);
    border: 3px solid rgba(124, 58, 237, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: rgba(255, 255, 255, 0.5);
    transition: all 0.3s;
}

.progress-item.active .progress-icon {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border-color: var(--primary-purple);
    color: white;
    box-shadow: 0 0 25px rgba(124, 58, 237, 0.6);
}

.progress-info {
    text-align: center;
}

.progress-info strong {
    color: white;
    font-size: 13px;
    display: block;
    margin-bottom: 5px;
}

.progress-info span {
    color: var(--text-muted);
    font-size: 12px;
}

.progress-line {
    flex: 1;
    height: 3px;
    background: rgba(124, 58, 237, 0.2);
    margin: 0 10px;
    position: relative;
    top: -25px;
}

.progress-line.active {
    background: linear-gradient(90deg, var(--primary-purple), var(--galaxy-pink));
}

/* Detail Grid */
.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.detail-section {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 20px;
    padding: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.detail-section h2 {
    color: white;
    font-size: 22px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 15px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
}

.info-row .label {
    color: var(--text-muted);
    font-size: 14px;
    min-width: 150px;
}

.info-row .value {
    color: white;
    font-size: 15px;
    font-weight: 500;
    text-align: right;
    flex: 1;
}

.payment-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.payment-badge.cod {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.payment-badge.online {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

/* Products Section */
.products-section {
    grid-column: 1 / -1;
}

.products-list {
    margin-bottom: 25px;
}

.product-row {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 20px;
    padding: 18px;
    background: rgba(30, 27, 75, 0.4);
    border-radius: 12px;
    margin-bottom: 12px;
    border: 1px solid rgba(124, 58, 237, 0.2);
    align-items: center;
}

.product-name {
    color: white;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.product-quantity {
    color: var(--text-muted);
    font-size: 14px;
    min-width: 60px;
    text-align: center;
}

.product-price {
    color: var(--primary-purple);
    font-size: 16px;
    font-weight: 700;
    min-width: 120px;
    text-align: right;
}

.order-summary {
    background: rgba(30, 27, 75, 0.6);
    border-radius: 12px;
    padding: 25px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    color: rgba(255, 255, 255, 0.9);
    font-size: 15px;
}

.summary-row.total {
    border-top: 2px solid rgba(124, 58, 237, 0.3);
    margin-top: 10px;
    padding-top: 20px;
    font-size: 20px;
    font-weight: 700;
    color: white;
}

.summary-row.total span:last-child {
    color: var(--primary-purple);
}

/* Payment Reminder */
.payment-reminder {
    background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(124, 58, 237, 0.2));
    border: 2px solid rgba(236, 72, 153, 0.4);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
}

.payment-reminder h3 {
    color: #fbbf24;
    font-size: 20px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-reminder > p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 25px;
}

.qr-section {
    display: flex;
    gap: 30px;
    align-items: center;
}

.qr-code {
    width: 200px;
    height: 200px;
    border-radius: 15px;
    border: 3px solid rgba(236, 72, 153, 0.5);
}

.bank-info p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 10px;
}

.bank-info .highlight {
    color: var(--primary-purple);
    font-weight: 700;
}

/* Actions */
.order-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-cancel,
.btn-back {
    padding: 14px 30px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    border: none;
}

.btn-cancel {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.btn-cancel:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(239, 68, 68, 0.6);
}

.btn-back {
    background: transparent;
    color: rgba(255, 255, 255, 0.8);
    border: 2px solid rgba(124, 58, 237, 0.5);
}

.btn-back:hover {
    border-color: var(--primary-purple);
    color: white;
}

@media (max-width: 1024px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .order-progress {
        padding: 25px;
    }
    
    .progress-item {
        min-width: 100px;
    }
}

@media (max-width: 768px) {
    .detail-header {
        flex-direction: column;
        gap: 20px;
    }
    
    .qr-section {
        flex-direction: column;
    }
    
    .qr-code {
        width: 250px;
        height: 250px;
    }
    
    .product-row {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .product-price {
        text-align: left;
    }
}
</style>

<script>
function cancelOrder(orderId) {
    if (!confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')) {
        return;
    }
    
    fetch('<?php echo SITE_URL; ?>api/cancel_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `order_id=${orderId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Hủy đơn hàng thành công');
            location.reload();
        } else {
            alert(data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi hủy đơn hàng');
    });
}
</script>



