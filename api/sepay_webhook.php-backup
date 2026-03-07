<?php
require_once '../in/config.php';

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

$expectedToken = defined('SEPAY_WEBHOOK_TOKEN') ? SEPAY_WEBHOOK_TOKEN : '';
$providedToken = $_GET['token'] ?? '';
if ($expectedToken !== '' && !hash_equals($expectedToken, $providedToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid token.']);
    exit;
}

$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

if (!is_array($payload) || empty($payload)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Empty payload.']);
    exit;
}

$data = $payload['data'] ?? ($payload['transaction'] ?? $payload);

function pickValue(array $sources, array $keys) {
    foreach ($sources as $source) {
        if (!is_array($source)) {
            continue;
        }
        foreach ($keys as $key) {
            if (array_key_exists($key, $source) && $source[$key] !== '' && $source[$key] !== null) {
                return $source[$key];
            }
        }
    }
    return null;
}

function normalizeAmount($value) {
    if ($value === null || $value === '') {
        return null;
    }
    if (is_string($value)) {
        $value = str_replace([',', ' '], '', $value);
    }
    return (float)$value;
}

function extractOrderIdFromText($text) {
    if (!is_string($text) || $text === '') {
        return null;
    }
    if (preg_match('/\bDH(\d{1,10})\b/i', $text, $matches)) {
        return (int)$matches[1];
    }
    if (preg_match('/\b[A-Z]{4}(\d{6})\b/', strtoupper($text), $matches)) {
        return (int)$matches[1];
    }
    return null;
}

$sources = [$data, $payload];
$amountRaw = pickValue($sources, ['amount', 'transferAmount', 'transactionAmount', 'creditAmount', 'value', 'money', 'soTien']);
$content = pickValue($sources, ['content', 'description', 'transactionContent', 'remark', 'message', 'noiDung']);
$code = pickValue($sources, ['code', 'paymentCode', 'orderCode', 'reference']);
$transferType = pickValue($sources, ['transferType', 'type', 'direction', 'transactionType']);

if ($transferType !== null) {
    $transferType = strtolower((string)$transferType);
    if (in_array($transferType, ['out', 'debit', 'withdraw', 'expense'], true)) {
        echo json_encode(['success' => true, 'message' => 'Ignored outgoing transaction.']);
        exit;
    }
}

$orderId = extractOrderIdFromText($code);
if (!$orderId) {
    $orderId = extractOrderIdFromText($content);
}

if (!$orderId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Order code not found.']);
    exit;
}

$amount = normalizeAmount($amountRaw);

try {
    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("SELECT MaDonHang, TongTien, TrangThai, PhuongThucThanhToan FROM donhang WHERE MaDonHang = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if (!$order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
        exit;
    }

    if ($order['PhuongThucThanhToan'] !== 'online') {
        echo json_encode(['success' => true, 'message' => 'Order is not online payment.']);
        exit;
    }

    if ($order['TrangThai'] !== 'pending') {
        echo json_encode(['success' => true, 'message' => 'Order already processed.']);
        exit;
    }

    if ($amount !== null) {
        $orderTotal = (float)$order['TongTien'];
        if ($amount + 0.01 < $orderTotal) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Amount does not match order total.']);
            exit;
        }
    }

    $stmt = $conn->prepare("UPDATE donhang SET TrangThai = 'confirmed', NgayCapNhat = NOW() WHERE MaDonHang = ? AND TrangThai = 'pending'");
    $stmt->execute([$orderId]);

    echo json_encode(['success' => true, 'message' => 'Order confirmed.', 'order_id' => $orderId]);
} catch (Exception $e) {
    error_log('SePay webhook error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error.']);
}
