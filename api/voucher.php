<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../in/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phuong thuc khong hop le.']);
    exit;
}

$action = $_POST['action'] ?? 'apply';

if ($action === 'remove') {
    unset($_SESSION['voucher']);
    echo json_encode(['success' => true, 'message' => 'Da xoa voucher.']);
    exit;
}

$code = strtoupper(trim($_POST['code'] ?? ''));
if ($code === '') {
    echo json_encode(['success' => false, 'message' => 'Vui long nhap ma voucher.']);
    exit;
}

$cart_total = getCartTotal();
if ($cart_total <= 0) {
    echo json_encode(['success' => false, 'message' => 'Gio hang dang trong.']);
    exit;
}

try {
    $db = new Database();
    $conn = $db->connect();
    $stmt = $conn->prepare("SELECT * FROM vouchers WHERE code = ? LIMIT 1");
    $stmt->execute([$code]);
    $voucher = $stmt->fetch();

    if (!$voucher) {
        echo json_encode(['success' => false, 'message' => 'Ma voucher khong ton tai.']);
        exit;
    }

    if ((int)$voucher['is_active'] !== 1) {
        echo json_encode(['success' => false, 'message' => 'Voucher dang tam tat.']);
        exit;
    }

    $now = date('Y-m-d H:i:s');
    if ($voucher['start_date'] > $now || $voucher['end_date'] < $now) {
        echo json_encode(['success' => false, 'message' => 'Voucher da het han hoac chua hieu luc.']);
        exit;
    }

    if (!empty($voucher['max_uses']) && (int)$voucher['used_count'] >= (int)$voucher['max_uses']) {
        echo json_encode(['success' => false, 'message' => 'Voucher da het luot su dung.']);
        exit;
    }

    if ((float)$voucher['min_order_value'] > $cart_total) {
        echo json_encode(['success' => false, 'message' => 'Don hang chua dat gia tri toi thieu.']);
        exit;
    }

    $discount_amount = 0;
    if ($voucher['discount_type'] === 'fixed') {
        $discount_amount = (float)$voucher['discount_value'];
    } else {
        $discount_amount = $cart_total * ((float)$voucher['discount_value'] / 100);
    }

    if ($discount_amount > $cart_total) {
        $discount_amount = $cart_total;
    }

    $_SESSION['voucher'] = [
        'id' => (int)$voucher['id'],
        'code' => $voucher['code'],
        'discount_type' => $voucher['discount_type'],
        'discount_value' => (float)$voucher['discount_value'],
        'discount_amount' => $discount_amount
    ];

    echo json_encode([
        'success' => true,
        'message' => 'Ap dung voucher thanh cong.',
        'discount_amount' => $discount_amount,
        'cart_total' => $cart_total,
        'code' => $voucher['code']
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Co loi xay ra, vui long thu lai.']);
}
