<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../in/config.php';

$current_user = getCurrentUser();
$user_id = (int)($current_user['id'] ?? 0);
$use_session = !$current_user;

if (!isset($_SESSION['wishlist_items']) || !is_array($_SESSION['wishlist_items'])) {
    $_SESSION['wishlist_items'] = [];
}

$action = $_GET['action'] ?? $_POST['action'] ?? 'list';
$product_id = isset($_REQUEST['product_id']) ? (int)$_REQUEST['product_id'] : 0;

try {
    $db = new Database();
    $conn = $db->connect();

    switch ($action) {
        case 'count':
            if ($use_session) {
                $count = count($_SESSION['wishlist_items']);
            } else {
                $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $count = (int)($stmt->fetch()['total'] ?? 0);
            }
            echo json_encode(['success' => true, 'count' => $count]);
            break;

        case 'check':
            if ($product_id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ.']);
                break;
            }
            if ($use_session) {
                $exists = in_array($product_id, $_SESSION['wishlist_items'], true);
            } else {
                $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ? LIMIT 1");
                $stmt->execute([$user_id, $product_id]);
                $exists = (bool)$stmt->fetch();
            }
            echo json_encode(['success' => true, 'active' => $exists]);
            break;

        case 'add':
            if ($product_id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ.']);
                break;
            }
            if ($use_session) {
                if (!in_array($product_id, $_SESSION['wishlist_items'], true)) {
                    $_SESSION['wishlist_items'][] = $product_id;
                    $added = true;
                } else {
                    $added = false;
                }
                $count = count($_SESSION['wishlist_items']);
            } else {
                $stmt = $conn->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
                $stmt->execute([$user_id, $product_id]);
                $added = $stmt->rowCount() > 0;
                $count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
                $count_stmt->execute([$user_id]);
                $count = (int)($count_stmt->fetch()['total'] ?? 0);
            }
            echo json_encode(['success' => true, 'added' => $added, 'active' => true, 'count' => $count]);
            break;

        case 'remove':
            if ($product_id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ.']);
                break;
            }
            if ($use_session) {
                $_SESSION['wishlist_items'] = array_values(array_filter(
                    $_SESSION['wishlist_items'],
                    static function ($id) use ($product_id) {
                        return (int)$id !== $product_id;
                    }
                ));
                $count = count($_SESSION['wishlist_items']);
            } else {
                $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$user_id, $product_id]);
                $count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
                $count_stmt->execute([$user_id]);
                $count = (int)($count_stmt->fetch()['total'] ?? 0);
            }
            echo json_encode(['success' => true, 'removed' => true, 'active' => false, 'count' => $count]);
            break;

        case 'toggle':
            if ($product_id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ.']);
                break;
            }
            if ($use_session) {
                $exists = in_array($product_id, $_SESSION['wishlist_items'], true);
                if ($exists) {
                    $_SESSION['wishlist_items'] = array_values(array_filter(
                        $_SESSION['wishlist_items'],
                        static function ($id) use ($product_id) {
                            return (int)$id !== $product_id;
                        }
                    ));
                    $active = false;
                } else {
                    $_SESSION['wishlist_items'][] = $product_id;
                    $active = true;
                }
                $count = count($_SESSION['wishlist_items']);
            } else {
                $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ? LIMIT 1");
                $stmt->execute([$user_id, $product_id]);
                $exists = (bool)$stmt->fetch();

                if ($exists) {
                    $del = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
                    $del->execute([$user_id, $product_id]);
                    $active = false;
                } else {
                    $ins = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
                    $ins->execute([$user_id, $product_id]);
                    $active = true;
                }

                $count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
                $count_stmt->execute([$user_id]);
                $count = (int)($count_stmt->fetch()['total'] ?? 0);
            }
            echo json_encode(['success' => true, 'active' => $active, 'count' => $count]);
            break;

        case 'list':
        default:
            if ($use_session) {
                $ids = array_values(array_filter($_SESSION['wishlist_items'], 'is_numeric'));
                if (empty($ids)) {
                    $items = [];
                } else {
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
            } else {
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
            }
            echo json_encode(['success' => true, 'items' => $items]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Hệ thống đang bận, vui lòng thử lại.']);
}
