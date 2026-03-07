<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/models/Book.php';
require_once '../../in/config.php';

$selected_category = isset($_GET['id']) ? intval($_GET['id']) : null;
$items_per_page = 12;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $items_per_page;

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Lấy danh sách chủ đề
    $categories = $conn->query("SELECT c.*, COUNT(s.MaSach) as total_books 
                                FROM chude c 
                                LEFT JOIN sach s ON c.MaCD = s.MaCD 
                                GROUP BY c.MaCD 
                                ORDER BY c.TenChuDe ASC")->fetchAll(PDO::FETCH_ASSOC);
    
    // Nếu có chọn category
    $books = [];
    $total_books = 0;
    $category_name = '';
    
    if ($selected_category) {
        // Lấy tên category
        $cat_stmt = $conn->prepare("SELECT TenChuDe FROM chude WHERE MaCD = ?");
        $cat_stmt->execute([$selected_category]);
        $cat = $cat_stmt->fetch(PDO::FETCH_ASSOC);
        $category_name = $cat ? $cat['TenChuDe'] : '';
        
        // Đếm số sách
        $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM sach WHERE MaCD = ?");
        $count_stmt->execute([$selected_category]);
        $total_books = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Lấy sách
        $sql = "SELECT s.*, c.TenChuDe, n.TenNXB 
                FROM sach s 
                LEFT JOIN chude c ON s.MaCD = c.MaCD 
                LEFT JOIN nhaxuatban n ON s.MaNXB = n.MaNXB 
                WHERE s.MaCD = ?
                ORDER BY s.NgayCapNhat DESC
                LIMIT $items_per_page OFFSET $offset";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$selected_category]);
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    $total_pages = $total_books > 0 ? ceil($total_books / $items_per_page) : 0;
    
} catch (Exception $e) {
    $categories = [];
    $books = [];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <?php include '../../in/head.php'; ?>
    <title>Danh mục - <?php echo SITE_NAME; ?></title>
    <style>
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .category-card {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.95), rgba(91, 33, 182, 0.95));
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s;
            border: 2px solid transparent;
            cursor: pointer;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-purple);
            box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
        }
        
        .category-card.active {
            border-color: var(--primary-purple);
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.6);
        }
        
        .category-card i {
            font-size: 48px;
            color: var(--primary-purple);
            margin-bottom: 15px;
        }
        
        .category-card h3 {
            color: white;
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .category-card .count {
            color: var(--text-muted);
            font-size: 14px;
        }
        
        .category-card a {
            text-decoration: none;
            color: inherit;
            display: block;
        }
    </style>
</head>
<body>
    <?php include '../../in/header.php'; ?>
    
    <div class="page-wrapper">
        <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
            <section class="page-header">
                <h2 class="section-title">
                    <i class="fas fa-th-large"></i> Danh mục truyện
                </h2>
                <p class="result-count">
                    Khám phá <?php echo count($categories); ?> chủ đề khác nhau
                </p>
            </section>
            
            <div class="categories-grid">
                <?php 
                $icons = ['fa-dragon', 'fa-heart', 'fa-book-open', 'fa-lightbulb', 'fa-rocket', 'fa-star'];
                foreach ($categories as $index => $cat): 
                    $icon = $icons[$index % count($icons)];
                    $is_active = $selected_category == $cat['MaCD'] ? 'active' : '';
                ?>
                    <div class="category-card <?php echo $is_active; ?>">
                        <a href="?id=<?php echo $cat['MaCD']; ?>">
                            <i class="fas <?php echo $icon; ?>"></i>
                            <h3><?php echo htmlspecialchars($cat['TenChuDe']); ?></h3>
                            <p class="count"><?php echo $cat['total_books']; ?> truyện</p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if ($selected_category && !empty($books)): ?>
                <section class="page-header" style="margin-top: 50px;">
                    <h2 class="section-title">
                        <i class="fas fa-book"></i> <?php echo htmlspecialchars($category_name); ?>
                    </h2>
                    <p class="result-count">
                        Tìm thấy <strong><?php echo number_format($total_books); ?></strong> truyện
                    </p>
                </section>
                
                <div class="products-grid">
                    <?php foreach ($books as $book): ?>
                        <?php include '../../in/components/book_card.php'; ?>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($total_pages > 1): ?>
                    <?php include '../../in/components/pagination.php'; ?>
                <?php endif; ?>
            <?php elseif ($selected_category): ?>
                <div class="no-results" style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-inbox" style="font-size: 80px; color: var(--text-muted); opacity: 0.5;"></i>
                    <h2 style="color: white; margin-top: 20px;">Chưa có truyện trong danh mục này</h2>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>
