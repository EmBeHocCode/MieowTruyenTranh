# 🎁 Hệ thống Mã Giảm Giá Chào Mừng Tự Động

## Tính năng

Hệ thống tự động tạo mã giảm giá riêng biệt cho mỗi người dùng mới đăng ký tài khoản.

### Đặc điểm:
- ✅ Tự động sinh mã coupon duy nhất cho mỗi tài khoản mới
- ✅ Mã coupon được cá nhân hóa (VD: WELCOMEJOHN-ABC123)
- ✅ Có thể cấu hình giá trị giảm giá, thời hạn, điều kiện tối thiểu
- ✅ Thông báo trực quan khi đăng ký thành công
- ✅ Trang admin để quản lý và xem thống kê
- ✅ Tích hợp sẵn vào quy trình đăng ký

---

## Cài đặt

### Bước 1: Tạo bảng settings trong database

Chạy file SQL sau:

\`\`\`bash
mysql -u root -p your_database < database/sql/create_settings_table.sql
\`\`\`

Hoặc import trực tiếp trong phpMyAdmin/MySQL:

\`\`\`sql
-- File: database/sql/create_settings_table.sql
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('welcome_coupon_enabled', '1'),
('welcome_coupon_discount_type', 'percentage'),
('welcome_coupon_discount_value', '10'),
('welcome_coupon_min_order', '100000'),
('welcome_coupon_validity_days', '30'),
('welcome_coupon_type', 'product')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;
\`\`\`

### Bước 2: Xác nhận các bảng cần thiết đã có

Đảm bảo các bảng sau đã tồn tại:
- ✅ `discount_coupons` - Lưu thông tin phiếu giảm giá
- ✅ `user_coupons` - Liên kết phiếu giảm giá với người dùng
- ✅ `settings` - Lưu cấu hình hệ thống (mới tạo ở bước 1)

Nếu chưa có, chạy:
\`\`\`bash
mysql -u root -p your_database < database/sql/create_discount_coupons_tables.sql
\`\`\`

### Bước 3: Kiểm tra files đã được tạo

Các file sau đã được tạo/cập nhật:

#### Files mới:
- 📄 \`in/coupon_functions.php\` - Các function xử lý coupon
- 📄 \`admin/welcome_coupon_settings.php\` - Trang admin quản lý
- 📄 \`database/sql/create_settings_table.sql\` - SQL tạo bảng settings

#### Files đã cập nhật:
- 📝 \`auth/process_register.php\` - Thêm logic tạo coupon khi đăng ký
- 📝 \`auth/register.php\` - Cập nhật UI hiển thị thông tin coupon

---

## Cấu hình

### 1. Truy cập trang cài đặt Admin

Đăng nhập với tài khoản admin và truy cập:

\`\`\`
http://your-domain.com/admin/welcome_coupon_settings.php
\`\`\`

### 2. Cấu hình các thông số

| Thông số | Mô tả | Mặc định |
|----------|-------|----------|
| **Bật/Tắt** | Tự động tạo coupon cho user mới | Bật |
| **Loại phiếu** | product (giảm giá SP) / shipping (giảm phí ship) | product |
| **Loại giảm giá** | percentage (%) / fixed (số tiền) | percentage |
| **Giá trị giảm** | 10 = 10% hoặc 10,000 VND | 10 |
| **Đơn hàng tối thiểu** | Giá trị đơn tối thiểu để dùng coupon | 100,000 VND |
| **Thời hạn** | Số ngày có hiệu lực từ khi đăng ký | 30 ngày |

### 3. Ví dụ cấu hình

#### Cấu hình 1: Giảm 10% cho đơn từ 100k
\`\`\`
- Loại phiếu: Giảm giá sản phẩm
- Loại giảm: Phần trăm (%)
- Giá trị: 10
- Đơn tối thiểu: 100,000
- Thời hạn: 30 ngày
\`\`\`

#### Cấu hình 2: Giảm 50,000đ cho đơn từ 200k
\`\`\`
- Loại phiếu: Giảm giá sản phẩm
- Loại giảm: Số tiền cố định
- Giá trị: 50000
- Đơn tối thiểu: 200,000
- Thời hạn: 15 ngày
\`\`\```

#### Cấu hình 3: Freeship cho đơn từ 150k
\`\`\`
- Loại phiếu: Giảm phí vận chuyển
- Loại giảm: Phần trăm (%)
- Giá trị: 100
- Đơn tối thiểu: 150,000
- Thời hạn: 30 ngày
\`\`\`

---

## Cách sử dụng

### Cho người dùng:

1. **Đăng ký tài khoản mới** tại: \`/auth/register.php\`
2. Sau khi đăng ký thành công, hệ thống sẽ:
   - ✅ Tự động tạo mã coupon riêng
   - ✅ Hiển thị mã coupon trên popup
   - ✅ Gửi email thông báo (nếu cấu hình email)
3. **Đăng nhập** và sử dụng mã coupon khi mua hàng

### Cho admin:

1. Truy cập \`/admin/welcome_coupon_settings.php\`
2. Xem thống kê:
   - Tổng khách hàng
   - Số người đã nhận mã
   - Số mã chưa sử dụng/đã sử dụng
   - Tổng giá trị giảm giá đã áp dụng
3. Xem danh sách mã coupon gần đây
4. Chỉnh sửa cấu hình theo nhu cầu

---

## Kiểm tra hoạt động

### Test 1: Đăng ký tài khoản mới

1. Mở \`/auth/register.php\`
2. Điền form đăng ký
3. Submit form
4. **Kỳ vọng**: 
   - Popup hiển thị mã coupon (VD: WELCOMEJOHN-ABC123)
   - Thông tin giảm giá, điều kiện, thời hạn

### Test 2: Kiểm tra trong database

\`\`\`sql
-- Xem coupon vừa tạo
SELECT dc.*, uc.user_id, uc.status 
FROM discount_coupons dc
JOIN user_coupons uc ON dc.id = uc.coupon_id
WHERE dc.title LIKE 'WELCOME%'
ORDER BY dc.created_at DESC
LIMIT 5;
\`\`\`

### Test 3: Kiểm tra trong admin

1. Đăng nhập admin
2. Truy cập \`/admin/welcome_coupon_settings.php\`
3. **Kỳ vọng**:
   - Thống kê cập nhật
   - Mã coupon mới xuất hiện trong bảng

---

## API Functions

### Các function chính trong \`in/coupon_functions.php\`:

#### 1. \`createWelcomeCoupon($conn, $userId, $settings)\`
Tạo mã coupon chào mừng cơ bản

**Parameters:**
- \`$conn\` - PDO connection
- \`$userId\` - ID người dùng
- \`$settings\` - Array cấu hình (optional)

**Returns:**
\`\`\`php
[
    'success' => true/false,
    'coupon_code' => 'WELCOME-ABC123',
    'coupon_id' => 123,
    'discount_message' => '10%',
    'min_order' => '100,000',
    'validity_days' => 30,
    'message' => 'Success message'
]
\`\`\`

#### 2. \`createPersonalizedWelcomeCoupon($conn, $userId, $username, $settings)\`
Tạo mã coupon có tên user

**Example:**
\`\`\`php
$result = createPersonalizedWelcomeCoupon($conn, 15, 'john_doe', [
    'discount_type' => 'percentage',
    'discount_value' => 15,
    'validity_days' => 60
]);
// Returns: WELCOMEJOHN-XYZ789
\`\`\`

#### 3. \`getWelcomeCouponSettings($conn)\`
Lấy cấu hình từ database

#### 4. \`userHasWelcomeCoupon($conn, $userId)\`
Kiểm tra user đã có coupon chào mừng chưa

---

## Tùy chỉnh

### 1. Thay đổi định dạng mã coupon

Edit trong \`in/coupon_functions.php\`:

\`\`\`php
// Thay đổi prefix
$prefix = 'WELCOME' . strtoupper(substr($username, 0, 5));

// Thay đổi độ dài
$couponCode = generateUniqueCouponCode($conn, $prefix, 8); // 8 ký tự
\`\`\`

### 2. Thay đổi UI popup

Edit trong \`auth/register.php\` > function \`showCouponModal()\`

### 3. Thêm gửi email với mã coupon

Trong \`auth/process_register.php\`, thêm sau dòng \`sendWelcomeEmail()\`:

\`\`\`php
if ($couponResult && $couponResult['success']) {
    // Gửi email riêng về coupon
    sendCouponEmail($email, $username, $couponResult);
}
\`\`\`

---

## Troubleshooting

### Lỗi: Bảng settings không tồn tại
**Giải pháp**: Chạy lại file \`database/sql/create_settings_table.sql\`

### Lỗi: Mã coupon không được tạo
**Kiểm tra**:
1. Cấu hình có bật không? (admin settings)
2. Log lỗi trong \`error_log\`
3. Quyền database có đầy đủ không?

### Lỗi: Không hiển thị popup
**Kiểm tra**:
1. Browser console có lỗi JS không?
2. Response từ API có đúng format không?
3. Popup có bị ad-blocker chặn không?

### Mã coupon bị trùng
**Nguyên nhân**: Rất hiếm, do collision trong random
**Giải pháp**: Hệ thống tự động retry, nhưng có thể tăng độ dài mã

---

## Bảo mật

- ✅ Mã coupon được generate ngẫu nhiên
- ✅ Kiểm tra unique trong database
- ✅ Mỗi user chỉ nhận 1 coupon chào mừng
- ✅ Có thời hạn sử dụng
- ✅ Chỉ dùng được 1 lần

---

## Liên hệ & Hỗ trợ

Nếu có vấn đề, vui lòng kiểm tra:
1. File log: \`error_log\` hoặc PHP error log
2. Database structure đã đúng chưa
3. File permissions có đủ không

---

**Chúc bạn sử dụng hệ thống thành công! 🎉**
