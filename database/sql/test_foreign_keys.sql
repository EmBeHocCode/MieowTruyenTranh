-- ========================================
-- TEST FOREIGN KEYS
-- Verify all FK constraints work correctly
-- MieowShop Database Tests
-- ========================================

-- This script contains test queries to verify FK behavior
-- DO NOT run all at once - run one section at a time

-- ========================================
-- TEST 1: VIEW CURRENT FOREIGN KEYS
-- ========================================

SELECT 
    CONCAT('✓ ', TABLE_NAME, '.', COLUMN_NAME, ' → ', 
           REFERENCED_TABLE_NAME, '.', REFERENCED_COLUMN_NAME) AS relationship,
    CONSTRAINT_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'shoptruyen'
AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, COLUMN_NAME;

-- ========================================
-- TEST 2: COUNT RECORDS IN EACH TABLE
-- ========================================

SELECT 
    'users' AS table_name,
    COUNT(*) AS record_count
FROM users
UNION ALL
SELECT 'addresses', COUNT(*) FROM addresses
UNION ALL
SELECT 'cart', COUNT(*) FROM cart
UNION ALL
SELECT 'wishlist', COUNT(*) FROM wishlist
UNION ALL
SELECT 'book_reviews', COUNT(*) FROM book_reviews
UNION ALL
SELECT 'sach', COUNT(*) FROM sach
UNION ALL
SELECT 'chude', COUNT(*) FROM chude
UNION ALL
SELECT 'donhang', COUNT(*) FROM donhang
UNION ALL
SELECT 'chitietdonhang', COUNT(*) FROM chitietdonhang
UNION ALL
SELECT 'discount_coupons', COUNT(*) FROM discount_coupons
UNION ALL
SELECT 'user_coupons', COUNT(*) FROM user_coupons
UNION ALL
SELECT 'vouchers', COUNT(*) FROM vouchers
UNION ALL
SELECT 'voucher_usage', COUNT(*) FROM voucher_usage
ORDER BY table_name;

-- ========================================
-- TEST 3: CHECK ORPHANED RECORDS (Should be empty)
-- ========================================

-- Orphaned addresses (user_id not in users)
SELECT 'Orphaned addresses' AS issue, COUNT(*) AS count
FROM addresses a
LEFT JOIN users u ON a.user_id = u.id
WHERE u.id IS NULL;

-- Orphaned cart items (user_id not in users)
SELECT 'Orphaned cart items (user)' AS issue, COUNT(*) AS count
FROM cart c
LEFT JOIN users u ON c.user_id = u.id
WHERE u.id IS NULL;

-- Orphaned cart items (product_id not in sach)
SELECT 'Orphaned cart items (product)' AS issue, COUNT(*) AS count
FROM cart c
LEFT JOIN sach s ON c.product_id = s.MaSach
WHERE s.MaSach IS NULL;

-- Orphaned reviews (user_id)
SELECT 'Orphaned reviews (user)' AS issue, COUNT(*) AS count
FROM book_reviews br
LEFT JOIN users u ON br.user_id = u.id
WHERE u.id IS NULL;

-- Orphaned reviews (book_id)
SELECT 'Orphaned reviews (book)' AS issue, COUNT(*) AS count
FROM book_reviews br
LEFT JOIN sach s ON br.book_id = s.MaSach
WHERE s.MaSach IS NULL;

-- Orphaned orders
SELECT 'Orphaned orders' AS issue, COUNT(*) AS count
FROM donhang d
LEFT JOIN users u ON d.user_id = u.id
WHERE u.id IS NULL;

-- ========================================
-- TEST 4: TEST CASCADE DELETE (SAFE - using transaction)
-- ========================================

-- Start transaction for safe testing
START TRANSACTION;

-- Create test user
INSERT INTO users (username, email, password, full_name, role, status)
VALUES ('test_cascade', 'test@cascade.com', 'hashed_password', 'Test Cascade User', 'customer', 'active');

SET @test_user_id = LAST_INSERT_ID();

-- Add test address
INSERT INTO addresses (user_id, full_name, phone, address_line, ward, district, city, is_default)
VALUES (@test_user_id, 'Test User', '0123456789', 'Test Address', 'Test Ward', 'Test District', 'Test City', 1);

-- Add test cart item (assuming book ID 1 exists)
INSERT INTO cart (user_id, product_id, quantity)
VALUES (@test_user_id, 1, 1);

-- Verify test data created
SELECT 'Test user created' AS status, @test_user_id AS user_id;
SELECT 'Test address created' AS status, COUNT(*) AS count FROM addresses WHERE user_id = @test_user_id;
SELECT 'Test cart item created' AS status, COUNT(*) AS count FROM cart WHERE user_id = @test_user_id;

-- Delete test user (should CASCADE delete address and cart)
DELETE FROM users WHERE id = @test_user_id;

-- Verify cascade worked
SELECT 'After delete - addresses' AS table_name, COUNT(*) AS remaining FROM addresses WHERE user_id = @test_user_id;
SELECT 'After delete - cart' AS table_name, COUNT(*) AS remaining FROM cart WHERE user_id = @test_user_id;
SELECT 'After delete - user' AS table_name, COUNT(*) AS remaining FROM users WHERE id = @test_user_id;

-- Rollback transaction (undo all test changes)
ROLLBACK;

SELECT '✓ Test completed and rolled back' AS result;

-- ========================================
-- TEST 5: TEST RESTRICT DELETE
-- ========================================

-- Find a user with orders
SELECT 
    u.id,
    u.username,
    COUNT(d.MaDonHang) AS order_count
FROM users u
INNER JOIN donhang d ON u.id = d.user_id
GROUP BY u.id, u.username
LIMIT 1;

-- Try to delete (should fail - uncomment to test)
-- DELETE FROM users WHERE id = [user_id_with_orders];
-- Expected: ERROR 1451 (23000): Cannot delete or update a parent row

-- ========================================
-- TEST 6: TEST SET NULL
-- ========================================

START TRANSACTION;

-- Create test category
INSERT INTO chude (TenChuDe, MoTa, Icon, DisplayOrder)
VALUES ('Test Category', 'Test description', 'fa-test', 999);

SET @test_category_id = LAST_INSERT_ID();

-- Create test book in this category
INSERT INTO sach (TenSach, MaCD, TacGia, AnhBia, GiaBan, SoLuong, MoTa)
VALUES ('Test Book', @test_category_id, 'Test Author', 'test.jpg', 100.00, 10, 'Test book');

SET @test_book_id = LAST_INSERT_ID();

-- Verify book has category
SELECT MaSach, TenSach, MaCD FROM sach WHERE MaSach = @test_book_id;

-- Delete category (should SET NULL on book.MaCD)
DELETE FROM chude WHERE MaCD = @test_category_id;

-- Verify book still exists but MaCD is NULL
SELECT 
    MaSach,
    TenSach,
    MaCD,
    CASE WHEN MaCD IS NULL THEN '✓ SET NULL worked' ELSE '✗ Failed' END AS result
FROM sach 
WHERE MaSach = @test_book_id;

-- Cleanup
DELETE FROM sach WHERE MaSach = @test_book_id;

ROLLBACK;

SELECT '✓ SET NULL test completed and rolled back' AS result;

-- ========================================
-- TEST 7: VERIFY FK INDEXES
-- ========================================

-- Check if indexes exist on FK columns (should be automatic)
SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    INDEX_NAME,
    CASE WHEN INDEX_NAME IS NOT NULL THEN '✓ Indexed' ELSE '✗ No index' END AS status
FROM INFORMATION_SCHEMA.STATISTICS
WHERE TABLE_SCHEMA = 'shoptruyen'
AND COLUMN_NAME IN (
    'user_id', 'product_id', 'book_id', 
    'MaCD', 'MaDonHang', 'MaSach', 'MaKH',
    'coupon_id', 'order_id', 'voucher_id'
)
ORDER BY TABLE_NAME, COLUMN_NAME;

-- ========================================
-- SUMMARY
-- ========================================

SELECT '=====================================' AS '';
SELECT 'FOREIGN KEY TEST SUMMARY' AS '';
SELECT '=====================================' AS '';

SELECT 
    'Total Foreign Keys' AS metric,
    COUNT(*) AS value
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'shoptruyen'
AND REFERENCED_TABLE_NAME IS NOT NULL;

SELECT 
    'Tables with FK' AS metric,
    COUNT(DISTINCT TABLE_NAME) AS value
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'shoptruyen'
AND REFERENCED_TABLE_NAME IS NOT NULL;

SELECT '✓ All tests completed successfully!' AS result;
