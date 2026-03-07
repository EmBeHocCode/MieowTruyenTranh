<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$current_user = getCurrentUser();
$user_id = $current_user ? (int)$current_user['id'] : 0;
$items = [];
$error = null;

try {
    $db = new Database();
    $conn = $db->connect();
    if ($current_user) {
        $stmt = $conn->prepare(
            "SELECT w.product_id, w.created_at, s.TenSach, s.AnhBia, s.GiaBan, s.IsGiamGia, s.PhanTramGiam,
                    s.IsMoi, s.IsHot, c.TenChuDe AS category_name
             FROM wishlist w
             INNER JOIN sach s ON w.product_id = s.MaSach
             LEFT JOIN chude c ON s.MaCD = c.MaCD
             WHERE w.user_id = ?
             ORDER BY w.created_at DESC"
        );
        $stmt->execute([$user_id]);
        $items = $stmt->fetchAll();
    } else {
        $ids = isset($_SESSION['wishlist_items']) && is_array($_SESSION['wishlist_items'])
            ? array_values(array_filter($_SESSION['wishlist_items'], 'is_numeric'))
            : [];
        if (!empty($ids)) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $conn->prepare(
                "SELECT s.MaSach AS product_id, s.TenSach, s.AnhBia, s.GiaBan, s.IsGiamGia, s.PhanTramGiam,
                        s.IsMoi, s.IsHot, c.TenChuDe AS category_name
                 FROM sach s
                 LEFT JOIN chude c ON s.MaCD = c.MaCD
                 WHERE s.MaSach IN ($placeholders)"
            );
            $stmt->execute($ids);
            $items = $stmt->fetchAll();
            $order = array_flip(array_map('intval', $ids));
            usort($items, static function ($a, $b) use ($order) {
                $a_pos = $order[(int)$a['product_id']] ?? PHP_INT_MAX;
                $b_pos = $order[(int)$b['product_id']] ?? PHP_INT_MAX;
                return $a_pos <=> $b_pos;
            });
        }
    }
} catch (Exception $e) {
    $error = 'Không thể tải danh sách yêu thích.';
}

$page_title = 'Sách yêu thích';
require_once '../../in/head.php';
require_once '../../in/header.php';
?>

<main class="page-wrapper wishlist-page">
    <div class="container" style="padding: 60px 20px;">
        <section class="page-header">
            <h1 class="page-title">
                <i class="fas fa-heart"></i> Sách yêu thích
            </h1>
            <p class="page-subtitle">Lưu truyện bạn thích để xem lại hoặc mua sau.</p>
        </section>

        <?php if ($error): ?>
            <div class="wishlist-empty"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif (empty($items)): ?>
            <div class="wishlist-empty" id="wishlistEmpty">
                <p>Chưa có sách nào trong mục yêu thích.</p>
                <a href="<?php echo SITE_URL; ?>pages/shop/products.php" class="btn-wishlist-link">Tiếp tục khám phá</a>
            </div>
        <?php else: ?>
            <div class="wishlist-container">
                <table class="wishlist-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item):
                            $price = $item['GiaBan'] ?? 0;
                            $is_sale = isset($item['IsGiamGia']) && $item['IsGiamGia'] == 1;
                            $discount = isset($item['PhanTramGiam']) ? (int)$item['PhanTramGiam'] : 0;
                            $sale_price = $is_sale && $discount > 0 ? $price * (100 - $discount) / 100 : $price;
                        ?>
                            <tr data-wishlist-item>
                                <td class="product-info">
                                    <img src="<?php echo SITE_URL; ?>assets/images/books/<?php echo htmlspecialchars($item['AnhBia'] ?? 'default.jpg'); ?>"
                                         alt="<?php echo htmlspecialchars($item['TenSach']); ?>"
                                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/books/default.jpg'">
                                    <div class="product-details">
                                        <span class="product-name"><?php echo htmlspecialchars($item['TenSach']); ?></span>
                                        <span class="product-meta">
                                            <?php echo htmlspecialchars($item['category_name'] ?? ''); ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="price">
                                    <span class="current"><?php echo number_format($sale_price); ?>đ</span>
                                    <?php if ($is_sale && $discount > 0): ?>
                                        <span class="old"><?php echo number_format($price); ?>đ</span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions">
                                    <a class="btn-wishlist-view" href="<?php echo SITE_URL; ?>pages/shop/product-detail.php?id=<?php echo $item['product_id']; ?>">
                                        Xem chi tiết
                                    </a>
                                    <button class="btn-wishlist-remove wishlist-remove" type="button" data-product-id="<?php echo $item['product_id']; ?>">
                                        Bỏ yêu thích
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="wishlist-empty" id="wishlistEmpty" style="display: none;">
                <p>Chưa có sách nào trong mục yêu thích.</p>
                <a href="<?php echo SITE_URL; ?>pages/shop/products.php" class="btn-wishlist-link">Tiếp tục khám phá</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once '../../in/footer.php'; ?>
