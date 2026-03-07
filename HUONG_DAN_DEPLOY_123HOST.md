# 🚀 HƯỚNG DẪN DEPLOY LÊN 123HOST

## Thông tin bạn cần chuẩn bị:
✅ Hosting: free02.123host.vn  
✅ Domain: mieowsp.site
✅ Đường dẫn upload: `/domains/mieowsp.site/public_html/`

---

## BƯỚC 1: LẤY THÔNG TIN DATABASE 🔑

1. Vào Control Panel của 123Host
2. Tìm mục **MySQL Databases** hoặc **Database**
3. Tạo database mới (nếu chưa có)
4. Ghi lại thông tin:
   ```
   Database Name: _____________
   Database User: _____________
   Database Password: _________
   MySQL Host: localhost (hoặc 127.0.0.1)
   ```

---

## BƯỚC 2: UPLOAD FILES 📤

### Cách 1: Dùng File Manager (Bạn đang dùng)

1. **Xóa file `index.html` cũ** trong `public_html`
2. **Upload tất cả files/folders** từ project `MieowTruyenTranh`:
   
   **Files cần upload:**
   - ✅ index.php
   - ✅ clear_cart.php
   - ✅ database_export.sql (để import sau)
   
   **Folders cần upload:**
   - ✅ admin/
   - ✅ api/
   - ✅ assets/
   - ✅ auth/
   - ✅ database/
   - ✅ errors/
   - ✅ in/
   - ✅ pages/
   - ✅ PHPMailer/
   - ✅ staff/
   - ✅ storage/
   - ✅ test/ (optional)

   **LƯU Ý:** 
   - KHÔNG upload folder `docx/`, `backup/`, `docker/`
   - KHÔNG upload file `.git`, `docker-compose.yml`, `Dockerfile`

### Cách 2: Dùng FTP (Nhanh hơn)

1. Tải FileZilla: https://filezilla-project.org/
2. Connect với thông tin FTP từ 123Host
3. Upload toàn bộ vào folder `public_html`

---

## BƯỚC 3: IMPORT DATABASE 💾

1. Vào Control Panel → **phpMyAdmin**
2. Chọn database bạn đã tạo (bên trái)
3. Click tab **Import** (Nhập)
4. Click **Choose File** → Chọn file `database_export.sql`
5. Scroll xuống dưới → Click **Go** (Thực thi)
6. Chờ đợi → Thông báo "Import has been successfully finished"

---

## BƯỚC 4: CẤU HÌNH DATABASE ⚙️

**Sau khi upload xong**, bạn cần sửa 2 files:

### File 1: `database/config.php`

Dùng File Manager mở file `/public_html/database/config.php` và sửa:

```php
<?php
// Database Configuration - 123HOST PRODUCTION
define('DB_HOST', 'localhost');  // Hoặc IP từ 123Host
define('DB_USER', 'TEN_USER_CUA_BAN');  // ← Thay bằng MySQL username
define('DB_PASS', 'MAT_KHAU_CUA_BAN');  // ← Thay bằng MySQL password
define('DB_NAME', 'TEN_DATABASE_CUA_BAN');  // ← Thay bằng database name

// Phần còn lại GIỮ NGUYÊN
```

### File 2: `in/config.php`

Mở file `/public_html/in/config.php` và sửa:

```php
<?php
// Site Configuration - 123HOST PRODUCTION
define('SITE_URL', 'http://mieowsp.site/');  // ← Domain của bạn
define('SITE_NAME', 'MieowTruyenTranh');
define('ADMIN_EMAIL', 'admin@mieowsp.site');

// Phần còn lại GIỮ NGUYÊN
```

---

## BƯỚC 5: SET PERMISSIONS (CHMOD) 🔐

Dùng File Manager, click chuột phải vào các folder sau → **Change Permissions** → Set **755**:

- ✅ `/storage`
- ✅ `/storage/sessions`
- ✅ `/assets/images`
- ✅ `/assets/images/books`
- ✅ `/assets/images/avatars`

---

## BƯỚC 6: TEST WEBSITE 🧪

1. Truy cập: `http://mieowsp.site`
2. Test trang chủ
3. Test đăng nhập: `http://mieowsp.site/auth/login.php`
4. Test admin: `http://mieowsp.site/admin/`

### Tài khoản test (nếu có trong database):
```
Admin: admin@example.com / password123
User: user@example.com / password123
```

---

## ⚠️ TROUBLESHOOTING (Xử lý lỗi)

### Lỗi 403 Forbidden
- Kiểm tra file `index.php` có tồn tại không
- Kiểm tra permissions của folder

### Lỗi 500 Internal Server Error
- Kiểm tra file `database/config.php` có đúng thông tin không
- Bật error reporting: thêm vào đầu `index.php`:
  ```php
  <?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ?>
  ```

### Lỗi Database Connection
- Kiểm tra lại DB_HOST, DB_USER, DB_PASS, DB_NAME
- Thử đổi `localhost` thành `127.0.0.1` hoặc ngược lại
- Đảm bảo user có quyền truy cập database

### Không gửi được email
- 123Host có thể chặn PHPMailer
- Dùng SMTP service: Gmail SMTP, SendGrid, Mailgun

---

## 📞 HỖ TRỢ

**Nếu bạn cần hỗ trợ thêm, hãy cho tôi biết:**
1. Thông tin database từ 123Host
2. Lỗi cụ thể bạn gặp phải (screenshot)
3. Bạn đang ở bước nào

**Tôi có thể giúp bạn:**
- Tạo file config đúng với thông tin database của bạn
- Debug lỗi cụ thể
- Hướng dẫn chi tiết từng bước

---

✅ **Checklist hoàn thành:**
- [ ] Lấy thông tin database
- [ ] Upload tất cả files lên `public_html`
- [ ] Import database
- [ ] Sửa `database/config.php`
- [ ] Sửa `in/config.php`
- [ ] Set permissions cho folders
- [ ] Test website

Chúc bạn deploy thành công! 🎉
