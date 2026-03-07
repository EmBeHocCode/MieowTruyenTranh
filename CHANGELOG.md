# CHANGELOG - MieowShop Production Updates
**Ngày cập nhật:** 31/12/2025 (Latest Update)  
**Domain:** mieowparadise.io.vn  
**Hosting:** 123HOST

---

## 🎯 CÁC TÍNH NĂNG ĐÃ THÊM

### 🔊 **SOUND NOTIFICATIONS SYSTEM** (31/12/2025)
- **Mục đích:** Phản hồi âm thanh cho mọi thao tác success/error trong toàn bộ website
- **Sound files:** 
  - `assets/sound/discord-notification.wav` - Success notifications
  - `assets/sound/bong_converted.wav` - Error notifications  
  - `assets/sound/fears.wav` - Welcome popup only

**Phạm vi áp dụng:**
- ✅ Authentication (login, register, forgot password)
- ✅ User profile (avatar, info, password, addresses CRUD)
- ✅ Shopping (cart, wishlist, reviews, reactions)
- ✅ Order completion page
- ✅ Contact form submissions
- ✅ Shop reviews
- ✅ Admin dashboard (all operations)
- ✅ Staff dashboard (all operations)

**Files đã sửa:**
- `in/header.php` - Global auth sounds
- `auth/register.php` - Registration modal sound
- `pages/user/profile.php` - Profile operations sounds
- `pages/user/order_success.php` - Order completion sound
- `pages/shop/product-detail.php` - Shopping sounds + review delete
- `in/components/book_card.php` - Add to cart sounds
- `pages/info/contact.php` - Contact form sound
- `pages/info/shop-review.php` - Shop review sounds + delete
- `admin/admin_layout.php` - Global admin sounds
- `staff/staff_layout.php` - Global staff sounds
- `admin/send_email.php` - Email operation sounds
- `staff/send_email.php` - Email operation sounds

**Implementation pattern:**
```javascript
const successSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
successSound.volume = 0.5;
successSound.play().catch(err => console.log('Sound prevented:', err));
```

### 🗑️ **CHỨC NĂNG XÓA ĐÁNH GIÁ** (31/12/2025)
- **Mục đích:** Cho phép xóa review với phân quyền phù hợp
- **Phân quyền:**
  - Admin/Staff: Xóa được mọi đánh giá
  - User thường: Chỉ xóa đánh giá của chính mình

**API endpoints mới:**
- `api/delete_book_review.php` - Xóa đánh giá sản phẩm
- `pages/info/delete-shop-review.php` - Xóa đánh giá shop

**Files đã sửa:**
- `pages/shop/product-detail.php` - Thêm nút xóa + handler + CSS
- `pages/info/shop-review.php` - Thêm nút xóa + handler + CSS

**Security features:**
- Permission check trong API (admin/staff/owner only)
- Confirm dialog trước khi xóa
- Database cascade delete với prepared statements
- Sound feedback (success/error)
- Animation fade out khi xóa thành công
- Auto reload nếu không còn review

**UI styling:**
```css
.delete-review-btn {
    background: rgba(239, 68, 68, 0.2);
    border: 2px solid rgba(239, 68, 68, 0.3);
    color: #ef4444;
}
```

### 🔄 **ASSET VERSIONING SYSTEM** (31/12/2025)
- **Mục đích:** Tự động bust cache khi update CSS/JS
- **Vị trí config:** `in/config.php` line 40

**Files đã sửa:**
- `in/config.php` - Added `ASSET_VERSION` constant
- `in/head.php` - Updated all CSS links to use `ASSET_VERSION`

**Cách dùng:**
```php
// in/config.php
define('ASSET_VERSION', '20250101'); // Chỉ đổi số này khi update

// in/head.php (tự động)
<link href="style.css?v=<?php echo ASSET_VERSION; ?>">
```

**Lợi ích:**
- Không cần sửa từng file khi update
- Cloudflare cache tự động refresh
- Browser cache vẫn hoạt động tối ưu
- Chỉ 1 dòng code để update toàn bộ assets

### 1. **Tính năng BẬT/TẮT GIỎ HÀNG**
- **Mục đích:** Tắt chức năng mua hàng tạm thời (bảo trì, nghỉ lễ, hết hàng)
- **Vị trí setting:** Admin → Cài đặt Website → "Bật giỏ hàng" (checkbox)
- **Database:** Lưu trong table `site_settings`, key = `enable_cart`

**Files đã sửa:**
- `in/config.php` - Added function `isCartEnabled()`
- `in/cart_functions.php` - Added check vào `addToCart()` line 15-18
- `in/components/book_card.php` - Conditional buttons line 80-89
- `pages/shop/product-detail.php` - Conditional buttons line 207-221

**Cách hoạt động:**
```php
// Check function
if (isCartEnabled()) {
    // Show cart buttons
} else {
    // Show disabled message
}
```

### 2. **CHẾ ĐỘ BẢO TRÌ (Maintenance Mode)**
- **Mục đích:** Chặn user thường, cho phép admin/staff truy cập
- **Vị trí setting:** Admin → Cài đặt Website → "Chế độ bảo trì" (checkbox)
- **Database:** Lưu trong table `site_settings`, key = `maintenance_mode`

**⚠️ QUAN TRỌNG - EMERGENCY FILE:**
- File: `emergency_off.php` (root folder)
- **KHI NÀO DÙNG:** Nếu bật bảo trì mà bị lock khỏi admin
- **Cách dùng:** Truy cập `https://mieowparadise.io.vn/emergency_off.php`
- **Chức năng:** Tắt maintenance mode trực tiếp qua database

**Files đã sửa:**
- `in/config.php` - Maintenance check logic line 83-140
- Path detection sử dụng `stripos()` không trailing slash

**Bypass paths (KHÔNG BỊ CHẶN):**
- `/admin/*` - Admin panel
- `/staff/*` - Staff panel  
- `/auth/*` - Login/register pages
- `emergency_off.php` - Emergency bypass

### 3. **HOVER OVERLAY TRÊN PRODUCT CARD**
- **Thay đổi:** Từ gradient tím hồng → Trắng trong suốt + blur
- **File:** `in/components/book_card.php` line 197-214
- **Style:** 
  - Background: `rgba(255, 255, 255, 0.12)` 
  - Blur: `backdrop-filter: blur(8px)`
  - Hiệu ứng: Frosted glass

---

## 📁 CẤU TRÚC FILES QUAN TRỌNG

### Config Files
```
in/
├── config.php              # ĐANG DÙNG - Main config
├── config_production.php   # Backup (old version)
├── config.php.backup.php   # Backup cũ nhất
├── cart_functions.php      # Cart logic với isCartEnabled() check
└── components/
    └── book_card.php       # Product card với hover + cart conditional
```

### Database Config
```
database/
└── config.php             # Database connection class
    - Host: localhost
    - User: wraiqdpt_emmieow
    - Pass: heonek050325@@
    - DB: wraiqdpt_shoptruyen
```

### Emergency Files
```
/ (root)
└── emergency_off.php      # Tắt maintenance mode khẩn cấp
```

---

## ⚙️ CẤU HÌNH QUAN TRỌNG

### Cloudflare Optimization Settings (31/12/2025)
**⚠️ QUAN TRỌNG - Tối ưu để giảm Error 522:**

**1. Browser Cache TTL**
- **Recommended:** 1 month (30 days)
- **Vị trí:** Cloudflare → Caching → Browser Cache TTL
- **Lý do:** Giảm 70-80% requests đến server
- **Cấu hình:** Static files (CSS/JS/images) cache 1 tháng
- **Kết hợp với:** Asset versioning system

**2. Development Mode**
- **Status:** PHẢI TẮT trên production!
- **Vị trí:** Cloudflare → Caching → Development Mode
- **Lý do:** Bypass cache = server phải handle 100% traffic
- **Khi nào bật:** Chỉ khi test code mới (tự tắt sau 3h)
- **⚠️ WARNING:** Đây có thể là nguyên nhân gây Error 522!

**3. Always Online™**
- **Status:** NÊN BẬT
- **Vị trí:** Cloudflare → Caching → Always Online
- **Chức năng:** Serve cached version khi server down
- **Lợi ích:** User vẫn thấy website khi Error 522

**4. Crawler Hints (Beta)**
- **Status:** NÊN BẬT
- **Vị trí:** Cloudflare → Scrape Shield → Crawler Hints
- **Lợi ích:** SEO tốt hơn, giảm crawler load

**5. CSAM Scanning Tool**
- **Status:** NÊN BẬT nếu có user upload
- **Vị trí:** Cloudflare → Scrape Shield → CSAM Scanning
- **Chức năng:** Tự động scan & block nội dung vi phạm

**Security Settings (Giữ nguyên - KHÔNG TẮT):**
- ✅ Web application exploits (2/2 running)
- ✅ DDoS attacks (2/2 running)
- ✅ Bot traffic (2/2 running) - 561 bot events blocked
- ✅ API abuse (1/1 running)
- ✅ Client-side abuse (1/1 running)

**Emergency Actions:**
- **Under Attack Mode:** Bật khi traffic cao bất thường
  - Vị trí: Overview → Quick actions → "I'm Under Attack!"
  - Hiệu ứng: Challenge page 5 giây trước vào site
- **Rate Limiting:** Tạo rule cho login/register
  - Vị trí: Security → WAF → Rate limiting rules
  - Limit: 5 requests/minute/IP

### SITE_URL Configuration
**File:** `in/config.php` line 39
```php
define('SITE_URL', 'https://mieowparadise.io.vn/');
```
**⚠️ LƯU Ý:** 
- Production PHẢI là `'/'` (root)
- Localhost là `'/MieowTruyenTranh/'`
- Sai path → 404 toàn bộ CSS/JS/images

### Database Settings Table
```sql
site_settings (setting_key, setting_value)
- enable_cart: '0' = tắt, '1' = bật
- maintenance_mode: '0' = tắt, '1' = bật
```

### PHP Version
- **Hosting:** PHP 7.4.33
- **Error Reporting:** Production mode (OFF)

---

## 🚀 HƯỚNG DẪN DEPLOY

### Bước 1: Upload Files
```
1. Upload vào cPanel File Manager
2. Folder: /domains/mieowparadise.io.vn/public_html/
3. Files cần upload:
   - in/config.php
   - in/cart_functions.php  
   - in/components/book_card.php
   - pages/shop/product-detail.php
   - emergency_off.php (root)
```

### Bước 2: Purge Cache
```
1. Vào Cloudflare Dashboard
2. Caching → Purge Everything
3. Đợi 30 giây
4. Hard refresh browser (Ctrl + F5)
```

### Bước 3: Test Features
```
✅ Test cart toggle:
   - Admin → Settings → Bật/tắt "Bật giỏ hàng"
   - Kiểm tra buttons trên product cards

✅ Test maintenance mode:
   - Admin → Settings → Bật "Chế độ bảo trì"
   - Logout → Kiểm tra bị chặn
   - Login lại → Admin vẫn truy cập được
   - Nếu bị lock → Dùng emergency_off.php
```

---

## 🐛 TROUBLESHOOTING

### Lỗi 522 Connection Timeout
**Nguyên nhân:**
- ❌ Development Mode đang BẬT → Bypass cache
- ❌ Server resources thiếu (RAM/CPU)
- ❌ PHP-FPM/Apache workers hết
- ❌ MySQL connection pool đầy
- ❌ Bot traffic cao (561 events)

**Giải pháp:**
1. **NGAY LẬP TỨC:**
   - Tắt Development Mode trong Cloudflare
   - Bật "Under Attack Mode" tạm thời
   - Purge Cloudflare cache

2. **Tối ưu Cloudflare:**
   - Set Browser Cache TTL = 1 month
   - Bật Crawler Hints
   - Enable Bot Fight Mode
   - Check Rate Limiting rules

3. **Kiểm tra hosting:**
   - cPanel → Resource Usage
   - MySQL connections count
   - PHP error log: `storage/error.log`
   - Liên hệ 123HOST nếu cần upgrade

4. **Code optimization:**
   - Check `loadSiteSettings()` cache (5 phút)
   - Verify session cache hoạt động
   - Monitor slow queries

**⚠️ LƯU Ý:**
- Lỗi 522 KHÔNG liên quan đến code mới (sound, delete review)
- Đây là vấn đề hạ tầng server/Cloudflare config
- Ưu tiên check Cloudflare settings trước

### Lỗi 500 Internal Server Error
**Nguyên nhân:**
- PHP syntax error trong config.php
- Database connection failed
- Missing required files

**Giải pháp:**
1. Check PHP error log: `storage/error.log`
2. Test: Upload `test_php.php` và truy cập
3. Verify database credentials
4. Check file permissions (644 cho .php)

### Bị Lock Khỏi Admin (Maintenance Mode)
**Giải pháp:**
1. Truy cập: `https://mieowparadise.io.vn/emergency_off.php`
2. Hoặc vào cPanel → phpMyAdmin:
   ```sql
   UPDATE site_settings 
   SET setting_value = '0' 
   WHERE setting_key = 'maintenance_mode';
   ```

### Cart Buttons Vẫn Hiện Khi Tắt
**Kiểm tra:**
1. Clear cache trình duyệt
2. Purge Cloudflare cache
3. Verify database: `SELECT * FROM site_settings WHERE setting_key = 'enable_cart'`
4. Check function exists: `isCartEnabled()` trong config.php

### CSS/JS 404 Not Found
**Nguyên nhân:** SITE_URL sai
**Giải pháp:**
1. Check `in/config.php` line 39
2. Production PHẢI là `'https://mieowparadise.io.vn/'`
3. KHÔNG được có `/MieowTruyenTranh/`

---

## 📊 PERFORMANCE NOTES

### Session Cache (Site Settings)
- **TTL:** 5 phút (300 seconds)
- **Location:** `$_SESSION['site_settings_cache']`
- **Clear:** Xóa khi update settings trong admin

### Database Queries
- Site settings: 1 query/5 phút (nhờ cache)
- Cart operations: Session-based (không query DB)

### Cloudflare Cache
- Static files: Auto cache
- HTML pages: Bypass (dynamic content)
- **Purge khi:** Deploy code mới

---

## 🔒 SECURITY NOTES

### Admin Access
- Maintenance mode KHÔNG chặn `/admin/*`
- Emergency file có direct DB access - BẢO MẬT!
- Nên thêm IP whitelist cho emergency_off.php

### Database Credentials
- **KHÔNG commit** vào Git
- **KHÔNG share** publicly
- Lưu trong `database/config.php` (gitignored)

### Error Reporting
- Production: OFF (`error_reporting(0)`)
- Log errors vào: `storage/error.log`

---

## 📝 NOTES CHO DEV

### Code Style
- Functions: camelCase (`isCartEnabled`)
- Constants: UPPER_SNAKE_CASE (`SITE_URL`)
- Database fields: snake_case (`enable_cart`)

### Git Workflow
```
KHÔNG commit những files này:
- database/config.php (credentials)
- storage/* (logs, cache)
- .env files
```

### Testing Checklist
```
□ Test trên localhost trước
□ Backup database trước khi deploy
□ Purge Cloudflare cache sau deploy
□ Test cả desktop + mobile
□ Verify cart toggle works
□ Verify maintenance mode works
□ Test emergency_off.php
□ Test sound notifications (all pages)
□ Test delete review permissions
□ Verify asset versioning works
□ Check Cloudflare settings optimized
```

### Latest Updates Checklist (31/12/2025)
```
✅ Sound system: 12 files modified
✅ Delete review: 4 files added/modified
✅ Asset versioning: 2 files modified
✅ Cloudflare optimization notes added

📁 Files cần upload:
- in/config.php (ASSET_VERSION added)
- in/head.php (versioning updated)
- in/header.php (auth sounds)
- auth/register.php (registration sound)
- pages/user/profile.php (profile sounds)
- pages/user/order_success.php (order sound)
- pages/shop/product-detail.php (sounds + delete)
- in/components/book_card.php (cart sounds)
- pages/info/contact.php (contact sound)
- pages/info/shop-review.php (sounds + delete)
- admin/admin_layout.php (admin sounds)
- staff/staff_layout.php (staff sounds)
- admin/send_email.php (email sounds)
- staff/send_email.php (email sounds)
- api/delete_book_review.php (NEW)
- pages/info/delete-shop-review.php (NEW)
- CHANGELOG.md (updated)

🔊 Sound files cần có trên server:
- assets/sound/discord-notification.wav
- assets/sound/bong_converted.wav
- assets/sound/fears.wav
```

---

## 🆘 LIÊN HỆ KHẨN CẤP

### Hosting Issues
- **123HOST Support:** https://123host.vn
- **cPanel:** https://free02.123host.vn:2083

### Cloudflare
- **Dashboard:** https://dash.cloudflare.com
- **Domain:** mieowparadise.io.vn

### Critical Files Backup
Luôn giữ backup của:
- `in/config.php`
- `database/config.php`  
- SQL dump của `site_settings` table

---

**Version:** 2.0.0 (Major Update)  
**Last Updated:** 31/12/2025 - 23:59  
**Changes:** Sound notifications, Delete review system, Asset versioning, Cloudflare optimization  
**Next Review:** Khi thêm features mới hoặc gặp bug nghiêm trọng

---

## 📋 VERSION HISTORY

### v2.0.0 (31/12/2025)
- ✅ Sound notification system (16 files)
- ✅ Delete review with permissions (4 files)
- ✅ Asset versioning for cache busting
- ✅ Cloudflare optimization documentation

### v1.0.0 (31/12/2025)
- ✅ Cart enable/disable toggle
- ✅ Maintenance mode with emergency bypass
- ✅ Product card hover overlay redesign
