<?php
/**
 * API: Delete Music File
 * Deletes a specific music file from playlist folder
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
$fileName = isset($input['file']) ? trim($input['file']) : '';

if (empty($playlistSlug) || empty($fileName)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Playlist và tên file không được để trống'
    ]);
    exit;
}

// Validate file path (prevent directory traversal)
if (strpos($fileName, '..') !== false || strpos($playlistSlug, '..') !== false) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Tên file không hợp lệ'
    ]);
    exit;
}

// Build file path
$musicDir = __DIR__ . '/../assets/music/';
$filePath = $musicDir . $playlistSlug . '/' . $fileName;

// Check if file exists
if (!file_exists($filePath)) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'error' => 'File không tồn tại'
    ]);
    exit;
}

// Check if it's actually a file (not a directory)
if (!is_file($filePath)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Đường dẫn không phải là file'
    ]);
    exit;
}

// Delete the file
if (!unlink($filePath)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Không thể xóa file'
    ]);
    exit;
}

// Success response
echo json_encode([
    'success' => true,
    'message' => 'Đã xóa file nhạc thành công',
    'data' => [
        'playlist' => $playlistSlug,
        'file' => $fileName
    ]
]);
