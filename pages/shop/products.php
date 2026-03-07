<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';
require_once '../../in/models/Book.php';

$items_per_page = 30; // Hiển thị tất cả sách
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $items_per_page;

// Lọc theo sắp xếp
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Xây dựng câu query dựa trên sort
    $order_by = "s.NgayCapNhat DESC";
    switch($sort) {
        case 'price_low':
            $order_by = "s.GiaBan ASC";
            break;
        case 'price_high':
            $order_by = "s.GiaBan DESC";
            break;
        case 'popular':
            $order_by = "s.SoLuongBan DESC";
            break;
        case 'name':
            $order_by = "s.TenSach ASC";
            break;
        default:
            $order_by = "s.NgayCapNhat DESC";
    }
    
    // Đếm tổng số sách
    $count_sql = "SELECT COUNT(*) as total FROM sach";
    $total_books = $conn->query($count_sql)->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Lấy danh sách sách (bỏ LEFT JOIN nhaxuatban vì bảng không tồn tại)
    $sql = "SELECT s.*, c.TenChuDe, s.IsMoi, s.IsGiamGia, s.PhanTramGiam, s.IsHot,
                   (SELECT AVG(r.rating) FROM book_reviews r WHERE r.book_id = s.MaSach AND r.status = 'approved') AS avg_rating,
                   (SELECT COUNT(*) FROM book_reviews r WHERE r.book_id = s.MaSach AND r.status = 'approved') AS review_count
            FROM sach s 
            LEFT JOIN chude c ON s.MaCD = c.MaCD 
            ORDER BY $order_by
            LIMIT $items_per_page OFFSET $offset";
    
    $books = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    $total_pages = ceil($total_books / $items_per_page);
    
} catch (Exception $e) {
    // Log lỗi để debug
    error_log("Products page error: " . $e->getMessage());
    $books = [];
    $total_books = 0;
    $total_pages = 0;
}

$page_title = "Sản phẩm - " . SITE_NAME;
require_once '../../in/head.php';
require_once '../../in/header.php';
?>
    
    <div class="page-wrapper">
        <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
            <section class="page-header">
                <h2 class="section-title">
                    <i class="fas fa-book"></i> Tất cả sản phẩm
                </h2>
                <p class="result-count">
                    Tổng cộng <strong><?php echo number_format($total_books); ?></strong> sản phẩm
                </p>
            </section>
            
            <div class="filter-bar">
                <div class="filter-group">
                    <label><i class="fas fa-sort"></i> Sắp xếp:</label>
                    <select id="sortSelect" onchange="window.location.href='?sort=' + this.value">
                        <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                        <option value="popular" <?php echo $sort == 'popular' ? 'selected' : ''; ?>>Bán chạy nhất</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Giá thấp đến cao</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Giá cao đến thấp</option>
                        <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Tên A-Z</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <span style="color: var(--text-muted);">
                        <i class="fas fa-layer-group"></i> 
                        Trang <?php echo $page; ?> / <?php echo $total_pages; ?>
                    </span>
                </div>
            </div>
            
            <?php if (!empty($books)): ?>
                <section class="products-section">
                    <div class="products-grid">
                        <?php foreach ($books as $book): ?>
                            <?php include '../../in/components/book_card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
                
                <?php if ($total_pages > 1): ?>
                    <?php include '../../in/components/pagination.php'; ?>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-results" style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-inbox" style="font-size: 80px; color: var(--text-muted); opacity: 0.5;"></i>
                    <h2 style="color: white; margin-top: 20px;">Chưa có sản phẩm nào</h2>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
<?php require_once '../../in/footer.php'; ?>
