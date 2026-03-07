<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/models/Book.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$books = [];
$total_books = 0;

if (!empty($keyword)) {
    try {
        $db = new Database();
        $conn = $db->connect();
        
        // tìm theo mã: gõ m1, m2...
        if (preg_match('/^m(\d+)$/i', $keyword, $matches)) {
            $bookId = intval($matches[1]);
            
            $count_sql = "SELECT COUNT(*) as total FROM sach WHERE MaSach = :bookId";
            $count_stmt = $conn->prepare($count_sql);
            $count_stmt->execute([':bookId' => $bookId]);
            $total_books = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            $sql = "SELECT s.*, c.TenChuDe, n.TenNXB 
                    FROM sach s 
                    LEFT JOIN chude c ON s.MaCD = c.MaCD 
                    LEFT JOIN nhaxuatban n ON s.MaNXB = n.MaNXB 
                    WHERE s.MaSach = :bookId";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([':bookId' => $bookId]);
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $count_sql = "SELECT COUNT(*) as total FROM sach 
                         WHERE TenSach LIKE :keyword 
                         OR MoTa LIKE :keyword
                         OR TacGia LIKE :keyword";
            $count_stmt = $conn->prepare($count_sql);
            $count_stmt->execute([':keyword' => '%' . $keyword . '%']);
            $total_books = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Lấy danh sách sách
            $sql = "SELECT s.*, c.TenChuDe, n.TenNXB 
                    FROM sach s 
                    LEFT JOIN chude c ON s.MaCD = c.MaCD 
                    LEFT JOIN nhaxuatban n ON s.MaNXB = n.MaNXB 
                    WHERE s.TenSach LIKE :keyword 
                    OR s.MoTa LIKE :keyword
                    OR s.TacGia LIKE :keyword
                    ORDER BY s.NgayCapNhat DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([':keyword' => '%' . $keyword . '%']);
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
    } catch (PDOException $e) {
        error_log("Lỗi tìm kiếm: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <?php include '../../in/head.php'; ?>
    <title>Tìm kiếm: <?php echo htmlspecialchars($keyword); ?> - <?php echo SITE_NAME; ?></title>
    <style>
        .search-results-header {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.95), rgba(91, 33, 182, 0.95));
            padding: 40px 0;
            margin-bottom: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .search-results-header h1 {
            color: white;
            font-size: 32px;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .search-keyword {
            color: var(--primary-purple);
            background: rgba(255, 255, 255, 0.1);
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .search-count {
            color: var(--text-muted);
            font-size: 16px;
            margin-top: 15px;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            margin: 40px 0;
        }
        
        .no-results i {
            font-size: 80px;
            color: var(--text-muted);
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .no-results h2 {
            color: white;
            margin-bottom: 10px;
        }
        
        .no-results p {
            color: var(--text-muted);
            font-size: 16px;
        }
        
        .search-suggestions {
            margin-top: 30px;
            padding: 20px;
            background: rgba(124, 58, 237, 0.1);
            border-radius: 10px;
            border-left: 4px solid var(--primary-purple);
        }
        
        .search-suggestions h3 {
            color: white;
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .search-suggestions ul {
            list-style: none;
            padding: 0;
        }
        
        .search-suggestions li {
            color: var(--text-muted);
            padding: 5px 0;
            padding-left: 20px;
            position: relative;
        }
        
        .search-suggestions li:before {
            content: "•";
            position: absolute;
            left: 0;
            color: var(--primary-purple);
        }
    </style>
</head>
<body>
    <?php include '../../in/header.php'; ?>
    
    <div class="page-wrapper">
        <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
            <div class="search-results-header">
                <div class="container">
                    <h1>
                        <i class="fas fa-search"></i> 
                        Kết quả tìm kiếm: <span class="search-keyword"><?php echo htmlspecialchars($keyword); ?></span>
                    </h1>
                    <?php if (!empty($keyword)): ?>
                        <p class="search-count">
                            Tìm thấy <strong><?php echo $total_books; ?></strong> kết quả
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (empty($keyword)): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h2>Vui lòng nhập từ khóa tìm kiếm</h2>
                    <p>Sử dụng thanh tìm kiếm ở trên để tìm truyện tranh yêu thích của bạn</p>
                </div>
            <?php elseif (empty($books)): ?>
                <div class="no-results">
                    <i class="fas fa-inbox"></i>
                    <h2>Không tìm thấy kết quả nào</h2>
                    <p>Không có truyện nào phù hợp với từ khóa "<strong><?php echo htmlspecialchars($keyword); ?></strong>"</p>
                    
                    <div class="search-suggestions">
                        <h3><i class="fas fa-lightbulb"></i> Gợi ý tìm kiếm:</h3>
                        <ul>
                            <li>Kiểm tra lại chính tả từ khóa</li>
                            <li>Thử sử dụng từ khóa ngắn gọn hơn</li>
                            <li>Tìm kiếm theo thể loại hoặc tác giả</li>
                            <li>Duyệt qua danh mục để khám phá thêm truyện mới</li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($books as $book): ?>
                        <?php include '../../in/components/book_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>
