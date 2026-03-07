<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$order_id = intval($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    redirect('');
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Lấy thông tin đơn hàng
    $sql = "SELECT * FROM donhang WHERE MaDonHang = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    if (!$order) {
        redirect('');
    }
    
    // Lấy chi tiết đơn hàng
    $sql_detail = "SELECT * FROM chitietdonhang WHERE MaDonHang = ?";
    $stmt_detail = $conn->prepare($sql_detail);
    $stmt_detail->execute([$order_id]);
    $order_items = $stmt_detail->fetchAll();

    // Tạo mã chuyển khoản tự động với format: DH#000012 TênKhách
    $transfer_code = 'DH' . str_pad($order_id, 6, '0', STR_PAD_LEFT);
    $customer_name = preg_replace('/[^a-zA-Z0-9\s]/', '', $order['TenNguoiNhan']); // Loại bỏ ký tự đặc biệt
    $transfer_content = $transfer_code . ' ' . $customer_name;
    
    $qr_info = null;
    if ($order['PhuongThucThanhToan'] === 'online') {
        $qr_info = generateBankQRCode([
            'order_id' => $order_id,
            'customer_name' => $customer_name,
            'amount' => $order['TongTien'],
            'description' => $transfer_content // Nội dung tự động: DH#000012 Administrator
        ]);
    }
    
} catch (Exception $e) {
    redirect('');
}

$title = "Đặt hàng thành công - " . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="vi">
<?php include '../../in/head.php'; ?>
<body>
    <?php include '../../in/header.php'; ?>
    
    <main class="page-wrapper">
        <div class="container" style="padding: 60px 20px;">
            <div class="success-container">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>Đặt hàng thành công!</h1>
                <p class="success-message">Cảm ơn bạn đã đặt hàng tại <?php echo SITE_NAME; ?></p>
                
                <div class="order-info-box">
                    <h3><i class="fas fa-receipt"></i> Thông tin đơn hàng</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="label">Mã đơn hàng:</span>
                            <span class="value">#<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Ngày đặt:</span>
                            <span class="value"><?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Người nhận:</span>
                            <span class="value"><?php echo htmlspecialchars($order['TenNguoiNhan']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Số điện thoại:</span>
                            <span class="value"><?php echo htmlspecialchars($order['SoDienThoai']); ?></span>
                        </div>
                        <div class="info-item full-width">
                            <span class="label">Địa chỉ:</span>
                            <span class="value"><?php echo htmlspecialchars($order['DiaChi']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Phương thức thanh toán:</span>
                            <span class="value">
                                <?php if ($order['PhuongThucThanhToan'] === 'COD'): ?>
                                    <span class="badge cod">Thanh toán khi nhận hàng</span>
                                <?php else: ?>
                                    <span class="badge online">Chuyển khoản ngân hàng</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="label">Trạng thái:</span>
                            <span class="value"><span class="badge pending">Chờ xác nhận</span></span>
                        </div>
                    </div>
                </div>
                
                <?php if ($order['PhuongThucThanhToan'] === 'online' && $qr_info): ?>
                    <div class="payment-instruction">
                        <h3><i class="fas fa-qrcode"></i> Hướng dẫn thanh toán</h3>
                        <div class="qr-payment">
                            <img src="<?php echo $qr_info['qr_url']; ?>" alt="QR Code VietQR" class="qr-image">
                                                        <div class="bank-details">
                                <p><strong>Ngân hàng:</strong> <?php echo htmlspecialchars($qr_info['bank_name']); ?></p>
                                <p><strong>Số tài khoản:</strong> <?php echo htmlspecialchars($qr_info['account_number']); ?></p>
                                <p><strong>Chủ tài khoản:</strong> <?php echo htmlspecialchars($qr_info['account_name']); ?></p>
                                <p><strong>Số tiền:</strong> <span class="highlight"><?php echo number_format($qr_info['amount']); ?> VND</span></p>
                                <p><strong>Nội dung:</strong> <span class="highlight"><?php echo htmlspecialchars($qr_info['description']); ?></span></p>
                            </div>
                        </div>
                        <div class="notice">
                            <i class="fas fa-info-circle"></i>
                            Đơn hàng sẽ được xử lý sau khi chúng tôi nhận được chuyển khoản của bạn (thường trong vòng 1-2 giờ)
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="order-items-section">
                    <h3><i class="fas fa-box"></i> Sản phẩm đã đặt</h3>
                    <div class="items-list">
                        <?php foreach ($order_items as $item): ?>
                            <div class="item-row">
                                <div class="item-name"><?php echo htmlspecialchars($item['TenSach']); ?></div>
                                <div class="item-quantity">x<?php echo $item['SoLuong']; ?></div>
                                <div class="item-price"><?php echo number_format($item['ThanhTien']); ?>đ</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="total-row">
                        <span>Tổng cộng:</span>
                        <span class="total-amount"><?php echo number_format($order['TongTien']); ?>đ</span>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <a href="<?php echo SITE_URL; ?>" class="btn-primary">
                        <i class="fas fa-home"></i> Về trang chủ
                    </a>
                    <a href="<?php echo SITE_URL; ?>pages/shop/products.php" class="btn-secondary">
                        <i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.success-container {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.success-icon {
    font-size: 120px;
    color: #10b981;
    margin-bottom: 30px;
    animation: scaleIn 0.5s ease-out;
}

@keyframes scaleIn {
    from {
        transform: scale(0);
    }
    to {
        transform: scale(1);
    }
}

.success-container h1 {
    color: white;
    font-size: 36px;
    margin-bottom: 15px;
}

.success-message {
    color: rgba(255, 255, 255, 0.8);
    font-size: 18px;
    margin-bottom: 40px;
}

.order-info-box,
.payment-instruction,
.order-items-section {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    padding: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-bottom: 25px;
    text-align: left;
}

.order-info-box h3,
.payment-instruction h3,
.order-items-section h3 {
    color: var(--primary-purple);
    font-size: 22px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

.info-item .label {
    color: var(--text-muted);
    font-size: 14px;
}

.info-item .value {
    color: white;
    font-size: 16px;
    font-weight: 500;
}

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.badge.cod {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge.online {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.badge.pending {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.qr-payment {
    display: flex;
    gap: 30px;
    align-items: center;
    margin: 20px 0;
}

.qr-image {
    width: 250px;
    height: 250px;
    border-radius: 15px;
    border: 3px solid rgba(124, 58, 237, 0.5);
}

.bank-details {
    flex: 1;
}

.bank-details p {
    color: rgba(255, 255, 255, 0.9);
    margin: 12px 0;
    font-size: 15px;
}

.bank-details .highlight {
    color: var(--primary-purple);
    font-weight: 600;
}

.notice {
    background: rgba(16, 185, 129, 0.2);
    padding: 15px;
    border-radius: 8px;
    color: #10b981;
    font-size: 14px;
}

.items-list {
    margin: 20px 0;
}

.item-row {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 20px;
    padding: 15px 0;
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
    color: rgba(255, 255, 255, 0.9);
}

.item-row:last-child {
    border-bottom: none;
}

.item-price {
    color: var(--primary-purple);
    font-weight: 600;
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding-top: 20px;
    border-top: 2px solid rgba(124, 58, 237, 0.3);
    margin-top: 20px;
    font-size: 20px;
    font-weight: bold;
    color: white;
}

.total-amount {
    color: var(--primary-purple);
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 40px;
}

.btn-primary,
.btn-secondary {
    padding: 15px 35px;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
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

@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .qr-payment {
        flex-direction: column;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-primary,
    .btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
// Play success sound when page loads
document.addEventListener('DOMContentLoaded', function() {
    const orderSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
    orderSuccessSound.volume = 0.5;
    
    // Play sound after a short delay
    setTimeout(() => {
        orderSuccessSound.play().catch(err => console.log('Sound play prevented:', err));
    }, 500);
});
</script>









