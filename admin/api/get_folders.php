<?php
require_once '../../in/config.php';

header('Content-Type: application/json');

if (!isset($_GET['category']) || !is_numeric($_GET['category'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid category']);
    exit;
}

$db = new Database();
$conn = $db->connect();

// Lấy tên danh mục
$stmt = $conn->prepare("SELECT TenChuDe FROM chude WHERE MaCD = ?");
$stmt->execute([$_GET['category']]);
$category = $stmt->fetch();

if (!$category) {
    echo json_encode(['success' => false, 'message' => 'Category not found']);
    exit;
}

$categoryName = $category['TenChuDe'];
$basePath = __DIR__ . '/../../assets/images/books/' . $categoryName;

$folders = [];
$images = [];

if (is_dir($basePath)) {
    // Lấy danh sách folder (tên sách)
    $items = scandir($basePath);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $fullPath = $basePath . '/' . $item;
        if (is_dir($fullPath)) {
            $folders[] = [
                'name' => $item,
                'path' => $categoryName . '/' . $item
            ];
        }
    }
}

// Nếu có folder được chọn, lấy danh sách ảnh
if (isset($_GET['folder']) && !empty($_GET['folder'])) {
    $folderPath = $basePath . '/' . $_GET['folder'];
    if (is_dir($folderPath)) {
        $files = scandir($folderPath);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $images[] = [
                    'name' => $file,
                    'path' => $categoryName . '/' . $_GET['folder'] . '/' . $file
                ];
            }
        }
    }
}

echo json_encode([
    'success' => true,
    'category' => $categoryName,
    'folders' => $folders,
    'images' => $images
]);
