<?php
/**
 * Cart Helper Functions
 * Quản lý giỏ hàng bằng Session
 */

// Khởi tạo giỏ hàng
function initCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

// Thêm sản phẩm vào giỏ
function addToCart($productId, $productName, $price, $image, $quantity = 1) {
    // Check if cart is enabled
    if (!isCartEnabled()) {
        return false;
    }
    
    initCart();
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'id' => $productId,
            'name' => $productName,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity
        ];
    }
    
    return true;
}

// Cập nhật số lượng
function updateCartQuantity($productId, $quantity) {
    initCart();
    
    if ($quantity <= 0) {
        removeFromCart($productId);
    } else if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] = $quantity;
    }
    
    return true;
}

// Xóa sản phẩm khỏi giỏ
function removeFromCart($productId) {
    initCart();
    
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
    
    return true;
}

// Lấy giỏ hàng
function getCart() {
    initCart();
    return $_SESSION['cart'];
}

// Đếm số sản phẩm trong giỏ
function getCartCount() {
    initCart();
    return count($_SESSION['cart']);
}

// Đếm tổng số lượng items
function getCartTotalItems() {
    initCart();
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['quantity'];
    }
    return $total;
}

// Tính tổng tiền
function getCartTotal() {
    initCart();
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Xóa toàn bộ giỏ hàng
function clearCart() {
    $_SESSION['cart'] = [];
    return true;
}

// Kiểm tra sản phẩm có trong giỏ không
function isInCart($productId) {
    initCart();
    return isset($_SESSION['cart'][$productId]);
}
