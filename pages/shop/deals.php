<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/models/Book.php';
require_once '../../in/config.php';

$items_per_page = 30; // Hiển thị tất cả
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $items_per_page;

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Đếm tổng số sách giảm giá
    $count_sql = "SELECT COUNT(*) as total FROM sach WHERE IsGiamGia = 1 AND PhanTramGiam > 0";
    $total_books = $conn->query($count_sql)->fetch(PDO::FETCH_ASSOC)['total'];
    
    $sql = "SELECT s.*, c.TenChuDe, s.IsMoi, s.IsGiamGia, s.PhanTramGiam, s.IsHot
            FROM sach s 
            LEFT JOIN chude c ON s.MaCD = c.MaCD 
            WHERE s.IsGiamGia = 1 AND s.PhanTramGiam > 0
            ORDER BY s.PhanTramGiam DESC, s.SoLuongBan DESC
            LIMIT $items_per_page OFFSET $offset";
    
    $books = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    $total_pages = ceil($total_books / $items_per_page);
    
} catch (Exception $e) {
    $books = [];
    $total_books = 0;
    $total_pages = 0;
}

$page_title = "Khuyến mãi - " . SITE_NAME;
require_once '../../in/head.php';
require_once '../../in/header.php';
?>
    
    <div class="page-wrapper">
        <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
            <div class="promo-banner">
                <h2><i class="fas fa-tags"></i> KHUYẾN MÃI ĐẶC BIỆT</h2>
                <p>Giảm giá lên đến 20% cho tất cả truyện bán chạy!</p>
                <p style="font-size: 16px; margin-top: 10px;">
                    <i class="fas fa-clock"></i> Chương trình áp dụng đến hết tháng 12/2025
                </p>
            </div>
            
            <section class="page-header">
                <h2 class="section-title">
                    <i class="fas fa-fire"></i> Sản phẩm đang giảm giá
                </h2>
                <p class="result-count">
                    <strong><?php echo number_format($total_books); ?></strong> sản phẩm đang khuyến mãi
                </p>
            </section>
            
            <?php if (!empty($books)): ?>
                <section class="products-section">
                    <div class="products-grid">
                        <?php foreach ($books as $book): ?>
                            <div class="product-card">
                                <span class="discount-badge">-<?php echo $book['PhanTramGiam']; ?>%</span>
                                <?php if ($book['IsMoi'] == 1): ?>
                                    <span class="hot-badge" style="background: linear-gradient(135deg, #10b981, #059669);">MỚI</span>
                                <?php elseif ($book['IsHot'] == 1): ?>
                                    <span class="hot-badge">HOT</span>
                                <?php endif; ?>
                                <div class="product-image">
                                    <?php 
                                    $image = !empty($book['AnhBia']) ? htmlspecialchars($book['AnhBia']) : 'default.jpg';
                                    $sale_price = $book['GiaBan'] * (100 - $book['PhanTramGiam']) / 100;
                                    ?>
                                    <img src="<?php echo SITE_URL; ?>assets/images/books/<?php echo $image; ?>" 
                                         alt="<?php echo htmlspecialchars($book['TenSach']); ?>"
                                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/books/default.jpg'">
                                </div>
                                <div class="product-info">
                                    <div class="product-category"><?php echo htmlspecialchars($book['TenChuDe']); ?></div>
                                    <h3 class="product-title"><?php echo htmlspecialchars($book['TenSach']); ?></h3>
                                    <div class="product-price">
                                        <?php echo number_format($sale_price); ?>đ
                                        <span class="old-price"><?php echo number_format($book['GiaBan']); ?>đ</span>
                                    </div>
                                    <div class="product-stats">
                                        <span><i class="fas fa-star"></i> 4.5</span>
                                        <span><i class="fas fa-fire"></i> Đã bán <?php echo number_format($book['SoLuongBan']); ?></span>
                                    </div>
                                    <button class="btn-add-cart" onclick="addToCart(<?php echo $book['MaSach']; ?>)">
                                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                
                <?php if ($total_pages > 1): ?>
                    <?php include '../../in/components/pagination.php'; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    
<?php require_once '../../in/footer.php'; ?>
