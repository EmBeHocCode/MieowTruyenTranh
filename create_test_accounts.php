<?php
/**
 * Script tạo tài khoản test cho demo
 * Chạy file này 1 lần để tạo sẵn tài khoản
 */

require_once 'in/config.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Password mặc định cho tất cả tài khoản test: "password"
    $password_hash = password_hash('password', PASSWORD_DEFAULT);
    
    // Danh sách tài khoản test
    $test_accounts = [
        [
            'username' => 'admin',
            'email' => 'admin@mieowshop.com',
            'full_name' => 'Admin MieowShop',
            'phone' => '0123456789',
            'address' => 'Bình Dương',
            'role' => 'admin'
        ],
        [
            'username' => 'user1',
            'email' => 'user1@example.com',
            'full_name' => 'Nguyễn Văn A',
            'phone' => '0987654321',
            'address' => 'TP. Hồ Chí Minh',
            'role' => 'customer'
        ],
        [
            'username' => 'user2',
            'email' => 'user2@example.com',
            'full_name' => 'Trần Thị B',
            'phone' => '0912345678',
            'address' => 'Đà Nẵng',
            'role' => 'customer'
        ],
        [
            'username' => 'test1',
            'email' => 'test1@test.com',
            'full_name' => 'Test User 1',
            'phone' => '0909123456',
            'address' => 'Cần Thơ',
            'role' => 'customer'
        ],
        [
            'username' => 'test2',
            'email' => 'test2@test.com',
            'full_name' => 'Test User 2',
            'phone' => '0909987654',
            'address' => 'Hải Phòng',
            'role' => 'customer'
        ]
    ];
    
    $created = 0;
    $skipped = 0;
    
    foreach ($test_accounts as $account) {
        // Kiểm tra xem username đã tồn tại chưa
        $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$account['username'], $account['email']]);
        
        if ($check->fetch()) {
            echo "⚠️ Bỏ qua: {$account['username']} (đã tồn tại)\n";
            $skipped++;
            continue;
        }
        
        // Thêm tài khoản mới
        $sql = "INSERT INTO users (username, email, password, full_name, phone, address, role, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $account['username'],
            $account['email'],
            $password_hash,
            $account['full_name'],
            $account['phone'],
            $account['address'],
            $account['role']
        ]);
        
        echo "✅ Đã tạo: {$account['username']} ({$account['role']})\n";
        $created++;
    }
    
    echo "\n=================================\n";
    echo "📊 KẾT QUẢ:\n";
    echo "- Tạo mới: $created tài khoản\n";
    echo "- Bỏ qua: $skipped tài khoản\n";
    echo "\n🔑 PASSWORD MẶC ĐỊNH: password\n";
    echo "=================================\n\n";
    
    echo "📝 DANH SÁCH TÀI KHOẢN:\n\n";
    foreach ($test_accounts as $account) {
        echo "Username: {$account['username']}\n";
        echo "Password: password\n";
        echo "Email: {$account['email']}\n";
        echo "Role: {$account['role']}\n";
        echo "-------------------\n";
    }
    
    echo "\n✨ Hoàn tất! Bây giờ bạn có thể đăng nhập với các tài khoản trên.\n";
    
} catch (Exception $e) {
    echo "❌ LỖI: " . $e->getMessage() . "\n";
}
