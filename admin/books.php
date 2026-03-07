<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

$db = new Database();
$conn = $db->connect();

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM sach WHERE MaSach = ?");
        $stmt->execute([$id]);
        setFlashMessage('success', 'Xóa sách thành công!');
        redirect('admin/books.php');
    } catch (Exception $e) {
        setFlashMessage('error', 'Không thể xóa sách: ' . $e->getMessage());
    }
}

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? intval($_GET['category']) : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';

$where = [];
$params = [];

if (!empty($search)) {
    // tìm theo mã: m1, m2, m3...
    if (preg_match('/^m(\d+)$/i', $search, $matches)) {
        $bookId = intval($matches[1]);
        $where[] = "s.MaSach = ?";
        $params[] = $bookId;
    } else {
        $where[] = "(s.TenSach LIKE ? OR s.TacGia LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
}

if ($category > 0) {
    $where[] = "s.MaCD = ?";
    $params[] = $category;
}

if ($status) {
    switch ($status) {
        case 'new':
            $where[] = "s.IsMoi = 1";
            break;
        case 'hot':
            $where[] = "s.IsHot = 1";
            break;
        case 'sale':
            $where[] = "s.IsGiamGia = 1";
            break;
        case 'featured':
            $where[] = "s.IsNoiBat = 1";
            break;
    }
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Đếm tổng số
$countQuery = "SELECT COUNT(*) as total FROM sach s $whereClause";
$countStmt = $conn->prepare($countQuery);
$countStmt->execute($params);
$totalBooks = $countStmt->fetch()['total'];
$totalPages = ceil($totalBooks / $limit);

// Lấy danh sách sách
$query = "SELECT s.*, c.TenChuDe as category_name 
          FROM sach s 
          LEFT JOIN chude c ON s.MaCD = c.MaCD 
          $whereClause
          ORDER BY s.NgayThem DESC, s.MaSach DESC 
          LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Lấy danh sách danh mục
$categories = $conn->query("SELECT * FROM chude ORDER BY TenChuDe")->fetchAll();

startAdminLayout();
?>

<div class="filter-bar">
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Tìm theo tên sách hoặc tác giả..." value="<?php echo htmlspecialchars($search); ?>">
        
        <select name="category">
            <option value="">Tất cả danh mục</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['MaCD']; ?>" <?php echo $category == $cat['MaCD'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['TenChuDe']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <option value="new" <?php echo $status == 'new' ? 'selected' : ''; ?>>Mới</option>
            <option value="hot" <?php echo $status == 'hot' ? 'selected' : ''; ?>>Hot</option>
            <option value="sale" <?php echo $status == 'sale' ? 'selected' : ''; ?>>Giảm giá</option>
            <option value="featured" <?php echo $status == 'featured' ? 'selected' : ''; ?>>Nổi bật</option>
        </select>
        
        <button type="submit" class="btn-primary">
            <i class="fas fa-search"></i> Tìm kiếm
        </button>
        <a href="books.php" class="btn-secondary">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
    
    <a href="book-edit.php" class="btn-primary">
        <i class="fas fa-plus"></i> Thêm sách mới
    </a>
</div>

<?php 
$flashMsg = getFlashMessage();
if ($flashMsg): 
?>
    <div class="alert alert-<?php echo $flashMsg['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php echo $flashMsg['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 60px;">ID</th>
                <th style="width: 100px;">Ảnh</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Kho</th>
                <th style="width: 140px;">Ngày thêm</th>
                <th>Trạng thái</th>
                <th style="width: 150px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($books) > 0): ?>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><strong>#<?php echo $book['MaSach']; ?></strong></td>
                        <td>
                            <img src="<?php echo SITE_URL; ?>assets/images/books/<?php echo $book['AnhBia']; ?>" 
                                 alt="<?php echo htmlspecialchars($book['TenSach']); ?>"
                                 style="width: 60px; height: 80px; object-fit: cover; border-radius: 5px;"
                                 onerror="this.src='<?php echo SITE_URL; ?>assets/images/books/default.jpg'">
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($book['TenSach']); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($book['TacGia'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($book['category_name'] ?? 'N/A'); ?></td>
                        <td>
                            <?php if ($book['IsGiamGia'] && $book['PhanTramGiam'] > 0): ?>
                                <span style="text-decoration: line-through; color: #888;">
                                    <?php echo number_format($book['GiaBan']); ?>đ
                                </span><br>
                                <strong style="color: #22c55e;">
                                    <?php echo number_format($book['GiaBan'] * (100 - $book['PhanTramGiam']) / 100); ?>đ
                                </strong>
                                <span class="badge" style="background: #ef4444; color: white; font-size: 11px;">
                                    -<?php echo $book['PhanTramGiam']; ?>%
                                </span>
                            <?php else: ?>
                                <strong><?php echo number_format($book['GiaBan']); ?>đ</strong>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($book['SoLuong'] > 10): ?>
                                <span style="color: #22c55e;">✓ <?php echo $book['SoLuong']; ?></span>
                            <?php elseif ($book['SoLuong'] > 0): ?>
                                <span style="color: #f59e0b;">⚠ <?php echo $book['SoLuong']; ?></span>
                            <?php else: ?>
                                <span style="color: #ef4444;">✗ Hết hàng</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($book['NgayThem'])): ?>
                                <div style="font-size: 0.875rem; color: #c4b5fd;">
                                    <div style="font-weight: 600;">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo date('d/m/Y', strtotime($book['NgayThem'])); ?>
                                    </div>
                                    <div style="font-size: 0.8rem; color: #a78bfa; margin-top: 2px;">
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('H:i', strtotime($book['NgayThem'])); ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span style="color: #888;">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                <?php if ($book['IsMoi']): ?>
                                    <span class="badge" style="background: #10b981;">MỚI</span>
                                <?php endif; ?>
                                <?php if ($book['IsHot']): ?>
                                    <span class="badge" style="background: #ef4444;">HOT</span>
                                <?php endif; ?>
                                <?php if ($book['IsNoiBat']): ?>
                                    <span class="badge" style="background: #f59e0b;">NỔI BẬT</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="book-edit.php?id=<?php echo $book['MaSach']; ?>" 
                                   class="btn-action" 
                                   style="background: #3b82f6;" 
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="books.php?delete=<?php echo $book['MaSach']; ?>" 
                                   class="btn-action" 
                                   style="background: #ef4444;" 
                                   onclick="return confirm('Bạn có chắc muốn xóa sách này?')"
                                   title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>pages/shop/product-detail.php?id=<?php echo $book['MaSach']; ?>" 
                                   class="btn-action" 
                                   style="background: #8b5cf6;" 
                                   target="_blank"
                                   title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align: center; padding: 40px;">
                        <i class="fas fa-inbox" style="font-size: 48px; color: #888; margin-bottom: 15px;"></i>
                        <p style="color: #888;">Không tìm thấy sách nào</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&status=<?php echo $status; ?>">
                <i class="fas fa-chevron-left"></i> Trước
            </a>
        <?php endif; ?>
        
        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&status=<?php echo $status; ?>" 
               class="<?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
        
        <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&status=<?php echo $status; ?>">
                Sau <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<style>
.badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    color: white;
}

.table-container {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
    border-radius: 15px;
    padding: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-bottom: 30px;
    overflow-x: auto;
}

.alert-success {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(5, 150, 105, 0.2));
    border: 1px solid rgba(34, 197, 94, 0.4);
    color: #86efac;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(220, 38, 38, 0.2));
    border: 1px solid rgba(239, 68, 68, 0.4);
    color: #fca5a5;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.btn-close {
    background: none;
    border: none;
    color: inherit;
    opacity: 0.7;
    cursor: pointer;
    float: right;
}
</style>

<?php
renderAdminLayout('Quản Lý Sách');
?>
