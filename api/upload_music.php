<?php
/**
 * API: Upload Music File
 * Uploads music file to specified playlist folder
 */

header('Content-Type: application/json');

// Include helpers
require_once __DIR__ . '/../in/music_helpers.php';

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
    exit;
}

// Get playlist folder from POST data
$playlistSlug = isset($_POST['playlist']) ? trim($_POST['playlist']) : '';

if (empty($playlistSlug)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Playlist không được để trống'
    ]);
    exit;
}

// Validate playlist exists
$musicDir = __DIR__ . '/../assets/music/';
$playlistPath = $musicDir . $playlistSlug;

if (!file_exists($playlistPath) || !is_dir($playlistPath)) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'error' => 'Playlist "' . $playlistSlug . '" không tồn tại'
    ]);
    exit;
}

// Check if file was uploaded
if (!isset($_FILES['file'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Không có file nào được upload'
    ]);
    exit;
}

$file = $_FILES['file'];

// Validate music file
$validation = validateMusicFile($file);

if (!$validation['valid']) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $validation['error']
    ]);
    exit;
}

// Sanitize filename (keep extension, clean name)
$originalName = $file['name'];
$fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$baseName = pathinfo($originalName, PATHINFO_FILENAME);

// Remove special characters from filename but keep spaces and Vietnamese
$cleanName = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $baseName);
$cleanName = trim($cleanName);

// If filename is empty after cleaning, use timestamp
if (empty($cleanName)) {
    $cleanName = 'song_' . time();
}

// Ensure unique filename
$targetFileName = $cleanName . '.' . $fileExtension;
$targetPath = $playlistPath . '/' . $targetFileName;
$counter = 1;

while (file_exists($targetPath)) {
    $targetFileName = $cleanName . '_' . $counter . '.' . $fileExtension;
    $targetPath = $playlistPath . '/' . $targetFileName;
    $counter++;
}

// Move uploaded file to target location
if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Không thể lưu file'
    ]);
    exit;
}

// Success response
echo json_encode([
    'success' => true,
    'message' => 'File đã được upload thành công',
    'data' => [
        'originalName' => $originalName,
        'fileName' => $targetFileName,
        'playlist' => $playlistSlug,
        'path' => 'assets/music/' . $playlistSlug . '/' . $targetFileName,
        'size' => $file['size']
    ]
]);
