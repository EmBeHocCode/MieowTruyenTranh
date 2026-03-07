-- Tạo bảng cart (giỏ hàng lưu trong database)
-- Lưu ý: Hiện tại hệ thống đang dùng SESSION cart, bảng này là optional

-- Kiểm tra và xóa bảng cũ nếu có
DROP TABLE IF EXISTS `cart`;

-- Tạo bảng cart mới
CREATE TABLE `cart` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL COMMENT 'ID người dùng',
    `product_id` INT NOT NULL COMMENT 'ID sản phẩm (MaSach)',
    `quantity` INT NOT NULL DEFAULT 1 COMMENT 'Số lượng',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Ngày thêm vào giỏ',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Ngày cập nhật',
    
    -- Foreign keys với đúng tên cột
    CONSTRAINT `cart_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `cart_product_fk` FOREIGN KEY (`product_id`) REFERENCES `sach`(`MaSach`) ON DELETE CASCADE,
    
    -- Unique constraint: 1 user chỉ có 1 sản phẩm trong giỏ (tránh trùng)
    UNIQUE KEY `unique_user_product` (`user_id`, `product_id`),
    
    -- Indexes để tăng hiệu suất query
    INDEX `idx_user` (`user_id`),
    INDEX `idx_product` (`product_id`),
    INDEX `idx_created` (`created_at`)
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='Giỏ hàng (lưu database thay vì session)';

-- Kiểm tra kết quả
SELECT 'Table cart created successfully!' AS Status;
