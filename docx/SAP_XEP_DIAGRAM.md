# 🎯 HƯỚNG DẪN SẮP XẾP DIAGRAM ĐƠN GIẢN

## ✅ Đã Thành Công!
Foreign keys đã hoạt động - bạn đã thấy các đường kết nối xanh lá!

## 📐 BÂY GIỜ SẮP XẾP BẢNG CHO GỌN

### 🎨 Layout Đích (Mục Tiêu)

```
┌──────────────────────────────────────────────────────────┐
│                                                           │
│   [users]        [chude]         [book_reviews]          │
│      ↓              ↓                                     │
│  [addresses]     [sach]                                   │
│                     ↓                                     │
│   [cart]  [wishlist]                                     │
│                                                           │
│   [donhang]                                              │
│      ↓                                                    │
│   [chitietdonhang]                                       │
│                                                           │
│   [discount_coupons]    [vouchers]        [SYSTEM TABLES]│
│         ↓                   ↓              [popup_*]      │
│   [user_coupons]      [voucher_usage]     [settings]     │
│                                            [shipping]     │
│                                            [slider]       │
│                                            [shop_reviews] │
└──────────────────────────────────────────────────────────┘
```

---

## 🚀 SẮP XẾP TỪNG BƯỚC (19 BẢNG)

### BƯỚC 1: NHÓM USERS (Trái Trên)

**1.1. Kéo [users]**
- Click giữ vào tiêu đề bảng "users" (thanh màu xanh)
- Kéo lên **góc trái trên** (xa nhất có thể)
- Thả ra

**1.2. Kéo [addresses]**
- Kéo xuống **dưới users** (thẳng hàng)
- Cách users khoảng 1-2 ô

✅ Kết quả: users và addresses xếp dọc bên trái trên

---

### BƯỚC 2: NHÓM PRODUCTS (Giữa Trên)

**2.1. Kéo [chude]**
- Kéo lên **giữa màn hình**, **cùng hàng với users**
- Sang phải users khoảng 3-4 ô

**2.2. Kéo [sach]**
- Kéo xuống **dưới chude** (thẳng hàng)

**2.3. Kéo [book_reviews]**
- Kéo lên **cùng hàng chude**, **bên phải sach**

✅ Kết quả: chude-sach xếp dọc giữa, book_reviews ở bên phải

---

### BƯỚC 3: NHÓM SHOPPING (Trái Giữa)

**3.1. Kéo [cart]**
- Kéo xuống **dưới addresses**
- Cách addresses 1-2 ô

**3.2. Kéo [wishlist]**
- Kéo **bên phải cart** (cùng hàng ngang)

✅ Kết quả: cart và wishlist nằm ngang nhau

---

### BƯỚC 4: NHÓM ORDERS (Trái Dưới)

**4.1. Kéo [donhang]**
- Kéo xuống **dưới cart**
- Thẳng hàng với users/addresses/cart (cột bên trái)

**4.2. Kéo [chitietdonhang]**
- Kéo xuống **dưới donhang** (thẳng hàng)

✅ Kết quả: donhang-chitietdonhang xếp dọc bên trái dưới

---

### BƯỚC 5: NHÓM COUPONS (Dưới Trái)

**5.1. Kéo [discount_coupons]**
- Kéo xuống **dưới chitietdonhang**
- Thẳng hàng cột bên trái

**5.2. Kéo [user_coupons]**
- Kéo xuống **dưới discount_coupons**

✅ Kết quả: coupons xếp dọc dưới cùng trái

---

### BƯỚC 6: NHÓM VOUCHERS (Dưới Giữa)

**6.1. Kéo [vouchers]**
- Kéo xuống **dưới cùng**
- **Bên phải user_coupons** (giữa màn hình)

**6.2. Kéo [voucher_usage]**
- Kéo xuống **dưới vouchers**

✅ Kết quả: vouchers xếp dọc dưới cùng giữa

---

### BƯỚC 7: NHÓM SYSTEM (Bên Phải)

**7.1. Kéo [popup_announcements]**
- Kéo sang **bên phải xa nhất**
- Lên **trên cùng**

**7.2. Kéo [popup_offers]**
- Xuống **dưới popup_announcements**

**7.3. Kéo [site_settings]**
- Xuống **dưới popup_offers**

**7.4. Kéo [shipping_partners]**
- Xuống **dưới site_settings**

**7.5. Kéo [slider]**
- Xuống **dưới shipping_partners**

**7.6. Kéo [shop_reviews]**
- Xuống **dưới slider**

✅ Kết quả: Tất cả system tables xếp dọc bên phải xa

---

## 🎯 KIỂM TRA NHANH

### Cột Trái (từ trên xuống):
```
users
addresses
cart - wishlist
donhang
chitietdonhang
discount_coupons
user_coupons
```

### Cột Giữa (từ trên xuống):
```
chude
sach
(khoảng trống)
(khoảng trống)
vouchers
voucher_usage
```

### Cột Phải (từ trên xuống):
```
book_reviews
(khoảng trống)
popup_announcements
popup_offers
site_settings
shipping_partners
slider
shop_reviews
```

---

## 💾 SAVE LAYOUT

1. Sau khi sắp xếp xong, nhìn tổng thể
2. Các đường kết nối nên ít chéo chéo hơn
3. Click nút **"Save position"** hoặc **"Save"**
4. Refresh page để xem layout đã lưu chưa

---

## 📸 EXPORT DIAGRAM

1. Click **"Export"**
2. Chọn **"PDF"**
3. Check **"Select All"**
4. Click **"Go"**
5. Save file: `database_diagram.pdf`

---

## 🎨 TÙY CHỈNH (Optional)

### Nếu muốn layout khác:
- **Điều chỉnh khoảng cách** giữa các bảng
- **Căn chỉnh** cho thẳng hàng
- **Zoom out** để thấy toàn bộ (Ctrl + Scroll)

### Mục tiêu:
- ✅ Các bảng liên quan gần nhau
- ✅ Đường kết nối ít chéo
- ✅ Dễ đọc, dễ hiểu
- ✅ Không bị chồng lấn

---

## 💡 TIPS

### Kéo Thả:
- **Click giữ** vào thanh tiêu đề (màu xanh/xám)
- **KHÔNG click** vào phần danh sách cột

### Zoom:
- **Ctrl + Scroll** để zoom in/out
- Hoặc dùng nút zoom của phpMyAdmin

### Reset (nếu sai):
- Refresh page để bỏ thay đổi chưa save
- Hoặc continue sắp xếp

---

## ✅ CHECKLIST

Sau khi sắp xếp xong:

- [ ] users ở góc trái trên
- [ ] addresses dưới users
- [ ] chude-sach ở giữa trên
- [ ] cart-wishlist ở giữa trái
- [ ] donhang-chitietdonhang ở dưới trái
- [ ] coupons ở dưới cùng trái
- [ ] vouchers ở dưới cùng giữa
- [ ] System tables xếp dọc bên phải
- [ ] Đường kết nối rõ ràng hơn
- [ ] Đã save layout
- [ ] Đã export PDF

---

## 🎉 XONG!

Sau khi sắp xếp:
- Database diagram gọn gàng
- Dễ hiểu relationships
- Có thể export ra PDF để lưu trữ

**Good luck! Kéo thả thôi! 🎨**
