<?php
/**
 * Database Helper với Query Caching
 * Tối ưu performance bằng cách cache kết quả query
 */

class DatabaseCache {
    private static $cache = [];
    private static $cache_ttl = 300; // 5 phút
    
    /**
     * Lấy data từ cache hoặc query database
     */
    public static function remember($key, $ttl, $callback) {
        // Kiểm tra cache
        if (isset(self::$cache[$key])) {
            $cached = self::$cache[$key];
            
            // Kiểm tra còn hiệu lực không
            if (time() - $cached['time'] < $ttl) {
                return $cached['data'];
            }
        }
        
        // Không có cache hoặc hết hạn - query database
        $data = $callback();
        
        // Lưu vào cache
        self::$cache[$key] = [
            'data' => $data,
            'time' => time()
        ];
        
        return $data;
    }
    
    /**
     * Xóa cache theo key
     */
    public static function forget($key) {
        unset(self::$cache[$key]);
    }
    
    /**
     * Xóa cache theo pattern
     */
    public static function forgetPattern($pattern) {
        foreach (self::$cache as $key => $value) {
            if (strpos($key, $pattern) !== false) {
                unset(self::$cache[$key]);
            }
        }
    }
    
    /**
     * Xóa toàn bộ cache
     */
    public static function flush() {
        self::$cache = [];
    }
}
