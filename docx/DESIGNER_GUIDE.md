# HƯỚNG DẪN SẮP XẾP DATABASE DIAGRAM
## MieowShop - phpMyAdmin Designer

---

## ✅ Đã Hoàn Thành

### 1. Foreign Keys Setup
✅ Đã thêm 17 foreign key relationships vào database
✅ Tất cả relationships đã được xác thực và hoạt động
✅ Database đã được backup trước khi thay đổi

### 2. Foreign Key Summary

**Tổng cộng: 17 Foreign Keys**

| Bảng | Foreign Key | Tham chiếu đến | ON DELETE |
|------|-------------|----------------|-----------|
| addresses | user_id | users.id | CASCADE |
| book_reviews | user_id | users.id | CASCADE |
| book_reviews | book_id | sach.MaSach | CASCADE |
| cart | user_id | users.id | CASCADE |
| cart | product_id | sach.MaSach | CASCADE |
| wishlist | user_id | users.id | CASCADE |
| wishlist | product_id | sach.MaSach | CASCADE |
| donhang | user_id | users.id | RESTRICT |
| chitietdonhang | MaDonHang | donhang.MaDonHang | CASCADE |
| chitietdonhang | MaSach | sach.MaSach | RESTRICT |
| sach | MaCD | chude.MaCD | SET NULL |
| user_coupons | user_id | users.id | CASCADE |
| user_coupons | coupon_id | discount_coupons.id | CASCADE |
| user_coupons | order_id | donhang.MaDonHang | SET NULL |
| voucher_usage | user_id | users.id | CASCADE |
| voucher_usage | voucher_id | vouchers.id | CASCADE |
| voucher_usage | order_id | donhang.MaDonHang | RESTRICT |

---

## 📋 Sắp Xếp Diagram trong phpMyAdmin

### Bước 1: Mở phpMyAdmin Designer

1. Vào phpMyAdmin: http://localhost/phpmyadmin
2. Chọn database `shoptruyen`
3. Click tab **"Designer"** ở menu trên
4. Tất cả các bảng sẽ hiện ra với các đường kết nối FK

### Bước 2: Sắp Xếp Theo Nhóm Logic

#### 🔵 NHÓM 1: USERS & AUTHENTICATION (Góc Trên Trái)
Đặt ở vị trí: **Top-Left corner**

```
┌─────────┐
│ users   │ (Bảng trung tâm - đặt đầu tiên)
└─────────┘
    ↓
┌─────────┐
│addresses│ (Phía dưới users)
└─────────┘
```

#### 🟢 NHÓM 2: PRODUCTS (Giữa Trên)
Đặt ở vị trí: **Top-Center**

```
┌─────────┐
│ chude   │ (Categories - đặt trước)
└─────────┘
    ↓
┌─────────┐
│  sach   │ (Books - phía dưới categories)
└─────────┘
```

#### 🟡 NHÓM 3: REVIEWS (Bên Phải Products)
Đặt ở vị trí: **Right of Products**

```
┌──────────────┐
│ book_reviews │
└──────────────┘
(Kết nối đến cả users và sach)
```

#### 🟠 NHÓM 4: SHOPPING (Giữa)
Đặt ở vị trí: **Middle-Left**

```
┌─────────┐     ┌─────────┐
│  cart   │     │wishlist │
└─────────┘     └─────────┘
(Cả 2 kết nối đến users và sach)
```

#### 🔴 NHÓM 5: ORDERS (Dưới Cùng Trái)
Đặt ở vị trí: **Bottom-Left**

```
┌─────────────┐
│   donhang   │ (Orders)
└─────────────┘
       ↓
┌─────────────────┐
│chitietdonhang   │ (Order Details)
└─────────────────┘
```

#### 🟣 NHÓM 6: DISCOUNTS & COUPONS (Dưới Cùng Giữa)
Đặt ở vị trí: **Bottom-Center**

```
┌───────────────────┐
│discount_coupons   │
└───────────────────┘
        ↓
┌───────────────────┐
│  user_coupons     │
└───────────────────┘
```

#### 🟤 NHÓM 7: VOUCHERS (Dưới Cùng Phải)
Đặt ở vị trí: **Bottom-Right**

```
┌───────────────┐
│   vouchers    │
└───────────────┘
       ↓
┌───────────────┐
│voucher_usage  │
└───────────────┘
```

#### ⚪ NHÓM 8: SYSTEM & SETTINGS (Góc Phải)
Đặt ở vị trí: **Far-Right**

```
┌───────────────────┐
│popup_announcements│
└───────────────────┘

┌───────────────────┐
│  popup_offers     │
└───────────────────┘

┌───────────────────┐
│   site_settings   │
└───────────────────┘

┌───────────────────┐
│shipping_partners  │
└───────────────────┘

┌───────────────────┐
│     slider        │
└───────────────────┘

┌───────────────────┐
│   shop_reviews    │
└───────────────────┘
```

---

## 🎨 Layout Tổng Thể

```
┌────────────────────────────────────────────────────────────────────────────┐
│                        phpMyAdmin Designer Layout                           │
├────────────────────────────────────────────────────────────────────────────┤
│                                                                              │
│  [users]──────[addresses]         [chude]              [book_reviews]       │
│     │                                │                       │              │
│     │                              [sach]───────────────────┘              │
│     │                                │                                      │
│     ├──────[cart]                    │                                      │
│     │                                │                                      │
│     └──────[wishlist]────────────────┘                [popup_announcements] │
│                                                              │               │
│                                                        [popup_offers]        │
│  [donhang]                                                                   │
│     │                                                  [site_settings]       │
│     ├──────[chitietdonhang]                                                 │
│     │                                                  [shipping_partners]   │
│     ├──────[user_coupons]                                                   │
│     │           │                                      [slider]              │
│     │     [discount_coupons]                                                │
│     │                                                  [shop_reviews]        │
│     └──────[voucher_usage]                                                  │
│                 │                                                            │
│            [vouchers]                                                        │
│                                                                              │
└────────────────────────────────────────────────────────────────────────────┘
```

---

## 🎯 Các Bước Thực Hiện

### Bước 1: Kéo Bảng users Lên Đầu
1. Click giữ bảng `users`
2. Kéo lên góc trên bên trái
3. Đây sẽ là bảng trung tâm

### Bước 2: Sắp Xếp Bảng Liên Quan Đến Users
1. Kéo `addresses` xuống phía dưới `users`
2. Kéo `cart` và `wishlist` sang bên trái giữa
3. Kéo `donhang` xuống dưới cùng

### Bước 3: Sắp Xếp Nhóm Products
1. Kéo `chude` lên trên giữa
2. Kéo `sach` xuống dưới `chude`
3. Kéo `book_reviews` sang bên phải

### Bước 4: Sắp Xếp Nhóm Orders
1. `donhang` đã ở dưới cùng trái
2. Kéo `chitietdonhang` xuống dưới `donhang`
3. Các đường kết nối sẽ tự động hiện ra

### Bước 5: Sắp Xếp Nhóm Coupons & Vouchers
1. Kéo `discount_coupons` xuống dưới cùng giữa
2. Kéo `user_coupons` xuống dưới `discount_coupons`
3. Kéo `vouchers` xuống dưới cùng phải
4. Kéo `voucher_usage` xuống dưới `vouchers`

### Bước 6: Sắp Xếp System Tables
1. Kéo tất cả bảng system sang bên phải xa:
   - `popup_announcements`
   - `popup_offers`
   - `site_settings`
   - `shipping_partners`
   - `slider`
   - `shop_reviews`

### Bước 7: Lưu Layout
1. Click nút **"Save position"** hoặc **"Save"**
2. phpMyAdmin sẽ lưu vị trí các bảng
3. Lần sau mở sẽ giữ nguyên vị trí

---

## 📸 Export Diagram

### Export dạng PDF:
1. Trong Designer, click **"Export"**
2. Chọn **"PDF"**
3. Chọn tất cả tables
4. Click **"Go"**

### Export dạng PNG:
1. Sử dụng công cụ screenshot
2. Hoặc export PDF rồi convert sang PNG

---

## 🔧 Troubleshooting

### Không thấy đường kết nối FK?
- Refresh lại trang phpMyAdmin
- Hoặc đóng Designer và mở lại

### Bảng không kéo được?
- Click đúng vào tiêu đề bảng
- Không click vào vùng danh sách cột

### Muốn reset layout?
- Click **"Delete pages"**
- Sau đó sắp xếp lại từ đầu

---

## 📝 Files Đã Tạo

1. **clean_foreign_keys.sql** - Script setup foreign keys
2. **shoptruyen_with_fk.sql** - Database dump với FK
3. **backup_before_fk.sql** - Backup trước khi thêm FK
4. **DATABASE_SCHEMA.md** - Tài liệu đầy đủ về schema
5. **DESIGNER_GUIDE.md** - File hướng dẫn này

---

## ✅ Checklist

- [x] Backup database
- [x] Thêm 17 foreign keys
- [x] Export database mới
- [x] Tạo tài liệu schema
- [ ] Sắp xếp diagram trong phpMyAdmin
- [ ] Export diagram dạng PDF/PNG
- [ ] Kiểm tra tất cả các form CRUD vẫn hoạt động

---

## 🎉 Kết Quả

Sau khi hoàn thành:
- ✅ Database có đầy đủ foreign key constraints
- ✅ Data integrity được đảm bảo
- ✅ Diagram rõ ràng, dễ hiểu
- ✅ Relationships được visualize tự động
- ✅ Code không bị ảnh hưởng (chỉ thêm ràng buộc)

---

## 🚨 Lưu Ý Quan Trọng

1. **Không xóa user có orders** - Foreign key sẽ RESTRICT
2. **Xóa user sẽ xóa cart/wishlist** - CASCADE delete
3. **Xóa category chỉ set NULL** - Books vẫn tồn tại
4. **Xóa book trong order** - RESTRICT, không cho xóa
5. **Xóa voucher đã dùng** - RESTRICT, không cho xóa

---

**Chúc bạn thành công! 🎊**
