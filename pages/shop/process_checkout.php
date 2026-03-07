<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/shop/cart.php');
}

$cart = getCart();
if (empty($cart)) {
    redirect('pages/shop/cart.php');
}

$total_items = 0;
foreach ($cart as $item) {
    $total_items += (int)$item['quantity'];
}

$current_user = getCurrentUser();
$user_id = $current_user ? $current_user['id'] : null;

// Lấy thông tin từ form
$name = sanitize($_POST['name'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$address = sanitize($_POST['address'] ?? '');
$note = sanitize($_POST['note'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'COD';

// Validate
$errors = [];
if (empty($name)) $errors[] = 'Vui lòng nhập họ tên';
if (empty($phone)) $errors[] = 'Vui lòng nhập số điện thoại';
if (empty($address)) $errors[] = 'Vui lòng nhập địa chỉ';

if (!empty($errors)) {
    setFlashMessage('error', implode('<br>', $errors));
    redirect('pages/shop/checkout.php');
}

// Tính tổng tiền
$cart_total = getCartTotal();

// Lấy phí ship từ đối tác vận chuyển (giống cart.php và checkout.php)
$db_settings = new Database();
$conn_settings = $db_settings->connect();

try {
    // Lấy đối tác vận chuyển mặc định
    $stmt = $conn_settings->query("SELECT setting_value FROM site_settings WHERE setting_key = 'default_shipping_partner'");
    $default_partner = $stmt->fetchColumn();
    
    if ($default_partner) {
        // Lấy thông tin từ bảng shipping_partners theo partner_code
        $stmt = $conn_settings->prepare("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE partner_code = ? AND is_active = 1");
        $stmt->execute([$default_partner]);
        $partner = $stmt->fetch();
        
        if ($partner) {
            $base_fee = (int)$partner['base_fee'];
            $free_threshold = (int)$partner['free_shipping_threshold'];
        } else {
            // Fallback: lấy partner active đầu tiên
            $stmt = $conn_settings->query("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1");
            $partner = $stmt->fetch();
            $base_fee = $partner ? (int)$partner['base_fee'] : 30000;
            $free_threshold = $partner ? (int)$partner['free_shipping_threshold'] : 300000;
        }
    } else {
        // Nếu chưa chọn, lấy partner active đầu tiên
        $stmt = $conn_settings->query("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1");
        $partner = $stmt->fetch();
        $base_fee = $partner ? (int)$partner['base_fee'] : 30000;
        $free_threshold = $partner ? (int)$partner['free_shipping_threshold'] : 300000;
    }
} catch (Exception $e) {
    // Fallback nếu lỗi
    $base_fee = 30000;
    $free_threshold = 300000;
}

$shipping_fee = $cart_total >= $free_threshold ? 0 : $base_fee;

$voucher_code = strtoupper(trim($_POST['voucher_code'] ?? ''));
$voucher_discount = 0;
$voucher_id = null;

if ($voucher_code !== '') {
    try {
        $stmt = $conn_settings->prepare("SELECT * FROM vouchers WHERE code = ? LIMIT 1");
        $stmt->execute([$voucher_code]);
        $voucher = $stmt->fetch();

        if (!$voucher || (int)$voucher['is_active'] !== 1) {
            throw new Exception('Voucher khong ton tai hoac dang tam tat.');
        }

        $now = date('Y-m-d H:i:s');
        if ($voucher['start_date'] > $now || $voucher['end_date'] < $now) {
            throw new Exception('Voucher da het han hoac chua hieu luc.');
        }

        if (!empty($voucher['max_uses']) && (int)$voucher['used_count'] >= (int)$voucher['max_uses']) {
            throw new Exception('Voucher da het luot su dung.');
        }

        if ((float)$voucher['min_order_value'] > $cart_total) {
            throw new Exception('Don hang chua dat gia tri toi thieu.');
        }

        if ($voucher['discount_type'] === 'fixed') {
            $voucher_discount = (float)$voucher['discount_value'];
        } else {
            $voucher_discount = $cart_total * ((float)$voucher['discount_value'] / 100);
        }

        if ($voucher_discount > $cart_total) {
            $voucher_discount = $cart_total;
        }

        $voucher_id = (int)$voucher['id'];
        $_SESSION['voucher'] = [
            'id' => $voucher_id,
            'code' => $voucher['code'],
            'discount_type' => $voucher['discount_type'],
            'discount_value' => (float)$voucher['discount_value'],
            'discount_amount' => $voucher_discount
        ];
    } catch (Exception $e) {
        unset($_SESSION['voucher']);
        setFlashMessage('error', $e->getMessage());
        redirect('pages/shop/checkout.php');
    }
} else {
    unset($_SESSION['voucher']);
}

$product_coupon_id = (int)($_POST['product_coupon_id'] ?? 0);
$shipping_coupon_id = (int)($_POST['shipping_coupon_id'] ?? 0);
$product_coupon_discount = 0;
$shipping_coupon_discount = 0;
$product_coupon = null;
$shipping_coupon = null;

if (($product_coupon_id > 0 || $shipping_coupon_id > 0) && !$user_id) {
    setFlashMessage('error', 'Vui lòng đăng nhập để sử dụng phiếu giảm giá.');
    redirect('pages/shop/checkout.php');
}

if ($user_id && ($product_coupon_id > 0 || $shipping_coupon_id > 0)) {
    try {
        $now = date('Y-m-d H:i:s');
        if ($product_coupon_id > 0) {
            $stmt = $conn_settings->prepare("
                SELECT uc.id AS user_coupon_id, uc.status, c.*
                FROM user_coupons uc
                INNER JOIN discount_coupons c ON c.id = uc.coupon_id
                WHERE uc.id = ? AND uc.user_id = ?
                LIMIT 1
            ");
            $stmt->execute([$product_coupon_id, $user_id]);
            $product_coupon = $stmt->fetch();

            if (!$product_coupon || $product_coupon['status'] !== 'unused') {
                throw new Exception('Phiếu giảm giá sách không hợp lệ.');
            }
            if ((int)$product_coupon['is_active'] !== 1 || $product_coupon['coupon_type'] !== 'product') {
                throw new Exception('Phiếu giảm giá sách không khả dụng.');
            }
            if ($product_coupon['start_date'] > $now || $product_coupon['end_date'] < $now) {
                throw new Exception('Phiếu giảm giá sách đã hết hạn hoặc chưa hiệu lực.');
            }
            if ((float)$product_coupon['min_order_value'] > $cart_total) {
                throw new Exception('Đơn hàng tối thiểu để dùng phiếu giảm giá sách.');
            }
            if ((int)$product_coupon['min_items'] > $total_items) {
                throw new Exception('Chưa đủ số lượng sản phẩm để dùng phiếu giảm giá sách.');
            }

            $base_subtotal = max(0, $cart_total - $voucher_discount);
            if ($product_coupon['discount_type'] === 'percentage') {
                $product_coupon_discount = $base_subtotal * ((float)$product_coupon['discount_value'] / 100);
            } else {
                $product_coupon_discount = (float)$product_coupon['discount_value'];
            }
            if ($product_coupon_discount > $base_subtotal) {
                $product_coupon_discount = $base_subtotal;
            }
        }

        if ($shipping_coupon_id > 0) {
            $stmt = $conn_settings->prepare("
                SELECT uc.id AS user_coupon_id, uc.status, c.*
                FROM user_coupons uc
                INNER JOIN discount_coupons c ON c.id = uc.coupon_id
                WHERE uc.id = ? AND uc.user_id = ?
                LIMIT 1
            ");
            $stmt->execute([$shipping_coupon_id, $user_id]);
            $shipping_coupon = $stmt->fetch();

            if (!$shipping_coupon || $shipping_coupon['status'] !== 'unused') {
                throw new Exception('Phiếu giảm phí vận chuyển không hợp lệ.');
            }
            if ((int)$shipping_coupon['is_active'] !== 1 || $shipping_coupon['coupon_type'] !== 'shipping') {
                throw new Exception('Phiếu giảm phí vận chuyển không khả dụng.');
            }
            if ($shipping_coupon['start_date'] > $now || $shipping_coupon['end_date'] < $now) {
                throw new Exception('Phiếu giảm phí vận chuyển đã hết hạn hoặc chưa hiệu lực.');
            }
            if ((float)$shipping_coupon['min_order_value'] > $cart_total) {
                throw new Exception('Đơn hàng tối thiểu để dùng phiếu giảm phí vận chuyển.');
            }
            if ((int)$shipping_coupon['min_items'] > $total_items) {
                throw new Exception('Chưa đủ số lượng sản phẩm để dùng phiếu giảm phí vận chuyển.');
            }

            if ($shipping_coupon['discount_type'] === 'percentage') {
                $shipping_coupon_discount = $shipping_fee * ((float)$shipping_coupon['discount_value'] / 100);
            } else {
                $shipping_coupon_discount = (float)$shipping_coupon['discount_value'];
            }
            if ($shipping_coupon_discount > $shipping_fee) {
                $shipping_coupon_discount = $shipping_fee;
            }
        }
    } catch (Exception $e) {
        setFlashMessage('error', $e->getMessage());
        redirect('pages/shop/checkout.php');
    }
}

$discounted_subtotal = max(0, $cart_total - $voucher_discount - $product_coupon_discount);
$shipping_after = max(0, $shipping_fee - $shipping_coupon_discount);
$total = $discounted_subtotal + $shipping_after;

if ($voucher_id) {
    $note = trim($note . ' | Voucher: ' . $voucher_code);
}

if ($product_coupon) {
    $note = trim($note . ' | Phiếu sách: ' . $product_coupon['title']);
}

if ($shipping_coupon) {
    $note = trim($note . ' | Phiếu ship: ' . $shipping_coupon['title']);
}

try {
    $db = new Database();
    $conn = $db->connect();
    
    // B?t d?u transaction
    $conn->beginTransaction();
    
    // Thï¿½m don hï¿½ng
    $sql = "INSERT INTO donhang (user_id, TenNguoiNhan, Email, SoDienThoai, DiaChi, GhiChu, TongTien, PhuongThucThanhToan, TrangThai) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $name, $email, $phone, $address, $note, $total, $payment_method]);
    
    $order_id = $conn->lastInsertId();
    
    // Thï¿½m chi ti?t don hï¿½ng vï¿½ c?p nh?t t?n kho
    $sql_detail = "INSERT INTO chitietdonhang (MaDonHang, MaSach, TenSach, SoLuong, DonGia, ThanhTien) 
                   VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_detail = $conn->prepare($sql_detail);
    
    // C?p nh?t s? lu?ng t?n kho
    $sql_update_stock = "UPDATE sach SET SoLuong = SoLuong - ?, SoLuongBan = COALESCE(SoLuongBan, 0) + ? WHERE MaSach = ?";
    $stmt_update_stock = $conn->prepare($sql_update_stock);
    
    foreach ($cart as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        
        // Ki?m tra t?n kho
        $check_stock = $conn->prepare("SELECT SoLuong FROM sach WHERE MaSach = ?");
        $check_stock->execute([$item['id']]);
        $stock = $check_stock->fetch();
        
        if ($stock && $stock['SoLuong'] < $item['quantity']) {
            throw new Exception("S?n ph?m '{$item['name']}' khï¿½ng d? s? lu?ng trong kho!");
        }
        
        // Thï¿½m chi ti?t don hï¿½ng
        $stmt_detail->execute([
            $order_id,
            $item['id'],
            $item['name'],
            $item['quantity'],
            $item['price'],
            $subtotal
        ]);
        
        // Tr? t?n kho vï¿½ tang s? lu?ng bï¿½n
        $stmt_update_stock->execute([$item['quantity'], $item['quantity'], $item['id']]);
    }
    
    if ($voucher_id) {
        $stmt = $conn->prepare("UPDATE vouchers SET used_count = used_count + 1 WHERE id = ?");
        $stmt->execute([$voucher_id]);

        if ($user_id) {
            $stmt = $conn->prepare("INSERT INTO voucher_usage (voucher_id, user_id, order_id, discount_amount) VALUES (?, ?, ?, ?)");
            $stmt->execute([$voucher_id, $user_id, $order_id, $voucher_discount]);
        }
    }

    if ($product_coupon && $user_id) {
        $stmt = $conn->prepare("UPDATE user_coupons 
            SET status = 'used', used_at = NOW(), order_id = ?, discount_amount = ?
            WHERE id = ? AND user_id = ? AND status = 'unused'");
        $stmt->execute([$order_id, $product_coupon_discount, $product_coupon_id, $user_id]);
    }

    if ($shipping_coupon && $user_id) {
        $stmt = $conn->prepare("UPDATE user_coupons 
            SET status = 'used', used_at = NOW(), order_id = ?, discount_amount = ?
            WHERE id = ? AND user_id = ? AND status = 'unused'");
        $stmt->execute([$order_id, $shipping_coupon_discount, $shipping_coupon_id, $user_id]);
    }

    // Commit transaction
    $conn->commit();
    
    // G?i email xï¿½c nh?n don hï¿½ng
    if (!empty($email)) {
        $order_items = [];
        foreach ($cart as $item) {
            $order_items[] = [
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity']
            ];
        }
        $order_info = [
            'MaDonHang' => $order_id,
            'TenNguoiNhan' => $name,
            'SoDienThoai' => $phone,
            'DiaChi' => $address,
            'PhuongThucThanhToan' => $payment_method,
            'TongTien' => $total,
            'NgayDat' => date('Y-m-d H:i:s')
        ];
        sendOrderConfirmationEmail($email, $order_info, $order_items);
    }
    
    // Xï¿½a gi? hï¿½ng
    clearCart();
    unset($_SESSION['voucher']);
    
    // Chuy?n d?n trang thï¿½nh cï¿½ng
    redirect('pages/user/order_success.php?order_id=' . $order_id);
    
} catch (Exception $e) {
    // Rollback n?u cï¿½ l?i
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    
    error_log("Order error: " . $e->getMessage());
    setFlashMessage('error', 'Cï¿½ l?i x?y ra khi d?t hï¿½ng. Vui lï¿½ng th? l?i sau.');
    redirect('pages/shop/checkout.php');
}
