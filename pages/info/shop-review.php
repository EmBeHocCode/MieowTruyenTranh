<?php
require_once '../../in/config.php';

$current_user = getCurrentUser();

$db = new Database();
$conn = $db->connect();

$stmt_stats = $conn->query("SELECT COUNT(*) as total_reviews, AVG(rating) as avg_rating
                            FROM shop_reviews
                            WHERE status = 'approved'");
$review_stats = $stmt_stats->fetch();
$total_reviews = intval($review_stats['total_reviews'] ?? 0);
$avg_rating = $review_stats['avg_rating'] ? round($review_stats['avg_rating'], 1) : 0;

$stmt_reviews = $conn->query("SELECT r.*, u.username, u.full_name, u.avatar
                              FROM shop_reviews r
                              LEFT JOIN users u ON r.user_id = u.id
                              WHERE r.status = 'approved'
                              ORDER BY r.created_at DESC");
$reviews = $stmt_reviews->fetchAll();

$has_reviewed = false;
if ($current_user) {
    $stmt = $conn->prepare("SELECT id FROM shop_reviews WHERE user_id = ? LIMIT 1");
    $stmt->execute([$current_user['id']]);
    $has_reviewed = (bool)$stmt->fetch();
}

$page_title = 'Đánh giá shop';
require_once '../../in/head.php';
require_once '../../in/header.php';
?>

<main class="main-content">
    <div class="container" style="padding: 40px 20px;">
        <div class="shop-review-header">
            <h1>Đánh giá shop</h1>
            <p>Chia sẻ trải nghiệm mua sắm tại MieowShop.</p>
        </div>

        <div class="shop-review-summary">
            <div class="rating-number"><?php echo number_format($avg_rating, 1); ?></div>
            <div class="stars-large">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="<?php echo $i <= round($avg_rating) ? 'fas' : 'far'; ?> fa-star"></i>
                <?php endfor; ?>
            </div>
            <div class="total-reviews-text"><?php echo number_format($total_reviews); ?> đánh giá</div>
        </div>

        <div class="shop-review-form">
            <?php if (!$current_user): ?>
                <div class="login-required-box-big">
                    <div class="lock-icon-big"><i class="fas fa-lock"></i></div>
                    <h3>Vui lòng đăng nhập</h3>
                    <p>Bạn cần đăng nhập để viết đánh giá shop.</p>
                    <div class="login-button-group">
                        <button class="btn-big-login" onclick="openLoginModal()">
                            <i class="fas fa-sign-in-alt"></i> Đăng nhập
                        </button>
                    </div>
                </div>
            <?php elseif ($has_reviewed): ?>
                <div class="already-reviewed-box">
                    <i class="fas fa-check-circle"></i>
                    <p>Bạn đã đánh giá shop.</p>
                </div>
            <?php else: ?>
                <div class="review-form-box">
                    <div class="review-form-header">
                        <i class="fas fa-pen"></i> Viết đánh giá
                    </div>
                    <form id="shopReviewForm" class="review-form-new">
                        <input type="hidden" name="rating" id="shopRatingValue">
                        <div class="form-field">
                            <label>Chọn số sao <span class="req">*</span></label>
                            <div class="stars-input" id="shopStars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="far fa-star" data-rating="<?php echo $i; ?>"></i>
                                <?php endfor; ?>
                                <span id="shopRatingText" class="rating-text">0/5</span>
                            </div>
                        </div>
                        <div class="form-field">
                            <label>Tiêu đề</label>
                            <input type="text" name="title" placeholder="Tóm tắt đánh giá">
                        </div>
                        <div class="form-field">
                            <label>Nội dung <span class="req">*</span></label>
                            <textarea name="comment" id="shopReviewComment" placeholder="Chia sẻ trải nghiệm của bạn"></textarea>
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
                <i class="fas fa-comments"></i> Đánh giá gần đây
            </h3>

            <?php if (count($reviews) > 0): ?>
                <?php foreach ($reviews as $review): ?>
                    <?php
                    $display_name = $review['full_name'] ?: $review['username'] ?: 'Khách';
                    $voted = in_array($review['id'], $_SESSION['shop_review_helpful_voted'] ?? [], true);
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
                        <div class="review-card-footer">
                            <button class="helpful-btn <?php echo $voted ? 'voted' : ''; ?>" onclick="voteShopHelpful(<?php echo $review['id']; ?>, this)" <?php echo $voted ? 'disabled' : ''; ?>>
                                <i class="fas fa-thumbs-up"></i>
                                <span>Hữu ích</span>
                                <?php if (intval($review['helpful_count']) > 0): ?>
                                    <span class="helpful-count">(<?php echo intval($review['helpful_count']); ?>)</span>
                                <?php endif; ?>
                            </button>
                            
                            <?php if ($current_user && ($current_user['role'] === 'admin' || $current_user['role'] === 'staff' || $review['user_id'] == $current_user['id'])): ?>
                                <button class="delete-review-btn" onclick="deleteShopReview(<?php echo $review['id']; ?>, this)" title="Xóa đánh giá">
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
                    <span>Hãy là người đầu tiên đánh giá shop!</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
.shop-review-header {
    text-align: center;
    margin-bottom: 30px;
}

.shop-review-header h1 {
    color: var(--light-purple);
    font-size: 32px;
    margin-bottom: 10px;
}

.shop-review-header p {
    color: var(--text-muted);
}

.shop-review-summary {
    text-align: center;
    margin-bottom: 30px;
    background: rgba(30, 27, 75, 0.5);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 16px;
    padding: 25px;
}

.review-form-box {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.4));
    border: 2px solid rgba(255, 193, 7, 0.5);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
}

.review-form-header {
    color: #fbbf24;
    font-size: 18px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.review-form-new {
    display: flex;
    flex-direction: column;
    gap: 16px;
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
}

.form-field textarea {
    min-height: 120px;
    resize: vertical;
}

.stars-input i {
    color: #6b7280;
    cursor: pointer;
    transition: all 0.2s ease;
}

.stars-input i.active,
.stars-input i:hover {
    color: #ffc107;
    transform: scale(1.1);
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
    align-self: flex-start;
}

.already-reviewed-box,
.login-required-box-big {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.7), rgba(91, 33, 182, 0.4));
    border: 2px solid rgba(124, 58, 237, 0.4);
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    margin-bottom: 30px;
}

.already-reviewed-box i,
.login-required-box-big i {
    font-size: 40px;
    color: #fbbf24;
    margin-bottom: 10px;
    display: block;
}

.review-card-improved {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.7), rgba(91, 33, 182, 0.3));
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
}

.review-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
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
    color: #fbbf24;
}

.rating-text {
    color: #fbbf24;
    font-weight: 600;
    font-size: 13px;
    margin-left: 5px;
}

.review-date-badge {
    padding: 6px 10px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 20px;
    color: var(--text-muted);
    font-size: 12px;
}

.review-title-highlight {
    background: rgba(255, 193, 7, 0.1);
    border-left: 4px solid #fbbf24;
    padding: 10px 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    color: var(--text-light);
    font-weight: 600;
}

.review-content-text {
    color: var(--text-light);
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 12px;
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
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.helpful-btn.voted {
    background: rgba(34, 197, 94, 0.2);
    border-color: rgba(34, 197, 94, 0.5);
    color: #22c55e;
    cursor: not-allowed;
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
    display: inline-flex;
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

.review-card-footer {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-top: 15px;
    border-top: 1px solid rgba(124, 58, 237, 0.2);
}

.reviews-list-new {
    margin-top: 30px;
}

.reviews-title {
    color: var(--light-purple);
    font-size: 20px;
    margin-bottom: 20px;
}

.no-reviews {
    text-align: center;
    padding: 30px;
    background: rgba(30, 27, 75, 0.4);
    border-radius: 15px;
    border: 2px dashed rgba(124, 58, 237, 0.3);
}

.no-reviews i {
    font-size: 40px;
    color: var(--light-purple);
    margin-bottom: 10px;
}
</style>

<script>
const shopStars = document.querySelectorAll('#shopStars i');
const shopRatingInput = document.getElementById('shopRatingValue');
const shopRatingText = document.getElementById('shopRatingText');

if (shopStars.length > 0) {
    shopStars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            shopRatingInput.value = rating;
            shopRatingText.textContent = rating + '/5';
            shopStars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('far');
                    s.classList.add('fas', 'active');
                } else {
                    s.classList.remove('fas', 'active');
                    s.classList.add('far');
                }
            });
        });
    });
}

const shopReviewForm = document.getElementById('shopReviewForm');
if (shopReviewForm) {
    shopReviewForm.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!shopRatingInput.value) {
            alert('Vui lòng chọn số sao đánh giá!');
            return;
        }
        const formData = new FormData(this);
        const submitBtn = this.querySelector('.btn-submit-review-new');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';

        fetch('<?php echo SITE_URL; ?>pages/info/submit-shop-review.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const reviewSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
                reviewSuccessSound.volume = 0.5;
                reviewSuccessSound.play().catch(err => console.log('Sound prevented:', err));
                alert(data.message);
                window.location.reload();
            } else {
                alert(data.message || 'Có lỗi xảy ra');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(() => {
            alert('Có lỗi xảy ra');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });
}

function voteShopHelpful(reviewId, buttonElement) {
    if (buttonElement.disabled) return;
    buttonElement.disabled = true;
    fetch('<?php echo SITE_URL; ?>pages/info/vote-shop-helpful.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `review_id=${reviewId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            buttonElement.classList.add('voted');
            buttonElement.innerHTML = '<i class="fas fa-thumbs-up"></i><span>Hữu ích</span>' +
                (data.helpful_count ? `<span class=\"helpful-count\">(${data.helpful_count})</span>` : '');
        } else {
            alert(data.message || 'Có lỗi xảy ra');
            buttonElement.disabled = false;
        }
    })
    .catch(() => {
        alert('Có lỗi xảy ra');
        buttonElement.disabled = false;
    });
}

function deleteShopReview(reviewId, button) {
    if (!confirm('Bạn có chắc chắn muốn xóa đánh giá này?')) {
        return;
    }
    
    button.disabled = true;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xóa...';
    
    fetch('<?php echo SITE_URL; ?>pages/info/delete-shop-review.php', {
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
            
            alert(data.message);
            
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
            
            alert(data.message || 'Có lỗi xảy ra');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    })
    .catch(error => {
        const reviewErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
        reviewErrorSound.volume = 0.5;
        reviewErrorSound.play().catch(err => console.log('Sound prevented:', err));
        
        alert('Có lỗi xảy ra: ' + error.message);
        button.disabled = false;
        button.innerHTML = originalText;
    });
}

</script>

<?php require_once '../../in/footer.php'; ?>
