<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Giỏ hàng - " . SITE_NAME;
$cart = getCart();
$cart_total = getCartTotal();

// Lấy phí ship từ đối tác vận chuyển được chọn
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Lấy đối tác vận chuyển mặc định
    $stmt = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'default_shipping_partner'");
    $default_partner = $stmt->fetchColumn();
    
    if ($default_partner) {
        // Lấy thông tin từ bảng shipping_partners
        $stmt = $conn->prepare("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE partner_code = ? AND is_active = 1");
        $stmt->execute([$default_partner]);
        $partner = $stmt->fetch();
        
        if ($partner) {
            $shipping_fee = (int)$partner['base_fee'];
            $free_shipping_threshold = (int)$partner['free_shipping_threshold'];
        } else {
            // Fallback: lấy partner active đầu tiên
            $stmt = $conn->query("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1");
            $partner = $stmt->fetch();
            $shipping_fee = $partner ? (int)$partner['base_fee'] : 30000;
            $free_shipping_threshold = $partner ? (int)$partner['free_shipping_threshold'] : 300000;
        }
    } else {
        // Nếu chưa chọn, lấy partner active đầu tiên
        $stmt = $conn->query("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1");
        $partner = $stmt->fetch();
        $shipping_fee = $partner ? (int)$partner['base_fee'] : 30000;
        $free_shipping_threshold = $partner ? (int)$partner['free_shipping_threshold'] : 300000;
    }
} catch (Exception $e) {
    // Fallback nếu không lấy được từ DB
    $shipping_fee = 30000;
    $free_shipping_threshold = 300000;
}
?>
<!DOCTYPE html>
<html lang="vi">
<?php include '../../in/head.php'; ?>
<body>
    <?php include '../../in/header.php'; ?>
    
    <main class="page-wrapper">
        <div class="container" style="padding: 60px 20px;">
            <section class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn
                </h1>
            </section>
            
            <?php if (empty($cart)): ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>Giỏ hàng trống</h2>
                    <p>Chưa có sản phẩm nào trong giỏ hàng của bạn</p>
                    <a href="<?php echo SITE_URL; ?>" class="btn-primary-lg">
                        <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                </div>
            <?php else: ?>
                <div class="cart-container">
                    <div class="cart-items">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item): ?>
                                    <tr data-product-id="<?php echo $item['id']; ?>">
                                        <td class="product-info">
                                            <img src="<?php echo SITE_URL; ?>assets/images/books/<?php echo htmlspecialchars($item['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                 onerror="this.src='<?php echo SITE_URL; ?>assets/images/books/default.jpg'">
                                            <div class="product-details">
                                                <span class="product-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                                <span class="product-code">Mã: <?php echo htmlspecialchars($item['id']); ?></span>
                                            </div>
                                        </td>
                                        <td class="price"><?php echo number_format($item['price']); ?>đ</td>
                                        <td class="quantity">
                                            <div class="quantity-selector">
                                                <button onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                                <input type="number" value="<?php echo $item['quantity']; ?>" 
                                                       min="1" 
                                                       onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                                                <button onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                            </div>
                                        </td>
                                        <td class="subtotal"><?php echo number_format($item['price'] * $item['quantity']); ?>đ</td>
                                        <td class="remove">
                                            <button onclick="removeFromCart(<?php echo $item['id']; ?>)" class="btn-remove">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="cart-summary">
                        <h3><i class="fas fa-calculator"></i> Tổng đơn hàng</h3>
                        <div class="summary-row">
                            <span>Tạm tính:</span>
                            <span class="cart-subtotal"><?php echo number_format($cart_total); ?>đ</span>
                        </div>
                        <div class="summary-row">
                            <span>Phí vận chuyển:</span>
                            <span><?php echo $cart_total >= $free_shipping_threshold ? 'Miễn phí' : number_format($shipping_fee) . 'đ'; ?></span>
                        </div>
                        <?php if ($cart_total < $free_shipping_threshold): ?>
                            <div class="shipping-note">
                                <i class="fas fa-info-circle"></i>
                                Mua thêm <?php echo number_format($free_shipping_threshold - $cart_total); ?>đ để được freeship
                            </div>
                        <?php endif; ?>
                        <hr>
                        <div class="summary-row total">
                            <span>Tổng cộng:</span>
                            <span class="cart-total">
                                <?php echo number_format($cart_total + ($cart_total >= $free_shipping_threshold ? 0 : $shipping_fee)); ?>đ
                            </span>
                        </div>
                        <a href="<?php echo SITE_URL; ?>pages/shop/checkout.php" class="btn-checkout">
                            <i class="fas fa-credit-card"></i> Thanh toán
                        </a>
                        <a href="<?php echo SITE_URL; ?>" class="btn-continue">
                            <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
    
    <script>
    function updateQuantity(productId, quantity) {
        quantity = parseInt(quantity);
        if (quantity < 1) quantity = 1;
        
        fetch('<?php echo SITE_URL; ?>api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update&product_id=${productId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
    
    function removeFromCart(productId) {
        if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
            fetch('<?php echo SITE_URL; ?>api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=remove&product_id=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
        }
    }
    </script>
</body>
</html>

<style>
.empty-cart {
    text-align: center;
    padding: 80px 20px;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.empty-cart i {
    font-size: 100px;
    color: var(--text-muted);
    opacity: 0.5;
    margin-bottom: 20px;
}

.empty-cart h2 {
    color: white;
    font-size: 32px;
    margin-bottom: 15px;
}

.empty-cart p {
    color: var(--text-muted);
    font-size: 18px;
    margin-bottom: 30px;
}

.cart-container {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 30px;
    margin-top: 30px;
}

.cart-table {
    width: 100%;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    overflow: hidden;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.cart-table thead {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
}

.cart-table th,
.cart-table td {
    padding: 20px;
    text-align: left;
    color: white;
}

.product-details {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.product-name {
    font-weight: 500;
}

.product-code {
    font-size: 12px;
    color: #94a3b8;
}

.product-code i {
    font-size: 11px;
}

.cart-table th {
    font-weight: 600;
}

.cart-table tbody tr {
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
}

.cart-table tbody tr:last-child {
    border-bottom: none;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.product-info img {
    width: 80px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-selector button {
    width: 35px;
    height: 35px;
    background: var(--primary-purple);
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 18px;
    font-weight: bold;
}

.quantity-selector button:hover {
    background: var(--galaxy-pink);
}

.quantity-selector input {
    width: 60px;
    height: 35px;
    text-align: center;
    border: 2px solid rgba(124, 58, 237, 0.5);
    background: rgba(30, 27, 75, 0.6);
    color: white;
    border-radius: 5px;
    font-size: 16px;
}

.btn-remove {
    background: transparent;
    color: #ef4444;
    border: none;
    cursor: pointer;
    font-size: 20px;
    padding: 10px;
    transition: all 0.3s;
}

.btn-remove:hover {
    color: #dc2626;
    transform: scale(1.2);
}

.cart-summary {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    padding: 25px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    height: fit-content;
}

.cart-summary h3 {
    color: white;
    font-size: 22px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 15px;
    font-size: 16px;
}

.summary-row.total {
    font-size: 22px;
    font-weight: bold;
    color: var(--primary-purple);
    margin-top: 15px;
}

.shipping-note {
    background: rgba(16, 185, 129, 0.2);
    padding: 12px;
    border-radius: 8px;
    color: #10b981;
    font-size: 14px;
    margin: 15px 0;
}

.btn-checkout,
.btn-continue {
    display: block;
    width: 100%;
    padding: 15px;
    text-align: center;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    margin-top: 15px;
    transition: all 0.3s;
}

.btn-checkout {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    color: white;
}

.btn-checkout:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.6);
}

.btn-continue {
    background: transparent;
    color: rgba(255, 255, 255, 0.8);
    border: 2px solid rgba(124, 58, 237, 0.5);
}

.btn-continue:hover {
    border-color: var(--primary-purple);
    color: white;
}

@media (max-width: 1024px) {
    .cart-container {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .cart-table {
        font-size: 14px;
    }
    
    .cart-table th,
    .cart-table td {
        padding: 10px;
    }
    
    .product-info img {
        width: 60px;
        height: 75px;
    }
}
</style>
