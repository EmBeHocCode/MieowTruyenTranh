<?php
header('Content-Type: text/html; charset=utf-8');
/**
 * Trang Chủ - MieowShop
 * Hiển thị truyện tranh mới nhất với phân trang
 */

// ============================================
// KHỞI TẠO
// ============================================
require_once 'in/config.php';
require_once 'in/models/Book.php';

$title = "Trang Chủ - " . SITE_NAME;

// ============================================
// XỬ LÝ FILTER & PHÂN TRANG
// ============================================
$filters = [];
if (isset($_GET['category'])) $filters['category'] = intval($_GET['category']);
if (isset($_GET['search'])) $filters['search'] = sanitize($_GET['search']);
if (isset($_GET['q']) && !empty($_GET['q'])) $filters['search'] = sanitize($_GET['q']);
if (isset($_GET['trending'])) $filters['trending'] = 1;
if (isset($_GET['featured'])) $filters['featured'] = 1;
if (isset($_GET['new'])) $filters['new'] = 1;
if (isset($_GET['sale'])) $filters['sale'] = 1;

$items_per_page = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $items_per_page;

// ============================================
// LẤY DỮ LIỆU
// ============================================
try {
    $db = new Database();
    $conn = $db->connect();
    $bookModel = new Book($conn);
    
    $books = $bookModel->getBooks($filters, $items_per_page, $offset);
    $total_books = $bookModel->countBooks($filters);
    $total_pages = ceil($total_books / $items_per_page);
    $filter_title = $bookModel->getFilterTitle($filters);
    
    // Lấy dữ liệu popup từ database
    $stmt_popup = $conn->query("SELECT * FROM popup_announcements WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1");
    $popup_data = $stmt_popup->fetch(PDO::FETCH_ASSOC);
    
    $stmt_offers = $conn->query("SELECT * FROM popup_offers WHERE is_active = 1 ORDER BY display_order ASC");
    $popup_offers = $stmt_offers->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo "<div style='color: red; padding: 20px; background: white; margin: 20px;'>LỖI: " . $e->getMessage() . "<br>File: " . $e->getFile() . "<br>Line: " . $e->getLine() . "</div>";
    $books = [];
    $total_books = 0;
    $total_pages = 0;
    $filter_title = '';
    $popup_data = null;
    $popup_offers = [];
}

// ============================================
// RENDER TRANG
// ============================================
$page_title = $filter_title ?: $title;
require_once 'in/head.php';
require_once 'in/header.php';
?>

<!-- Welcome Popup - Dữ liệu từ Database -->
<?php if ($popup_data && !empty($popup_offers)): ?>
<div id="welcomePopup" class="welcome-popup-overlay">
    <div class="welcome-popup">
        <!-- Audio notification -->
        <audio id="popupSound" preload="auto">
            <source src="<?php echo SITE_URL; ?>assets/sound/fears.wav" type="audio/wav">
        </audio>
        
        <button class="popup-close" onclick="closeWelcomePopup()">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="popup-header">
            <div class="popup-icon">
                <i class="<?php echo htmlspecialchars($popup_data['icon']); ?>"></i>
            </div>
            <h2>
                🎉 <?php echo htmlspecialchars($popup_data['title']); ?> 🎉
                <?php if ($popup_data['subtitle']): ?>
                    <br><small style="font-size: 18px; opacity: 0.9;"><?php echo htmlspecialchars($popup_data['subtitle']); ?></small>
                <?php endif; ?>
            </h2>
        </div>
        
        <div class="popup-content">
            <?php foreach ($popup_offers as $offer): ?>
                <div class="popup-offer <?php echo $offer['is_special'] ? 'special' : ''; ?>">
                    <i class="<?php echo htmlspecialchars($offer['icon']); ?>"></i>
                    <span>
                        <?php echo htmlspecialchars($offer['text']); ?>
                        <?php if ($offer['highlight']): ?>
                            <strong><?php echo htmlspecialchars($offer['highlight']); ?></strong>
                        <?php endif; ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
        
        <button class="popup-btn" onclick="closeWelcomePopup()">
            <i class="fas fa-shopping-cart"></i> Mua Sắm Ngay
        </button>
    </div>
</div>
<?php endif; ?>

<main class="main-content">
<!-- ============================================
     HERO SLIDER (Chỉ hiển thị khi không có filter)
     ============================================ -->
<?php if (empty($filters) || (isset($_GET['q']) && empty($_GET['q']))): ?>
<section class="hero-slider">
    <div class="container">
        <div class="slider-wrapper">
            <?php
            try {
                // Cache slider 10 phút trong session
                if (!isset($_SESSION['homepage_slider']) || !isset($_SESSION['slider_cache_time']) || 
                    (time() - $_SESSION['slider_cache_time'] > 600)) {
                    $stmt = $conn->query("SELECT * FROM slider WHERE status = 'active' ORDER BY display_order ASC");
                    $_SESSION['homepage_slider'] = $stmt->fetchAll();
                    $_SESSION['slider_cache_time'] = time();
                }
                $slides = $_SESSION['homepage_slider'];
                
                foreach ($slides as $index => $slide):
            ?>
                <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="slide-bg" style="background-image: url('<?php echo SITE_URL; ?>assets/images/sliders/<?php echo $slide['image']; ?>')"></div>
                    <div class="slide-content">
                        <h2><?php echo htmlspecialchars($slide['title']); ?></h2>
                        <p><?php echo htmlspecialchars($slide['description']); ?></p>
                        <a href="<?php echo $slide['link']; ?>" class="cta-btn">
                            Xem ngay <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php 
                endforeach;
            } catch (Exception $e) {
                // Fallback nếu không có slider
                echo '<div class="slide active">
                        <div class="slide-content">
                            <h2>KHUYẾN MÃI ĐẶC BIỆT 12/12</h2>
                            <p>Giảm giá lên đến 50% cho tất cả truyện tranh</p>
                            <a href="?sale=1" class="cta-btn">Mua ngay <i class="fas fa-arrow-right"></i></a>
                        </div>
                      </div>';
            }
            ?>
            
            <!-- Slider Controls -->
            <button class="slider-prev" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></button>
            <button class="slider-next" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></button>
            
            <!-- Slider Dots -->
            <div class="slider-dots">
                <?php for ($i = 0; $i < count($slides ?? []); $i++): ?>
                    <span class="dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="goToSlide(<?php echo $i; ?>)"></span>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</section>

<style>
.hero-slider {
    margin: 30px 0;
}

.slider-wrapper {
    position: relative;
    height: 400px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(124, 58, 237, 0.3);
}

.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.5s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.slide.active {
    opacity: 1;
    z-index: 1;
}

.slide-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    filter: brightness(0.6);
}

.slide-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    max-width: 700px;
    padding: 40px;
}

.slide-content h2 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 20px;
    background: linear-gradient(135deg, #fff 0%, var(--light-purple) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 0 30px rgba(124, 58, 237, 0.5);
}

.slide-content p {
    font-size: 20px;
    margin-bottom: 30px;
    color: rgba(255, 255, 255, 0.9);
}

.cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 40px;
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-size: 18px;
    font-weight: 600;
    transition: all 0.3s;
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
}

.cta-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(124, 58, 237, 0.6);
}

.slider-prev,
.slider-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
    z-index: 3;
    transition: all 0.3s;
    backdrop-filter: blur(10px);
}

.slider-prev:hover,
.slider-next:hover {
    background: rgba(124, 58, 237, 0.8);
    transform: translateY(-50%) scale(1.1);
}

.slider-prev {
    left: 20px;
}

.slider-next {
    right: 20px;
}

.slider-dots {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 3;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s;
}

.dot.active {
    background: white;
    width: 30px;
    border-radius: 6px;
}

.dot:hover {
    background: rgba(255, 255, 255, 0.8);
}
</style>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
let autoSlideInterval;

function showSlide(index) {
    // Remove active class from all
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    // Add active to current
    if (slides[index]) {
        slides[index].classList.add('active');
        dots[index]?.classList.add('active');
    }
    currentSlide = index;
}

function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    showSlide(next);
    resetAutoSlide();
}

function prevSlide() {
    let prev = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(prev);
    resetAutoSlide();
}

function goToSlide(index) {
    showSlide(index);
    resetAutoSlide();
}

function resetAutoSlide() {
    clearInterval(autoSlideInterval);
    startAutoSlide();
}

function startAutoSlide() {
    autoSlideInterval = setInterval(() => {
        nextSlide();
    }, 5000); // Chuyển slide mỗi 5 giây
}

// Bắt đầu auto slide khi trang load
if (slides.length > 1) {
    startAutoSlide();
}
</script>

<!-- Category Icons -->
<section class="category-icons">
    <div class="container">
        <div class="categories-grid">
            <?php
            try {
                // Sử dụng categories đã được cache từ header.php (trong session)
                $categories = $_SESSION['categories_menu'];
                
                foreach ($categories as $cat):
                    // Sử dụng icon từ database, nếu không có thì dùng default
                    $icon = !empty($cat['Icon']) ? $cat['Icon'] : 'fas fa-book';
            ?>
                <a href="?category=<?php echo $cat['MaCD']; ?>" class="category-item">
                    <div class="icon"><i class="<?php echo $icon; ?>"></i></div>
                    <span><?php echo htmlspecialchars($cat['TenChuDe']); ?></span>
                </a>
            <?php 
                endforeach;
            } catch (Exception $e) {
                echo '<p>Không thể tải danh mục</p>';
            }
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================
     FILTER TABS
     ============================================ -->
<section class="filter-section">
    <div class="container">
        <div class="filter-tabs">
            <a href="?" class="tab-btn <?php echo empty($filters) ? 'active' : ''; ?>">Tất cả</a>
            <a href="?trending=1" class="tab-btn <?php echo !empty($filters['trending']) ? 'active' : ''; ?>">Xu hướng</a>
            <a href="?new=1" class="tab-btn <?php echo !empty($filters['new']) ? 'active' : ''; ?>">Mới nhất</a>
            <a href="?featured=1" class="tab-btn <?php echo !empty($filters['featured']) ? 'active' : ''; ?>">Nổi bật</a>
            <a href="?sale=1" class="tab-btn <?php echo !empty($filters['sale']) ? 'active' : ''; ?>">Giảm giá</a>
        </div>
    </div>
</section>

<!-- ============================================
     TIÊU ĐỀ & THỐNG KÊ
     ============================================ -->
<section class="page-header">
    <div class="container">
        <h2 class="section-title">
            <i class="fas fa-fire"></i>
            <?php 
            if (isset($_GET['q']) && !empty($_GET['q'])) {
                echo 'Kết quả tìm kiếm: "' . htmlspecialchars($_GET['q']) . '"';
            } else {
                echo $filter_title ?: 'Truyện Tranh Nổi Bật';
            }
            ?>
        </h2>
        
        <?php if ($filter_title || (isset($_GET['q']) && !empty($_GET['q']))): ?>
        <div class="text-center" style="margin: 15px 0;">
            <a href="<?php echo SITE_URL; ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại trang chủ
            </a>
        </div>
        <?php endif; ?>
        
        <p class="result-count">
            Tìm thấy <strong><?php echo number_format($total_books); ?></strong> kết quả
        </p>
    </div>
</section>

<!-- ============================================
     DANH SÁCH TRUYỆN
     ============================================ -->
<section class="products-section">
    <div class="container">
        <div class="products-grid">
            <?php if (count($books) > 0): ?>
                <?php foreach($books as $book): ?>
                    <?php include 'in/components/book_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-content">
                        <div class="no-results-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3>Không tìm thấy truyện nào</h3>
                        <p>Danh mục này chưa có truyện. Vui lòng thử tìm kiếm hoặc xem các danh mục khác.</p>
                        <a href="<?php echo SITE_URL; ?>" class="btn-primary-lg">
                            <i class="fas fa-arrow-left"></i> Quay lại trang chủ
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- ============================================
             PHÂN TRANG
             ============================================ -->
        <?php if (count($books) > 0): ?>
            <?php include 'in/components/pagination.php'; ?>
        <?php endif; ?>
    </div>
</section>
</main>

<style>
.page-header {
    padding: 20px 0;
    text-align: center;
}

.result-count {
    color: rgba(255, 255, 255, 0.7);
    margin: 15px 0;
    font-size: 16px;
    text-align: center;
}

.result-count strong {
    color: var(--light-purple);
    font-weight: 700;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 25px;
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.3) 0%, rgba(236, 72, 153, 0.3) 100%);
    border: 2px solid rgba(124, 58, 237, 0.5);
    border-radius: 25px;
    color: var(--text-light);
    text-decoration: none;
    transition: all 0.3s;
}

.btn-back:hover {
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(124, 58, 237, 0.5);
    color: white;
}

.no-results {
    grid-column: 1 / -1;
    padding: 60px 20px;
}

.no-results-content {
    max-width: 500px;
    margin: 0 auto;
    text-align: center;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
    padding: 60px 40px;
    border-radius: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    backdrop-filter: blur(10px);
}

.no-results-icon {
    font-size: 80px;
    color: var(--light-purple);
    margin-bottom: 20px;
    opacity: 0.5;
}

.no-results-content h3 {
    font-size: 28px;
    color: var(--text-light);
    margin-bottom: 15px;
}

.no-results-content p {
    color: var(--text-muted);
    margin-bottom: 30px;
    font-size: 16px;
}

.btn-primary-lg {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 40px;
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    border: none;
    border-radius: 25px;
    color: white;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s;
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
}

.btn-primary-lg:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(124, 58, 237, 0.6);
    color: white;
}

.filter-tabs a {
    text-decoration: none;
}
</style>

<script>
// Welcome Popup Script
(function() {
    try {
        document.addEventListener('DOMContentLoaded', function() {
            const popup = document.getElementById('welcomePopup');
            if (!popup) return;
            
            const overlay = document.querySelector('.welcome-popup-overlay');
            const popupSound = document.getElementById('popupSound');
            
            // Hiển thị popup sau 500ms
            setTimeout(function() {
                if (popup) {
                    popup.classList.remove('hidden');
                    
                    // Phát sound
                    if (popupSound) {
                        popupSound.volume = 1.0;
                        popupSound.play().catch(function() {
                            // Ignore autoplay errors
                        });
                    }
                }
            }, 500);
            
            // Đóng khi click overlay
            if (overlay) {
                overlay.addEventListener('click', function(e) {
                    if (e.target === overlay) {
                        closeWelcomePopup();
                    }
                });
            }
        });
        
        window.closeWelcomePopup = function() {
            const popup = document.getElementById('welcomePopup');
            if (!popup) return;
            
            const popupBox = popup.querySelector('.welcome-popup');
            if (popupBox) {
                popupBox.style.animation = 'popupZoomOut 0.3s ease-out';
            }
            popup.style.animation = 'fadeOut 0.3s ease-out';
            
            setTimeout(function() {
                popup.classList.add('hidden');
            }, 300);
        };
    } catch(e) {
        console.error('Popup error:', e);
    }
})();


// Thêm keyframe cho animation đóng
const welcomePopupStyle = document.createElement('style');
welcomePopupStyle.textContent = `
    @keyframes popupZoomOut {
        from {
            transform: scale(1) translateY(0);
            opacity: 1;
        }
        to {
            transform: scale(0.7) translateY(-50px);
            opacity: 0;
        }
    }
    
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
`;
document.head.appendChild(welcomePopupStyle);
</script>

<?php require_once 'in/footer.php'; ?>
