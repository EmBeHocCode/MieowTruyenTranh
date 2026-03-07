<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../in/config.php';

/**
 * API lấy danh sách file nhạc từ folder assets/music
 * Trả về cấu trúc: {playlists: [{name, folder, songs: [{file, title}]}]}
 */

$response = ['success' => false, 'playlists' => []];

try {
    $musicDir = __DIR__ . '/../assets/music';
    
    // Kiểm tra folder music có tồn tại không
    if (!is_dir($musicDir)) {
        $response['message'] = 'Music folder not found';
        echo json_encode($response);
        exit;
    }
    
    // Scan các folder con (mỗi folder = 1 playlist)
    $folders = array_diff(scandir($musicDir), ['.', '..']);
    
    foreach ($folders as $folder) {
        $folderPath = $musicDir . '/' . $folder;
        
        // Chỉ xử lý folder, bỏ qua file
        if (!is_dir($folderPath)) {
            continue;
        }
        
        $playlist = [
            'name' => ucfirst(str_replace(['-', '_'], ' ', $folder)), // Format tên đẹp
            'folder' => $folder,
            'songs' => []
        ];
        
        // Scan các file nhạc trong folder
        $files = array_diff(scandir($folderPath), ['.', '..']);
        
        foreach ($files as $file) {
            $filePath = $folderPath . '/' . $file;
            
            // Chỉ lấy file nhạc (mp3, wav, ogg, m4a)
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'])) {
                continue;
            }
            
            // Lấy tên bài hát (bỏ extension)
            $songTitle = pathinfo($file, PATHINFO_FILENAME);
            
            // Format tên đẹp: "01-song-name" -> "01 Song Name"
            $songTitle = preg_replace('/[-_]/', ' ', $songTitle);
            $songTitle = ucwords($songTitle);
            
            $playlist['songs'][] = [
                'file' => $file,
                'title' => $songTitle,
                'url' => SITE_URL . 'assets/music/' . $folder . '/' . rawurlencode($file)
            ];
        }
        
        // Thêm playlist kể cả khi chưa có bài hát (để có thể upload vào folder trống)
        // Sort songs by filename
        if (count($playlist['songs']) > 0) {
            usort($playlist['songs'], function($a, $b) {
                return strcmp($a['file'], $b['file']);
            });
        }
        
        $response['playlists'][] = $playlist;
    }
    
    // Sort playlists alphabetically
    usort($response['playlists'], function($a, $b) {
        return strcmp($a['name'], $b['name']);
    });
    
    $response['success'] = true;
    $response['message'] = 'Found ' . count($response['playlists']) . ' playlists';
    
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
