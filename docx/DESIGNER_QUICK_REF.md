# 📐 QUICK REFERENCE: phpMyAdmin Designer Layout

## 🎯 Layout Positions (Pixel Grid)

```
┌─────────────────────────────────────────────────────────────────────────┐
│ 0,0                                                             1200,0  │
│                                                                          │
│  👥 USERS GROUP             📚 PRODUCTS GROUP        📝 REVIEWS         │
│  ┌─────────┐                ┌─────────┐              ┌──────────┐      │
│  │ users   │ (100,50)       │ chude   │ (400,50)     │book_     │      │
│  └─────────┘                └─────────┘              │reviews   │      │
│      ↓                           ↓                    └──────────┘      │
│  ┌─────────┐                ┌─────────┐              (700,100)         │
│  │addresses│ (100,150)      │  sach   │ (400,150)                      │
│  └─────────┘                └─────────┘                                 │
│                                                                          │
│  🛒 SHOPPING GROUP                              ⚙️ SYSTEM GROUP         │
│  ┌─────────┐  ┌─────────┐                      ┌──────────┐            │
│  │  cart   │  │wishlist │                      │ popup_   │            │
│  └─────────┘  └─────────┘                      │announcem.│            │
│  (100,300)    (250,300)                        └──────────┘            │
│                                                 (900,50)                │
│                                                 ┌──────────┐            │
│  📦 ORDERS GROUP                                │ popup_   │            │
│  ┌──────────┐                                   │ offers   │            │
│  │ donhang  │ (100,450)                        └──────────┘            │
│  └──────────┘                                   (900,150)               │
│      ↓                                          ┌──────────┐            │
│  ┌──────────────┐                               │   site_  │            │
│  │chitietdonhang│ (100,550)                     │ settings │            │
│  └──────────────┘                               └──────────┘            │
│                                                  (900,250)               │
│  🎟️ COUPONS       🎫 VOUCHERS                  ┌──────────┐            │
│  ┌──────────┐    ┌──────────┐                  │ shipping_│            │
│  │discount_ │    │ vouchers │                  │ partners │            │
│  │ coupons  │    └──────────┘                  └──────────┘            │
│  └──────────┘    (500,650)                     (900,350)               │
│  (100,650)           ↓                          ┌──────────┐            │
│      ↓          ┌──────────┐                    │  slider  │            │
│  ┌──────────┐  │ voucher_ │                    └──────────┘            │
│  │  user_   │  │  usage   │                    (900,450)               │
│  │ coupons  │  └──────────┘                    ┌──────────┐            │
│  └──────────┘  (500,750)                       │   shop_  │            │
│  (100,750)                                     │  reviews │            │
│                                                 └──────────┘            │
│ 0,800                                           (900,550)      1200,800 │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## 🎨 Color Code (Mental Model)

```
🔵 BLUE GROUP - Users & Authentication
   users, addresses

🟢 GREEN GROUP - Products & Content
   chude, sach, book_reviews

🟡 YELLOW GROUP - Shopping Features
   cart, wishlist

🔴 RED GROUP - Orders & Transactions
   donhang, chitietdonhang

🟣 PURPLE GROUP - Promotions
   discount_coupons, user_coupons
   vouchers, voucher_usage

⚫ GRAY GROUP - System Configuration
   popup_announcements, popup_offers
   site_settings, shipping_partners
   slider, shop_reviews
```

---

## 📝 Drag Order (Step by Step)

### Phase 1: Core Tables (Users & Products)
```
1. Kéo [users] lên (100, 50) - Top-Left
2. Kéo [addresses] xuống (100, 150) - Dưới users
3. Kéo [chude] lên (400, 50) - Top-Center
4. Kéo [sach] xuống (400, 150) - Dưới chude
5. Kéo [book_reviews] lên (700, 100) - Right of sach
```

### Phase 2: Shopping Tables
```
6. Kéo [cart] xuống (100, 300) - Middle-Left
7. Kéo [wishlist] sang (250, 300) - Next to cart
```

### Phase 3: Orders Tables
```
8. Kéo [donhang] xuống (100, 450) - Below shopping
9. Kéo [chitietdonhang] xuống (100, 550) - Below donhang
```

### Phase 4: Promotions Tables
```
10. Kéo [discount_coupons] xuống (100, 650) - Bottom-Left
11. Kéo [user_coupons] xuống (100, 750) - Below coupons
12. Kéo [vouchers] sang (500, 650) - Bottom-Center
13. Kéo [voucher_usage] xuống (500, 750) - Below vouchers
```

### Phase 5: System Tables (Right Side)
```
14. Kéo [popup_announcements] lên (900, 50) - Top-Right
15. Kéo [popup_offers] xuống (900, 150)
16. Kéo [site_settings] xuống (900, 250)
17. Kéo [shipping_partners] xuống (900, 350)
18. Kéo [slider] xuống (900, 450)
19. Kéo [shop_reviews] xuống (900, 550)
```

---

## 🔗 Expected Connections (Visual Check)

### From users table (center-left hub):
```
users → addresses (down)
users → book_reviews (diagonal right)
users → cart (down)
users → wishlist (down-right)
users → donhang (down)
users → user_coupons (down)
users → voucher_usage (diagonal bottom-right)
```

### From sach table (center hub):
```
chude → sach (down)
sach → book_reviews (right)
sach → cart (diagonal left-down)
sach → wishlist (diagonal left-down)
sach → chitietdonhang (diagonal left-down)
```

### From donhang table (bottom-left):
```
donhang → chitietdonhang (down)
donhang → user_coupons (right)
donhang → voucher_usage (diagonal right)
users → donhang (from top)
```

### From coupons/vouchers (bottom):
```
discount_coupons → user_coupons (down)
vouchers → voucher_usage (down)
```

---

## ⚡ Quick Tips

### Moving Tables
1. **Click & Hold** on table title bar (colored header)
2. **Drag** to desired position
3. **Release** to drop
4. Connections auto-adjust

### Alignment
- Use **Grid Lines** (if enabled)
- Align **horizontally** tables in same group
- Leave **150-200px vertical spacing** between rows

### Connections
- **Thick lines** = Multiple FK relationships
- **Arrows** point from child → parent
- **Colors** vary by phpMyAdmin theme

### Saving
- Click **💾 Save position** button
- Or **File → Save** menu
- Layout saved per-database

### Resetting
- **Delete pages** to reset
- Or manually drag all tables

### Zoom
- Use **browser zoom** (Ctrl + Wheel)
- Or phpMyAdmin zoom controls
- 80-100% works best

---

## 🎯 Target Layout (ASCII Art)

```
         USERS              PRODUCTS           REVIEWS        SYSTEM
         
  [users]          [chude]                               [popup_ann...]
     ↓                ↓              [book_reviews]      [popup_offers]
 [addresses]      [sach] ←──────────┘                    [site_settings]
                     ↓ ↘                                 [shipping_part]
                     ↓   ↘                               [slider]
    [cart]          ↓     ↘                              [shop_reviews]
    [wishlist] ←────┘       ↘
                             ↘
  [donhang] ←────────────────┘
     ↓
  [chitietdonhang]


  [discount_coup]    [vouchers]
       ↓                  ↓
  [user_coupons]    [voucher_usage]
       ↖               ↗
         [donhang] ←──┘
```

---

## ✅ Verification Checklist

After arranging:

- [ ] Users table ở top-left, dễ thấy
- [ ] Products (chude, sach) ở center-top
- [ ] Shopping tables (cart, wishlist) ở middle-left
- [ ] Orders tables (donhang, chitietdonhang) ở bottom-left
- [ ] Coupons/Vouchers ở bottom-center
- [ ] System tables ở right side (vertical stack)
- [ ] Tất cả connections đều rõ ràng, không chéo lộn xộn
- [ ] Các bảng cùng nhóm alignment ngang nhau
- [ ] Khoảng cách giữa bảng đủ lớn (không chồng chéo)
- [ ] Có thể đọc tên bảng một cách dễ dàng

### Connection Count Check:
```
users: 7 outgoing connections
sach: 5 connections (1 in, 4 out)
donhang: 5 connections (1 in, 4 out)
```

---

## 📸 Export After Done

### PDF Export:
1. Click **"Export"** button
2. Select **"PDF"** format
3. Check **"Select All"** tables
4. Click **"Go"**
5. Save as `database_diagram.pdf`

### PNG Export:
1. Use **Snipping Tool** or **PrintScreen**
2. Or browser extension for full-page screenshot
3. Save as `database_diagram.png`

---

## 🚨 Common Issues

### Tables không kéo được
- ✅ Click chính xác vào **title bar** (màu xanh/xám)
- ❌ Đừng click vào area danh sách cột

### Connections không hiển thị
- Refresh page (F5)
- Close & reopen Designer tab
- Check FK đã add chưa

### Layout không save
- Ensure **cookies enabled**
- Check browser **localStorage**
- Try different browser

### Bảng biến mất
- Scroll workspace (tables có thể ở ngoài view)
- Click **"Show/Hide tables"**
- Reset và sắp xếp lại

---

**Print this page and keep it next to you while arranging! 📄**
