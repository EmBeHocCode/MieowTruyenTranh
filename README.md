<div align="center">

# 🐱 MieowTruyenTranh

**Ứng dụng web thương mại điện tử chuyên biệt cho cửa hàng truyện tranh**

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

</div>

---

**MieowTruyenTranh** là ứng dụng web PHP thuần (server-side render) dành cho cửa hàng truyện tranh trực tuyến. Hệ thống tích hợp đầy đủ: catalogue sản phẩm, giỏ hàng, đặt hàng, quản lý tài khoản người dùng, wishlist, đánh giá & phản ứng emoji, hệ thống voucher/coupon đa cấp, dashboard admin/staff, thanh toán VietQR + webhook SePay, cùng các tính năng vận hành như maintenance mode, popup thông báo, slider trang chủ và quản lý nhạc nền.

---

## 📋 Mục lục

- [✨ Tính năng nổi bật](#-tính-năng-nổi-bật)
- [🛠 Stack kỹ thuật](#-stack-kỹ-thuật)
- [📁 Cấu trúc thư mục](#-cấu-trúc-thư-mục)
- [🚀 Cài đặt (XAMPP / localhost)](#-cài-đặt-xampp--localhost)
- [🐳 Chạy bằng Docker](#-chạy-bằng-docker)
- [⚙️ Cấu hình quan trọng](#️-cấu-hình-quan-trọng)
- [🗄 Cơ sở dữ liệu](#-cơ-sở-dữ-liệu)
- [🔌 API & Route chính](#-api--route-chính)
- [💳 Luồng thanh toán](#-luồng-thanh-toán)
- [👤 Phân quyền người dùng](#-phân-quyền-người-dùng)
- [📝 Ghi chú & hạn chế](#-ghi-chú--hạn-chế)
- [🔧 Lệnh hữu ích](#-lệnh-hữu-ích)

---

## ✨ Tính năng nổi bật

### 🛒 Mua sắm

| Tính năng | Mô tả |
|-----------|-------|
| Trang chủ động | Hero slider, popup thông báo/ưu đãi từ DB, bộ lọc trending/new/featured/sale |
| Catalogue sản phẩm | Danh sách sách theo danh mục (`chude`), tìm kiếm toàn văn |
| Chi tiết sản phẩm | Ảnh bìa, thông tin đầy đủ, sản phẩm liên quan, tab đánh giá |
| Giỏ hàng | Lưu theo session (cả khách lẫn user đã đăng nhập) |
| Checkout | Tính tạm tính → phí ship → voucher → coupon sách → coupon ship |
| Wishlist | Guest: session · User: lưu DB bảng `wishlist` |
| Theo dõi đơn | Xem trạng thái, chi tiết từng sản phẩm trong đơn |

### 💰 Thanh toán & Coupon

- **COD** – thanh toán khi nhận hàng
- **Chuyển khoản VietQR** – sinh mã QR động theo từng đơn hàng
- **Webhook SePay** – tự động xác nhận đơn sau khi nhận thanh toán
- **Voucher đơn hàng** – mã giảm giá dùng 1 lần, có ngưỡng đơn tối thiểu
- **Coupon cá nhân** – phiếu giảm giá gán cho từng user (sách hoặc phí ship)
- **Coupon chào mừng** – tự động cấp coupon khi user đăng ký mới

### 👥 Tài khoản người dùng

- Đăng ký / Đăng nhập / Quên mật khẩu / Reset mật khẩu
- Remember me qua cookie
- Cập nhật hồ sơ, đổi mật khẩu, upload avatar
- Quản lý nhiều địa chỉ giao hàng
- Xem lịch sử đơn hàng, thống kê cá nhân
- Xem coupon đã được cấp

### ⭐ Đánh giá & Tương tác

- Đánh giá sách theo sao + nội dung văn bản
- Lọc/sắp xếp review: theo rating, mới nhất, hữu ích nhất
- Vote "hữu ích" cho review
- **Emoji reaction** trên từng review (❤️ 😂 😮 😢 👍 ...)
- Đánh giá shop riêng biệt
- Phân quyền xóa: admin/staff xóa tất cả · customer chỉ xóa của mình

### 🔑 Admin Dashboard

- Tổng quan: doanh thu, đơn hàng, người dùng, tồn kho thấp/hết hàng
- Biểu đồ doanh thu & trạng thái đơn (Chart.js)
- Top sản phẩm bán chạy
- **Quản lý sách**: thêm/sửa/xóa, upload ảnh bìa, quản lý tồn kho
- **Quản lý người dùng**: xem, sửa, khóa tài khoản
- **Quản lý đơn hàng**: cập nhật trạng thái, in hóa đơn
- **Quản lý voucher** và **phiếu giảm giá cá nhân**
- **Quản lý email**: soạn & gửi email hàng loạt cho khách hàng
- **Quản lý đối tác vận chuyển**
- **Quản lý nhạc/playlist** upload vào `assets/music/`
- **Cài đặt website**: tên, logo, maintenance mode, v.v.
- **Cài đặt coupon chào mừng** thành viên mới

### 🧑‍💼 Staff Dashboard

- Giao diện gọn cho nhân viên vận hành
- Danh sách đơn hàng + cập nhật trạng thái nhanh
- Gửi email hỗ trợ khách

---

## 🛠 Stack kỹ thuật

```
Backend     : PHP 7.4+ (server-side render, không dùng framework)
Database    : MySQL / MariaDB (PDO)
Session     : File-based (lưu tại storage/sessions/)
Email       : PHPMailer (SMTP)
Frontend    : HTML5 · CSS3 · Bootstrap 5 tùy biến · Vanilla JS
Charts      : Chart.js
Icons       : Font Awesome 6
Payment     : VietQR Image API + SePay Webhook
Container   : Docker + docker-compose
Web server  : Apache (.htaccess: gzip, cache, UTF-8, custom errors)
```

---

## 📁 Cấu trúc thư mục

```
MieowTruyenTranh/
├── index.php                   # Entry point chính
├── .htaccess                   # Cấu hình Apache
├── Dockerfile / docker-compose.yml
├── emergency_off.php           # Tắt maintenance mode khẩn cấp
├── INSTALL_EMOJI_REACTIONS.sql
│
├── admin/                      # Khu quản trị (Admin)
│   ├── index.php               # Dashboard admin
│   ├── books.php / book-edit.php
│   ├── users.php / user-edit.php
│   ├── orders.php / print_invoice.php
│   ├── vouchers.php / discount_coupons.php
│   ├── music_manager.php
│   ├── settings.php
│   ├── shipping_partners.php
│   ├── welcome_coupon_settings.php
│   └── send_email.php / process_send_email.php
│
├── api/                        # API JSON cho AJAX front-end
│   ├── cart.php / wishlist.php / voucher.php
│   ├── addresses.php / update_profile.php / get_orders.php
│   ├── review_reactions.php / delete_book_review.php
│   ├── sepay_webhook.php       # Xử lý callback thanh toán
│   └── upload_music.php / delete_music.php / create_playlist.php
│
├── assets/
│   ├── css/                    # Stylesheet tùy biến
│   ├── js/                     # JavaScript front-end
│   └── images/                 # Ảnh tĩnh, avatar, ảnh bìa sách
│
├── auth/                       # Xác thực người dùng
│   ├── login.php / process_login.php
│   ├── register.php / process_register.php
│   ├── forgot_password.php / process_forgot_password.php
│   └── reset_password.php
│
├── database/
│   ├── config.php              # Class Database + kết nối PDO
│   ├── sql/                    # Dump SQL khởi tạo
│   └── README.md
│
├── in/                         # Core: config, layout, helper, model
│   ├── config.php              # SITE_URL, SITE_NAME, session, helper
│   ├── header.php / footer.php / head.php
│   ├── cart_functions.php / coupon_functions.php / email_functions.php
│   ├── components/             # Component tái sử dụng
│   └── models/                 # Model (Book, Order, User, ...)
│
├── pages/
│   ├── shop/                   # products.php · product-detail.php · cart.php · checkout.php
│   ├── user/                   # profile.php · order_detail.php · wishlist.php
│   └── info/                   # shop-review.php · contact.php · terms.php · privacy.php
│
├── staff/                      # Khu nhân viên
│   ├── index.php / orders.php / send_email.php
│
├── errors/                     # Trang lỗi tùy biến (403/404/500/502/503)
│
└── storage/
    └── sessions/               # Lưu session file-based
```

---

## 🚀 Cài đặt (XAMPP / localhost)

### Yêu cầu

- **PHP** 7.4+ với extension: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`
- **MySQL** / MariaDB 5.7+
- **Apache** (XAMPP khuyến nghị)

### Các bước

**1. Đặt source vào thư mục web:**
```
C:\xampp\htdocs\MieowTruyenTranh\
```

**2. Tạo database:**
```sql
CREATE DATABASE shoptruyen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**3. Import dump chính:**
```bash
mysql -u root -p shoptruyen < database/sql/shoptruyen_with_fk.sql
```

**4. Import bảng emoji reaction:**
```bash
mysql -u root -p shoptruyen < INSTALL_EMOJI_REACTIONS.sql
```

**5. Cấu hình kết nối DB** – chỉnh `database/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'shoptruyen');
```

**6. Cấu hình URL** – chỉnh `in/config.php`:
```php
define('SITE_URL', '/MieowTruyenTranh/');
```

**7. Cấp quyền ghi:**
```
storage/
storage/sessions/
assets/images/avatars/
assets/music/
```

**8. Truy cập:**
```
http://localhost/MieowTruyenTranh/
```

---

## 🐳 Chạy bằng Docker

```bash
docker compose up --build
```

| Dịch vụ | URL |
|---------|-----|
| Ứng dụng | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| MySQL (port ngoài) | localhost:3307 |

> **Lưu ý:** Cần sửa `database/config.php` cho khớp với biến môi trường trong `docker-compose.yml` (`host=db`).

---

## ⚙️ Cấu hình quan trọng

### `in/config.php`
- `SITE_NAME`, `SITE_URL`, `ASSET_VERSION`
- Timezone, session path
- Maintenance mode (bật/tắt toàn bộ front-end)
- Helper chung, VietQR helper
- Load `site_settings` từ DB vào session

### `database/config.php`
- Thông tin kết nối DB, class `Database` với PDO + UTF-8

### `.htaccess`
- Nén gzip, browser caching, encoding UTF-8, custom error pages

---

## 🗄 Cơ sở dữ liệu

### Các bảng chính

| Nhóm | Bảng |
|------|------|
| Sản phẩm | `sach`, `chude` |
| Người dùng | `users`, `addresses` |
| Đơn hàng | `donhang`, `chitietdonhang` |
| Giỏ hàng & Wishlist | `cart`, `wishlist` |
| Khuyến mãi | `vouchers`, `voucher_usage`, `discount_coupons`, `user_coupons`, `coupon_newauto` |
| Đánh giá | `book_reviews`, `shop_reviews`, `review_reactions` |
| Cài đặt | `site_settings`, `slider`, `popup_announcements`, `popup_offers` |
| Vận chuyển | `shipping_partners` |

### File SQL

| File | Mục đích |
|------|---------|
| `database/sql/shoptruyen_with_fk.sql` | Dump chính – import đầu tiên |
| `INSTALL_EMOJI_REACTIONS.sql` | Tạo bảng `review_reactions` – import thêm |

---

## 🔌 API & Route chính

### Front-end pages

| Route | Chức năng |
|-------|-----------|
| `/` | Trang chủ (slider, popup, bộ lọc) |
| `/pages/shop/products.php` | Danh sách sản phẩm |
| `/pages/shop/product-detail.php?id=` | Chi tiết sản phẩm |
| `/pages/shop/cart.php` | Giỏ hàng |
| `/pages/shop/checkout.php` | Thanh toán |
| `/pages/user/profile.php` | Hồ sơ tài khoản |
| `/pages/user/order_detail.php?id=` | Chi tiết đơn hàng |
| `/pages/user/wishlist.php` | Danh sách yêu thích |
| `/pages/info/shop-review.php` | Đánh giá shop |

### AJAX / JSON API

| Endpoint | Chức năng |
|----------|-----------|
| `/api/cart.php` | Thêm/xóa/cập nhật giỏ hàng |
| `/api/wishlist.php` | Toggle wishlist |
| `/api/voucher.php` | Áp dụng mã voucher |
| `/api/addresses.php` | CRUD địa chỉ giao hàng |
| `/api/review_reactions.php` | Emoji reaction cho review |
| `/api/sepay_webhook.php` | Nhận callback thanh toán SePay |
| `/api/upload_music.php` | Upload nhạc nền |

---

## 💳 Luồng thanh toán

### Đặt hàng
```
Giỏ hàng → Checkout → process_checkout.php
  → Tạo donhang + chitietdonhang
  → Trừ tồn kho, tăng SoLuongBan
  → Cập nhật usage voucher/coupon
  → Gửi email xác nhận
```

### Thanh toán online (VietQR + SePay)
```
User chọn "Chuyển khoản" → Hiển thị QR động (buildTransferCode)
  → User chuyển khoản
  → SePay gọi /api/sepay_webhook.php
  → Xác định order_id từ nội dung chuyển khoản
  → Cập nhật trạng thái: pending → confirmed
```

### Coupon chào mừng
```
Đăng ký → process_register.php
  → Đọc cấu hình từ bảng coupon_newauto
  → Tạo coupon cá nhân → gán vào user_coupons
  → Hiển thị thông báo mã vừa được tặng
```

---

## 👤 Phân quyền người dùng

| Vai trò | Quyền hạn |
|---------|-----------|
| **Guest** | Xem sản phẩm, giỏ hàng (session), wishlist (session) |
| **Customer** | Guest + đăng nhập, đặt hàng, lịch sử, đánh giá, quản lý địa chỉ |
| **Staff** | Customer + `/staff/`, cập nhật trạng thái đơn, gửi email |
| **Admin** | Tất cả + `/admin/`, quản lý toàn bộ hệ thống |

---

## 📝 Ghi chú & hạn chế

- `database/config.php` hard-code thông tin kết nối, chưa hỗ trợ `.env`
- `docker-compose.yml` sẵn có nhưng app chưa tự đọc biến môi trường DB
- Bảng `review_reactions` cần import riêng bằng `INSTALL_EMOJI_REACTIONS.sql`
- Bảng `coupon_newauto` không có script tạo đầy đủ trong repo

---

## 🔧 Lệnh hữu ích

```bash
# Backup database
mysqldump -u root -p shoptruyen > backup.sql

# Import dump chính
mysql -u root -p shoptruyen < database/sql/shoptruyen_with_fk.sql

# Import emoji reactions
mysql -u root -p shoptruyen < INSTALL_EMOJI_REACTIONS.sql
```

**Tắt maintenance mode khẩn cấp:** Truy cập `/emergency_off.php`

---

## 📚 Tài liệu bổ sung

| File | Nội dung |
|------|---------|
| [`CHANGELOG.md`](CHANGELOG.md) | Lịch sử cập nhật & lưu ý deploy |
| [`HUONG_DAN_DEPLOY_123HOST.md`](HUONG_DAN_DEPLOY_123HOST.md) | Hướng dẫn deploy lên shared hosting 123HOST |
| [`WELCOME_COUPON_README.md`](WELCOME_COUPON_README.md) | Tài liệu hệ thống coupon chào mừng |
| [`docx/DATABASE_SCHEMA.md`](docx/DATABASE_SCHEMA.md) | Schema đầy đủ các bảng |
| [`docx/OPTIMIZATION_GUIDE.md`](docx/OPTIMIZATION_GUIDE.md) | Hướng dẫn tối ưu hiệu suất |
| [`database/README.md`](database/README.md) | Hướng dẫn thao tác DB |

---

<div align="center">

Made with ❤️ by **EmBeHocCode**

</div>

