# DATABASE SCHEMA DOCUMENTATION
## MieowShop - Comic Book Store Database

### 📊 Database Overview
**Database Name:** `shoptruyen`  
**Character Set:** UTF-8 (utf8mb4_unicode_ci)  
**Last Updated:** December 25, 2025

---

## 🗂️ Table Relationships

### Core Entities

#### 1. **USERS & AUTHENTICATION**
- `users` (Central user table)
  - ← `addresses` (One-to-Many: User has multiple addresses)
  - ← `book_reviews` (One-to-Many: User writes multiple reviews)
  - ← `cart` (One-to-Many: User has multiple cart items)
  - ← `wishlist` (One-to-Many: User has multiple wishlist items)
  - ← `donhang` (One-to-Many: User places multiple orders)
  - ← `user_coupons` (One-to-Many: User has multiple coupons)
  - ← `user_vouchers` (One-to-Many: User has multiple vouchers)
  - ← `coupon_usage` (One-to-Many: User uses multiple coupons)

#### 2. **PRODUCTS (BOOKS)**
- `sach` (Books table)
  - → `chude` (Many-to-One: Book belongs to one category)
  - ← `book_reviews` (One-to-Many: Book has multiple reviews)
  - ← `cart` (One-to-Many: Book in multiple carts)
  - ← `wishlist` (One-to-Many: Book in multiple wishlists)
  - ← `chitietdonhang` (One-to-Many: Book in multiple order details)

#### 3. **CATEGORIES**
- `chude` (Categories table)
  - ← `sach` (One-to-Many: Category has multiple books)

#### 4. **ORDERS**
- `donhang` (Orders table)
  - → `users` (Many-to-One: Order belongs to one user)
  - ← `chitietdonhang` (One-to-Many: Order has multiple order details)
  - ← `coupon_usage` (One-to-Many: Order can use multiple coupons)

- `chitietdonhang` (Order Details table)
  - → `donhang` (Many-to-One: Detail belongs to one order)
  - → `sach` (Many-to-One: Detail references one book)

#### 5. **DISCOUNTS & COUPONS**
- `discount_coupons` (Discount coupons table)
  - → `users` (Many-to-One: Created by admin user)
  - ← `user_coupons` (One-to-Many: Coupon distributed to multiple users)
  - ← `coupon_usage` (One-to-Many: Coupon used multiple times)

- `user_coupons` (User coupon ownership)
  - → `users` (Many-to-One: Belongs to one user)
  - → `discount_coupons` (Many-to-One: References one coupon)

- `coupon_usage` (Coupon usage history)
  - → `users` (Many-to-One: Used by one user)
  - → `discount_coupons` (Many-to-One: References one coupon)
  - → `donhang` (Many-to-One: Applied to one order)

#### 6. **VOUCHERS**
- `vouchers` (Vouchers table)
  - → `users` (Many-to-One: Created by admin user)
  - ← `user_vouchers` (One-to-Many: Voucher distributed to multiple users)

- `user_vouchers` (User voucher ownership)
  - → `users` (Many-to-One: Belongs to one user)
  - → `vouchers` (Many-to-One: References one voucher)

#### 7. **MARKETING & CONTENT**
- `popup_announcements` (Popup announcements)
  - ← `popup_offers` (One-to-Many: Announcement has multiple offers)

- `popup_offers` (Popup offers)
  - → `popup_announcements` (Many-to-One: Offer belongs to one announcement)

- `banners` (Banner images)
  - (No foreign keys - standalone table)

- `sliders` (Slider images)
  - (No foreign keys - standalone table)

#### 8. **SETTINGS & CONFIGURATION**
- `site_settings` (Site settings)
  - (No foreign keys - key-value store)

- `shipping_partners` (Shipping partners)
  - (No foreign keys - standalone table)

---

## 📋 Table Details

### Users & Authentication Tables

#### `users`
**Primary Key:** `id`  
**Purpose:** Store user accounts (customers and staff)

| Column | Type | Description |
|--------|------|-------------|
| id | INT | User ID (PK) |
| username | VARCHAR(50) | Unique username |
| email | VARCHAR(100) | Unique email |
| password | VARCHAR(255) | Hashed password |
| full_name | VARCHAR(100) | Full name |
| phone | VARCHAR(20) | Phone number |
| avatar | VARCHAR(255) | Avatar image |
| role | ENUM | 'customer', 'staff', 'admin' |
| status | ENUM | 'active', 'inactive', 'banned' |
| created_at | TIMESTAMP | Account creation date |

#### `addresses`
**Primary Key:** `id`  
**Foreign Keys:** `user_id` → `users(id)`

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Address ID (PK) |
| user_id | INT | User ID (FK) |
| full_name | VARCHAR(100) | Recipient name |
| phone | VARCHAR(20) | Phone number |
| address_line | TEXT | Street address |
| ward | VARCHAR(100) | Ward/Commune |
| district | VARCHAR(100) | District |
| city | VARCHAR(100) | City/Province |
| is_default | TINYINT | Default address flag |

---

### Products Tables

#### `sach` (Books)
**Primary Key:** `MaSach`  
**Foreign Keys:** `MaCD` → `chude(MaCD)`

| Column | Type | Description |
|--------|------|-------------|
| MaSach | INT | Book ID (PK) |
| TenSach | VARCHAR(255) | Book title |
| MaCD | INT | Category ID (FK) |
| TacGia | VARCHAR(100) | Author |
| AnhBia | VARCHAR(255) | Cover image |
| GiaBan | DECIMAL(10,2) | Price |
| SoLuong | INT | Stock quantity |
| MoTa | TEXT | Short description |
| GioiThieu | TEXT | Full introduction |
| IsGiamGia | TINYINT | Discount flag |
| PhanTramGiam | INT | Discount percentage |
| IsMoi | TINYINT | New book flag |
| IsHot | TINYINT | Hot book flag |
| SoLuongBan | INT | Total sold |
| NgayThem | DATE | Date added |
| NgayCapNhat | TIMESTAMP | Last updated |

#### `chude` (Categories)
**Primary Key:** `MaCD`

| Column | Type | Description |
|--------|------|-------------|
| MaCD | INT | Category ID (PK) |
| TenChuDe | VARCHAR(100) | Category name |
| MoTa | TEXT | Description |
| Icon | VARCHAR(100) | Icon class |
| DisplayOrder | INT | Display order |

#### `book_reviews`
**Primary Key:** `id`  
**Foreign Keys:** 
- `book_id` → `sach(MaSach)`
- `user_id` → `users(id)`

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Review ID (PK) |
| book_id | INT | Book ID (FK) |
| user_id | INT | User ID (FK) |
| rating | TINYINT | Rating (1-5) |
| title | VARCHAR(150) | Review title |
| comment | TEXT | Review content |
| helpful_count | INT | Helpful votes |
| status | ENUM | 'approved', 'hidden' |

---

### Shopping Tables

#### `cart`
**Primary Key:** `id`  
**Foreign Keys:**
- `user_id` → `users(id)`
- `product_id` → `sach(MaSach)`

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Cart item ID (PK) |
| user_id | INT | User ID (FK) |
| product_id | INT | Book ID (FK) |
| quantity | INT | Quantity |
| created_at | TIMESTAMP | Added date |

#### `wishlist`
**Primary Key:** `id`  
**Foreign Keys:**
- `user_id` → `users(id)`
- `book_id` → `sach(MaSach)`

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Wishlist item ID (PK) |
| user_id | INT | User ID (FK) |
| book_id | INT | Book ID (FK) |
| created_at | TIMESTAMP | Added date |

---

### Orders Tables

#### `donhang` (Orders)
**Primary Key:** `MaDonHang`  
**Foreign Keys:** `MaKH` → `users(id)`

| Column | Type | Description |
|--------|------|-------------|
| MaDonHang | INT | Order ID (PK) |
| MaKH | INT | Customer ID (FK) |
| NgayDat | DATETIME | Order date |
| TongTien | DECIMAL(10,2) | Total amount |
| TrangThai | VARCHAR(50) | Order status |
| DiaChiGiaoHang | TEXT | Shipping address |
| PhuongThucThanhToan | VARCHAR(50) | Payment method |
| GhiChu | TEXT | Notes |

#### `chitietdonhang` (Order Details)
**Primary Key:** `MaChiTiet`  
**Foreign Keys:**
- `MaDonHang` → `donhang(MaDonHang)`
- `MaSach` → `sach(MaSach)`

| Column | Type | Description |
|--------|------|-------------|
| MaChiTiet | INT | Detail ID (PK) |
| MaDonHang | INT | Order ID (FK) |
| MaSach | INT | Book ID (FK) |
| SoLuong | INT | Quantity |
| DonGia | DECIMAL(10,2) | Unit price |
| ThanhTien | DECIMAL(10,2) | Subtotal |

---

### Discounts & Promotions

#### `discount_coupons`
**Primary Key:** `id`  
**Foreign Keys:** `created_by` → `users(id)`

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Coupon ID (PK) |
| code | VARCHAR(50) | Coupon code |
| name | VARCHAR(255) | Coupon name |
| description | TEXT | Description |
| discount_type | ENUM | 'percentage', 'fixed' |
| discount_value | DECIMAL(10,2) | Discount amount |
| min_order_value | DECIMAL(10,2) | Minimum order |
| max_discount | DECIMAL(10,2) | Maximum discount |
| usage_limit | INT | Total usage limit |
| used_count | INT | Times used |
| valid_from | DATETIME | Start date |
| valid_to | DATETIME | End date |
| is_active | TINYINT | Active status |
| created_by | INT | Creator user ID (FK) |

#### `vouchers`
**Primary Key:** `id`  
**Foreign Keys:** `created_by` → `users(id)`

Similar structure to discount_coupons

---

## 🔗 Foreign Key Constraints

### ON DELETE Behaviors

| Constraint | Action | Reason |
|------------|--------|--------|
| addresses → users | CASCADE | Delete addresses when user deleted |
| book_reviews → users | CASCADE | Delete reviews when user deleted |
| book_reviews → sach | CASCADE | Delete reviews when book deleted |
| cart → users | CASCADE | Clear cart when user deleted |
| cart → sach | CASCADE | Remove cart items when book deleted |
| wishlist → users | CASCADE | Clear wishlist when user deleted |
| wishlist → sach | CASCADE | Remove wishlist items when book deleted |
| donhang → users | RESTRICT | Prevent deleting users with orders |
| chitietdonhang → donhang | CASCADE | Delete details when order deleted |
| chitietdonhang → sach | RESTRICT | Prevent deleting books in orders |
| sach → chude | SET NULL | Set category to NULL if deleted |

---

## 📊 Database Diagram Layout (Recommended)

### Top Row (Core)
```
[users] ← [addresses]
[users] ← [book_reviews] → [sach] ← [chude]
```

### Middle Row (Shopping)
```
[users] ← [cart] → [sach]
[users] ← [wishlist] → [sach]
```

### Bottom Left (Orders)
```
[users] ← [donhang] ← [chitietdonhang] → [sach]
                ↑
           [coupon_usage]
```

### Bottom Right (Promotions)
```
[discount_coupons] ← [user_coupons] → [users]
[vouchers] ← [user_vouchers] → [users]
```

### Right Side (Marketing)
```
[popup_announcements] ← [popup_offers]
[banners]
[sliders]
[site_settings]
[shipping_partners]
```

---

## 🚀 Implementation Steps

1. **Backup Database**
   ```sql
   mysqldump -u root shoptruyen > backup_before_fk.sql
   ```

2. **Run Foreign Key Script**
   ```bash
   mysql -u root shoptruyen < add_foreign_keys.sql
   ```

3. **Verify Relationships**
   ```sql
   -- Check all foreign keys
   SELECT * FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
   WHERE REFERENCED_TABLE_SCHEMA = 'shoptruyen';
   ```

4. **Update phpMyAdmin Designer**
   - Open Designer view
   - Drag tables to organize by groups
   - Save layout

---

## ⚠️ Important Notes

1. **Data Integrity**: Foreign keys enforce referential integrity
2. **Performance**: Indexes automatically created on FK columns
3. **Delete Cascades**: Be careful with CASCADE deletes
4. **Migration**: Test on development before production
5. **Backup**: Always backup before schema changes

---

## 📝 Change Log

- **2025-12-25**: Initial schema documentation
- **2025-12-25**: Added foreign key relationships
- **2025-12-25**: Documented table structures
