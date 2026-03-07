-- ========================================
-- ADD FOREIGN KEYS FOR DATABASE RELATIONSHIPS
-- MieowShop - Comic Book Store Database
-- Created: 2025-12-25
-- ========================================

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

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
FOREIGN KEY (`book_id`) REFERENCES `sach`(`MaSach`)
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
-- BOOKS & CATEGORIES RELATIONSHIPS
-- ========================================

-- sach -> chude (categories)
ALTER TABLE `sach`
ADD CONSTRAINT `fk_sach_chude`
FOREIGN KEY (`MaCD`) REFERENCES `chude`(`MaCD`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- ========================================
-- COUPONS & DISCOUNTS RELATIONSHIPS
-- ========================================

-- discount_coupons -> users (created_by)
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

-- coupon_usage -> users
ALTER TABLE `coupon_usage`
ADD CONSTRAINT `fk_coupon_usage_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- coupon_usage -> discount_coupons
ALTER TABLE `coupon_usage`
ADD CONSTRAINT `fk_coupon_usage_coupon`
FOREIGN KEY (`coupon_id`) REFERENCES `discount_coupons`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- coupon_usage -> donhang
ALTER TABLE `coupon_usage`
ADD CONSTRAINT `fk_coupon_usage_order`
FOREIGN KEY (`order_id`) REFERENCES `donhang`(`MaDonHang`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- ========================================
-- VOUCHERS RELATIONSHIPS
-- ========================================

-- vouchers -> users (created_by)
ALTER TABLE `vouchers`
ADD CONSTRAINT `fk_vouchers_creator`
FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
ON DELETE SET NULL ON UPDATE CASCADE;

-- user_vouchers -> users
ALTER TABLE `user_vouchers`
ADD CONSTRAINT `fk_user_vouchers_user`
FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- user_vouchers -> vouchers
ALTER TABLE `user_vouchers`
ADD CONSTRAINT `fk_user_vouchers_voucher`
FOREIGN KEY (`voucher_id`) REFERENCES `vouchers`(`id`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- ========================================
-- POPUP & ANNOUNCEMENTS RELATIONSHIPS
-- ========================================

-- popup_offers -> popup_announcements
ALTER TABLE `popup_offers`
ADD CONSTRAINT `fk_popup_offers_announcement`
FOREIGN KEY (`popup_id`) REFERENCES `popup_announcements`(`id`)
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
FROM
    INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE
    REFERENCED_TABLE_SCHEMA = 'shoptruyen'
    AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY
    TABLE_NAME, CONSTRAINT_NAME;
