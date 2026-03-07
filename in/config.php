<?php
// ===================================
// PRODUCTION SITE CONFIGURATION
// Cập nhật URL sau khi có domain từ InfinityFree
// ===================================

header('Content-Type: text/html; charset=utf-8');
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
mb_regex_encoding('UTF-8');

// Error Reporting (Production mode)
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../storage/error.log');

// Session configuration
$sessionPath = __DIR__ . '/../storage/sessions';
if (!is_dir($sessionPath)) {
    @mkdir($sessionPath, 0755, true);
}
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    ini_set('session.save_path', $sessionPath);
}

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Site Configuration
define('SITE_NAME', 'MieowShop');
define('SITE_URL', 'https://mieowparadise.io.vn/');
define('SITE_TITLE', 'MieowShop - Cửa Hàng Truyện Tranh');
define('SITE_DESCRIPTION', 'Cửa hàng truyện tranh hàng đầu Việt Nam');
define('SITE_KEYWORDS', 'truyện tranh, manga, manhwa, manhua, comic');

// Asset Version - Chỉ cần đổi số này khi update CSS/JS để bust cache
define('ASSET_VERSION', '20250101');

// SePay Webhook Security Token (optional - để trống nếu không dùng)
define('SEPAY_WEBHOOK_TOKEN', 'mieowtoken050525'); // Để trống = không yêu cầu token

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Include database config
require_once __DIR__ . '/../database/config.php';

// Load site settings from database with caching
function loadSiteSettings() {
    // Cache trong session, chỉ load 1 lần
    if (isset($_SESSION['site_settings_cache']) && isset($_SESSION['settings_loaded_time'])) {
        // Cache 5 phút
        if (time() - $_SESSION['settings_loaded_time'] < 300) {
            return $_SESSION['site_settings_cache'];
        }
    }
    
    try {
        $db = new Database();
        $conn = $db->connect();
        $stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings");
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        // Cache vào session
        $_SESSION['site_settings_cache'] = $settings;
        $_SESSION['settings_loaded_time'] = time();
        
        return $settings;
    } catch (Exception $e) {
        // Fallback to cached settings if DB fails
        return $_SESSION['site_settings_cache'] ?? [];
    }
}

$site_settings = loadSiteSettings();

// Check maintenance mode AFTER loading settings
$currentPath = $_SERVER['REQUEST_URI'] ?? '';
$isAdminArea = (strpos($currentPath, '/admin/') !== false || 
                strpos($currentPath, '/staff/') !== false || 
                strpos($currentPath, '/auth/') !== false);

if (!$isAdminArea && 
    isset($site_settings['maintenance_mode']) && 
    $site_settings['maintenance_mode'] == '1') {
    
    // Cho phép admin/staff vào
    if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'staff'])) {
        http_response_code(503);
        ?>
        <!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Bảo Trì - MieowShop</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body {
                    font-family: 'Inter', -apple-system, sans-serif;
                    background: linear-gradient(135deg, #1e1b4b 0%, #3b0764 100%);
                    color: #fff;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-height: 100vh;
                    padding: 20px;
                }
                .container { text-align: center; max-width: 600px; }
                .icon { font-size: 120px; margin-bottom: 30px; animation: pulse 2s infinite; }
                @keyframes pulse {
                    0%, 100% { transform: scale(1); opacity: 1; }
                    50% { transform: scale(1.1); opacity: 0.8; }
                }
                h1 {
                    font-size: 3rem;
                    margin-bottom: 20px;
                    background: linear-gradient(135deg, #fbbf24, #f59e0b);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                }
                p { font-size: 1.2rem; color: #e2e8f0; margin-bottom: 30px; }
                .social { display: flex; gap: 20px; justify-content: center; }
                .social a {
                    color: #fbbf24;
                    text-decoration: none;
                    font-size: 2rem;
                    transition: transform 0.3s;
                }
                .social a:hover { transform: scale(1.2); }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="icon">🔧</div>
                <h1>Website Đang Bảo Trì</h1>
                <p>Chúng tôi đang nâng cấp hệ thống để mang đến trải nghiệm tốt hơn.<br>Vui lòng quay lại sau ít phút!</p>
                <div class="social">
                    <a href="https://facebook.com/mieowshop" title="Facebook">📘</a>
                    <a href="https://instagram.com/mieowshop" title="Instagram">📷</a>
                    <a href="mailto:mieowshopsite@gmail.com" title="Email">✉️</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}

require_once __DIR__ . '/cart_functions.php';
require_once __DIR__ . '/email_functions.php';

// Helper Functions
function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

// Check if cart is enabled
function isCartEnabled() {
    global $site_settings;
    return isset($site_settings['enable_cart']) && $site_settings['enable_cart'] == '1';
}

// Get setting value
function getSetting($key, $default = '') {
    global $site_settings;
    return $site_settings[$key] ?? $default;
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin';
}

function isStaff() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] == 'staff';
}

function isAdminOrStaff() {
    return isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['admin', 'staff'], true);
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateToken() {
    return bin2hex(random_bytes(32));
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

function formatPrice($price) {
    return number_format($price, 0, ',', '.') . 'đ';
}

function formatDate($date) {
    return date('d/m/Y H:i', strtotime($date));
}

function buildTransferCode($orderId) {
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
    $seed = ($orderId * 7919) % 456976;
    $prefix = '';
    for ($i = 0; $i < 4; $i++) {
        $prefix = $alphabet[$seed % 26] . $prefix;
        $seed = intdiv($seed, 26);
    }
    return $prefix . str_pad((string)$orderId, 6, '0', STR_PAD_LEFT);
}

function getBankTransferConfig() {
    return [
        'bank_code' => 'MB',
        'bank_name' => 'MBBank',
        'account_number' => '0888941220',
        'account_name' => 'NGUYEN LAM HUNG'
    ];
}

function generateVietQR($bankCode, $accountNumber, $accountName, $amount, $description) {
    $amount = max(0, (int)$amount);
    $description = trim((string)$description);
    $accountName = trim((string)$accountName);

    $apiUrl = "https://img.vietqr.io/image/{$bankCode}-{$accountNumber}-compact2.jpg";
    $params = [
        'amount' => $amount,
        'addInfo' => $description,
        'accountName' => $accountName
    ];
    $queryString = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    return $apiUrl . '?' . $queryString;
}

function generateBankQRCode($orderInfo) {
    $bankConfig = getBankTransferConfig();
    $orderId = $orderInfo['order_id'] ?? '';
    $customerName = $orderInfo['customer_name'] ?? '';
    $amount = $orderInfo['amount'] ?? 0;
    $description = trim((string)($orderInfo['description'] ?? ''));

    if ($description === '') {
        $description = 'DH' . $orderId . ' ' . $customerName;
    }

    $qrUrl = generateVietQR(
        $bankConfig['bank_code'],
        $bankConfig['account_number'],
        $bankConfig['account_name'],
        $amount,
        $description
    );

    return [
        'qr_url' => $qrUrl,
        'bank_code' => $bankConfig['bank_code'],
        'bank_name' => $bankConfig['bank_name'],
        'account_number' => $bankConfig['account_number'],
        'account_name' => $bankConfig['account_name'],
        'amount' => $amount,
        'description' => $description
    ];
}
