<?php
require_once '../../in/config.php';

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$product_id) {
    redirect('index.php');
}

$db = new Database();
$conn = $db->connect();

// Get product details
$stmt = $conn->prepare("SELECT s.*, c.TenChuDe as category_name 
                       FROM sach s 
                       LEFT JOIN chude c ON s.MaCD = c.MaCD 
                       WHERE s.MaSach = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('index.php');
}

// Calculate sale price
$is_sale = isset($product['IsGiamGia']) && $product['IsGiamGia'] == 1;
$discount = isset($product['PhanTramGiam']) ? intval($product['PhanTramGiam']) : 0;
$sale_price = $is_sale && $discount > 0 ? $product['GiaBan'] * (100 - $discount) / 100 : $product['GiaBan'];

// Get related products (same category)
$related_stmt = $conn->prepare("SELECT s.*, c.TenChuDe as category_name 
                               FROM sach s 
                               LEFT JOIN chude c ON s.MaCD = c.MaCD 
                               WHERE s.MaCD = ? AND s.MaSach != ? 
                               LIMIT 4");
$related_stmt->execute([$product['MaCD'], $product_id]);
$related_products = $related_stmt->fetchAll();

// Reviews
$current_user = getCurrentUser();
$review_filter = isset($_GET['rating_filter']) ? intval($_GET['rating_filter']) : 0;
$review_sort = $_GET['sort'] ?? 'newest';
$sort_map = [
    'newest' => 'r.created_at DESC',
    'oldest' => 'r.created_at ASC',
    'highest' => 'r.rating DESC, r.created_at DESC',
    'lowest' => 'r.rating ASC, r.created_at DESC',
    'helpful' => 'r.helpful_count DESC, r.created_at DESC'
];
$order_by = $sort_map[$review_sort] ?? $sort_map['newest'];

$review_where = "WHERE r.book_id = ? AND r.status = 'approved'";
$review_params = [$product_id];
if ($review_filter >= 1 && $review_filter <= 5) {
    $review_where .= " AND r.rating = ?";
    $review_params[] = $review_filter;
}

$stmt_stats = $conn->prepare("SELECT COUNT(*) as total_reviews, AVG(rating) as avg_rating
                              FROM book_reviews
                              WHERE book_id = ? AND status = 'approved'");
$stmt_stats->execute([$product_id]);
$review_stats = $stmt_stats->fetch();
$total_reviews = intval($review_stats['total_reviews'] ?? 0);
$avg_rating = $review_stats['avg_rating'] ? round($review_stats['avg_rating'], 1) : 0;

$stmt_reviews = $conn->prepare("SELECT r.*, u.username, u.full_name, u.avatar
                                FROM book_reviews r
                                LEFT JOIN users u ON r.user_id = u.id
                                $review_where
                                ORDER BY $order_by");
$stmt_reviews->execute($review_params);
$reviews = $stmt_reviews->fetchAll();

// Load reactions cho mỗi review
foreach ($reviews as &$review) {
    $stmt_reactions = $conn->prepare("SELECT emoji_name, COUNT(*) as count FROM review_reactions WHERE review_id = ? GROUP BY emoji_name ORDER BY count DESC");
    $stmt_reactions->execute([$review['id']]);
    $review['reactions'] = $stmt_reactions->fetchAll(PDO::FETCH_ASSOC);
    
    // Kiểm tra user đã react chưa
    if ($current_user) {
        $stmt_user_reactions = $conn->prepare("SELECT emoji_name FROM review_reactions WHERE review_id = ? AND user_id = ?");
        $stmt_user_reactions->execute([$review['id'], $current_user['id']]);
    } else {
        $stmt_user_reactions = $conn->prepare("SELECT emoji_name FROM review_reactions WHERE review_id = ? AND session_id = ?");
        $stmt_user_reactions->execute([$review['id'], session_id()]);
    }
    $review['user_reactions'] = $stmt_user_reactions->fetchAll(PDO::FETCH_COLUMN);
}
unset($review);

$has_reviewed = false;
if ($current_user) {
    $stmt = $conn->prepare("SELECT id FROM book_reviews WHERE book_id = ? AND user_id = ? LIMIT 1");
    $stmt->execute([$product_id, $current_user['id']]);
    $has_reviewed = (bool)$stmt->fetch();
}

$page_title = $product['TenSach'];
require_once '../../in/head.php';
require_once '../../in/header.php';
?>

<main class="main-content">
<div class="product-detail-page">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>"><i class="fas fa-home"></i> Trang chủ</a>
            <span><i class="fas fa-chevron-right"></i></span>
            <?php if ($product['category_name']): ?>
                <a href="<?php echo SITE_URL; ?>?category=<?php echo $product['MaCD']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a>
                <span><i class="fas fa-chevron-right"></i></span>
            <?php endif; ?>
            <span class="current"><?php echo htmlspecialchars($product['TenSach']); ?></span>
        </nav>
        
        <!-- Product Details -->
        <div class="product-detail-container">
            <!-- Left: Image Gallery -->
            <div class="product-gallery">
                <div class="main-image">
                    <?php if ($is_sale && $discount > 0): ?>
                        <span class="discount-badge">-<?php echo $discount; ?>%</span>
                    <?php endif; ?>
                    
                    <?php if (isset($product['IsMoi']) && $product['IsMoi'] == 1): ?>
                        <span class="new-badge">MỚI</span>
                    <?php elseif (isset($product['IsHot']) && $product['IsHot'] == 1): ?>
                        <span class="hot-badge">HOT</span>
                    <?php endif; ?>
                    
                    <img id="mainProductImage" 
                         src="<?php echo SITE_URL; ?>assets/images/books/<?php echo $product['AnhBia']; ?>" 
                         alt="<?php echo htmlspecialchars($product['TenSach']); ?>"
                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/books/default.jpg'">
                </div>
            </div>
            
            <!-- Right: Product Info -->
            <div class="product-details-info">
                <h1 class="product-name"><?php echo htmlspecialchars($product['TenSach']); ?></h1>
                
                <div class="product-meta">
                    <?php if ($product['category_name']): ?>
                        <div class="meta-item">
                            <i class="fas fa-tag"></i>
                            <span>Danh mục: <a href="<?php echo SITE_URL; ?>?category=<?php echo $product['MaCD']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($product['TacGia']): ?>
                        <div class="meta-item">
                            <i class="fas fa-user-edit"></i>
                            <span>Tác giả: <strong><?php echo htmlspecialchars($product['TacGia']); ?></strong></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="meta-item">
                        <i class="fas fa-box"></i>
                        <span>Tình trạng: 
                            <?php if ($product['SoLuong'] > 10): ?>
                                <strong class="in-stock">Còn hàng</strong>
                            <?php elseif ($product['SoLuong'] > 0): ?>
                                <strong class="low-stock">Sắp hết (còn <?php echo $product['SoLuong']; ?>)</strong>
                            <?php else: ?>
                                <strong class="out-stock">Hết hàng</strong>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <div class="meta-item">
                        <i class="fas fa-fire"></i>
                        <span>Đã bán: <strong><?php echo number_format($product['SoLuongBan'] ?? 0); ?></strong></span>
                    </div>
                </div>
                
                <div class="product-price-box">
                    <div class="price-main">
                        <span class="current-price"><?php echo number_format($sale_price); ?>đ</span>
                        <?php if ($is_sale && $discount > 0): ?>
                            <span class="original-price"><?php echo number_format($product['GiaBan']); ?>đ</span>
                            <span class="save-badge">Tiết kiệm <?php echo number_format($product['GiaBan'] - $sale_price); ?>đ</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($product['SoLuong'] > 0): ?>
                    <div class="product-actions">
                        <div class="quantity-selector">
                            <label>Số lượng:</label>
                            <div class="quantity-input">
                                <button type="button" class="qty-btn" onclick="decreaseQty()">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="productQuantity" value="1" min="1" max="<?php echo $product['SoLuong']; ?>" readonly>
                                <button type="button" class="qty-btn" onclick="increaseQty()">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <span class="stock-available">(Còn <?php echo number_format($product['SoLuong']); ?> sản phẩm)</span>
                        </div>
                        
                        <div class="action-buttons">
                            <?php if (isCartEnabled()): ?>
                                <button class="btn-add-to-cart" onclick="addToCart()">
                                    <i class="fas fa-cart-plus"></i>
                                    <span>Thêm vào giỏ hàng</span>
                                </button>
                                <button class="btn-buy-now" onclick="buyNow()">
                                    <i class="fas fa-bolt"></i>
                                    <span>Mua ngay</span>
                                </button>
                            <?php else: ?>
                                <div class="cart-disabled-message" style="grid-column: 1 / -1; padding: 20px; background: rgba(239, 68, 68, 0.1); border: 2px solid rgba(239, 68, 68, 0.3); border-radius: 12px; text-align: center;">
                                    <i class="fas fa-info-circle" style="font-size: 24px; color: #fbbf24; margin-bottom: 10px;"></i>
                                    <p style="color: #e2e8f0; margin: 0;">Tính năng mua hàng tạm thời đóng. Vui lòng quay lại sau!</p>
                                </div>
                            <?php endif; ?>
                            <button class="btn-wishlist wishlist-toggle" type="button" data-product-id="<?php echo $product_id; ?>" aria-pressed="false">
                                <i class="fas fa-heart"></i>
                                <span>Yêu thích</span>
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="out-of-stock-notice">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Sản phẩm tạm thời hết hàng</span>
                    </div>
                <?php endif; ?>
                
                <div class="product-features">
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Cam kết hàng chính hãng</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-truck"></i>
                        <span>Giao hàng toàn quốc</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-undo"></i>
                        <span>Đổi trả trong 7 ngày</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-headset"></i>
                        <span>Hỗ trợ 24/7</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Description -->
        <div class="product-description-section">
            <div class="description-header">
                <h2><i class="fas fa-align-left"></i> Mô tả sản phẩm</h2>
            </div>
            
            <div class="description-content-wrapper">
                <div class="description-content">
                    <?php if ($product['GioiThieu']): ?>
                        <h3>Giới thiệu</h3>
                        <div class="intro-text"><?php echo nl2br(htmlspecialchars($product['GioiThieu'])); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($product['MoTa']): ?>
                        <h3>Mô tả ngắn</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['MoTa'])); ?></p>
                    <?php elseif (!$product['GioiThieu']): ?>
                        <p>Chưa có mô tả chi tiết cho sản phẩm này.</p>
                    <?php endif; ?>
                    
                    <div class="product-specs">
                        <h4>Thông số sản phẩm</h4>
                        <table>
                            <tr>
                                <td>Mã sách:</td>
                                <td><strong><?php echo htmlspecialchars($product['MaSach']); ?></strong></td>
                            </tr>
                            <tr>
                                <td>Tên sách:</td>
                                <td><strong><?php echo htmlspecialchars($product['TenSach']); ?></strong></td>
                            </tr>
                            <?php if ($product['TacGia']): ?>
                                <tr>
                                    <td>Tác giả:</td>
                                    <td><strong><?php echo htmlspecialchars($product['TacGia']); ?></strong></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Danh mục:</td>
                                <td><strong><?php echo htmlspecialchars($product['category_name'] ?? 'Chưa phân loại'); ?></strong></td>
                            </tr>
                            <tr>
                                <td>Giá bán:</td>
                                <td><strong class="text-price"><?php echo number_format($sale_price); ?>đ</strong></td>
                            </tr>
                            <?php if (!empty($product['NgayThem'])): ?>
                            <tr>
                                <td>Ngày thêm:</td>
                                <td>
                                    <span style="color: #7c3aed; font-weight: 500;">
                                        <i class="fas fa-calendar-plus"></i>
                                        <?php echo date('d/m/Y', strtotime($product['NgayThem'])); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Reviews -->
        <div class="product-description-section">
            <div class="section-heading-improved">
                <div class="heading-icon-wrapper">
                    <i class="fas fa-star"></i>
                </div>
                <div class="heading-text">
                    <div class="main-text">Đánh giá sản phẩm</div>
                    <div class="sub-text">Chia sẻ cảm nhận về sách này</div>
                </div>
            </div>

            <div class="reviews-summary-new">
                <div class="rating-overview-grid">
                    <div class="overall-rating-box">
                        <div class="rating-number"><?php echo number_format($avg_rating, 1); ?></div>
                        <div class="stars-large">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="<?php echo $i <= round($avg_rating) ? 'fas' : 'far'; ?> fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="total-reviews-text"><?php echo number_format($total_reviews); ?> đánh giá</div>
                        <button class="cta-review-btn" onclick="scrollToReviewForm()">
                            <i class="fas fa-pen"></i> Viết đánh giá
                        </button>
                    </div>
                    <div class="review-stats-box">
                        <div class="section-heading">
                            <i class="fas fa-chart-bar"></i> Tổng quan
                        </div>
                        <p class="text-muted">Bạn có thể chọn lọc theo số sao hoặc sắp xếp danh giá.</p>
                    </div>
                </div>
            </div>

            <div class="reviews-controls">
                <div class="filter-group">
                    <label><i class="fas fa-filter"></i> Lọc theo sao</label>
                    <div class="filter-buttons">
                        <button class="filter-btn <?php echo $review_filter === 0 ? 'active' : ''; ?>" onclick="filterReviews(0)">
                            Tất cả
                        </button>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <button class="filter-btn <?php echo $review_filter === $i ? 'active' : ''; ?>" onclick="filterReviews(<?php echo $i; ?>)">
                                <?php echo $i; ?> <i class="fas fa-star"></i>
                            </button>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="sort-group">
                    <label><i class="fas fa-sort"></i> Sắp xếp</label>
                    <select class="sort-select" onchange="sortReviews(this.value)">
                        <option value="newest" <?php echo $review_sort === 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                        <option value="oldest" <?php echo $review_sort === 'oldest' ? 'selected' : ''; ?>>Cũ nhất</option>
                        <option value="highest" <?php echo $review_sort === 'highest' ? 'selected' : ''; ?>>Điểm cao</option>
                        <option value="lowest" <?php echo $review_sort === 'lowest' ? 'selected' : ''; ?>>Điểm thấp</option>
                        <option value="helpful" <?php echo $review_sort === 'helpful' ? 'selected' : ''; ?>>Hữu ích</option>
                    </select>
                </div>
            </div>

            <div class="write-review-section" id="reviewFormSection">
                <?php if (!$current_user): ?>
                    <div class="login-required-box-big">
                        <div class="lock-icon-big"><i class="fas fa-lock"></i></div>
                        <h3>Vui lòng đăng nhập</h3>
                        <p>Bạn cần đăng nhập để viết đánh giá.</p>
                        <div class="login-button-group">
                            <button class="btn-big-login" onclick="openLoginModal()">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập
                            </button>
                        </div>
                    </div>
                <?php elseif ($has_reviewed): ?>
                    <div class="already-reviewed-box">
                        <i class="fas fa-check-circle"></i>
                        <p>Bạn đã đánh giá sản phẩm này.</p>
                    </div>
                <?php else: ?>
                    <div class="review-form-box">
                        <div class="review-form-header">
                            <i class="fas fa-pen"></i> Viết đánh giá
                        </div>
                        <form id="reviewForm" class="review-form-new">
                            <input type="hidden" name="book_id" value="<?php echo $product_id; ?>">
                            <input type="hidden" name="rating" id="ratingValue">
                            <div class="form-field">
                                <label>Chọn số sao <span class="req">*</span></label>
                                <div class="stars-input">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="far fa-star" data-rating="<?php echo $i; ?>"></i>
                                    <?php endfor; ?>
                                    <span id="ratingText" class="rating-text">0/5</span>
                                </div>
                            </div>
                            <div class="form-field">
                                <label>Tiêu đề</label>
                                <input type="text" name="title" placeholder="Tóm tắt đánh giá">
                            </div>
                            <div class="form-field">
                                <label>Nội dung <span class="req">*</span></label>
                                <textarea name="comment" id="reviewComment" placeholder="Chia sẻ trải nghiệm của bạn"></textarea>
                            </div>
                            <button type="submit" class="btn-submit-review-new">
                                <i class="fas fa-paper-plane"></i> Gửi đánh giá
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <div class="reviews-list-new">
                <h3 class="reviews-title">
                    <i class="fas fa-comments"></i> Tất cả đánh giá
                    <?php if ($review_filter >= 1 && $review_filter <= 5): ?>
                        <span class="filter-indicator">(<?php echo $review_filter; ?> sao)</span>
                    <?php endif; ?>
                </h3>

                <?php if (count($reviews) > 0): ?>
                    <?php foreach ($reviews as $review): ?>
                        <?php
                        $display_name = $review['full_name'] ?: $review['username'] ?: 'Khách';
                        if (function_exists('mb_strtoupper')) {
                            $initial = mb_strtoupper(mb_substr($display_name, 0, 1, 'UTF-8'), 'UTF-8');
                        } else {
                            $initial = strtoupper(substr($display_name, 0, 1));
                        }
                        $voted = in_array($review['id'], $_SESSION['review_helpful_voted'] ?? [], true);
                        $avatar_path = SITE_URL . 'assets/images/avatars/' . ($review['avatar'] ?? 'default-avatar.png');
                        ?>
                        <div class="review-card-improved">
                            <div class="review-card-top">
                                <div class="reviewer-info-section">
                                    <img src="<?php echo $avatar_path; ?>" 
                                         alt="<?php echo htmlspecialchars($display_name); ?>" 
                                         class="reviewer-avatar-circle"
                                         onerror="this.onerror=null;this.src='<?php echo SITE_URL; ?>assets/images/avatars/default-avatar.png'">
                                    <div class="reviewer-details-section">
                                        <div class="reviewer-name-text"><?php echo htmlspecialchars($display_name); ?></div>
                                        <div class="review-rating-stars-inline">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="<?php echo $i <= intval($review['rating']) ? 'fas' : 'far'; ?> fa-star"></i>
                                            <?php endfor; ?>
                                            <span class="rating-text"><?php echo intval($review['rating']); ?>/5</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="review-date-badge">
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo formatDate($review['created_at']); ?>
                                </div>
                            </div>
                            <?php if (!empty($review['title'])): ?>
                                <div class="review-title-highlight">
                                    <i class="fas fa-quote-left"></i>
                                    <?php echo htmlspecialchars($review['title']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="review-content-text">
                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                            </div>
                            
                            <!-- Emoji Reactions Display -->
                            <div class="review-reactions-display" data-review-id="<?php echo $review['id']; ?>">
                                <?php 
                                if (!empty($review['reactions'])):
                                $emoji_map = [
                                    'thumbsup' => '👍', 'heart' => '❤️', 'laugh' => '😂', 'wow' => '😮',
                                    'sad' => '😢', 'angry' => '😠', 'fire' => '🔥', 'star' => '⭐',
                                    'thinking' => '🤔', 'clap' => '👏', 'party' => '🎉', 'cool' => '😎',
                                    'Ban' => '🔨', 'boba' => '🧋', 'cat' => '🐱', 'confusedgirl' => '😕',
                                    'coraodefogo' => '💗', 'dab' => '💪', 'Dance' => '💃', 'Dethuong' => '🥰',
                                    'discordrainbow' => '🌈', 'duck' => '🦆', 'flame' => '🔥', 'Fuma' => '💨',
                                    'GAY' => '🏳️‍🌈', 'genshin' => '⚔️', 'happyanimegirl' => '😊', 'hearts' => '💕',
                                    'HI' => '👋', 'lolidance' => '💃', 'murderyou' => '😈', 'pat' => '🤗',
                                    'Pelo' => '😱', 'pepe' => '🐸', 'rage' => '😡', 'sharingan' => '👁️',
                                    'SIMP' => '😍', 'slap' => '👋', 'UwU' => '🥺', 'verify' => '✅',
                                    'wha' => '❓', 'xd' => '😆', '_blackheart_' => '🖤', '_crown_' => '👑',
                                    'popcorn' => '🍿'
                                ];
                                foreach ($review['reactions'] as $reaction): 
                                    $is_reacted = in_array($reaction['emoji_name'], $review['user_reactions']);
                                    $emoji_icon = $emoji_map[$reaction['emoji_name']] ?? '👍';
                                ?>
                                    <button class="reaction-bubble <?php echo $is_reacted ? 'reacted' : ''; ?>" 
                                            onclick="toggleReaction(<?php echo $review['id']; ?>, '<?php echo $reaction['emoji_name']; ?>', this)">
                                        <img src="<?php echo SITE_URL; ?>assets/images/emoji/emoji_discord/<?php echo $reaction['emoji_name']; ?>.gif" 
                                             alt="<?php echo $reaction['emoji_name']; ?>"
                                             style="width: 20px; height: 20px;"
                                             onerror="this.src='<?php echo SITE_URL; ?>assets/images/emoji/emoji_discord/<?php echo $reaction['emoji_name']; ?>.GIF'; this.onerror=function(){this.style.display='none'; this.nextElementSibling.style.display='inline';}">
                                        <span class="emoji-fallback" style="display:none; font-size:16px;"><?php echo $emoji_icon; ?></span>
                                        <span class="reaction-count"><?php echo $reaction['count']; ?></span>
                                    </button>
                                <?php endforeach; 
                                endif; ?>
                            </div>
                            
                            <div class="review-card-footer">
                                <!-- Emoji Picker Button -->
                                <button class="emoji-picker-btn" data-review-id="<?php echo $review['id']; ?>" title="Thêm reaction">
                                    <i class="far fa-smile"></i>
                                    <span>React</span>
                                </button>
                                
                                <button class="helpful-btn <?php echo $voted ? 'voted' : ''; ?>" onclick="voteHelpful(<?php echo $review['id']; ?>, this)" <?php echo $voted ? 'disabled' : ''; ?>>
                                    <i class="fas fa-thumbs-up"></i>
                                    <span>Hữu ích</span>
                                    <?php if (intval($review['helpful_count']) > 0): ?>
                                        <span class="helpful-count">(<?php echo intval($review['helpful_count']); ?>)</span>
                                    <?php endif; ?>
                                </button>
                                
                                <?php if ($current_user && ($current_user['role'] === 'admin' || $current_user['role'] === 'staff' || $review['user_id'] == $current_user['id'])): ?>
                                    <button class="delete-review-btn" onclick="deleteBookReview(<?php echo $review['id']; ?>, this)" title="Xóa đánh giá">
                                        <i class="fas fa-trash-alt"></i>
                                        <span>Xóa</span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-reviews">
                        <i class="fas fa-comment-slash"></i>
                        <p>Chưa có đánh giá nào.</p>
                        <span>Hãy là người đầu tiên đánh giá sản phẩm này!</span>
                        <button class="btn-be-first-review" onclick="scrollToReviewForm()">Viết đánh giá</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (count($related_products) > 0): ?>
            <div class="related-products-section">
                <h2 class="section-title">
                    <i class="fas fa-book"></i>
                    Sản phẩm liên quan
                </h2>
                <div class="products-grid">
                    <?php foreach ($related_products as $book): ?>
                        <?php include '../../in/components/book_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.product-detail-page {
    padding: 30px 0;
    min-height: calc(100vh - 200px);
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 30px;
    padding: 15px 20px;
    background: rgba(30, 27, 75, 0.3);
    border-radius: 10px;
    border: 1px solid rgba(124, 58, 237, 0.2);
}

.breadcrumb a {
    color: var(--text-muted);
    text-decoration: none;
    transition: all 0.3s;
}

.breadcrumb a:hover {
    color: var(--light-purple);
}

.breadcrumb .current {
    color: var(--text-light);
    font-weight: 500;
}

.breadcrumb i {
    font-size: 12px;
}

.product-detail-container {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 50px;
    margin-bottom: 50px;
}

.product-gallery {
    position: sticky;
    top: 100px;
    height: fit-content;
}

.main-image {
    position: relative;
    background: rgba(30, 27, 75, 0.5);
    border-radius: 20px;
    overflow: hidden;
    border: 3px solid rgba(124, 58, 237, 0.3);
    padding: 30px;
}

.main-image img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 15px;
}

.discount-badge, .new-badge, .hot-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 4px 8px !important;
    border-radius: 15px;
    font-weight: 700;
    font-size: 11px !important;
    z-index: 2;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    text-align: center;
    white-space: nowrap;
    display: inline-block;
    width: auto !important;
    max-width: 60px;
}

.discount-badge {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.new-badge {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.hot-badge {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.product-details-info {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.5) 0%, rgba(91, 33, 182, 0.3) 100%);
    padding: 35px;
    border-radius: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.product-name {
    font-size: 32px;
    margin: 0 0 20px 0;
    background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    line-height: 1.3;
}

.product-meta {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.2);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-muted);
    font-size: 14px;
}

.meta-item i {
    width: 20px;
    color: var(--light-purple);
}

.meta-item a {
    color: var(--light-purple);
    text-decoration: none;
}

.meta-item a:hover {
    text-decoration: underline;
}

.in-stock {
    color: #22c55e;
}

.low-stock {
    color: #f59e0b;
}

.out-stock {
    color: #ef4444;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.stars {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #fbbf24;
    font-size: 18px;
}

.rating-score {
    color: var(--text-light);
    font-weight: 600;
    margin-left: 8px;
}

.rating-count {
    color: var(--text-muted);
    font-size: 14px;
}

.product-price-box {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.price-main {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.current-price {
    font-size: 36px;
    font-weight: 700;
    color: #ec4899;
    text-shadow: 0 0 20px rgba(236, 72, 153, 0.5);
}

.original-price {
    font-size: 20px;
    color: var(--text-muted);
    text-decoration: line-through;
}

.save-badge {
    padding: 6px 12px;
    background: linear-gradient(135deg, #22c55e, #059669);
    color: white;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.product-actions {
    margin-bottom: 30px;
}

.quantity-selector {
    margin-bottom: 20px;
}

.quantity-selector label {
    display: block;
    margin-bottom: 10px;
    color: var(--text-light);
    font-weight: 600;
}

.quantity-input {
    display: flex;
    align-items: center;
    gap: 0;
    width: fit-content;
    background: rgba(15, 10, 31, 0.5);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 10px;
    overflow: hidden;
}

.qty-btn {
    width: 45px;
    height: 45px;
    border: none;
    background: rgba(124, 58, 237, 0.2);
    color: var(--light-purple);
    cursor: pointer;
    transition: all 0.3s;
    font-size: 16px;
}

.qty-btn:hover {
    background: rgba(124, 58, 237, 0.4);
}

.quantity-input input {
    width: 70px;
    height: 45px;
    border: none;
    background: transparent;
    text-align: center;
    color: var(--text-light);
    font-size: 18px;
    font-weight: 600;
}

.stock-available {
    display: inline-block;
    margin-left: 15px;
    color: var(--text-muted);
    font-size: 13px;
}

.action-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.btn-add-to-cart, .btn-buy-now {
    padding: 15px 30px;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-add-to-cart {
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
    color: white;
}

.btn-buy-now {
    background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
    color: white;
}

.btn-add-to-cart:hover, .btn-buy-now:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.5);
}

.out-of-stock-notice {
    padding: 20px;
    background: rgba(239, 68, 68, 0.1);
    border: 2px solid rgba(239, 68, 68, 0.3);
    border-radius: 12px;
    color: #ef4444;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-weight: 600;
    font-size: 16px;
}

.product-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    background: rgba(124, 58, 237, 0.1);
    border-radius: 10px;
    color: var(--text-light);
    font-size: 13px;
}

.feature-item i {
    color: var(--light-purple);
    font-size: 18px;
}

.product-description-section {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6) 0%, rgba(91, 33, 182, 0.4) 100%);
    padding: 40px;
    border-radius: 25px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-bottom: 50px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.description-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.description-header h2 {
    color: var(--light-purple);
    font-size: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
}

.description-header h2 i {
    color: #fbbf24;
    font-size: 22px;
}

.description-content-wrapper {
    /* No special styling needed */
}

.tab-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.1), rgba(236, 72, 153, 0.1));
    opacity: 0;
    transition: opacity 0.3s;
    z-index: -1;
}

.tab-btn:hover {
    color: var(--light-purple);
    border-color: rgba(124, 58, 237, 0.3);
}

.tab-btn:hover::before {
    opacity: 1;
}

.tab-btn.active {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.5), rgba(236, 72, 153, 0.3));
    color: #fbbf24;
    border-color: rgba(251, 191, 36, 0.5);
    box-shadow: 0 -5px 20px rgba(124, 58, 237, 0.3);
}

.review-badge {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #1a1a2e;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
    margin-left: 5px;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes pulse {
    0%, 100% { 
        transform: scale(1);
        box-shadow: 0 0 0 rgba(255, 193, 7, 0);
    }
    50% { 
        transform: scale(1.02);
        box-shadow: 0 0 30px rgba(255, 193, 7, 0.3);
    }
}

.description-content h3 {
    color: var(--light-purple);
    margin-bottom: 15px;
    margin-top: 25px;
    font-size: 24px;
}

.description-content h3:first-child {
    margin-top: 0;
}

.description-content p {
    color: var(--text-light);
    line-height: 1.8;
    margin-bottom: 20px;
}

.intro-text {
    color: var(--text-light);
    line-height: 1.9;
    font-size: 15px;
    white-space: pre-line;
    background: rgba(15, 10, 31, 0.3);
    padding: 20px;
    border-radius: 10px;
    border-left: 4px solid var(--primary-purple);
    margin-bottom: 25px;
}

.product-specs {
    margin-top: 30px;
}

.product-specs h4 {
    color: var(--light-purple);
    margin-bottom: 15px;
    font-size: 20px;
}

.product-specs table {
    width: 100%;
    border-collapse: collapse;
}

.product-specs tr {
    border-bottom: 1px solid rgba(124, 58, 237, 0.1);
}

.product-specs td {
    padding: 12px 15px;
    color: var(--text-light);
}

.product-specs td:first-child {
    color: var(--text-muted);
    width: 200px;
}

.text-price {
    color: #ec4899;
    font-size: 18px;
}

/* Rating Summary Improved */
.reviews-summary-new {
    margin-bottom: 30px;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.4));
    border: 2px solid rgba(124, 58, 237, 0.4);
    border-radius: 20px;
    padding: 35px;
}

/* Section Heading */
.write-review-section {
    margin-bottom: 35px;
}

.section-heading-improved {
    display: flex;
    align-items: center;
    gap: 20px;
    margin: 0 0 30px 0;
    padding: 25px 30px;
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.3), rgba(236, 72, 153, 0.2));
    border-radius: 15px;
    border: 2px solid rgba(251, 191, 36, 0.4);
    position: relative;
    overflow: hidden;
}

.section-heading-improved::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(180deg, #fbbf24, #f59e0b);
}

.heading-icon-wrapper {
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 5px 15px rgba(251, 191, 36, 0.4);
}

.heading-icon-wrapper i {
    font-size: 24px;
    color: #1a1a2e;
}

.heading-text {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.heading-text .main-text {
    font-size: 22px;
    font-weight: 700;
    color: var(--text-light);
    line-height: 1.2;
}

.heading-text .sub-text {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 400;
}

.rating-overview-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 40px;
    align-items: center;
}

.overall-rating-box {
    text-align: center;
    padding: 30px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 15px;
    border: 2px solid rgba(255, 193, 7, 0.3);
}

.rating-number {
    font-size: 72px;
    font-weight: 700;
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
    line-height: 1;
}

.stars-large {
    display: flex;
    justify-content: center;
    gap: 5px;
    font-size: 28px;
    color: #fbbf24;
    margin-bottom: 15px;
}

.total-reviews-text {
    color: var(--text-muted);
    font-size: 16px;
    margin-bottom: 15px;
}

.cta-review-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #1a1a2e;
    border: none;
    border-radius: 25px;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    margin-top: 5px;
}

.cta-review-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.5);
    color: #1a1a2e;
}

.cta-review-btn i {
    font-size: 13px;
}

.rating-distribution {
    flex: 1;
}

.distribution-title {
    font-size: 18px;
    font-weight: 600;
    color: var(--light-purple);
    margin-bottom: 20px;
}

.rating-bar-row {
    display: grid;
    grid-template-columns: 60px 1fr 120px;
    align-items: center;
    gap: 15px;
    margin-bottom: 12px;
}

.rating-label {
    display: flex;
    align-items: center;
    gap: 5px;
    color: var(--text-light);
    font-weight: 600;
    font-size: 14px;
}

.rating-label i {
    color: #fbbf24;
    font-size: 12px;
}

.rating-progress-bar {
    height: 10px;
    background: rgba(0, 0, 0, 0.4);
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid rgba(124, 58, 237, 0.3);
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #fbbf24, #f59e0b);
    border-radius: 10px;
    transition: width 0.5s ease;
}

.rating-count-text {
    color: var(--text-light);
    font-size: 13px;
    text-align: right;
}

.rating-count-text .percentage {
    color: var(--text-muted);
    margin-left: 5px;
}

.no-reviews {
    text-align: center;
    padding: 60px 40px;
    color: var(--text-muted);
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.5), rgba(91, 33, 182, 0.2));
    border-radius: 15px;
    border: 2px dashed rgba(124, 58, 237, 0.3);
}

.no-reviews i {
    font-size: 64px;
    margin-bottom: 20px;
    color: var(--light-purple);
    opacity: 0.6;
}

.no-reviews p {
    font-size: 18px;
    margin: 0 0 10px 0;
    color: var(--text-light);
}

.no-reviews span {
    display: block;
    margin-top: 10px;
    margin-bottom: 25px;
    font-size: 14px;
    opacity: 0.7;
}

.btn-be-first-review {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 30px;
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    margin-top: 10px;
}

.btn-be-first-review:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(124, 58, 237, 0.5);
    color: white;
}

/* Review Form Styles */
.review-form-section {
    background: rgba(30, 27, 75, 0.5);
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.review-form-section h3 {
    color: var(--light-purple);
    margin: 0 0 20px 0;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.review-form .form-group {
    margin-bottom: 20px;
}

.review-form label {
    display: block;
    color: var(--text-light);
    margin-bottom: 10px;
    font-weight: 500;
}

.review-form .required {
    color: #ef4444;
}

.star-rating-input {
    display: flex;
    gap: 8px;
    font-size: 32px;
}

.star-rating-input .star {
    cursor: pointer !important;
    color: #4a5568;
    transition: all 0.2s;
    padding: 5px;
    display: inline-block;
    user-select: none;
}

.star-rating-input .star:hover,
.star-rating-input .star.active {
    color: #fbbf24;
    transform: scale(1.1);
}

.star-rating-input .star i {
    pointer-events: none;
    cursor: pointer !important;
}

.review-form textarea {
    width: 100%;
    padding: 12px;
    background: rgba(0, 0, 0, 0.3);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 10px;
    color: var(--text-light);
    font-family: inherit;
    resize: vertical;
    transition: all 0.3s;
}

.review-form textarea:focus {
    outline: none;
    border-color: var(--light-purple);
    background: rgba(0, 0, 0, 0.4);
}

.btn-submit-review {
    background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s;
}

.btn-submit-review:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(124, 58, 237, 0.5);
}

.already-reviewed, .login-to-review {
    background: rgba(30, 27, 75, 0.5);
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.already-reviewed i, .login-to-review i {
    font-size: 32px;
    color: var(--light-purple);
    margin-bottom: 10px;
}

.already-reviewed p, .login-to-review p {
    color: var(--text-light);
    margin: 0;
}

.login-to-review a {
    color: var(--light-purple);
    text-decoration: none;
    font-weight: 600;
}

.login-to-review a:hover {
    text-decoration: underline;
}

/* Reviews List */
.reviews-list {
    margin-top: 30px;
}

.reviews-list h3 {
    color: var(--light-purple);
    margin: 0 0 20px 0;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.review-item {
    background: rgba(30, 27, 75, 0.5);
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 20px;
    border: 2px solid rgba(124, 58, 237, 0.2);
    transition: all 0.3s;
}

.review-item:hover {
    border-color: rgba(124, 58, 237, 0.4);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.reviewer-info {
    display: flex;
    gap: 15px;
    align-items: center;
}

.reviewer-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.reviewer-avatar i {
    font-size: 28px;
    color: white;
}

.reviewer-details h4 {
    margin: 0 0 5px 0;
    color: var(--text-light);
    font-size: 16px;
}

.review-stars {
    display: flex;
    gap: 3px;
}

.review-stars i {
    font-size: 14px;
    color: #fbbf24;
}

.review-date {
    color: var(--text-muted);
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.review-content p {
    color: var(--text-light);
    line-height: 1.6;
    margin: 0;
}

.reviews-summary {
    background: rgba(30, 27, 75, 0.5);
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.rating-overview {
    display: flex;
    justify-content: center;
}

.avg-rating {
    text-align: center;
}

.avg-rating h2 {
    font-size: 48px;
    margin: 0;
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.avg-rating .stars {
    margin: 10px 0;
}

.avg-rating .stars i {
    font-size: 24px;
    color: #fbbf24;
}

.avg-rating p {
    color: var(--text-muted);
    margin: 10px 0 0 0;
}

.related-products-section {
    margin-top: 60px;
}

.section-title {
    font-size: 28px;
    margin-bottom: 30px;
    background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: flex;
    align-items: center;
    gap: 12px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
}

/* NEW REVIEW FORM STYLES */
.review-form-box {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.4));
    border: 2px solid rgba(255, 193, 7, 0.5);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
    position: relative;
}

/* Disabled form with overlay */
.review-form-box.disabled-form {
    pointer-events: none;
}

.review-form-box.disabled-form .review-form-new {
    opacity: 0.5;
    filter: blur(2px);
}

.form-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 10, 31, 0.95);
    backdrop-filter: blur(8px);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    pointer-events: auto;
}

.overlay-content {
    text-align: center;
    padding: 40px;
    max-width: 500px;
}

.overlay-content i {
    font-size: 56px;
    color: #fbbf24;
    margin-bottom: 20px;
    display: block;
    animation: lock-bounce 2s ease-in-out infinite;
}

@keyframes lock-bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.overlay-content h3 {
    font-size: 24px;
    color: var(--text-light);
    margin: 0 0 12px 0;
    font-weight: 700;
}

.overlay-content p {
    font-size: 15px;
    color: var(--text-muted);
    margin: 0 0 25px 0;
    line-height: 1.6;
}

.overlay-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.btn-overlay-login, .btn-overlay-register {
    padding: 12px 28px;
    border-radius: 25px;
    font-size: 15px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-overlay-login {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #1a1a2e;
    box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
}

.btn-overlay-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(251, 191, 36, 0.6);
    color: #1a1a2e;
}

.btn-overlay-register {
    background: transparent;
    color: var(--light-purple);
    border: 2px solid rgba(124, 58, 237, 0.5);
}

.btn-overlay-register:hover {
    background: rgba(124, 58, 237, 0.3);
    border-color: var(--light-purple);
    color: white;
}

.review-form-header {
    color: #fbbf24;
    font-size: 18px;
    margin: 0 0 25px 0;
    padding-bottom: 15px;
    border-bottom: 2px solid rgba(251, 191, 36, 0.2);
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.review-form-header i {
    font-size: 20px;
}

.review-form-new {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.rating-group {
    background: rgba(0, 0, 0, 0.3);
    padding: 15px;
    border-radius: 10px;
}

.rating-label {
    color: var(--text-light);
    font-size: 14px;
    margin-bottom: 10px;
}

.rating-label #ratingText {
    color: #ffc107;
    font-weight: 700;
}

.stars-input {
    display: flex;
    gap: 10px;
    font-size: 28px;
}

.stars-input i {
    color: #6b7280;
    cursor: pointer;
    transition: all 0.2s ease;
}

.stars-input i:hover,
.stars-input i.active {
    color: #ffc107;
    transform: scale(1.15);
}

.form-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-field label {
    color: var(--text-light);
    font-size: 14px;
    font-weight: 500;
}

.form-field .req {
    color: #ef4444;
}

.form-field input[type="text"],
.form-field textarea {
    width: 100%;
    padding: 12px 15px;
    background: rgba(0, 0, 0, 0.4);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 8px;
    color: var(--text-light);
    font-family: inherit;
    font-size: 14px;
    transition: all 0.3s;
}

.form-field input[type="text"]:focus,
.form-field textarea:focus {
    outline: none;
    border-color: #ffc107;
    background: rgba(0, 0, 0, 0.5);
}

.form-field textarea {
    resize: vertical;
    min-height: 120px;
}

.btn-submit-review-new {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: #1a1a2e;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    align-self: flex-start;
}

.btn-submit-review-new:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.4);
}

.already-reviewed-box {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.7), rgba(91, 33, 182, 0.4));
    border: 2px solid rgba(124, 58, 237, 0.4);
    border-radius: 15px;
    padding: 40px;
    text-align: center;
    margin-bottom: 30px;
}

.already-reviewed-box i {
    font-size: 48px;
    color: #22c55e;
    margin-bottom: 15px;
    display: block;
}

.already-reviewed-box p {
    color: var(--text-light);
    margin: 0;
    font-size: 16px;
}

/* New Enhanced Login Box */
.login-required-box-big {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.3), rgba(236, 72, 153, 0.3));
    border: 3px solid rgba(255, 193, 7, 0.6);
    border-radius: 20px;
    padding: 50px;
    text-align: center;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
}

.login-required-box-big::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 193, 7, 0.1) 0%, transparent 70%);
    animation: pulse-bg 3s ease-in-out infinite;
}

@keyframes pulse-bg {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 0.8; }
}

.lock-icon-big {
    position: relative;
    z-index: 1;
    margin-bottom: 20px;
}

.lock-icon-big i {
    font-size: 64px;
    color: #fbbf24;
    animation: shake 2s ease-in-out infinite;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px) rotate(-5deg); }
    75% { transform: translateX(5px) rotate(5deg); }
}

.login-required-box-big h3 {
    position: relative;
    z-index: 1;
    font-size: 26px;
    color: var(--text-light);
    margin: 0 0 15px 0;
    font-weight: 700;
}

.login-required-box-big p {
    position: relative;
    z-index: 1;
    color: var(--text-muted);
    font-size: 16px;
    line-height: 1.6;
    margin: 0 0 30px 0;
}

.login-button-group {
    position: relative;
    z-index: 1;
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-big-login, .btn-big-register {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    border-radius: 30px;
    font-size: 16px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-big-login {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #1a1a2e;
    box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
}

.btn-big-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);
    color: #1a1a2e;
}

.btn-big-register {
    background: rgba(124, 58, 237, 0.3);
    color: var(--light-purple);
    border: 2px solid rgba(124, 58, 237, 0.5);
}

.btn-big-register:hover {
    background: rgba(124, 58, 237, 0.5);
    transform: translateY(-3px);
    color: white;
}

/* Filter and Sort Controls */
.reviews-controls {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 30px;
    padding: 25px;
    background: rgba(30, 27, 75, 0.5);
    border-radius: 15px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.filter-group, .sort-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.filter-group {
    flex: 1;
}

.filter-group label, .sort-group label {
    color: var(--text-light);
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.filter-btn {
    padding: 8px 16px;
    background: rgba(124, 58, 237, 0.2);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 20px;
    color: var(--text-light);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 5px;
}

.filter-btn:hover {
    background: rgba(124, 58, 237, 0.4);
    border-color: rgba(255, 193, 7, 0.5);
}

.filter-btn.active {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    border-color: #fbbf24;
    color: #1a1a2e;
}

.filter-btn i {
    font-size: 11px;
}

.sort-select {
    padding: 10px 15px;
    background: rgba(0, 0, 0, 0.4);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 10px;
    color: var(--text-light);
    font-size: 14px;
    font-family: inherit;
    cursor: pointer;
    transition: all 0.3s;
    min-width: 200px;
}

.sort-select:focus {
    outline: none;
    border-color: #fbbf24;
}

/* Reviews List */
.reviews-list-new {
    margin-top: 30px;
}

.reviews-title {
    color: var(--light-purple);
    font-size: 20px;
    margin: 0 0 25px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-indicator {
    color: #fbbf24;
    font-size: 14px;
    font-weight: 500;
}

/* Improved Review Cards */
.review-card-improved {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.7), rgba(91, 33, 182, 0.3));
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
    transition: all 0.3s;
}

.review-card-improved:hover {
    border-color: rgba(255, 193, 7, 0.5);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.3);
}

.review-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.reviewer-info-section {
    display: flex;
    gap: 15px;
    align-items: center;
}

.reviewer-avatar-circle {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    border: 3px solid rgba(124, 58, 237, 0.3);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.reviewer-details-section {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.reviewer-name-text {
    color: var(--text-light);
    font-weight: 700;
    font-size: 16px;
}

.review-rating-stars-inline {
    display: flex;
    align-items: center;
    gap: 5px;
}

.review-rating-stars-inline i {
    font-size: 14px;
    color: #fbbf24;
}

.rating-text {
    color: #fbbf24;
    font-weight: 600;
    font-size: 13px;
    margin-left: 5px;
}

.review-date-badge {
    padding: 6px 12px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 20px;
    color: var(--text-muted);
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.review-title-highlight {
    background: rgba(255, 193, 7, 0.1);
    border-left: 4px solid #fbbf24;
    padding: 12px 15px;
    margin-bottom: 15px;
    border-radius: 8px;
    color: var(--text-light);
    font-weight: 600;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.review-title-highlight i {
    color: #fbbf24;
    font-size: 12px;
}

.review-content-text {
    color: var(--text-light);
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 15px;
}

/* Emoji Reactions Styles */
.review-reactions-display {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 15px;
    margin-bottom: 10px;
}

.reaction-bubble {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: rgba(30, 27, 75, 0.4);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 14px;
    font-weight: 600;
    color: var(--text-light);
}

.reaction-bubble:hover {
    background: rgba(124, 58, 237, 0.3);
    border-color: rgba(124, 58, 237, 0.6);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.4);
}

.reaction-bubble.reacted {
    background: rgba(124, 58, 237, 0.4);
    border-color: rgba(124, 58, 237, 0.7);
    color: #fff;
}

.reaction-bubble .reaction-emoji {
    width: 20px;
    height: 20px;
    object-fit: contain;
}

.reaction-bubble .reaction-count {
    font-size: 13px;
    font-weight: 700;
}

.emoji-picker-btn {
    padding: 8px 16px;
    background: rgba(124, 58, 237, 0.2);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 20px;
    color: var(--text-light);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.emoji-picker-btn:hover {
    background: rgba(124, 58, 237, 0.3);
    border-color: rgba(124, 58, 237, 0.5);
    transform: translateY(-2px);
}

.emoji-picker-btn i {
    font-size: 16px;
}

/* Emoji Picker Popup */
.emoji-picker-popup {
    position: fixed;
    z-index: 9999;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.98), rgba(91, 33, 182, 0.95));
    border: 2px solid rgba(124, 58, 237, 0.5);
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
    padding: 0;
    width: 320px;
    animation: emojiPopupSlideIn 0.3s ease-out;
}

@keyframes emojiPopupSlideIn {
    from {
        opacity: 0;
        transform: translateY(10px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.emoji-picker-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.emoji-picker-header span {
    color: white;
    font-weight: 700;
    font-size: 14px;
}

.emoji-picker-close {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s;
}

.emoji-picker-close:hover {
    background: rgba(239, 68, 68, 0.3);
    color: #ef4444;
}

.emoji-picker-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
    padding: 12px;
    max-height: 250px;
    overflow-y: auto;
}

.emoji-picker-grid::-webkit-scrollbar {
    width: 6px;
}

.emoji-picker-grid::-webkit-scrollbar-track {
    background: rgba(30, 27, 75, 0.5);
    border-radius: 3px;
}

.emoji-picker-grid::-webkit-scrollbar-thumb {
    background: rgba(124, 58, 237, 0.5);
    border-radius: 3px;
}

.emoji-picker-grid::-webkit-scrollbar-thumb:hover {
    background: rgba(124, 58, 237, 0.7);
}

.emoji-picker-item {
    background: rgba(30, 27, 75, 0.4);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 12px;
    padding: 8px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    aspect-ratio: 1;
}

.emoji-picker-item:hover {
    background: rgba(124, 58, 237, 0.3);
    border-color: rgba(124, 58, 237, 0.6);
    transform: scale(1.15);
}

.emoji-picker-item img {
    width: 28px;
    height: 28px;
    object-fit: contain;
}

.emoji-picker-item .emoji-fallback {
    display: flex;
    align-items: center;
    justify-content: center;
}

.reaction-bubble .emoji-fallback {
    display: inline;
}

.review-card-footer {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-top: 15px;
    border-top: 1px solid rgba(124, 58, 237, 0.2);
}

.helpful-btn {
    padding: 8px 16px;
    background: rgba(124, 58, 237, 0.2);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 20px;
    color: var(--text-light);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.helpful-btn:not(.voted):hover {
    background: rgba(34, 197, 94, 0.2);
    border-color: rgba(34, 197, 94, 0.5);
    color: #22c55e;
}

.helpful-btn.voted {
    background: rgba(34, 197, 94, 0.2);
    border-color: rgba(34, 197, 94, 0.5);
    color: #22c55e;
    cursor: not-allowed;
}

.helpful-btn i {
    font-size: 14px;
}

.helpful-count {
    font-weight: 700;
}

.delete-review-btn {
    padding: 8px 16px;
    background: rgba(239, 68, 68, 0.2);
    border: 2px solid rgba(239, 68, 68, 0.3);
    border-radius: 20px;
    color: #ef4444;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
}

.delete-review-btn:hover:not(:disabled) {
    background: rgba(239, 68, 68, 0.3);
    border-color: rgba(239, 68, 68, 0.5);
    transform: translateY(-2px);
}

.delete-review-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.delete-review-btn i {
    font-size: 14px;
}

.helpful-display {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-muted);
    font-size: 13px;
}

.helpful-display i {
    font-size: 14px;
}

@media (max-width: 992px) {
    .product-detail-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .product-gallery {
        position: relative;
        top: 0;
    }
    
    .action-buttons {
        grid-template-columns: 1fr;
    }
    
    .product-features {
        grid-template-columns: 1fr;
    }
    
    .rating-overview-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .reviews-controls {
        flex-direction: column;
    }
    
    .sort-group {
        width: 100%;
    }
    
    .sort-select {
        width: 100%;
    }
    
    .reviewer-info-section {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .login-button-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-big-login, .btn-big-register {
        width: 100%;
        justify-content: center;
    }
    
    .section-heading {
        font-size: 18px;
    }
    
    .overlay-buttons {
        flex-direction: column;
    }
    
    .btn-overlay-login, .btn-overlay-register {
        width: 100%;
        justify-content: center;
    }
    
    .overlay-content {
        padding: 30px 20px;
    }
    
    .overlay-content i {
        font-size: 42px;
    }
    
    .overlay-content h3 {
        font-size: 20px;
    }
}

.product-code-info {
    padding: 12px 0;
    font-size: 14px;
    color: #94a3b8;
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
    margin-bottom: 15px;
}

.product-code-info i {
    margin-right: 8px;
    color: var(--primary-purple);
}

.product-code-info strong {
    color: #fff;
    font-family: monospace;
    font-size: 15px;
}
</style>

<script>
const maxQty = <?php echo $product['SoLuong']; ?>;
const productData = {
    id: <?php echo $product['MaSach']; ?>,
    name: '<?php echo addslashes($product['TenSach']); ?>',
    price: <?php echo $sale_price; ?>,
    image: '<?php echo $product['AnhBia']; ?>'
};

function increaseQty() {
    const input = document.getElementById('productQuantity');
    const currentQty = parseInt(input.value);
    if (currentQty < maxQty) {
        input.value = currentQty + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('productQuantity');
    const currentQty = parseInt(input.value);
    if (currentQty > 1) {
        input.value = currentQty - 1;
    }
}

function addToCart() {
    const quantity = parseInt(document.getElementById('productQuantity').value);
    
    fetch('<?php echo SITE_URL; ?>api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productData.id}&product_name=${encodeURIComponent(productData.name)}&price=${productData.price}&image=${encodeURIComponent(productData.image)}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count
            const cartBadge = document.querySelector('.cart-count');
            if (cartBadge) {
                cartBadge.style.animation = 'none';
                setTimeout(() => {
                    cartBadge.textContent = data.cart_total_items;
                    cartBadge.style.display = data.cart_total_items > 0 ? 'flex' : 'none';
                    cartBadge.style.animation = 'cartBounce 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                }, 10);
            }
            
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

function buyNow() {
    const quantity = parseInt(document.getElementById('productQuantity').value);
    
    fetch('<?php echo SITE_URL; ?>api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productData.id}&product_name=${encodeURIComponent(productData.name)}&price=${productData.price}&image=${encodeURIComponent(productData.image)}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '<?php echo SITE_URL; ?>pages/shop/cart.php';
        } else {
            showNotification('error', data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Có lỗi xảy ra');
    });
}

function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    if (tabName === 'description') {
        document.getElementById('descriptionTab').classList.add('active');
        document.querySelectorAll('.tab-btn')[0].classList.add('active');
    } else if (tabName === 'reviews') {
        document.getElementById('reviewsTab').classList.add('active');
        document.querySelectorAll('.tab-btn')[1].classList.add('active');
        
        // Smooth scroll to reviews section
        const reviewsSection = document.querySelector('.product-description-section');
        if (reviewsSection) {
            reviewsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        
        // Add pulse animation to form if exists
        setTimeout(() => {
            const reviewForm = document.querySelector('.review-form-box, .login-required-box');
            if (reviewForm) {
                reviewForm.style.animation = 'pulse 0.5s ease-in-out';
                setTimeout(() => {
                    reviewForm.style.animation = '';
                }, 500);
            }
        }, 600);
    }
}

// Auto open reviews tab if URL has #reviews or ?tab=reviews
document.addEventListener('DOMContentLoaded', function() {
    const hash = window.location.hash;
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    
    console.log('=== REVIEW TAB DEBUG ===');
    console.log('Hash:', hash);
    console.log('Tab param:', tabParam);
    
    // Check if section exists
    const section = document.querySelector('.product-description-section');
    console.log('Product description section exists:', !!section);
    if (section) {
        console.log('Section display:', window.getComputedStyle(section).display);
        console.log('Section visibility:', window.getComputedStyle(section).visibility);
        console.log('Section opacity:', window.getComputedStyle(section).opacity);
    }
    
    console.log('Reviews tab exists:', !!document.getElementById('reviewsTab'));
    console.log('Review form exists:', !!document.querySelector('.review-form-box'));
    console.log('Overlay exists:', !!document.querySelector('.form-overlay'));
    console.log('Section tabs container:', !!document.querySelector('.section-tabs'));
    
    // Count elements
    const tabs = document.querySelectorAll('.tab-btn');
    console.log('Number of tab buttons:', tabs.length);
    
    if (hash === '#reviews' || tabParam === 'reviews') {
        console.log('Auto-opening reviews tab...');
        // Small delay to ensure DOM is ready
        setTimeout(() => {
            switchTab('reviews');
        }, 100);
    }
});

// ============================================
// NOTIFICATION SOUNDS
// ============================================
const productSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
productSuccessSound.volume = 0.5;

const productErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
productErrorSound.volume = 0.5;

function playProductSuccessSound() {
    try {
        productSuccessSound.currentTime = 0;
        productSuccessSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

function playProductErrorSound() {
    try {
        productErrorSound.currentTime = 0;
        productErrorSound.play().catch(err => console.log('Sound play prevented:', err));
    } catch (error) {
        console.log('Error playing sound:', error);
    }
}

function showNotification(type, message) {
    // Play sound based on notification type
    if (type === 'success') {
        playProductSuccessSound();
    } else if (type === 'error') {
        playProductErrorSound();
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

// Star Rating Click Handler
const stars = document.querySelectorAll('.stars-input i');
const ratingInput = document.getElementById('ratingValue');
const ratingText = document.getElementById('ratingText');
const reviewFormBox = document.querySelector('.review-form-box');

console.log('Stars found:', stars.length);

if (stars.length > 0 && reviewFormBox && !reviewFormBox.classList.contains('disabled-form')) {
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            ratingInput.value = rating;
            ratingText.textContent = rating + '/5';
            
            console.log('Clicked star with rating:', rating);
            
            // Update all stars
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('far');
                    s.classList.add('fas', 'active');
                } else {
                    s.classList.remove('fas', 'active');
                    s.classList.add('far');
                }
            });
        });
        
        // Hover effect
        star.addEventListener('mouseenter', function() {
            const rating = this.getAttribute('data-rating');
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.add('active');
                }
            });
        });
        
        star.addEventListener('mouseleave', function() {
            const currentRating = ratingInput.value;
            stars.forEach((s, index) => {
                if (index >= currentRating) {
                    s.classList.remove('active');
                }
            });
        });
    });
}

// Handle Review Form Submit
const reviewForm = document.getElementById('reviewForm');
if (reviewForm && reviewFormBox && !reviewFormBox.classList.contains('disabled-form')) {
    reviewForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!ratingInput.value) {
            alert('Vui lòng chọn số sao đánh giá!');
            return;
        }
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('.btn-submit-review-new');
        const originalText = submitBtn.innerHTML;
        
        // Disable button and show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';
        
        fetch('<?php echo SITE_URL; ?>pages/shop/submit-review.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', data.message);
                // Reload page after 2 seconds to show new review
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                showNotification('error', data.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Có lỗi xảy ra, vui lòng thử lại!');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });
}

// Filter Reviews by Rating
function filterReviews(rating) {
    const currentUrl = new URL(window.location.href);
    if (rating === 0) {
        currentUrl.searchParams.delete('rating_filter');
    } else {
        currentUrl.searchParams.set('rating_filter', rating);
    }
    window.location.href = currentUrl.toString();
}

// Sort Reviews
function sortReviews(sortBy) {
    const currentUrl = new URL(window.location.href);
    currentUrl.searchParams.set('sort', sortBy);
    window.location.href = currentUrl.toString();
}

// Scroll to review form
function scrollToReviewForm() {
    const reviewForm = document.querySelector('.review-form-box');
    if (reviewForm) {
        reviewForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        reviewForm.style.animation = 'pulse 0.8s ease-in-out';
        setTimeout(() => {
            reviewForm.style.animation = '';
            // Focus vào textarea
            const textarea = reviewForm.querySelector('#reviewComment');
            if (textarea) {
                textarea.focus();
            }
        }, 800);
    }
}

// Vote Helpful for Review
function voteHelpful(reviewId, buttonElement) {
    if (buttonElement.disabled) return;
    
    buttonElement.disabled = true;
    const originalHtml = buttonElement.innerHTML;
    buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
    
    fetch('<?php echo SITE_URL; ?>pages/shop/vote-helpful.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `review_id=${reviewId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update button to voted state
            buttonElement.classList.add('voted');
            buttonElement.innerHTML = '<i class="fas fa-thumbs-up"></i><span>Hữu ích</span>';
            
            if (data.helpful_count > 0) {
                buttonElement.innerHTML += `<span class="helpful-count">(${data.helpful_count})</span>`;
            }
            
            showNotification('success', data.message);
        } else {
            showNotification('error', data.message);
            buttonElement.disabled = false;
            buttonElement.innerHTML = originalHtml;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Có lỗi xảy ra, vui lòng thử lại!');
        buttonElement.disabled = false;
        buttonElement.innerHTML = originalHtml;
    });
}

// ===== EMOJI REACTIONS SYSTEM =====
const DISCORD_EMOJIS = [
    // Emojis cơ bản  
    { name: 'thumbsup', label: '👍 Thích', icon: '👍' },
    { name: 'heart', label: '❤️ Yêu', icon: '❤️' },
    { name: 'laugh', label: '😂 Haha', icon: '😂' },
    { name: 'wow', label: '😮 Wow', icon: '😮' },
    { name: 'sad', label: '😢 Buồn', icon: '😢' },
    { name: 'angry', label: '😠 Giận', icon: '😠' },
    { name: 'fire', label: '🔥 Fire', icon: '🔥' },
    { name: 'star', label: '⭐ Star', icon: '⭐' },
    { name: 'thinking', label: '🤔 Suy nghĩ', icon: '🤔' },
    { name: 'clap', label: '👏 Vỗ tay', icon: '👏' },
    { name: 'party', label: '🎉 Vui vẻ', icon: '🎉' },
    { name: 'cool', label: '😎 Cool', icon: '😎' },
    
    // Emoji từ thư mục local
    { name: 'Ban', label: '🔨 Ban', icon: '🔨' },
    { name: 'boba', label: '🧋 Boba', icon: '🧋' },
    { name: 'cat', label: '🐱 Cat', icon: '🐱' },
    { name: 'confusedgirl', label: '😕 Confused', icon: '😕' },
    { name: 'coraodefogo', label: '💗 Heart', icon: '💗' },
    { name: 'dab', label: '💪 Dab', icon: '💪' },
    { name: 'Dance', label: '💃 Dance', icon: '💃' },
    { name: 'Dethuong', label: '🥰 Cute', icon: '🥰' },
    { name: 'discordrainbow', label: '🌈 Rainbow', icon: '🌈' },
    { name: 'duck', label: '🦆 Duck', icon: '🦆' },
    { name: 'flame', label: '🔥 Flame', icon: '🔥' },
    { name: 'Fuma', label: '💨 Smoke', icon: '💨' },
    { name: 'GAY', label: '🏳️‍🌈 Gay', icon: '🏳️‍🌈' },
    { name: 'genshin', label: '⚔️ Genshin', icon: '⚔️' },
    { name: 'happyanimegirl', label: '😊 Happy', icon: '😊' },
    { name: 'hearts', label: '💕 Hearts', icon: '💕' },
    { name: 'HI', label: '👋 Hi', icon: '👋' },
    { name: 'lolidance', label: '💃 Dance', icon: '💃' },
    { name: 'murderyou', label: '😈 Evil', icon: '😈' },
    { name: 'pat', label: '🤗 Pat', icon: '🤗' },
    { name: 'Pelo', label: '😱 Shock', icon: '😱' },
    { name: 'pepe', label: '🐸 Pepe', icon: '🐸' },
    { name: 'rage', label: '😡 Rage', icon: '😡' },
    { name: 'sharingan', label: '👁️ Sharingan', icon: '👁️' },
    { name: 'SIMP', label: '😍 Simp', icon: '😍' },
    { name: 'slap', label: '👋 Slap', icon: '👋' },
    { name: 'UwU', label: '🥺 UwU', icon: '🥺' },
    { name: 'verify', label: '✅ Verify', icon: '✅' },
    { name: 'wha', label: '❓ What', icon: '❓' },
    { name: 'xd', label: '😆 XD', icon: '😆' },
    { name: '_blackheart_', label: '🖤 Black Heart', icon: '🖤' },
    { name: '_crown_', label: '👑 Crown', icon: '👑' },
    { name: 'popcorn', label: '🍿 Popcorn', icon: '🍿' }
];

let currentEmojiPickerReviewId = null;

function toggleEmojiPicker(reviewId, event) {
    event.stopPropagation();
    
    // Xóa emoji picker cũ nếu có
    const existingPicker = document.querySelector('.emoji-picker-popup');
    if (existingPicker) {
        if (currentEmojiPickerReviewId === reviewId) {
            existingPicker.remove();
            currentEmojiPickerReviewId = null;
            return;
        }
        existingPicker.remove();
    }
    
    currentEmojiPickerReviewId = reviewId;
    
    // Tạo emoji picker popup
    const picker = document.createElement('div');
    picker.className = 'emoji-picker-popup';
    picker.innerHTML = `
        <div class="emoji-picker-header">
            <span>Chọn reaction</span>
            <button class="emoji-picker-close" onclick="closeEmojiPicker()">×</button>
        </div>
        <div class="emoji-picker-grid">
            ${DISCORD_EMOJIS.map(emoji => `
                <button class="emoji-picker-item" onclick="selectEmoji(${reviewId}, '${emoji.name}', event)" title="${emoji.label}">
                    <img src="<?php echo SITE_URL; ?>assets/images/emoji/emoji_discord/${emoji.name}.gif" 
                         alt="${emoji.name}"
                         style="width: 32px; height: 32px;"
                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/emoji/emoji_discord/${emoji.name}.GIF'; this.onerror=function(){this.style.display='none'; this.nextElementSibling.style.display='flex';}">
                    <span class="emoji-fallback" style="display:none; font-size:28px;">${emoji.icon}</span>
                </button>
            `).join('')}
        </div>
    `;
    
    // Vị trí của picker
    const buttonRect = event.currentTarget.getBoundingClientRect();
    picker.style.position = 'fixed';
    picker.style.top = (buttonRect.top - 280) + 'px';
    picker.style.left = buttonRect.left + 'px';
    
    document.body.appendChild(picker);
    
    // Đóng khi click bên ngoài
    setTimeout(() => {
        document.addEventListener('click', closeEmojiPickerOutside);
    }, 0);
}

function closeEmojiPicker() {
    const picker = document.querySelector('.emoji-picker-popup');
    if (picker) {
        picker.remove();
    }
    currentEmojiPickerReviewId = null;
    document.removeEventListener('click', closeEmojiPickerOutside);
}

function closeEmojiPickerOutside(event) {
    const picker = document.querySelector('.emoji-picker-popup');
    if (picker && !picker.contains(event.target)) {
        closeEmojiPicker();
    }
}

function selectEmoji(reviewId, emojiName, event) {
    event.stopPropagation();
    closeEmojiPicker();
    toggleReaction(reviewId, emojiName);
}

function toggleReaction(reviewId, emojiName, buttonElement = null) {
    const formData = new FormData();
    formData.append('action', 'toggle');
    formData.append('review_id', reviewId);
    formData.append('emoji_name', emojiName);
    
    console.log('Sending reaction:', { reviewId, emojiName }); // Debug
    
    fetch('<?php echo SITE_URL; ?>api/review_reactions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status); // Debug
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data); // Debug
        if (data.success) {
            updateReactionsDisplay(reviewId, data.reactions);
            showNotification('success', data.action === 'added' ? 'Đã thêm reaction!' : 'Đã xóa reaction!');
        } else {
            showNotification('error', data.message || 'Có lỗi xảy ra!');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showNotification('error', 'Có lỗi xảy ra: ' + error.message);
    });
}

function updateReactionsDisplay(reviewId, reactionsData) {
    const reviewCard = document.querySelector(`[data-review-id="${reviewId}"]`)?.closest('.review-card-improved');
    if (!reviewCard) return;
    
    let reactionsContainer = reviewCard.querySelector('.review-reactions-display');
    
    // Nếu chưa có container, tạo mới
    if (!reactionsContainer) {
        reactionsContainer = document.createElement('div');
        reactionsContainer.className = 'review-reactions-display';
        reactionsContainer.setAttribute('data-review-id', reviewId);
        
        const contentText = reviewCard.querySelector('.review-content-text');
        contentText.parentNode.insertBefore(reactionsContainer, contentText.nextSibling);
    }
    
    // Cập nhật reactions
    if (reactionsData.reactions.length > 0) {
        reactionsContainer.innerHTML = reactionsData.reactions.map(reaction => {
            const isReacted = reactionsData.user_reactions.includes(reaction.emoji_name);
            const emojiData = DISCORD_EMOJIS.find(e => e.name === reaction.emoji_name);
            const emojiIcon = emojiData ? emojiData.icon : '👍';
            
            return `
                <button class="reaction-bubble ${isReacted ? 'reacted' : ''}" 
                        onclick="toggleReaction(${reviewId}, '${reaction.emoji_name}', this)">
                    <img src="<?php echo SITE_URL; ?>assets/images/emoji/emoji_discord/${reaction.emoji_name}.gif" 
                         alt="${reaction.emoji_name}"
                         style="width: 20px; height: 20px;"
                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/emoji/emoji_discord/${reaction.emoji_name}.GIF'; this.onerror=function(){this.style.display='none'; this.nextElementSibling.style.display='inline';}">
                    <span class="emoji-fallback" style="display:none; font-size:16px;">${emojiIcon}</span>
                    <span class="reaction-count">${reaction.count}</span>
                </button>
            `;
        }).join('');
        reactionsContainer.style.display = 'flex';
    } else {
        reactionsContainer.innerHTML = '';
        reactionsContainer.style.display = 'none';
    }
}

// Event listener cho emoji picker buttons
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.emoji-picker-btn').forEach(button => {
        button.addEventListener('click', function(event) {
            const reviewId = parseInt(this.getAttribute('data-review-id'));
            toggleEmojiPicker(reviewId, event);
        });
    });
});

// Delete book review
function deleteBookReview(reviewId, button) {
    if (!confirm('Bạn có chắc chắn muốn xóa đánh giá này?')) {
        return;
    }
    
    button.disabled = true;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xóa...';
    
    fetch('<?php echo SITE_URL; ?>api/delete_book_review.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `review_id=${reviewId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const reviewSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
            reviewSuccessSound.volume = 0.5;
            reviewSuccessSound.play().catch(err => console.log('Sound prevented:', err));
            
            showNotification('success', data.message);
            
            // Remove review card from DOM
            const reviewCard = button.closest('.review-card-improved');
            if (reviewCard) {
                reviewCard.style.transition = 'opacity 0.3s ease';
                reviewCard.style.opacity = '0';
                setTimeout(() => {
                    reviewCard.remove();
                    
                    // Check if no reviews left
                    const reviewsList = document.querySelector('.reviews-list-new');
                    const remainingReviews = reviewsList.querySelectorAll('.review-card-improved').length;
                    if (remainingReviews === 0) {
                        window.location.reload();
                    }
                }, 300);
            }
        } else {
            const reviewErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
            reviewErrorSound.volume = 0.5;
            reviewErrorSound.play().catch(err => console.log('Sound prevented:', err));
            
            showNotification('error', data.message || 'Có lỗi xảy ra');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    })
    .catch(error => {
        const reviewErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
        reviewErrorSound.volume = 0.5;
        reviewErrorSound.play().catch(err => console.log('Sound prevented:', err));
        
        showNotification('error', 'Có lỗi xảy ra: ' + error.message);
        button.disabled = false;
        button.innerHTML = originalText;
    });
}

</script>
</main>

<?php require_once '../../in/footer.php'; ?>
