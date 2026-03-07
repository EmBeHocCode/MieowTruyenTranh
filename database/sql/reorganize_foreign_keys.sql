-- ========================================
-- REORGANIZE FOREIGN KEYS
-- Drop existing duplicates and add missing relationships
-- MieowShop - Comic Book Store Database
-- Created: 2025-12-25
-- ========================================

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- ========================================
-- STEP 1: DROP EXISTING FOREIGN KEYS
-- ========================================

-- Drop duplicate addresses FK
ALTER TABLE `addresses` DROP FOREIGN KEY IF EXISTS `addresses_ibfk_1`;
ALTER TABLE `addresses` DROP FOREIGN KEY IF EXISTS `fk_addresses_user`;

-- Drop duplicate cart FKs
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `cart_user_fk`;
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `fk_cart_user`;
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `cart_product_fk`;
ALTER TABLE `cart` DROP FOREIGN KEY IF EXISTS `fk_cart_book`;

-- Drop existing book_reviews FKs
ALTER TABLE `book_reviews` DROP FOREIGN KEY IF EXISTS `fk_book_reviews_user`;
ALTER TABLE `book_reviews` DROP FOREIGN KEY IF EXISTS `fk_book_reviews_book`;

-- Drop existing user_coupons FKs
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `user_coupons_user_fk`;
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `user_coupons_coupon_fk`;
ALTER TABLE `user_coupons` DROP FOREIGN KEY IF EXISTS `user_coupons_order_fk`;

-- Drop existing voucher_usage FKs
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `voucher_usage_user_fk`;
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `voucher_usage_order_fk`;
ALTER TABLE `voucher_usage` DROP FOREIGN KEY IF EXISTS `voucher_usage_voucher_fk`;

-- Drop existing wishlist FKs
ALTER TABLE `wishlist` DROP FOREIGN KEY IF EXISTS `fk_wishlist_user`;
ALTER TABLE `wishlist` DROP FOREIGN KEY IF EXISTS `fk_wishlist_book`;

-- ========================================
-- STEP 2: ADD CLEAN FOREIGN KEYS
-- ========================================

-- ========================================
-- USERS & AUTHENTICATION RELATIONSHIPS
-- ========================================

-- addresses -> users
ALTER TABLE `addresses`
ADD CONSTRAINT `fk_addresses_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- book_reviews -> users
ALTER TABLE `book_reviews`
ADD CONSTRAINT `fk_book_reviews_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- book_reviews -> sach (books)
ALTER TABLE `book_reviews`
ADD CONSTRAINT `fk_book_reviews_book`
FOREIGN KEY (`book_id`) REFERENCES `sach`(`MaSach`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- ========================================
-- CART & WISHLIST RELATIONSHIPS
-- ========================================

-- cart -> users
ALTER TABLE `cart`
ADD CONSTRAINT `fk_cart_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- cart -> sach (books)
ALTER TABLE `cart`
ADD CONSTRAINT `fk_cart_book`
FOREIGN KEY (`product_id`) REFERENCES `sach`(`MaSach`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- wishlist -> users
ALTER TABLE `wishlist`
ADD CONSTRAINT `fk_wishlist_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- wishlist -> sach (books)
ALTER TABLE `wishlist`
ADD CONSTRAINT `fk_wishlist_book`
FOREIGN KEY (`product_id`) REFERENCES `sach`(`MaSach`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- ========================================
-- ORDERS RELATIONSHIPS
-- ========================================

-- donhang -> users
ALTER TABLE `donhang`
ADD CONSTRAINT `fk_donhang_user`
FOREIGN KEY (`MaKH`) REFERENCES `users`(`id`)
ON DELETE RESTRICT ON UPDATE CASCADE;

-- chitietdonhang -> donhang
ALTER TABLE `chitietdonhang`
ADD CONSTRAINT `fk_chitietdonhang_donhang`
FOREIGN KEY (`MaDonHang`) REFERENCES `donhang`(`MaDonHang`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- chitietdonhang -> sach (books)
ALTER TABLE `chitietdonhang`
ADD CONSTRAINT `fk_chitietdonhang_book`
FOREIGN KEY (`MaSach`) REFERENCES `sach`(`MaSach`)
ON DELETE RESTRICT ON UPDATE CASCADE;

-- ========================================
-- PRODUCTS RELATIONSHIPS
-- ========================================

-- sach -> chude (categories)
ALTER TABLE `sach`
ADD CONSTRAINT `fk_sach_chude`
FOREIGN KEY (`MaCD`) REFERENCES `chude`(`MaCD`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- ========================================
-- DISCOUNTS & COUPONS RELATIONSHIPS
-- ========================================

-- discount_coupons -> users (created by admin)
ALTER TABLE `discount_coupons`
ADD CONSTRAINT `fk_discount_coupons_creator`
FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- user_coupons -> users
ALTER TABLE `user_coupons`
ADD CONSTRAINT `fk_user_coupons_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- user_coupons -> discount_coupons
ALTER TABLE `user_coupons`
ADD CONSTRAINT `fk_user_coupons_coupon`
FOREIGN KEY (`coupon_id`) REFERENCES `discount_coupons`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- user_coupons -> donhang (if used in order)
ALTER TABLE `user_coupons`
ADD CONSTRAINT `fk_user_coupons_order`
FOREIGN KEY (`order_id`) REFERENCES `donhang`(`MaDonHang`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- voucher_usage -> users
ALTER TABLE `voucher_usage`
ADD CONSTRAINT `fk_voucher_usage_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- voucher_usage -> vouchers
ALTER TABLE `voucher_usage`
ADD CONSTRAINT `fk_voucher_usage_voucher`
FOREIGN KEY (`voucher_id`) REFERENCES `vouchers`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- voucher_usage -> donhang
ALTER TABLE `voucher_usage`
ADD CONSTRAINT `fk_voucher_usage_order`
FOREIGN KEY (`order_id`) REFERENCES `donhang`(`MaDonHang`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- ========================================
-- VOUCHERS RELATIONSHIPS
-- ========================================

-- vouchers -> users (created by admin)
ALTER TABLE `vouchers`
ADD CONSTRAINT `fk_vouchers_creator`
FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- ========================================
-- MARKETING RELATIONSHIPS
-- ========================================

-- popup_offers -> popup_announcements
ALTER TABLE `popup_offers`
ADD CONSTRAINT `fk_popup_offers_announcement`
FOREIGN KEY (`announcement_id`) REFERENCES `popup_announcements`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ========================================
-- VERIFICATION QUERIES
-- ========================================

-- Check all foreign keys
SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    CONSTRAINT_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'shoptruyen'
AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, COLUMN_NAME;

-- Count foreign keys by table
SELECT 
    TABLE_NAME,
    COUNT(*) as FK_COUNT
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'shoptruyen'
AND REFERENCED_TABLE_NAME IS NOT NULL
GROUP BY TABLE_NAME
ORDER BY FK_COUNT DESC;
