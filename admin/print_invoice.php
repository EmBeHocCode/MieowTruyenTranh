<?php
require_once '../in/config.php';

// Chỉ admin/staff mới xem được
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    redirect('auth/login.php');
}

$db = new Database();
$conn = $db->connect();

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    die('Mã đơn hàng không hợp lệ.');
}

// Lấy thông tin đơn hàng
$stmt = $conn->prepare("SELECT d.*, u.username, u.email as user_email 
                        FROM donhang d 
                        LEFT JOIN users u ON d.user_id = u.id 
                        WHERE d.MaDonHang = ? 
                        LIMIT 1");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die('Không tìm thấy đơn hàng.');
}

// Lấy chi tiết sản phẩm
$stmt_items = $conn->prepare("SELECT * FROM chitietdonhang WHERE MaDonHang = ? ORDER BY MaChiTiet ASC");
$stmt_items->execute([$order_id]);
$order_items = $stmt_items->fetchAll();

$status_labels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn #<?php echo $order['MaDonHang']; ?> - MIEOWSHOP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background: #fff;
            color: #000;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 30px;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .company-info h1 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #7c3aed;
        }

        .company-info p {
            font-size: 13px;
            line-height: 1.6;
            color: #333;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .invoice-title p {
            font-size: 14px;
        }

        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .info-section h3 {
            font-size: 16px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e0e0e0;
        }

        .info-section p {
            font-size: 13px;
            line-height: 1.8;
            margin: 5px 0;
        }

        .info-section strong {
            display: inline-block;
            width: 120px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items-table thead {
            background: #f5f5f5;
        }

        .items-table th {
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #ddd;
        }

        .items-table td {
            padding: 10px 12px;
            font-size: 13px;
            border: 1px solid #ddd;
        }

        .items-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals {
            margin-left: auto;
            width: 350px;
            border-top: 2px solid #000;
            padding-top: 15px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
        }

        .total-row.grand-total {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #000;
            margin-top: 10px;
            padding-top: 15px;
        }

        .invoice-footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px dashed #ccc;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            text-align: center;
            margin-top: 60px;
        }

        .signature-box {
            text-align: center;
        }

        .signature-box p {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 60px;
        }

        .signature-line {
            border-top: 1px solid #000;
            padding-top: 5px;
            font-size: 12px;
            font-style: italic;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 25px;
            background: #7c3aed;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .print-button:hover {
            background: #6d28d9;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-shipping { background: #e0f2fe; color: #0369a1; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }

        .note-section {
            margin-top: 20px;
            padding: 15px;
            background: #f9fafb;
            border-left: 4px solid #7c3aed;
        }

        .note-section p {
            font-size: 13px;
            line-height: 1.6;
        }

        @media print {
            .print-button {
                display: none;
            }

            body {
                padding: 0;
            }

            .invoice-container {
                border: none;
                padding: 0;
            }

            @page {
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">
        🖨️ In hóa đơn
    </button>

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <h1>MIEOWSHOP</h1>
                <p>
                    <strong>Website bán truyện tranh trực tuyến</strong><br>
                    Địa chỉ: Thuận An, Bình Dương<br>
                    Hotline: 0888941220<br>
                    Email: mieowshopsite@gmail.com
                </p>
            </div>
            <div class="invoice-title">
                <h2>HÓA ĐƠN</h2>
                <p><strong>Mã đơn hàng:</strong> #<?php echo $order['MaDonHang']; ?></p>
                <p><strong>Ngày:</strong> <?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></p>
                <p>
                    <span class="status-badge status-<?php echo $order['TrangThai']; ?>">
                        <?php echo $status_labels[$order['TrangThai']] ?? $order['TrangThai']; ?>
                    </span>
                </p>
            </div>
        </div>

        <!-- Thông tin khách hàng và đơn hàng -->
        <div class="invoice-info">
            <div class="info-section">
                <h3>Thông tin khách hàng</h3>
                <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['TenNguoiNhan']); ?></p>
                <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['SoDienThoai']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['Email'] ?? 'N/A'); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['DiaChi']); ?></p>
            </div>

            <div class="info-section">
                <h3>Thông tin đơn hàng</h3>
                <p><strong>Mã đơn:</strong> #<?php echo $order['MaDonHang']; ?></p>
                <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></p>
                <p><strong>Thanh toán:</strong> <?php echo $order['PhuongThucThanhToan'] === 'COD' ? 'Thanh toán khi nhận hàng (COD)' : 'Thanh toán Online'; ?></p>
                <p><strong>Trạng thái:</strong> <?php echo $status_labels[$order['TrangThai']] ?? $order['TrangThai']; ?></p>
            </div>
        </div>

        <!-- Bảng sản phẩm -->
        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">STT</th>
                    <th>Tên sản phẩm</th>
                    <th class="text-center" style="width: 100px;">Số lượng</th>
                    <th class="text-right" style="width: 130px;">Đơn giá</th>
                    <th class="text-right" style="width: 130px;">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $stt = 1;
                $subtotal = 0;
                foreach ($order_items as $item): 
                    $subtotal += $item['ThanhTien'];
                ?>
                    <tr>
                        <td class="text-center"><?php echo $stt++; ?></td>
                        <td><?php echo htmlspecialchars($item['TenSach']); ?></td>
                        <td class="text-center"><?php echo $item['SoLuong']; ?></td>
                        <td class="text-right"><?php echo number_format($item['DonGia'], 0, ',', '.'); ?>₫</td>
                        <td class="text-right"><?php echo number_format($item['ThanhTien'], 0, ',', '.'); ?>₫</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Tổng tiền -->
        <div class="totals">
            <div class="total-row">
                <span>Tạm tính:</span>
                <span><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</span>
            </div>
            <div class="total-row">
                <span>Phí vận chuyển:</span>
                <span>
                    <?php 
                    $shipping = ($subtotal >= 300000) ? 0 : 30000;
                    echo $shipping > 0 ? number_format($shipping, 0, ',', '.') . '₫' : 'Miễn phí';
                    ?>
                </span>
            </div>
            <?php 
            $discount = $subtotal + $shipping - $order['TongTien'];
            if ($discount > 0): 
            ?>
                <div class="total-row">
                    <span>Giảm giá:</span>
                    <span style="color: #dc2626;">-<?php echo number_format($discount, 0, ',', '.'); ?>₫</span>
                </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>TỔNG CỘNG:</span>
                <span><?php echo number_format($order['TongTien'], 0, ',', '.'); ?>₫</span>
            </div>
        </div>

        <!-- Ghi chú -->
        <?php if (!empty($order['GhiChu'])): ?>
            <div class="note-section">
                <p><strong>Ghi chú từ khách hàng:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($order['GhiChu'])); ?></p>
            </div>
        <?php endif; ?>

        <!-- Footer và chữ ký -->
        <div class="invoice-footer">
            <p style="font-size: 12px; text-align: center; margin-bottom: 30px;">
                <em>Cảm ơn quý khách đã mua hàng tại MIEOWSHOP. Chúc quý khách có trải nghiệm đọc thú vị!</em>
            </p>

            <div class="signature-section">
                <div class="signature-box">
                    <p>Người mua hàng</p>
                    <div class="signature-line">(Ký và ghi rõ họ tên)</div>
                </div>
                <div class="signature-box">
                    <p>Người giao hàng</p>
                    <div class="signature-line">(Ký và ghi rõ họ tên)</div>
                </div>
            </div>

            <p style="font-size: 11px; text-align: center; margin-top: 30px; color: #666;">
                Hóa đơn được in từ hệ thống MIEOWSHOP • Ngày in: <?php echo date('d/m/Y H:i:s'); ?>
            </p>
        </div>
    </div>

    <script>
        // Tự động focus vào nút in khi trang load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.print-button').focus();
        });

        // Phím tắt Ctrl+P để in
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>
