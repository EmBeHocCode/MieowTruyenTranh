# DATABASE FILES

Thư mục chứa các file SQL và tài liệu liên quan đến database của MieowShop.

---

## 📁 Cấu Trúc Thư Mục

```
database/
├── config.php                          # Cấu hình kết nối database
└── sql/
    ├── backup_before_fk.sql           # Backup trước khi thêm FK
    ├── clean_foreign_keys.sql          # Script setup foreign keys (✅ Đã chạy)
    ├── shoptruyen_with_fk.sql         # Database dump mới với FK
    ├── shoptruyen.sql                  # Database dump cũ (không có FK)
    ├── shoptruyen (2).sql             # Backup cũ khác
    ├── test_foreign_keys.sql          # Script test FK relationships
    ├── create_cart_table.sql          # Script tạo bảng cart
    ├── create_discount_coupons_tables.sql  # Script tạo bảng coupons
    ├── create_review_tables.sql       # Script tạo bảng reviews
    ├── create_vouchers_tables.sql     # Script tạo bảng vouchers
    ├── drop_wishlist_table.sql        # Script xóa bảng wishlist cũ
    └── update_staff_role.sql          # Script update role staff
```

---

## 🗃️ Database Information

- **Database Name:** `shoptruyen`
- **Character Set:** utf8mb4_unicode_ci
- **Engine:** InnoDB
- **Tables:** 19 tables
- **Foreign Keys:** 17 relationships

---

## 📋 Main SQL Files

### 1. shoptruyen_with_fk.sql ⭐ (Recommended)
**Mục đích:** Database dump đầy đủ nhất với foreign keys

**Nội dung:**
- ✅ Tất cả 19 bảng
- ✅ Dữ liệu đầy đủ
- ✅ 17 foreign key constraints
- ✅ Indexes tự động

**Khi nào dùng:**
- Setup database mới
- Restore database
- Deploy lên server mới

**Cách dùng:**
```bash
# Import database
mysql -u root -p shoptruyen < shoptruyen_with_fk.sql

# Hoặc trong MySQL:
SOURCE C:/xampp/htdocs/MieowTruyenTranh/database/sql/shoptruyen_with_fk.sql;
```

### 2. clean_foreign_keys.sql
**Mục đích:** Script thêm foreign keys vào database hiện có

**Nội dung:**
- ❌ DROP tất cả FK cũ
- ✅ ADD 17 FK mới
- ✅ Verification queries

**Khi nào dùng:**
- Đã có database nhưng thiếu FK
- Cần re-organize FK
- Migration từ schema cũ

**Cách dùng:**
```bash
# PowerShell
Get-Content clean_foreign_keys.sql | mysql -u root shoptruyen

# MySQL command line:
SOURCE C:/xampp/htdocs/MieowTruyenTranh/database/sql/clean_foreign_keys.sql;
```

**⚠️ Lưu ý:** Script này ĐÃ CHẠY XONG rồi, không cần chạy lại!

### 3. test_foreign_keys.sql
**Mục đích:** Test và verify FK relationships

**Nội dung:**
- ✅ View tất cả FK
- ✅ Count records
- ✅ Check orphaned data
- ✅ Test CASCADE delete
- ✅ Test RESTRICT
- ✅ Test SET NULL
- ✅ Verify indexes

**Khi nào dùng:**
- Sau khi setup FK
- Debug FK issues
- Verify data integrity

**Cách dùng:**
```sql
-- Run từng section một, KHÔNG chạy hết file
-- Section TEST 1: View FK
SELECT ...

-- Section TEST 2: Count records
SELECT ...

-- Etc.
```

### 4. Backup Files

#### backup_before_fk.sql
- Created: Dec 25, 2025
- Purpose: Backup trước khi thêm FK
- Use: Restore nếu có vấn đề

#### shoptruyen.sql & shoptruyen (2).sql
- Backups cũ không có FK
- Giữ lại để tham khảo
- Không khuyến nghị sử dụng

---

## 🔑 Foreign Keys Summary

### 17 Foreign Key Relationships

| From Table | Column | → To Table | Column | ON DELETE |
|------------|--------|------------|--------|-----------|
| addresses | user_id | users | id | CASCADE |
| book_reviews | user_id | users | id | CASCADE |
| book_reviews | book_id | sach | MaSach | CASCADE |
| cart | user_id | users | id | CASCADE |
| cart | product_id | sach | MaSach | CASCADE |
| wishlist | user_id | users | id | CASCADE |
| wishlist | product_id | sach | MaSach | CASCADE |
| donhang | user_id | users | id | RESTRICT |
| chitietdonhang | MaDonHang | donhang | MaDonHang | CASCADE |
| chitietdonhang | MaSach | sach | MaSach | RESTRICT |
| sach | MaCD | chude | MaCD | SET NULL |
| user_coupons | user_id | users | id | CASCADE |
| user_coupons | coupon_id | discount_coupons | id | CASCADE |
| user_coupons | order_id | donhang | MaDonHang | SET NULL |
| voucher_usage | user_id | users | id | CASCADE |
| voucher_usage | voucher_id | vouchers | id | CASCADE |
| voucher_usage | order_id | donhang | MaDonHang | RESTRICT |

---

## 📚 Individual Table Scripts

### create_cart_table.sql
Tạo bảng `cart` với cấu trúc:
- id, user_id, product_id, quantity, created_at

### create_discount_coupons_tables.sql
Tạo hệ thống discount coupons:
- discount_coupons
- user_coupons
- coupon_usage

### create_review_tables.sql
Tạo bảng `book_reviews` với:
- id, book_id, user_id, rating, comment, status

### create_vouchers_tables.sql
Tạo hệ thống vouchers:
- vouchers
- user_vouchers
- voucher_usage

### drop_wishlist_table.sql
Xóa bảng wishlist cũ để tạo lại

### update_staff_role.sql
Update role của staff users

---

## 🚀 Quick Start Guide

### Setup Database Mới (Recommended)

```bash
# 1. Tạo database
mysql -u root -e "CREATE DATABASE shoptruyen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Import database với FK
mysql -u root shoptruyen < shoptruyen_with_fk.sql

# 3. Verify
mysql -u root shoptruyen -e "SHOW TABLES;"
mysql -u root shoptruyen -e "SELECT COUNT(*) FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = 'shoptruyen' AND REFERENCED_TABLE_NAME IS NOT NULL;"
```

### Add FK vào Database Hiện Có

```bash
# 1. Backup trước
mysqldump -u root shoptruyen > backup.sql

# 2. Run FK script
Get-Content clean_foreign_keys.sql | mysql -u root shoptruyen

# 3. Verify
mysql -u root shoptruyen -e "SELECT TABLE_NAME, CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = 'shoptruyen' AND REFERENCED_TABLE_NAME IS NOT NULL;"
```

### Test Foreign Keys

```bash
# Run test script sections manually
mysql -u root shoptruyen < test_foreign_keys.sql
```

---

## ⚠️ Important Notes

### ON DELETE Behaviors

1. **CASCADE** (Tự động xóa):
   - Xóa user → xóa addresses, cart, wishlist, reviews, coupons
   - Xóa book → xóa reviews, cart items, wishlist items
   - Xóa order → xóa order details

2. **RESTRICT** (Ngăn xóa):
   - Không thể xóa user có orders
   - Không thể xóa book đã bán (có trong orders)
   - Không thể xóa order có voucher usage

3. **SET NULL** (Cho phép xóa):
   - Xóa category → books vẫn tồn tại (MaCD = NULL)
   - Xóa order → user_coupons.order_id = NULL

### Data Integrity

✅ **Advantages:**
- Tự động maintain data consistency
- Prevent orphaned records
- Database-level validation

⚠️ **Considerations:**
- Cannot delete users with orders (by design)
- Cannot delete books that have been sold
- Cascade deletes must be understood

---

## 🔧 Troubleshooting

### Error: "Cannot add foreign key constraint"

**Causes:**
1. Orphaned data exists
2. Data types don't match
3. Referenced column not indexed

**Solutions:**
```sql
-- Check orphaned data
SELECT * FROM cart c 
LEFT JOIN users u ON c.user_id = u.id 
WHERE u.id IS NULL;

-- Fix data types
ALTER TABLE cart MODIFY user_id INT;

-- Ensure index exists
CREATE INDEX idx_user_id ON cart(user_id);
```

### Error: "Cannot delete parent row"

**This is expected!**
- FK RESTRICT is working correctly
- Cannot delete users with orders
- Cannot delete books in orders

**Solution:** Check relationships first:
```sql
-- Check if user has orders
SELECT * FROM donhang WHERE user_id = ?;

-- Check if book is in orders
SELECT * FROM chitietdonhang WHERE MaSach = ?;
```

---

## 📖 Documentation References

**Full Documentation:**
- [DATABASE_SCHEMA.md](../docx/DATABASE_SCHEMA.md) - Complete schema documentation
- [DESIGNER_GUIDE.md](../docx/DESIGNER_GUIDE.md) - phpMyAdmin Designer guide
- [MIGRATION_COMPLETE.md](../docx/MIGRATION_COMPLETE.md) - Migration summary

**Online Resources:**
- MySQL Foreign Keys: https://dev.mysql.com/doc/refman/8.0/en/create-table-foreign-keys.html
- InnoDB FK Constraints: https://dev.mysql.com/doc/refman/8.0/en/innodb-foreign-key-constraints.html

---

## ✅ Status

- [x] Database structure complete
- [x] 17 Foreign keys added
- [x] Data integrity enforced
- [x] Backup created
- [x] Documentation complete
- [x] Test script ready

**Last Updated:** December 25, 2025  
**Version:** 2.0 (with Foreign Keys)
