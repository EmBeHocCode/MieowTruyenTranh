<?php
/**
 * Book Model
 * Quản lý dữ liệu sách
 */

class Book {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Lấy danh sách sách
     * TỐI ƯU: Sử dụng subquery thay vì LEFT JOIN để tránh N+1
     */
    public function getBooks($filters = [], $limit = 12, $offset = 0) {
        try {
            $sql = "SELECT s.*, c.TenChuDe as category_name, s.IsMoi, s.IsGiamGia, s.PhanTramGiam, s.IsHot, s.IsNoiBat,
                           (SELECT AVG(r.rating) FROM book_reviews r WHERE r.book_id = s.MaSach AND r.status = 'approved') AS avg_rating,
                           (SELECT COUNT(*) FROM book_reviews r WHERE r.book_id = s.MaSach AND r.status = 'approved') AS review_count
                    FROM sach s 
                    LEFT JOIN chude c ON s.MaCD = c.MaCD 
                    WHERE 1=1";
            
            $params = [];
            
            // Filter by category ID
            if (!empty($filters['category'])) {
                $sql .= " AND s.MaCD = ?";
                $params[] = intval($filters['category']);
            }
            
            // Filter by search
            if (!empty($filters['search'])) {
                $sql .= " AND s.TenSach LIKE ?";
                $search = '%' . $filters['search'] . '%';
                $params[] = $search;
            }
            
            // Filter by trending (Xu hướng - HOT books)
            if (!empty($filters['trending'])) {
                $sql .= " AND s.IsHot = 1";
            }
            
            // Filter by new (Mới nhất)
            if (!empty($filters['new'])) {
                $sql .= " AND s.IsMoi = 1";
            }
            
            // Filter by featured (Nổi bật)
            if (!empty($filters['featured'])) {
                $sql .= " AND s.IsNoiBat = 1";
            }
            
            // Filter by sale (Giảm giá)
            if (!empty($filters['sale'])) {
                $sql .= " AND s.IsGiamGia = 1 AND s.PhanTramGiam > 0";
            }
            
            // Không cần GROUP BY vì đã dùng subquery
            $sql .= " ORDER BY s.SoLuongBan DESC, s.NgayCapNhat DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Book getBooks error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Đếm tổng số sách
     */
    public function countBooks($filters = []) {
        try {
            $sql = "SELECT COUNT(*) as total 
                    FROM sach s 
                    LEFT JOIN chude c ON s.MaCD = c.MaCD 
                    WHERE 1=1";
            
            $params = [];
            
            if (!empty($filters['category'])) {
                $sql .= " AND s.MaCD = ?";
                $params[] = intval($filters['category']);
            }
            
            if (!empty($filters['search'])) {
                $sql .= " AND s.TenSach LIKE ?";
                $search = '%' . $filters['search'] . '%';
                $params[] = $search;
            }
            
            // Filter by trending
            if (!empty($filters['trending'])) {
                $sql .= " AND s.IsHot = 1";
            }
            
            // Filter by new
            if (!empty($filters['new'])) {
                $sql .= " AND s.IsMoi = 1";
            }
            
            // Filter by featured
            if (!empty($filters['featured'])) {
                $sql .= " AND s.IsNoiBat = 1";
            }
            
            // Filter by sale
            if (!empty($filters['sale'])) {
                $sql .= " AND s.IsGiamGia = 1 AND s.PhanTramGiam > 0";
            }
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetch()['total'];
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Lấy chi tiết sách theo slug
     */
    public function getBookBySlug($slug) {
        try {
            $stmt = $this->conn->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                                          FROM products p 
                                          LEFT JOIN categories c ON p.category_id = c.id 
                                          WHERE p.slug = ? AND p.status = 'active'");
            $stmt->execute([$slug]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Tăng lượt xem
     */
    public function incrementViews($id) {
        try {
            $stmt = $this->conn->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
            $stmt->execute([$id]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Lấy tiêu đề filter
     */
    public function getFilterTitle($filters) {
        if (!empty($filters['category'])) {
            // Lấy tên chủ đề từ MaCD
            try {
                $stmt = $this->conn->prepare("SELECT TenChuDe FROM chude WHERE MaCD = ?");
                $stmt->execute([intval($filters['category'])]);
                $cat = $stmt->fetch();
                if ($cat) {
                    $category_name = $cat['TenChuDe'];
                    if (function_exists('mb_strtoupper')) {
                        $category_name = mb_strtoupper($category_name, 'UTF-8');
                    } else {
                        $category_name = strtoupper($category_name);
                    }
                    return 'DANH MỤC: ' . $category_name;
                }
            } catch (Exception $e) {
                // ignore
            }
            return 'DANH MỤC';
        }
        
        if (!empty($filters['search'])) {
            return 'KẾT QUẢ TÌM KIẾM: "' . htmlspecialchars($filters['search']) . '"';
        }
        
        if (!empty($filters['trending'])) {
            return 'TRUYỆN ĐANG HOT';
        }
        
        if (!empty($filters['featured'])) {
            return 'TRUYỆN NỔI BẬT';
        }
        
        if (!empty($filters['new'])) {
            return 'TRUYỆN MỚI PHÁT HÀNH';
        }
        
        if (!empty($filters['sale'])) {
            return 'TRUYỆN ĐANG GIẢM GIÁ';
        }
        
        return '';
    }
    
    /**
     * Lấy sách liên quan
     */
    public function getRelatedBooks($category_id, $current_id, $limit = 4) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM products 
                                          WHERE category_id = ? AND id != ? AND status = 'active' 
                                          ORDER BY RAND() 
                                          LIMIT ?");
            $stmt->execute([$category_id, $current_id, $limit]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
}
