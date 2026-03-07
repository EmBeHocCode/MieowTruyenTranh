-- =====================================================
-- CREATE TABLE FOR AUTOMATIC WELCOME COUPON SETTINGS
-- Bảng lưu cấu hình tự động tạo coupon cho thành viên mới
-- =====================================================

CREATE TABLE IF NOT EXISTS `coupon_newauto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Bật/tắt tính năng tự động tạo coupon',
  `coupon_type` enum('product','shipping') NOT NULL DEFAULT 'product' COMMENT 'Loại phiếu: giảm giá SP hoặc ship',
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage' COMMENT 'Loại giảm: % hoặc số tiền',
  `discount_value` decimal(10,2) NOT NULL DEFAULT 10.00 COMMENT 'Giá trị giảm (% hoặc VND)',
  `min_order_value` decimal(10,2) NOT NULL DEFAULT 100000.00 COMMENT 'Giá trị đơn hàng tối thiểu',
  `validity_days` int(11) NOT NULL DEFAULT 30 COMMENT 'Số ngày có hiệu lực',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Cấu hình tự động tặng coupon cho thành viên mới';

-- Insert default configuration
INSERT INTO `coupon_newauto` (`is_enabled`, `coupon_type`, `discount_type`, `discount_value`, `min_order_value`, `validity_days`) 
VALUES (1, 'product', 'percentage', 10.00, 100000.00, 30);

