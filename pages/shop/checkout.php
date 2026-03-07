<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Thanh toán - " . SITE_NAME;
$cart = getCart();
$cart_total = getCartTotal();
$total_items = 0;
foreach ($cart as $item) {
    $total_items += (int)$item['quantity'];
}
$current_user = getCurrentUser();
$voucher_session = $_SESSION['voucher'] ?? null;
$voucher_code = $voucher_session['code'] ?? '';
$voucher_discount = 0;
if ($voucher_session) {
    if (($voucher_session['discount_type'] ?? '') === 'fixed') {
        $voucher_discount = (float)($voucher_session['discount_value'] ?? 0);
    } else {
        $voucher_discount = $cart_total * ((float)($voucher_session['discount_value'] ?? 0) / 100);
    }
    if ($voucher_discount > $cart_total) {
        $voucher_discount = $cart_total;
    }
}

// LÃ¡ÂºÂ¥y phÄ‚Â­ ship tÃ¡Â»Â« Ã¯Â¿Â½'Ã¯Â¿Â½'i tÄ‚Â¡c vÃ¡ÂºÂ­n chuyÃ¯Â¿Â½fn Ã¯Â¿Â½'Ã†Â°Ã¡Â»Â£c chÃ¡Â»Ân trong admin
$conn = null;
try {
    $db = new Database();
    $conn = $db->connect();
    
    // LÃ¡ÂºÂ¥y Ã¯Â¿Â½'Ã¯Â¿Â½'i tÄ‚Â¡c vÃ¡ÂºÂ­n chuyÃ¯Â¿Â½fn mÃ¡ÂºÂ·c Ã¯Â¿Â½'Ã¯Â¿Â½<nh
    $stmt = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'default_shipping_partner'");
    $default_partner = $stmt->fetchColumn();
    
    if ($default_partner) {
        // LÃ¡ÂºÂ¥y thÄ‚Â´ng tin tÃ¡Â»Â« bÃ¡ÂºÂ£ng shipping_partners
        $stmt = $conn->prepare("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE partner_code = ? AND is_active = 1");
        $stmt->execute([$default_partner]);
        $partner = $stmt->fetch();
        
        if ($partner) {
            $shipping_fee_value = (int)$partner['base_fee'];
            $free_shipping_threshold = (int)$partner['free_shipping_threshold'];
        } else {
            // Fallback: lÃ¡ÂºÂ¥y partner active Ã¯Â¿Â½'Ã¡ÂºÂ§u tiÄ‚Âªn
            $stmt = $conn->query("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1");
            $partner = $stmt->fetch();
            $shipping_fee_value = $partner ? (int)$partner['base_fee'] : 30000;
            $free_shipping_threshold = $partner ? (int)$partner['free_shipping_threshold'] : 300000;
        }
    } else {
        // NÃ¡ÂºÂ¿u chÃ†Â°a chÃ¡Â»Ân, lÃ¡ÂºÂ¥y partner active Ã¯Â¿Â½'Ã¡ÂºÂ§u tiÄ‚Âªn
        $stmt = $conn->query("SELECT base_fee, free_shipping_threshold FROM shipping_partners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1");
        $partner = $stmt->fetch();
        $shipping_fee_value = $partner ? (int)$partner['base_fee'] : 30000;
        $free_shipping_threshold = $partner ? (int)$partner['free_shipping_threshold'] : 300000;
    }
} catch (Exception $e) {
    $shipping_fee_value = 30000;
    $free_shipping_threshold = 300000;
}

$shipping_fee = $cart_total >= $free_shipping_threshold ? 0 : $shipping_fee_value;
$available_product_coupons = [];
$available_shipping_coupons = [];
if ($current_user && $conn) {
    try {
        $now = date('Y-m-d H:i:s');
        $stmt = $conn->prepare("
            SELECT uc.id AS user_coupon_id, c.*
            FROM user_coupons uc
            INNER JOIN discount_coupons c ON c.id = uc.coupon_id
            WHERE uc.user_id = ?
              AND uc.status = 'unused'
              AND c.is_active = 1
              AND c.start_date <= ?
              AND c.end_date >= ?
            ORDER BY c.end_date ASC
        ");
        $stmt->execute([$current_user['id'], $now, $now]);
        $coupons = $stmt->fetchAll();

        foreach ($coupons as $coupon) {
            $eligible = true;
            if ((float)$coupon['min_order_value'] > $cart_total) {
                $eligible = false;
            }
            if ((int)$coupon['min_items'] > $total_items) {
                $eligible = false;
            }
            $coupon['eligible'] = $eligible;
            if ($coupon['coupon_type'] === 'shipping') {
                $available_shipping_coupons[] = $coupon;
            } else {
                $available_product_coupons[] = $coupon;
            }
        }
    } catch (Exception $e) {
        $available_product_coupons = [];
        $available_shipping_coupons = [];
    }
}
$discounted_subtotal = max(0, $cart_total - $voucher_discount);
$total = $discounted_subtotal + $shipping_fee;
$bank_config = getBankTransferConfig();
$qr_placeholder = 'MA SE TAO SAU KHI DAT HANG';
$qr_preview_url = generateVietQR(
    $bank_config['bank_code'],
    $bank_config['account_number'],
    $bank_config['account_name'],
    $total,
    $qr_placeholder
);

// Redirect nÃ¡ÂºÂ¿u giÃ¡Â»Â hÄ‚Â ng trÃ¯Â¿Â½'ng
if (empty($cart)) {
    redirect('pages/shop/cart.php');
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
                    <i class="fas fa-credit-card"></i> Thanh toán</h1>
            </section>
            
            <form action="<?php echo SITE_URL; ?>pages/shop/process_checkout.php" method="POST" class="checkout-form">
                <input type="hidden" name="voucher_code" id="voucherCodeField" value="<?php echo htmlspecialchars($voucher_code); ?>">
                                <div class="checkout-container">
                    <div class="checkout-main">
                        <div class="checkout-section">
                            <h3><i class="fas fa-user"></i> Thông tin người nhận</h3>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="name">Họ và tên <span class="required">*</span></label>
                                    <input type="text" id="name" name="name" 
                                           value="<?php echo $current_user ? htmlspecialchars($current_user['full_name'] ?? '') : ''; ?>" 
                                           required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Số điện thoại <span class="required">*</span></label>
                                    <input type="tel" id="phone" name="phone" 
                                           value="<?php echo $current_user ? htmlspecialchars($current_user['phone'] ?? '') : ''; ?>" 
                                           required>
                                </div>
                                <div class="form-group full-width">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" 
                                           value="<?php echo $current_user ? htmlspecialchars($current_user['email'] ?? '') : ''; ?>">
                                </div>
                                <div class="form-group full-width">
                                    <label for="address">Địa chỉ nhận hàng <span class="required">*</span></label>
                                    <textarea id="address" name="address" rows="3" required><?php echo $current_user ? htmlspecialchars($current_user['address'] ?? '') : ''; ?></textarea>
                                    <small>Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố</small>
                                </div>
                                <div class="form-group full-width">
                                    <label for="note">Ghi chú đơn hàng</label>
                                    <textarea id="note" name="note" rows="2" placeholder="Yêu cầu đặc biệt (nếu có)"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="checkout-section">
                            <h3><i class="fas fa-credit-card"></i> Phương thức thanh toán</h3>
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="COD" checked>
                                    <div class="payment-card">
                                        <div class="payment-icon cod">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="payment-info">
                                            <h4>Thanh toán khi nhận hàng (COD)</h4>
                                            <p>Thanh toán trực tiếp cho nhân viên giao hàng</p>
                                        </div>
                                    </div>
                                </label>
                                
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="online">
                                    <div class="payment-card">
                                        <div class="payment-icon online">
                                            <i class="fas fa-qrcode"></i>
                                        </div>
                                        <div class="payment-info">
                                            <h4>Chuyển khoản ngân hàng (VietQR)</h4>
                                            <p>Quét mã QR để chuyển khoản ngân hàng</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- QR Code Section (ẩn mặc định) -->
                            <div id="qr-section" style="display: none;">
                                <div class="qr-container">
                                    <h4><i class="fas fa-qrcode"></i> Quét mã QR để thanh toán</h4>
                                    <img src="<?php echo $qr_preview_url; ?>" alt="QR Code VietQR" class="qr-code">
                                    <div class="bank-info">
                                        <p><strong>Ngân hàng:</strong> <?php echo htmlspecialchars($bank_config['bank_name']); ?></p>
                                        <p><strong>Số tài khoản:</strong> <?php echo htmlspecialchars($bank_config['account_number']); ?></p>
                                        <p><strong>Chủ tài khoản:</strong> <?php echo htmlspecialchars($bank_config['account_name']); ?></p>
                                        <p><strong>Số tiền:</strong> <span class="highlight" id="qrTotalValue"><?php echo number_format($total); ?> VND</span></p>
                                        <p><strong>Nội dung:</strong> <span class="highlight" id="transferContent"><?php echo htmlspecialchars($qr_placeholder); ?></span></p>
                                    </div>
                                    <div class="payment-note">
                                        <i class="fas fa-info-circle"></i>
                                        Mã chuyển khoản sẽ tạo sau khi đặt hàng thành công.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Đơn hàng -->
                    <div class="checkout-sidebar">
                        <div class="order-summary">
                            <h3><i class="fas fa-shopping-bag"></i> Đơn hàng (<?php echo count($cart); ?> sản phẩm)</h3>
                            <div class="order-items">
                                <?php foreach ($cart as $item): ?>
                                    <div class="order-item">
                                        <img src="<?php echo SITE_URL; ?>assets/images/books/<?php echo $item['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <div class="item-details">
                                            <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                            <p>SL: <?php echo $item['quantity']; ?> x <?php echo number_format($item['price']); ?>đ</p>
                                        </div>
                                        <div class="item-total">
                                            <?php echo number_format($item['price'] * $item['quantity']); ?>đ
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="voucher-box">
                                <label for="voucherCode">Mã voucher</label>
                                <div class="voucher-input">
                                    <input type="text" id="voucherCode" value="<?php echo htmlspecialchars($voucher_code); ?>" placeholder="Nhập mã voucher">
                                    <button type="button" class="btn-apply-voucher" id="applyVoucherBtn">&#193;p dụng</button>
                                </div>
                                <div class="voucher-actions">
                                    <button type="button" class="btn-remove-voucher" id="removeVoucherBtn" style="display: <?php echo $voucher_code ? 'inline-flex' : 'none'; ?>;">Bỏ voucher</button>
                                    <span id="voucherMessage" class="voucher-message"></span>
                                </div>
                            </div>

                            <div class="coupon-box">
                                <div class="coupon-group">
                                    <div class="coupon-group-title">
                                        <i class="fas fa-book"></i> Phiếu giảm giá sách
                                    </div>
                                    <?php if (!$current_user): ?>
                                        <div class="coupon-empty">Đăng nhập để sử dụng phiếu giảm giá.</div>
                                        <input type="hidden" name="product_coupon_id" value="0">
                                    <?php else: ?>
                                        <label class="coupon-card coupon-none">
                                            <input type="radio" name="product_coupon_id" value="0" checked>
                                            <div class="coupon-content">
                                                <div class="coupon-name">Không dùng phiếu giảm giá sách</div>
                                            </div>
                                        </label>
                                        <?php if (empty($available_product_coupons)): ?>
                                            <div class="coupon-empty">Chưa có phiếu giảm giá sách khả dụng.</div>
                                        <?php else: ?>
                                            <?php foreach ($available_product_coupons as $coupon): ?>
                                                <label class="coupon-card <?php echo $coupon['eligible'] ? '' : 'disabled'; ?>">
                                                    <input type="radio"
                                                           name="product_coupon_id"
                                                           value="<?php echo $coupon['user_coupon_id']; ?>"
                                                           data-discount-type="<?php echo htmlspecialchars($coupon['discount_type']); ?>"
                                                           data-discount-value="<?php echo htmlspecialchars($coupon['discount_value']); ?>"
                                                           data-min-order="<?php echo htmlspecialchars($coupon['min_order_value']); ?>"
                                                           data-min-items="<?php echo htmlspecialchars($coupon['min_items']); ?>"
                                                           data-coupon-type="product"
                                                           <?php echo $coupon['eligible'] ? '' : 'disabled'; ?>>
                                                    <div class="coupon-content">
                                                        <div class="coupon-header">
                                                            <div class="coupon-name"><?php echo htmlspecialchars($coupon['title']); ?></div>
                                                            <div class="coupon-badge">
                                                                <?php if ($coupon['discount_type'] === 'fixed'): ?>
                                                                    -<?php echo number_format($coupon['discount_value']); ?>đ
                                                                <?php else: ?>
                                                                    -<?php echo number_format($coupon['discount_value']); ?>%
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="coupon-meta">
                                                            <?php if ((float)$coupon['min_order_value'] > 0): ?>
                                                                Đơn từ <?php echo number_format($coupon['min_order_value']); ?>đ
                                                            <?php else: ?>
                                                                Không yêu cầu đơn tối thiểu
                                                            <?php endif; ?>
                                                            <?php if ((int)$coupon['min_items'] > 0): ?>
                                                                &#183; SL từ <?php echo number_format($coupon['min_items']); ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="coupon-expire">
                                                            HSD: <?php echo date('d/m/Y H:i', strtotime($coupon['end_date'])); ?>
                                                            <?php if (!$coupon['eligible']): ?>
                                                                <span class="coupon-status">Chưa đủ điều kiện</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </label>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="coupon-group">
                                    <div class="coupon-group-title">
                                        <i class="fas fa-truck"></i> Phiếu giảm giá vận chuyển
                                    </div>
                                    <?php if (!$current_user): ?>
                                        <div class="coupon-empty">Đăng nhập để sử dụng phiếu giảm giá.</div>
                                        <input type="hidden" name="shipping_coupon_id" value="0">
                                    <?php else: ?>
                                        <label class="coupon-card coupon-none">
                                            <input type="radio" name="shipping_coupon_id" value="0" checked>
                                            <div class="coupon-content">
                                                <div class="coupon-name">Không dùng phiếu giảm giá vận chuyển</div>
                                            </div>
                                        </label>
                                        <?php if (empty($available_shipping_coupons)): ?>
                                            <div class="coupon-empty">Chưa có phiếu giảm giá vận chuyển khả dụng.</div>
                                        <?php else: ?>
                                            <?php foreach ($available_shipping_coupons as $coupon): ?>
                                                <label class="coupon-card <?php echo $coupon['eligible'] ? '' : 'disabled'; ?>">
                                                    <input type="radio"
                                                           name="shipping_coupon_id"
                                                           value="<?php echo $coupon['user_coupon_id']; ?>"
                                                           data-discount-type="<?php echo htmlspecialchars($coupon['discount_type']); ?>"
                                                           data-discount-value="<?php echo htmlspecialchars($coupon['discount_value']); ?>"
                                                           data-min-order="<?php echo htmlspecialchars($coupon['min_order_value']); ?>"
                                                           data-min-items="<?php echo htmlspecialchars($coupon['min_items']); ?>"
                                                           data-coupon-type="shipping"
                                                           <?php echo $coupon['eligible'] ? '' : 'disabled'; ?>>
                                                    <div class="coupon-content">
                                                        <div class="coupon-header">
                                                            <div class="coupon-name"><?php echo htmlspecialchars($coupon['title']); ?></div>
                                                            <div class="coupon-badge">
                                                                <?php if ($coupon['discount_type'] === 'fixed'): ?>
                                                                    -<?php echo number_format($coupon['discount_value']); ?>đ
                                                                <?php else: ?>
                                                                    -<?php echo number_format($coupon['discount_value']); ?>%
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="coupon-meta">
                                                            <?php if ((float)$coupon['min_order_value'] > 0): ?>
                                                                Đơn từ <?php echo number_format($coupon['min_order_value']); ?>đ
                                                            <?php else: ?>
                                                                Không yêu cầu đơn tối thiểu
                                                            <?php endif; ?>
                                                            <?php if ((int)$coupon['min_items'] > 0): ?>
                                                                &#183; SL từ <?php echo number_format($coupon['min_items']); ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="coupon-expire">
                                                            HSD: <?php echo date('d/m/Y H:i', strtotime($coupon['end_date'])); ?>
                                                            <?php if (!$coupon['eligible']): ?>
                                                                <span class="coupon-status">Chưa đủ điều kiện</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </label>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="order-calculation" data-cart-total="<?php echo $cart_total; ?>" data-shipping-fee="<?php echo $shipping_fee; ?>" data-total-items="<?php echo $total_items; ?>">
                                <div class="calc-row">
                                    <span>Tạm tính:</span>
                                    <span><?php echo number_format($cart_total); ?>đ</span>
                                </div>
                                <div class="calc-row">
                                    <span>Phí vận chuyển:</span>
                                    <span id="shippingFeeValue"><?php echo $shipping_fee > 0 ? number_format($shipping_fee) . 'đ' : 'Miễn phí'; ?></span>
                                </div>
                                <div class="calc-row" id="voucherRow" style="display: <?php echo $voucher_discount > 0 ? 'flex' : 'none'; ?>;">
                                    <span>Giảm voucher:</span>
                                    <span id="voucherDiscountValue">-<?php echo number_format($voucher_discount); ?>đ</span>
                                </div>
                                <div class="calc-row" id="productCouponRow" style="display: none;">
                                    <span>Giảm phiếu sách:</span>
                                    <span id="productCouponValue">-0đ</span>
                                </div>
                                <div class="calc-row" id="shippingCouponRow" style="display: none;">
                                    <span>Giảm phí ship:</span>
                                    <span id="shippingCouponValue">-0đ</span>
                                </div>
                                <hr>
                                <div class="calc-row total">
                                    <span>Tổng cộng:</span>
                                    <span id="totalValue"><?php echo number_format($total); ?>đ</span>
                                </div>
                            </div>
                            <button type="submit" class="btn-order">
                                <i class="fas fa-check-circle"></i> Đặt hàng</button>
                            <a href="<?php echo SITE_URL; ?>pages/shop/cart.php" class="btn-back">
                                <i class="fas fa-arrow-left"></i> Quay lại giỏ hàng</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
    
    <script>
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const qrSection = document.getElementById('qr-section');
            if (this.value === 'online') {
                qrSection.style.display = 'block';
            } else {
                qrSection.style.display = 'none';
            }
        });
    });

    const voucherCodeInput = document.getElementById('voucherCode');
    const applyVoucherBtn = document.getElementById('applyVoucherBtn');
    const removeVoucherBtn = document.getElementById('removeVoucherBtn');
    const voucherMessage = document.getElementById('voucherMessage');
    const voucherRow = document.getElementById('voucherRow');
    const voucherDiscountValue = document.getElementById('voucherDiscountValue');
    const totalValue = document.getElementById('totalValue');
    const voucherCodeField = document.getElementById('voucherCodeField');
    const orderCalc = document.querySelector('.order-calculation');
    const qrTotalValue = document.getElementById('qrTotalValue');
    const transferContent = document.getElementById('transferContent');
    const cartTotal = parseFloat(orderCalc.dataset.cartTotal || '0');
    const baseShippingFee = parseFloat(orderCalc.dataset.shippingFee || '0');
    const shippingFeeValue = document.getElementById('shippingFeeValue');
    const productCouponRow = document.getElementById('productCouponRow');
    const shippingCouponRow = document.getElementById('shippingCouponRow');
    const productCouponValue = document.getElementById('productCouponValue');
    const shippingCouponValue = document.getElementById('shippingCouponValue');

    const productCouponInputs = document.querySelectorAll('input[name="product_coupon_id"]');
    const shippingCouponInputs = document.querySelectorAll('input[name="shipping_coupon_id"]');

    let voucherDiscount = <?php echo (float)$voucher_discount; ?>;

    const formatVnd = (value) => {
        return value.toLocaleString('vi-VN') + ' \u0111';
    };

    const buildTransferContent = () => {
        if (!transferContent) return;
        transferContent.textContent = 'M\u00C3 S\u1EBC T\u1EA0O SAU KHI \u0110\u1EB6T H\u00C0NG';
    };

    const getSelectedCoupon = (inputs) => {
        for (const input of inputs) {
            if (input.checked && input.value !== '0') {
                return input;
            }
        }
        return null;
    };

    const calcProductCouponDiscount = (subtotalAfterVoucher) => {
        const input = getSelectedCoupon(productCouponInputs);
        if (!input) return 0;
        const discountType = input.dataset.discountType || 'fixed';
        const discountValue = parseFloat(input.dataset.discountValue || '0');
        let discount = 0;
        if (discountType === 'percentage') {
            discount = subtotalAfterVoucher * (discountValue / 100);
        } else {
            discount = discountValue;
        }
        return Math.min(discount, subtotalAfterVoucher);
    };

    const calcShippingCouponDiscount = () => {
        const input = getSelectedCoupon(shippingCouponInputs);
        if (!input) return 0;
        const discountType = input.dataset.discountType || 'fixed';
        const discountValue = parseFloat(input.dataset.discountValue || '0');
        let discount = 0;
        if (discountType === 'percentage') {
            discount = baseShippingFee * (discountValue / 100);
        } else {
            discount = discountValue;
        }
        return Math.min(discount, baseShippingFee);
    };

    const updateTotals = () => {
        const subtotalAfterVoucher = Math.max(0, cartTotal - voucherDiscount);
        const productDiscount = calcProductCouponDiscount(subtotalAfterVoucher);
        const subtotalAfterCoupons = Math.max(0, subtotalAfterVoucher - productDiscount);
        const shippingDiscount = calcShippingCouponDiscount();
        const shippingAfter = Math.max(0, baseShippingFee - shippingDiscount);
        const newTotal = subtotalAfterCoupons + shippingAfter;

        if (voucherDiscountValue) {
            voucherDiscountValue.textContent = '-' + formatVnd(voucherDiscount);
        }
        if (productCouponValue) {
            productCouponValue.textContent = '-' + formatVnd(productDiscount);
        }
        if (shippingCouponValue) {
            shippingCouponValue.textContent = '-' + formatVnd(shippingDiscount);
        }
        if (totalValue) {
            totalValue.textContent = formatVnd(newTotal);
        }
        if (qrTotalValue) {
            qrTotalValue.textContent = formatVnd(newTotal);
        }
        if (shippingFeeValue) {
            shippingFeeValue.textContent = shippingAfter > 0 ? formatVnd(shippingAfter) : 'Mi\u1EC5n ph\u00ED';
        }
        if (voucherRow) {
            voucherRow.style.display = voucherDiscount > 0 ? 'flex' : 'none';
        }
        if (productCouponRow) {
            productCouponRow.style.display = productDiscount > 0 ? 'flex' : 'none';
        }
        if (shippingCouponRow) {
            shippingCouponRow.style.display = shippingDiscount > 0 ? 'flex' : 'none';
        }
    };

    const showVoucherMessage = (text, isError) => {
        if (!voucherMessage) return;
        voucherMessage.textContent = text;
        voucherMessage.style.color = isError ? '#f87171' : '#34d399';
    };

    buildTransferContent();

    const bindCouponInputs = (inputs) => {
        inputs.forEach(input => {
            input.addEventListener('change', updateTotals);
        });
    };

    bindCouponInputs(productCouponInputs);
    bindCouponInputs(shippingCouponInputs);
    updateTotals();

    if (applyVoucherBtn) {
        applyVoucherBtn.addEventListener('click', () => {
            const code = (voucherCodeInput.value || '').trim();
            if (!code) {
                showVoucherMessage('Vui l\u00f2ng nh\u1eadp m\u00e3 voucher.', true);
                return;
            }
            applyVoucherBtn.disabled = true;
            fetch('<?php echo SITE_URL; ?>api/voucher.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=apply&code=${encodeURIComponent(code)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    voucherDiscount = parseFloat(data.discount_amount || 0);
                    updateTotals();
                    voucherCodeField.value = data.code || code;
                    removeVoucherBtn.style.display = 'inline-flex';
                    showVoucherMessage(data.message || '\u00c1p d\u1ee5ng voucher th\u00e0nh c\u00f4ng.', false);
                } else {
                    showVoucherMessage(data.message || 'Kh\u00f4ng \u00e1p d\u1ee5ng \u0111\u01b0\u1ee3c voucher.', true);
                }
            })
            .catch(() => {
                showVoucherMessage('C\u00f3 l\u1ed7i x\u1ea3y ra, vui l\u00f2ng th\u1eed l\u1ea1i.', true);
            })
            .finally(() => {
                applyVoucherBtn.disabled = false;
            });
        });
    }

    if (removeVoucherBtn) {
        removeVoucherBtn.addEventListener('click', () => {
            removeVoucherBtn.disabled = true;
            fetch('<?php echo SITE_URL; ?>api/voucher.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=remove'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    voucherDiscount = 0;
                    updateTotals();
                    voucherCodeField.value = '';
                    voucherCodeInput.value = '';
                    removeVoucherBtn.style.display = 'none';
                    showVoucherMessage(data.message || '\u0110\u00e3 x\u00f3a voucher.', false);
                } else {
                    showVoucherMessage(data.message || 'Kh\u00f4ng th\u1ec3 x\u00f3a voucher.', true);
                }
            })
            .catch(() => {
                showVoucherMessage('C\u00f3 l\u1ed7i x\u1ea3y ra, vui l\u00f2ng th\u1eed l\u1ea1i.', true);
            })
            .finally(() => {
                removeVoucherBtn.disabled = false;
            });
        });
    }
    </script>
</body>
</html>

<style>
.checkout-container {
    display: grid;
    grid-template-columns: 1fr 450px;
    gap: 30px;
    margin-top: 30px;
}

.checkout-section {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    padding: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-bottom: 25px;
}

.checkout-section h3 {
    color: white;
    font-size: 22px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 8px;
    font-weight: 500;
}

.required {
    color: #ef4444;
}

.form-group input,
.form-group textarea {
    padding: 12px 15px;
    border: 2px solid rgba(124, 58, 237, 0.5);
    background: rgba(30, 27, 75, 0.6);
    color: white;
    border-radius: 8px;
    font-size: 15px;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-purple);
}

.form-group small {
    color: var(--text-muted);
    font-size: 13px;
    margin-top: 5px;
}

.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-option {
    cursor: pointer;
}

.payment-option input[type="radio"] {
    display: none;
}

.payment-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    background: rgba(30, 27, 75, 0.6);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 12px;
    transition: all 0.3s;
}

.payment-option input[type="radio"]:checked + .payment-card {
    border-color: var(--primary-purple);
    background: rgba(124, 58, 237, 0.2);
    box-shadow: 0 0 20px rgba(124, 58, 237, 0.4);
}

.payment-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
}

.payment-icon.cod {
    background: linear-gradient(135deg, #10b981, #059669);
}

.payment-icon.online {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}

.payment-info h4 {
    color: white;
    font-size: 18px;
    margin-bottom: 5px;
}

.payment-info p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
}

.qr-container {
    margin-top: 25px;
    padding: 25px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    text-align: center;
}

.qr-container h4 {
    color: var(--primary-purple);
    margin-bottom: 20px;
}

.qr-code {
    max-width: 300px;
    width: 100%;
    border-radius: 15px;
    margin: 20px auto;
    display: block;
    border: 3px solid rgba(124, 58, 237, 0.5);
}

.bank-info {
    background: rgba(30, 27, 75, 0.6);
    padding: 20px;
    border-radius: 10px;
    text-align: left;
    margin-top: 20px;
}

.bank-info p {
    color: rgba(255, 255, 255, 0.9);
    margin: 10px 0;
    font-size: 15px;
}

.bank-info .highlight {
    color: var(--primary-purple);
    font-weight: 600;
}

.payment-note {
    background: rgba(16, 185, 129, 0.2);
    padding: 15px;
    border-radius: 8px;
    color: #10b981;
    font-size: 14px;
    margin-top: 15px;
    text-align: left;
}

.order-summary {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 15px;
    padding: 25px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    position: sticky;
    top: 100px;
}

.order-summary h3 {
    color: white;
    font-size: 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.order-items {
    max-height: 300px;
    overflow-y: auto;
    margin-bottom: 20px;
}

.order-item {
    display: flex;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
}

.order-item:last-child {
    border-bottom: none;
}

.order-item img {
    width: 60px;
    height: 75px;
    object-fit: cover;
    border-radius: 8px;
}

.item-details {
    flex: 1;
}

.item-details h5 {
    color: white;
    font-size: 14px;
    margin-bottom: 5px;
}

.item-details p {
    color: var(--text-muted);
    font-size: 13px;
}

.item-total {
    color: var(--primary-purple);
    font-weight: 600;
    font-size: 15px;
}

.order-calculation {
    padding-top: 15px;
}

.calc-row {
    display: flex;
    justify-content: space-between;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 12px;
}

.calc-row.total {
    font-size: 20px;
    font-weight: bold;
    color: var(--primary-purple);
    margin-top: 15px;
}

.voucher-box {
    margin: 15px 0 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.voucher-box label {
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
}

.voucher-input {
    display: flex;
    gap: 10px;
}

.voucher-input input {
    flex: 1;
    padding: 10px 12px;
    border: 2px solid rgba(124, 58, 237, 0.5);
    background: rgba(30, 27, 75, 0.6);
    color: white;
    border-radius: 8px;
}

.btn-apply-voucher,
.btn-remove-voucher {
    padding: 10px 14px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: 600;
}

.btn-apply-voucher {
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    color: white;
}

.btn-remove-voucher {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.5);
}

.voucher-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.voucher-message {
    font-size: 13px;
    color: #94a3b8;
}

.coupon-box {
    margin: 10px 0 20px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.coupon-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.coupon-group-title {
    color: rgba(255, 255, 255, 0.9);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.coupon-card {
    display: flex;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    background: rgba(30, 27, 75, 0.5);
    cursor: pointer;
    transition: all 0.2s ease;
}

.coupon-card input {
    display: none;
}

.coupon-card:hover {
    border-color: rgba(124, 58, 237, 0.7);
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.2);
}

.coupon-card.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.coupon-card.coupon-none {
    border-style: dashed;
}

.coupon-card input:checked + .coupon-content {
    color: #fff;
}

.coupon-card input:checked + .coupon-content .coupon-badge {
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    color: #fff;
}

.coupon-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 6px;
    color: rgba(255, 255, 255, 0.85);
}

.coupon-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.coupon-name {
    font-weight: 600;
    font-size: 14px;
}

.coupon-badge {
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(124, 58, 237, 0.25);
    color: #c4b5fd;
    font-size: 12px;
    font-weight: 600;
}

.coupon-meta,
.coupon-expire {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.7);
}

.coupon-status {
    margin-left: 8px;
    color: #f59e0b;
    font-weight: 600;
}

.coupon-empty {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.6);
    padding-left: 4px;
}

.btn-order,
.btn-back {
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
    border: none;
    cursor: pointer;
}

.btn-order {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    color: white;
}

.btn-order:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.6);
}

.btn-back {
    background: transparent;
    color: rgba(255, 255, 255, 0.8);
    border: 2px solid rgba(124, 58, 237, 0.5);
}

@media (max-width: 1024px) {
    .checkout-container {
        grid-template-columns: 1fr;
    }
    
    .order-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>



















































