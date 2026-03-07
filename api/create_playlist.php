<?php
/**
 * API: Create Playlist
 * Creates a new playlist folder in assets/music/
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

// Get playlist name from POST data
$input = json_decode(file_get_contents('php://input'), true);
$playlistName = isset($input['name']) ? trim($input['name']) : '';

// Validate playlist name
$validation = validatePlaylistName($playlistName);

if (!$validation['valid']) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $validation['error']
    ]);
    exit;
}

$slug = $validation['slug'];

// Check if playlist folder already exists
$musicDir = __DIR__ . '/../assets/music/';
$playlistPath = $musicDir . $slug;

if (file_exists($playlistPath)) {
    http_response_code(409);
    echo json_encode([
        'success' => false,
        'error' => 'Playlist "' . $slug . '" đã tồn tại'
    ]);
    exit;
}

// Create the folder
if (!file_exists($musicDir)) {
    if (!mkdir($musicDir, 0755, true)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Không thể tạo thư mục music'
        ]);
        exit;
    }
}

if (!mkdir($playlistPath, 0755, true)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Không thể tạo playlist folder'
    ]);
    exit;
}

// Create a .gitkeep file to ensure folder is tracked by git
file_put_contents($playlistPath . '/.gitkeep', '');

// Success response
echo json_encode([
    'success' => true,
    'message' => 'Playlist "' . $slug . '" đã được tạo thành công',
    'data' => [
        'originalName' => $playlistName,
        'slug' => $slug,
        'path' => 'assets/music/' . $slug
    ]
]);
