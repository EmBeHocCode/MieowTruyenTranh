<?php
// header('Content-Type: application/json; charset=utf-8');
// require_once '../in/config.php';

// $response = ['success' => false, 'message' => ''];

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $action = $_POST['action'] ?? '';
    
//     switch ($action) {
//         case 'add':
//             $productId = intval($_POST['product_id'] ?? 0);
//             $productName = sanitize($_POST['product_name'] ?? '');
//             $price = floatval($_POST['price'] ?? 0);
//             $image = sanitize($_POST['image'] ?? '');
//             $quantity = intval($_POST['quantity'] ?? 1);
            
//             if ($productId > 0) {
//                 addToCart($productId, $productName, $price, $image, $quantity);
//                 $response['success'] = true;
//                 $response['message'] = 'Đã thêm vào giỏ hàng';
//                 $response['cart_count'] = getCartCount();
//                 $response['cart_total_items'] = getCartTotalItems();
//             } else {
//                 $response['message'] = 'Sản phẩm không hợp lệ';
//             }
//             break;
            
//         case 'update':
//             $productId = intval($_POST['product_id'] ?? 0);
//             $quantity = intval($_POST['quantity'] ?? 0);
            
//             if ($productId > 0) {
//                 updateCartQuantity($productId, $quantity);
//                 $response['success'] = true;
//                 $response['message'] = 'Đã cập nhật giỏ hàng';
//                 $response['cart_total'] = getCartTotal();
//                 $response['cart_count'] = getCartCount();
//             } else {
//                 $response['message'] = 'Sản phẩm không hợp lệ';
//             }
//             break;
            
//         case 'remove':
//             $productId = intval($_POST['product_id'] ?? 0);
            
//             if ($productId > 0) {
//                 removeFromCart($productId);
//                 $response['success'] = true;
//                 $response['message'] = 'Đã xóa khỏi giỏ hàng';
//                 $response['cart_count'] = getCartCount();
//             } else {
//                 $response['message'] = 'Sản phẩm không hợp lệ';
//             }
//             break;
            
//         case 'clear':
//             clearCart();
//             $response['success'] = true;
//             $response['message'] = 'Đã xóa toàn bộ giỏ hàng';
//             $response['cart_count'] = 0;
//             break;
            
//         default:
//             $response['message'] = 'Hành động không hợp lệ';
//     }
// } else {
//     $response['message'] = 'Phương thức không hợp lệ';
// }

// echo json_encode($response);

ob_start();
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
error_reporting(0);
require_once '../in/config.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $productId = intval($_POST['product_id'] ?? 0);
            $productName = sanitize($_POST['product_name'] ?? '');
            $price = floatval($_POST['price'] ?? 0);
            $image = sanitize($_POST['image'] ?? '');
            $quantity = intval($_POST['quantity'] ?? 1);
            
            if ($productId > 0) {
                addToCart($productId, $productName, $price, $image, $quantity);
                $response['success'] = true;
                $response['message'] = 'Đã thêm vào giỏ hàng';
                $response['cart_count'] = getCartCount();
                $response['cart_total_items'] = getCartTotalItems();
            } else {
                $response['message'] = 'Sản phẩm không hợp lệ';
            }
            break;
            
        case 'update':
            $productId = intval($_POST['product_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 0);
            
            if ($productId > 0) {
                updateCartQuantity($productId, $quantity);
                $response['success'] = true;
                $response['message'] = 'Đã cập nhật giỏ hàng';
                $response['cart_total'] = getCartTotal();
                $response['cart_count'] = getCartCount();
            } else {
                $response['message'] = 'Sản phẩm không hợp lệ';
            }
            break;
            
        case 'remove':
            $productId = intval($_POST['product_id'] ?? 0);
            
            if ($productId > 0) {
                removeFromCart($productId);
                $response['success'] = true;
                $response['message'] = 'Đã xóa khỏi giỏ hàng';
                $response['cart_count'] = getCartCount();
            } else {
                $response['message'] = 'Sản phẩm không hợp lệ';
            }
            break;
            
        case 'clear':
            clearCart();
            $response['success'] = true;
            $response['message'] = 'Đã xóa toàn bộ giỏ hàng';
            $response['cart_count'] = 0;
            break;
            
        default:
            $response['message'] = 'Hành động không hợp lệ';
    }
} else {
    $response['message'] = 'Phương thức không hợp lệ';
}

if (ob_get_length()) {
    ob_clean();
}
echo json_encode($response);
