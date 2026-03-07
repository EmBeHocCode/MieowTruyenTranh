<?php
/**
 * MUSIC HELPERS
 * Helper functions for music playlist management
 */

/**
 * Remove Vietnamese tones from string
 * @param string $str Input string with Vietnamese characters
 * @return string String without Vietnamese tones
 */
function removeVietnameseTones($str) {
    $vietnamese = array(
        'à', 'á', 'ạ', 'ả', 'ã', 'â', 'ầ', 'ấ', 'ậ', 'ẩ', 'ẫ', 'ă', 'ằ', 'ắ', 'ặ', 'ẳ', 'ẵ',
        'è', 'é', 'ẹ', 'ẻ', 'ẽ', 'ê', 'ề', 'ế', 'ệ', 'ể', 'ễ',
        'ì', 'í', 'ị', 'ỉ', 'ĩ',
        'ò', 'ó', 'ọ', 'ỏ', 'õ', 'ô', 'ồ', 'ố', 'ộ', 'ổ', 'ỗ', 'ơ', 'ờ', 'ớ', 'ợ', 'ở', 'ỡ',
        'ù', 'ú', 'ụ', 'ủ', 'ũ', 'ư', 'ừ', 'ứ', 'ự', 'ử', 'ữ',
        'ỳ', 'ý', 'ỵ', 'ỷ', 'ỹ',
        'đ',
        'À', 'Á', 'Ạ', 'Ả', 'Ã', 'Â', 'Ầ', 'Ấ', 'Ậ', 'Ẩ', 'Ẫ', 'Ă', 'Ằ', 'Ắ', 'Ặ', 'Ẳ', 'Ẵ',
        'È', 'É', 'Ẹ', 'Ẻ', 'Ẽ', 'Ê', 'Ề', 'Ế', 'Ệ', 'Ể', 'Ễ',
        'Ì', 'Í', 'Ị', 'Ỉ', 'Ĩ',
        'Ò', 'Ó', 'Ọ', 'Ỏ', 'Õ', 'Ô', 'Ồ', 'Ố', 'Ộ', 'Ổ', 'Ỗ', 'Ơ', 'Ờ', 'Ớ', 'Ợ', 'Ở', 'Ỡ',
        'Ù', 'Ú', 'Ụ', 'Ủ', 'Ũ', 'Ư', 'Ừ', 'Ứ', 'Ự', 'Ử', 'Ữ',
        'Ỳ', 'Ý', 'Ỵ', 'Ỷ', 'Ỹ',
        'Đ'
    );
    
    $english = array(
        'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a',
        'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e',
        'i', 'i', 'i', 'i', 'i',
        'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o',
        'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u',
        'y', 'y', 'y', 'y', 'y',
        'd',
        'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A',
        'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E',
        'I', 'I', 'I', 'I', 'I',
        'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O',
        'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U',
        'Y', 'Y', 'Y', 'Y', 'Y',
        'D'
    );
    
    return str_replace($vietnamese, $english, $str);
}

/**
 * Generate slug from Vietnamese string
 * Converts to lowercase, removes tones, removes special chars, removes spaces
 * @param string $str Input string
 * @return string Slug (lowercase, no spaces, no special chars)
 */
function generateSlug($str) {
    // Remove Vietnamese tones
    $str = removeVietnameseTones($str);
    
    // Convert to lowercase
    $str = strtolower($str);
    
    // Remove all non-alphanumeric characters (keep only letters and numbers)
    $str = preg_replace('/[^a-z0-9]/', '', $str);
    
    // Remove leading/trailing spaces and multiple spaces
    $str = trim($str);
    
    return $str;
}

/**
 * Validate playlist name
 * @param string $name Playlist name to validate
 * @return array ['valid' => bool, 'slug' => string, 'error' => string]
 */
function validatePlaylistName($name) {
    $result = [
        'valid' => false,
        'slug' => '',
        'error' => ''
    ];
    
    // Check if empty
    if (empty(trim($name))) {
        $result['error'] = 'Tên playlist không được để trống';
        return $result;
    }
    
    // Generate slug
    $slug = generateSlug($name);
    
    // Check if slug is empty (means name had only special chars)
    if (empty($slug)) {
        $result['error'] = 'Tên playlist phải có ít nhất một ký tự chữ hoặc số';
        return $result;
    }
    
    // Check minimum length
    if (strlen($slug) < 2) {
        $result['error'] = 'Tên playlist phải có ít nhất 2 ký tự';
        return $result;
    }
    
    // Check maximum length
    if (strlen($slug) > 50) {
        $result['error'] = 'Tên playlist không được quá 50 ký tự';
        return $result;
    }
    
    $result['valid'] = true;
    $result['slug'] = $slug;
    return $result;
}

/**
 * Validate music file
 * @param array $file $_FILES array element
 * @param int $maxSize Maximum file size in bytes (default 20MB)
 * @return array ['valid' => bool, 'error' => string]
 */
function validateMusicFile($file, $maxSize = 20971520) {
    $result = [
        'valid' => false,
        'error' => ''
    ];
    
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        $result['error'] = 'Không có file nào được upload';
        return $result;
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $result['error'] = 'File quá lớn';
                break;
            case UPLOAD_ERR_PARTIAL:
                $result['error'] = 'File upload không hoàn thành';
                break;
            case UPLOAD_ERR_NO_FILE:
                $result['error'] = 'Không có file nào được chọn';
                break;
            default:
                $result['error'] = 'Lỗi upload file';
        }
        return $result;
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        $result['error'] = 'File quá lớn (tối đa ' . round($maxSize / 1048576, 1) . 'MB)';
        return $result;
    }
    
    // Check file extension
    $allowedExtensions = ['mp3', 'm4a', 'ogg', 'wav', 'flac'];
    $fileName = $file['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    if (!in_array($fileExtension, $allowedExtensions)) {
        $result['error'] = 'Định dạng file không hợp lệ. Chỉ chấp nhận: ' . implode(', ', $allowedExtensions);
        return $result;
    }
    
    // Check MIME type
    $allowedMimeTypes = [
        'audio/mpeg',
        'audio/mp3',
        'audio/x-m4a',
        'audio/mp4',
        'audio/ogg',
        'audio/wav',
        'audio/x-wav',
        'audio/flac',
        'audio/x-flac'
    ];
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedMimeTypes)) {
        $result['error'] = 'File không phải là file nhạc hợp lệ';
        return $result;
    }
    
    $result['valid'] = true;
    return $result;
}
