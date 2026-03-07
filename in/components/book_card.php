<?php
/**
 * Book Card Component
 * Hiển thị card sản phẩm
 * 
 * Required variables:
 * - $book: Mảng dữ liệu sách
 */

$price = $book['GiaBan'] ?? 0;
$image = $book['AnhBia'] ?? 'default.jpg';
$is_new = isset($book['IsMoi']) && $book['IsMoi'] == 1;
$is_sale = isset($book['IsGiamGia']) && $book['IsGiamGia'] == 1;
$is_hot = isset($book['IsHot']) && $book['IsHot'] == 1;
$discount = isset($book['PhanTramGiam']) ? intval($book['PhanTramGiam']) : 0;
$sale_price = $is_sale && $discount > 0 ? $price * (100 - $discount) / 100 : $price;
$avg_rating = isset($book['avg_rating']) ? floatval($book['avg_rating']) : 0;
$review_count = isset($book['review_count']) ? intval($book['review_count']) : 0;
$rounded_rating = $review_count > 0 ? round($avg_rating) : 0;
?>

<div class="product-card" data-product-id="<?php echo $book['MaSach']; ?>">
    <?php if ($is_sale && $discount > 0): ?>
        <span class="discount-badge">-<?php echo $discount; ?>%</span>
    <?php endif; ?>
    
    <?php if ($is_new): ?>
        <span class="hot-badge" style="background: linear-gradient(135deg, #10b981, #059669);">MỚI</span>
    <?php elseif ($is_hot): ?>
        <span class="hot-badge">HOT</span>
    <?php endif; ?>
    <a href="<?php echo SITE_URL; ?>pages/shop/product-detail.php?id=<?php echo $book['MaSach']; ?>" class="product-image-link">
        <div class="product-image">
            <!-- Hover Overlay chỉ ở phần ảnh -->
            <div class="card-hover-overlay">
                <i class="fas fa-eye"></i>
                <span>Xem thông tin sách</span>
            </div>
            
            <img src="<?php echo SITE_URL; ?>assets/images/books/<?php echo $image; ?>" 
                 alt="<?php echo htmlspecialchars($book['TenSach']); ?>"
                 loading="lazy"
                 onerror="this.src='<?php echo SITE_URL; ?>assets/images/books/default.jpg'">
        </div>
    </a>
    
    <div class="product-info">
        <div class="product-category"><?php echo htmlspecialchars($book['category_name'] ?? 'Chưa phân loại'); ?></div>
        <div class="product-code"><i class="fas fa-barcode"></i> Mã: <?php echo htmlspecialchars($book['MaSach']); ?></div>
        <a href="<?php echo SITE_URL; ?>pages/shop/product-detail.php?id=<?php echo $book['MaSach']; ?>" class="product-title-link">
            <h3 class="product-title"><?php echo htmlspecialchars($book['TenSach']); ?></h3>
        </a>
        <div class="product-price">
            <?php echo number_format($sale_price); ?>đ
            <?php if ($is_sale && $discount > 0): ?>
                <span class="old-price"><?php echo number_format($price); ?>đ</span>
            <?php endif; ?>
        </div>
        <div class="product-rating">
            <div class="rating-stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="<?php echo $i <= $rounded_rating ? 'fas' : 'far'; ?> fa-star"></i>
                <?php endfor; ?>
            </div>
            <span class="rating-text">
                <?php echo number_format($avg_rating, 1); ?>/5
            </span>
            <span class="rating-count">
                (<?php echo number_format($review_count); ?> đánh giá)
            </span>
        </div>
        <div class="product-stats">
            <span><i class="fas fa-fire"></i> Đã bán <?php echo number_format($book['SoLuongBan'] ?? 0); ?></span>
        </div>
        <?php if (isCartEnabled()): ?>
            <button class="btn-add-cart" 
                    onclick="addToCartWithAnimation(event, <?php echo $book['MaSach']; ?>, '<?php echo addslashes($book['TenSach']); ?>', <?php echo $sale_price; ?>, '<?php echo $image; ?>')">
                <i class="fas fa-cart-plus"></i> Thêm vào giỏ
            </button>
        <?php else: ?>
            <button class="btn-add-cart" disabled style="background: #4b5563; cursor: not-allowed; opacity: 0.6;">
                <i class="fas fa-ban"></i> Giỏ hàng đóng
            </button>
        <?php endif; ?>
    </div>
</div>

<script>
function addToCartWithAnimation(event, productId, productName, price, image) {
    // Get button position
    const button = event.currentTarget;
    const buttonRect = button.getBoundingClientRect();
    
    // Get cart icon position
    const cartIcon = document.querySelector('.cart-btn');
    if (!cartIcon) return;
    const cartRect = cartIcon.getBoundingClientRect();
    
    // Create flying product image
    const flyingImg = document.createElement('div');
    flyingImg.className = 'flying-product';
    flyingImg.style.cssText = `
        position: fixed;
        left: ${buttonRect.left}px;
        top: ${buttonRect.top}px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
        border-radius: 50%;
        z-index: 99999;
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        box-shadow: 0 5px 25px rgba(124, 58, 237, 0.6);
    `;
    flyingImg.innerHTML = '<i class="fas fa-shopping-cart"></i>';
    document.body.appendChild(flyingImg);
    
    // Calculate distance and angle
    const deltaX = cartRect.left - buttonRect.left;
    const deltaY = cartRect.top - buttonRect.top;
    
    // Animate to cart
    setTimeout(() => {
        flyingImg.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        flyingImg.style.transform = `translate(${deltaX}px, ${deltaY}px) scale(0.3)`;
        flyingImg.style.opacity = '0';
    }, 10);
    
    // Remove after animation
    setTimeout(() => {
        flyingImg.remove();
    }, 850);
    
    // Add to cart via API
    fetch('<?php echo SITE_URL; ?>api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}&product_name=${encodeURIComponent(productName)}&price=${price}&image=${encodeURIComponent(image)}&quantity=1`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count with animation
            const cartBadge = document.querySelector('.cart-count');
            if (cartBadge) {
                cartBadge.style.animation = 'none';
                setTimeout(() => {
                    cartBadge.textContent = data.cart_total_items;
                    cartBadge.style.display = data.cart_total_items > 0 ? 'flex' : 'none';
                    cartBadge.style.animation = 'cartBounce 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                }, 10);
            }
            
            // Show notification
            showNotification('success', data.message);
        } else {
            showNotification('error', data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Có lỗi xảy ra khi thêm vào giỏ hàng');
    });
}

// ============================================
// SUCCESS NOTIFICATION SOUND FOR BOOK CARD
// ============================================
if (typeof bookCardSuccessSound === 'undefined') {
    var bookCardSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
    bookCardSuccessSound.volume = 0.5;
    
    var bookCardErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
    bookCardErrorSound.volume = 0.5;
}

function playBookCardSuccessSound() {
    try {
        bookCardSuccessSound.currentTime = 0;
        bookCardSuccessSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

function playBookCardErrorSound() {
    try {
        bookCardErrorSound.currentTime = 0;
        bookCardErrorSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

function showNotification(type, message) {
    // Play sound based on notification type
    if (type === 'success') {
        playBookCardSuccessSound();
    } else if (type === 'error') {
        playBookCardErrorSound();
    }
    
    const notification = document.createElement('div');
    notification.className = `cart-notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<style>
.product-image {
    position: relative;
}

.card-hover-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    border-radius: 15px;
    z-index: 5;
    pointer-events: none;
}

.product-image:hover .card-hover-overlay {
    opacity: 1;
    visibility: visible;
}

.card-hover-overlay i {
    font-size: 48px;
    color: white;
    animation: pulse 1.5s infinite;
}

.card-hover-overlay span {
    color: white;
    font-size: 18px;
    font-weight: 600;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

.flying-product {
    animation: flyToCart 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

@keyframes flyToCart {
    0% {
        transform: translate(0, 0) scale(1);
        opacity: 1;
    }
    100% {
        opacity: 0;
    }
}

.product-code {
    font-size: 12px;
    color: #94a3b8;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.product-code i {
    font-size: 11px;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 6px 0 2px 0;
    font-size: 12px;
    color: #fbbf24;
    flex-wrap: wrap;
}

.product-rating .rating-text {
    color: #fbbf24;
    font-weight: 600;
}

.product-rating .rating-count {
    color: #94a3b8;
}

.product-rating .fa-star {
    font-size: 12px;
}
</style>

