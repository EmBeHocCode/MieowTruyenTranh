-- ========================================
-- CLEAN FOREIGN KEYS SETUP
-- Drop ALL existing FKs, then add clean ones
-- MieowShop - Comic Book Store Database
-- Created: 2025-12-25
-- ========================================

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- ========================================
-- STEP 1: DROP ALL EXISTING FOREIGN KEYS
-- ========================================

-- Get list of existing FK and drop them
-- addresses
ALTER TABLE `addresses` DROP FOREIGN KEY IF EXISTS `addresses_ibfk_1`;
ALTER TABLE `addresses` DROP FOREIGN KEY IF EXISTS `fk_addresses_user`;

-- cart
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `cart_user_fk`;
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `fk_cart_user`;
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `cart_product_fk`;
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `fk_cart_book`;

-- book_reviews
ALTER TABLE `book_reviews` DROP FOREIGN KEY IF EXISTS `fk_book_reviews_user`;
ALTER TABLE `book_reviews` DROP FOREIGN KEY IF EXISTS `fk_book_reviews_book`;

-- user_coupons
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `user_coupons_user_fk`;
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `user_coupons_coupon_fk`;
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `user_coupons_order_fk`;
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `fk_user_coupons_user`;
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `fk_user_coupons_coupon`;
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `fk_user_coupons_order`;

-- voucher_usage
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `voucher_usage_user_fk`;
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `voucher_usage_order_fk`;
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `voucher_usage_voucher_fk`;
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `fk_voucher_usage_user`;
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `fk_voucher_usage_voucher`;
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `fk_voucher_usage_order`;

-- wishlist
ALTER TABLE `wishlist` DROP FOREIGN KEY IF EXISTS `fk_wishlist_user`;
ALTER TABLE `wishlist` DROP FOREIGN KEY IF EXISTS `fk_wishlist_book`;

-- donhang
ALTER TABLE `donhang` DROP FOREIGN KEY IF EXISTS `fk_donhang_user`;
ALTER TABLE `donhang` DROP FOREIGN KEY IF EXISTS `donhang_ibfk_1`;

-- chitietdonhang
ALTER TABLE `chitietdonhang` DROP FOREIGN KEY IF EXISTS `fk_chitietdonhang_donhang`;
ALTER TABLE `chitietdonhang` DROP FOREIGN KEY IF EXISTS `fk_chitietdonhang_book`;
ALTER TABLE `chitietdonhang` DROP FOREIGN KEY IF EXISTS `chitietdonhang_ibfk_1`;
ALTER TABLE `chitietdonhang` DROP FOREIGN KEY IF EXISTS `chitietdonhang_ibfk_2`;

-- sach
ALTER TABLE `sach` DROP FOREIGN KEY IF EXISTS `fk_sach_chude`;
ALTER TABLE `sach` DROP FOREIGN KEY IF EXISTS `sach_ibfk_1`;

-- ========================================
-- STEP 2: ADD CLEAN FOREIGN KEYS
-- ========================================

-- 1. Users & Authentication
ALTER TABLE `addresses`
ADD CONSTRAINT `fk_addresses_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `book_reviews`
ADD CONSTRAINT `fk_book_reviews_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `book_reviews`
ADD CONSTRAINT `fk_book_reviews_book`
FOREIGN KEY (`book_id`) REFERENCES `sach`(`MaSach`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- 2. Shopping Cart & Wishlist
ALTER TABLE `cart`
ADD CONSTRAINT `fk_cart_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `cart`
ADD CONSTRAINT `fk_cart_book`
FOREIGN KEY (`product_id`) REFERENCES `sach`(`MaSach`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `wishlist`
ADD CONSTRAINT `fk_wishlist_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `wishlist`
ADD CONSTRAINT `fk_wishlist_book`
FOREIGN KEY (`product_id`) REFERENCES `sach`(`MaSach`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- 3. Orders
ALTER TABLE `donhang`
ADD CONSTRAINT `fk_donhang_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE `chitietdonhang`
ADD CONSTRAINT `fk_chitietdonhang_donhang`
FOREIGN KEY (`MaDonHang`) REFERENCES `donhang`(`MaDonHang`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `chitietdonhang`
ADD CONSTRAINT `fk_chitietdonhang_book`
FOREIGN KEY (`MaSach`) REFERENCES `sach`(`MaSach`)
ON DELETE RESTRICT ON UPDATE CASCADE;

-- 4. Products
ALTER TABLE `sach`
ADD CONSTRAINT `fk_sach_chude`
FOREIGN KEY (`MaCD`) REFERENCES `chude`(`MaCD`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- 5. Coupons & Vouchers
ALTER TABLE `user_coupons`
ADD CONSTRAINT `fk_user_coupons_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `user_coupons`
ADD CONSTRAINT `fk_user_coupons_coupon`
FOREIGN KEY (`coupon_id`) REFERENCES `discount_coupons`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `user_coupons`
ADD CONSTRAINT `fk_user_coupons_order`
FOREIGN KEY (`order_id`) REFERENCES `donhang`(`MaDonHang`)
ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `voucher_usage`
ADD CONSTRAINT `fk_voucher_usage_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `voucher_usage`
ADD CONSTRAINT `fk_voucher_usage_voucher`
FOREIGN KEY (`voucher_id`) REFERENCES `vouchers`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `voucher_usage`
ADD CONSTRAINT `fk_voucher_usage_order`
FOREIGN KEY (`order_id`) REFERENCES `donhang`(`MaDonHang`)
ON DELETE RESTRICT ON UPDATE CASCADE;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Show success message
SELECT 'Foreign keys successfully reorganized!' AS status;

-- Show all FK relationships
SELECT 
    CONCAT(TABLE_NAME, '.', COLUMN_NAME) AS 'From Column',
    CONCAT(REFERENCED_TABLE_NAME, '.', REFERENCED_COLUMN_NAME) AS 'To Column',
    CONSTRAINT_NAME AS 'Constraint Name'
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'shoptruyen'
AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, COLUMN_NAME;
