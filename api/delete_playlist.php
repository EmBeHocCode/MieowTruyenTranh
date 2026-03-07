<?php
/**
 * API: Delete Playlist
 * Deletes entire playlist folder and all its music files
 */

header('Content-Type: application/json');

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
    exit;
}

// Get data from POST
$input = json_decode(file_get_contents('php://input'), true);
$playlistSlug = isset($input['playlist']) ? trim($input['playlist']) : '';

if (empty($playlistSlug)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Tên playlist không được để trống'
    ]);
    exit;
}

// Validate folder path (prevent directory traversal)
if (strpos($playlistSlug, '..') !== false || strpos($playlistSlug, '/') !== false) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Tên playlist không hợp lệ'
    ]);
    exit;
}

// Build folder path
$musicDir = __DIR__ . '/../assets/music/';
$playlistPath = $musicDir . $playlistSlug;

// Check if folder exists
if (!file_exists($playlistPath)) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'error' => 'Playlist không tồn tại'
    ]);
    exit;
}

// Check if it's actually a directory
if (!is_dir($playlistPath)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Đường dẫn không phải là folder'
    ]);
    exit;
}

/**
 * Recursively delete directory and all its contents
 */
function deleteDirectory($dir) {
    if (!file_exists($dir)) {
        return true;
    }
    
    if (!is_dir($dir)) {
        return unlink($dir);
    }
    
    foreach (scandir($dir) as $item) {
        if ($item == '.' || $item == '..') {
            continue;
        }
        
        if (!deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
            return false;
        }
    }
    
    return rmdir($dir);
}

// Delete the folder and all contents
if (!deleteDirectory($playlistPath)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Không thể xóa playlist'
    ]);
    exit;
}

// Success response
echo json_encode([
    'success' => true,
    'message' => 'Đã xóa playlist "' . $playlistSlug . '" thành công',
    'data' => [
        'playlist' => $playlistSlug
    ]
]);
