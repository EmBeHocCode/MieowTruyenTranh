<?php

/**
 * Generate unique coupon code
 * @param string $prefix Prefix for the coupon code
 * @param int $length Length of random part
 * @return string
 */
function generateCouponCode($prefix = 'WELCOME', $length = 8) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $prefix . '-' . $randomString;
}

/**
 * Check if coupon code exists
 * @param PDO $conn Database connection
 * @param string $code Coupon code to check
 * @return bool
 */
function couponCodeExists($conn, $code) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM discount_coupons WHERE title = ?");
    $stmt->execute([$code]);
    return (int)$stmt->fetchColumn() > 0;
}

/**
 * Generate unique coupon code (ensures uniqueness)
 * @param PDO $conn Database connection
 * @param string $prefix Prefix for the coupon code
 * @param int $length Length of random part
 * @return string
 */
function generateUniqueCouponCode($conn, $prefix = 'WELCOME', $length = 8) {
    do {
        $code = generateCouponCode($prefix, $length);
    } while (couponCodeExists($conn, $code));
    
    return $code;
}

/**
 * Create welcome coupon for new user
 * @param PDO $conn Database connection
 * @param int $userId User ID
 * @param array $settings Coupon settings (discount_type, discount_value, min_order_value, validity_days)
 * @return array ['success' => bool, 'coupon_code' => string, 'message' => string]
 */
function createWelcomeCoupon($conn, $userId, $settings = []) {
    try {
        // Default settings for welcome coupon
        $defaults = [
            'discount_type' => 'percentage', // 'percentage' or 'fixed'
            'discount_value' => 10, // 10% or 10,000 VND
            'min_order_value' => 100000, // Minimum order 100,000 VND
            'validity_days' => 30, // Valid for 30 days
            'coupon_type' => 'product' // 'product' or 'shipping'
        ];
        
        $settings = array_merge($defaults, $settings);
        
        // Generate unique coupon code
        $couponCode = generateUniqueCouponCode($conn, 'WELCOME', 8);
        
        // Calculate dates
        $startDate = date('Y-m-d H:i:s');
        $endDate = date('Y-m-d H:i:s', strtotime("+{$settings['validity_days']} days"));
        
        // Insert coupon into discount_coupons table
        $stmt = $conn->prepare("
            INSERT INTO discount_coupons 
            (title, coupon_type, discount_type, discount_value, min_order_value, min_items, start_date, end_date, is_active, created_at) 
            VALUES (?, ?, ?, ?, ?, 0, ?, ?, 1, NOW())
        ");
        
        $stmt->execute([
            $couponCode,
            $settings['coupon_type'],
            $settings['discount_type'],
            $settings['discount_value'],
            $settings['min_order_value'],
            $startDate,
            $endDate
        ]);
        
        $couponId = (int)$conn->lastInsertId();
        
        // Assign coupon to user
        $stmt = $conn->prepare("
            INSERT INTO user_coupons (user_id, coupon_id, status, assigned_at) 
            VALUES (?, ?, 'unused', NOW())
        ");
        $stmt->execute([$userId, $couponId]);
        
        // Format discount message
        $discountMsg = $settings['discount_type'] === 'percentage' 
            ? $settings['discount_value'] . '%' 
            : number_format($settings['discount_value'], 0, ',', '.') . ' VND';
        
        return [
            'success' => true,
            'coupon_code' => $couponCode,
            'coupon_id' => $couponId,
            'discount_message' => $discountMsg,
            'min_order' => number_format($settings['min_order_value'], 0, ',', '.'),
            'validity_days' => $settings['validity_days'],
            'message' => "Mã giảm giá {$couponCode} đã được tạo thành công!"
        ];
        
    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Lỗi khi tạo mã giảm giá: ' . $e->getMessage()
        ];
    }
}

/**
 * Create welcome coupon with custom user prefix (e.g., WELCOME-USERNAME-ABC123)
 * @param PDO $conn Database connection
 * @param int $userId User ID
 * @param string $username Username for personalization
 * @param array $settings Coupon settings
 * @return array
 */
function createPersonalizedWelcomeCoupon($conn, $userId, $username, $settings = []) {
    try {
        // Default settings
        $defaults = [
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'min_order_value' => 100000,
            'validity_days' => 30,
            'coupon_type' => 'product'
        ];
        
        $settings = array_merge($defaults, $settings);
        
        // Create personalized prefix
        $prefix = 'WELCOME' . strtoupper(substr($username, 0, 5));
        $couponCode = generateUniqueCouponCode($conn, $prefix, 6);
        
        $startDate = date('Y-m-d H:i:s');
        $endDate = date('Y-m-d H:i:s', strtotime("+{$settings['validity_days']} days"));
        
        // Insert coupon
        $stmt = $conn->prepare("
            INSERT INTO discount_coupons 
            (title, coupon_type, discount_type, discount_value, min_order_value, min_items, start_date, end_date, is_active, created_at) 
            VALUES (?, ?, ?, ?, ?, 0, ?, ?, 1, NOW())
        ");
        
        $stmt->execute([
            $couponCode,
            $settings['coupon_type'],
            $settings['discount_type'],
            $settings['discount_value'],
            $settings['min_order_value'],
            $startDate,
            $endDate
        ]);
        
        $couponId = (int)$conn->lastInsertId();
        
        // Assign to user
        $stmt = $conn->prepare("
            INSERT INTO user_coupons (user_id, coupon_id, status, assigned_at) 
            VALUES (?, ?, 'unused', NOW())
        ");
        $stmt->execute([$userId, $couponId]);
        
        $discountMsg = $settings['discount_type'] === 'percentage' 
            ? $settings['discount_value'] . '%' 
            : number_format($settings['discount_value'], 0, ',', '.') . ' VND';
        
        return [
            'success' => true,
            'coupon_code' => $couponCode,
            'coupon_id' => $couponId,
            'discount_message' => $discountMsg,
            'min_order' => number_format($settings['min_order_value'], 0, ',', '.'),
            'validity_days' => $settings['validity_days'],
            'message' => "Mã giảm giá {$couponCode} đã được tạo thành công!"
        ];
        
    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Lỗi khi tạo mã giảm giá: ' . $e->getMessage()
        ];
    }
}

/**
 * Get welcome coupon settings from database or config
 * @param PDO $conn Database connection
 * @return array
 */
function getWelcomeCouponSettings($conn) {
    // Default settings
    $defaults = [
        'enabled' => true,
        'discount_type' => 'percentage',
        'discount_value' => 10,
        'min_order_value' => 100000,
        'validity_days' => 30,
        'coupon_type' => 'product'
    ];
    
    try {
        // Load from coupon_newauto table
        $stmt = $conn->query("SELECT * FROM coupon_newauto ORDER BY id DESC LIMIT 1");
        $row = $stmt->fetch();
        
        if ($row) {
            return [
                'enabled' => (bool)$row['is_enabled'],
                'discount_type' => $row['discount_type'],
                'discount_value' => (float)$row['discount_value'],
                'min_order_value' => (float)$row['min_order_value'],
                'validity_days' => (int)$row['validity_days'],
                'coupon_type' => $row['coupon_type']
            ];
        }
    } catch (PDOException $e) {
        // If error occurs, use defaults
        error_log('Error loading welcome coupon settings: ' . $e->getMessage());
    }
    
    return $defaults;
}

/**
 * Check if user already has a welcome coupon
 * @param PDO $conn Database connection
 * @param int $userId User ID
 * @return bool
 */
function userHasWelcomeCoupon($conn, $userId) {
    $stmt = $conn->prepare("
        SELECT COUNT(*) 
        FROM user_coupons uc
        JOIN discount_coupons dc ON uc.coupon_id = dc.id
        WHERE uc.user_id = ? AND dc.title LIKE 'WELCOME%'
    ");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn() > 0;
}
