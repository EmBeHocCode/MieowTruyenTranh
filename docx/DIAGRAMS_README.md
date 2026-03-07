# 📊 SƠ ĐỒ ERD VÀ USE CASE DIAGRAM

## 🎯 Tổng Quan

Tài liệu này tổng hợp các sơ đồ quan trọng cho dự án **MieowShop - Comic Book Store**.

---

## 📐 1. ERD (Entity Relationship Diagram)

### 📁 Files ERD

#### erd-diagram.puml (PlantUML)
**File:** [erd-diagram.puml](erd-diagram.puml)

**Mô tả:** Sơ đồ ERD đầy đủ với 19 entities và 17 relationships

**Cách xem:**
1. Cài extension PlantUML trong VS Code
2. Hoặc paste vào: https://www.plantuml.com/plantuml/uml/
3. Click Preview để xem diagram

**Nội dung:**
- ✅ 19 tables với đầy đủ fields
- ✅ 17 foreign key relationships
- ✅ Primary keys, Foreign keys, Unique constraints
- ✅ Data types chi tiết
- ✅ ON DELETE behaviors (CASCADE, RESTRICT, SET NULL)
- ✅ Notes giải thích

#### erd-diagram.mmd (Mermaid)
**File:** [erd-diagram.mmd](erd-diagram.mmd)

**Mô tả:** Sơ đồ ERD format Mermaid (markdown-friendly)

**Cách xem:**
1. Paste vào: https://mermaid.live
2. Hoặc view trong GitHub/GitLab
3. Hoặc extension Mermaid trong VS Code

**Ưu điểm:**
- Compatible với Markdown
- Hiển thị tốt trên GitHub
- Syntax đơn giản hơn PlantUML

### 📊 Database Structure Summary

#### Core Entities (5 tables)
```
1. users          - Người dùng (customers, staff, admin)
2. addresses      - Địa chỉ giao hàng
3. chude          - Danh mục sách
4. sach           - Sách (products)
5. book_reviews   - Đánh giá sách
```

#### Shopping Entities (2 tables)
```
6. cart           - Giỏ hàng
7. wishlist       - Danh sách yêu thích
```

#### Order Entities (2 tables)
```
8. donhang           - Đơn hàng
9. chitietdonhang    - Chi tiết đơn hàng
```

#### Discount Entities (4 tables)
```
10. discount_coupons  - Phiếu giảm giá
11. user_coupons      - Phiếu của user
12. vouchers          - Mã giảm giá
13. voucher_usage     - Lịch sử dùng voucher
```

#### System Entities (6 tables)
```
14. popup_announcements  - Thông báo popup
15. popup_offers         - Ưu đãi popup
16. site_settings        - Cài đặt hệ thống
17. shipping_partners    - Đối tác vận chuyển
18. slider               - Banner slider
19. shop_reviews         - Đánh giá shop
```

### 🔗 Key Relationships

#### Users Hub (7 relationships)
```
users → addresses (1:N) CASCADE
users → book_reviews (1:N) CASCADE
users → cart (1:N) CASCADE
users → wishlist (1:N) CASCADE
users → donhang (1:N) RESTRICT
users → user_coupons (1:N) CASCADE
users → voucher_usage (1:N) CASCADE
```

#### Products Hub (5 relationships)
```
chude → sach (1:N) SET NULL
sach → book_reviews (1:N) CASCADE
sach → cart (1:N) CASCADE
sach → wishlist (1:N) CASCADE
sach → chitietdonhang (1:N) RESTRICT
```

#### Orders Hub (5 relationships)
```
users → donhang (1:N) RESTRICT
donhang → chitietdonhang (1:N) CASCADE
donhang → user_coupons (1:N) SET NULL
donhang → voucher_usage (1:N) RESTRICT
chitietdonhang → sach (N:1) RESTRICT
```

---

## 🎭 2. USE CASE DIAGRAM

### 📁 Files Use Case

#### usecase-complete.puml (PlantUML - Recommended)
**File:** [usecase-complete.puml](usecase-complete.puml)

**Mô tả:** Use case diagram đầy đủ và cập nhật

**Cách xem:**
1. PlantUML extension hoặc https://www.plantuml.com/plantuml/uml/
2. Diagram tự động phân màu theo actor
3. Relationships rõ ràng

**Nội dung:**
- ✅ 4 Actors: Guest, Customer, Staff, Admin
- ✅ 1 External System: Email System
- ✅ 175+ use cases
- ✅ Actor inheritance (Customer extends Guest, etc.)
- ✅ Use case dependencies (include, extends)
- ✅ Phân nhóm theo chức năng với icons

### 👥 Actors

#### 1. Guest (Khách)
**Quyền hạn:** Xem thông tin, tìm kiếm, đăng ký

**Use cases:**
- Xem trang chủ, danh sách sách, chi tiết
- Tìm kiếm, lọc, sắp xếp sản phẩm
- Xem khuyến mãi, deals
- Xem thông tin shop (giới thiệu, liên hệ, chính sách)
- Gửi liên hệ
- Xem đánh giá sách và shop
- Đăng ký tài khoản
- Đăng nhập
- Quên mật khẩu

**Tổng:** ~20 use cases

#### 2. Customer (Khách hàng) - extends Guest
**Quyền hạn:** Tất cả quyền Guest + Mua hàng + Quản lý tài khoản

**Use cases:**
- **Tài khoản:** Xem/sửa profile, đổi mật khẩu, upload avatar, đăng xuất
- **Địa chỉ:** Thêm/sửa/xóa địa chỉ, đặt mặc định
- **Giỏ hàng:** Thêm/xem/sửa/xóa giỏ hàng
- **Wishlist:** Thêm/xem/xóa wishlist, chuyển sang giỏ
- **Đặt hàng:** Chọn địa chỉ, thanh toán, áp dụng voucher/coupon
- **Đơn hàng:** Xem lịch sử, chi tiết, hủy đơn, theo dõi
- **Đánh giá:** Viết/sửa/xóa review, vote helpful
- **Phiếu:** Xem và sử dụng phiếu giảm giá

**Tổng:** ~40 use cases (+ 20 từ Guest = 60)

#### 3. Staff (Nhân viên) - extends Customer
**Quyền hạn:** Tất cả quyền Customer + Quản lý đơn hàng

**Use cases:**
- Xem danh sách đơn hàng
- Xác nhận đơn hàng
- Cập nhật trạng thái đơn
- Hủy đơn hàng

**Tổng:** ~4 use cases (+ 60 từ Customer = 64)

#### 4. Admin (Quản trị viên) - extends Staff
**Quyền hạn:** Full access - Quản lý toàn bộ hệ thống

**Use cases:**
- **Sách:** Thêm/sửa/xóa, upload ảnh, quản lý kho
- **Danh mục:** CRUD danh mục, sắp xếp thứ tự
- **Users:** Xem/sửa/xóa users, khóa tài khoản, đổi role
- **Coupons:** CRUD coupons, phân phối, xem lịch sử
- **Vouchers:** CRUD vouchers, xem lịch sử
- **Hệ thống:** Cấu hình site, slider, popup, shipping, thống kê

**Tổng:** ~35 use cases (+ 64 từ Staff = 99)

#### 5. Email System (External)
**Chức năng:** Gửi email tự động

**Use cases:**
- Gửi email đăng ký
- Gửi email reset password
- Gửi email xác nhận đơn hàng
- Gửi email thông báo

**Tổng:** 4 use cases

### 📦 Use Case Packages (Groups)

```
👁 Xem Sản Phẩm (7)
ℹ️ Thông Tin (5)
⭐ Đánh Giá & Review (2)
🔐 Xác Thực (5)
👤 Quản Lý Tài Khoản (9)
🛒 Giỏ Hàng (5)
❤️ Wishlist (4)
📝 Đặt Hàng (8)
📦 Quản Lý Đơn Hàng (4)
⭐ Đánh Giá Sản Phẩm (4)
🎫 Phiếu Giảm Giá (2)
📋 Quản Lý Đơn Hàng Staff (4)
📚 Quản Lý Sách (6)
📂 Quản Lý Danh Mục (5)
👥 Quản Lý Users (6)
🎟️ Quản Lý Coupons (6)
🎫 Quản Lý Vouchers (5)
⚙️ Quản Lý Hệ Thống (6)
📧 Email System (4)
```

**Total:** ~99 unique use cases

---

## 🛠️ Cách Sử Dụng

### PlantUML (Recommended)

#### Trong VS Code:
```bash
1. Cài extension: "PlantUML" by jebbs
2. Mở file .puml
3. Press Alt+D để preview
```

#### Online:
```bash
1. Vào: https://www.plantuml.com/plantuml/uml/
2. Paste nội dung file .puml
3. Click "Submit"
```

#### Export PNG/SVG:
```bash
1. Trong VS Code: Ctrl+Shift+P → "PlantUML: Export Current Diagram"
2. Chọn format: PNG, SVG, PDF
3. Hoặc online: Click "PNG" / "SVG" button
```

### Mermaid

#### Online:
```bash
1. Vào: https://mermaid.live
2. Paste nội dung file .mmd
3. Auto-render diagram
4. Click "PNG" / "SVG" để download
```

#### Trong Markdown:
````markdown
```mermaid
(paste nội dung từ .mmd file)
```
````

#### VS Code:
```bash
1. Cài extension: "Markdown Preview Mermaid Support"
2. Preview markdown file với diagram
```

---

## 📤 Export Diagrams

### Export ERD

```bash
# PlantUML
1. Mở erd-diagram.puml
2. Alt+D để preview
3. Ctrl+Shift+P → "PlantUML: Export Current Diagram"
4. Chọn PNG (cho PowerPoint) hoặc SVG (cho web)
5. Save as: "MieowShop_ERD.png"

# Mermaid
1. Vào mermaid.live
2. Paste erd-diagram.mmd
3. Click "PNG" button
4. Save as: "MieowShop_ERD_Mermaid.png"
```

### Export Use Case

```bash
# PlantUML
1. Mở usecase-complete.puml
2. Export tương tự ERD
3. Save as: "MieowShop_UseCase.png"

# Gợi ý: Export ở resolution cao (300 DPI) cho báo cáo
```

---

## 📊 So Sánh Format

| Feature | PlantUML | Mermaid |
|---------|----------|---------|
| **Syntax** | Phức tạp hơn | Đơn giản |
| **Tùy biến** | Cao | Trung bình |
| **Màu sắc** | Đầy đủ | Hạn chế |
| **Export quality** | Cao | Trung bình |
| **GitHub support** | Không | Có |
| **VS Code preview** | Cần extension | Cần extension |
| **Online tools** | plantuml.com | mermaid.live |

**Khuyến nghị:**
- **PlantUML** cho báo cáo chính thức (chất lượng cao, màu sắc đẹp)
- **Mermaid** cho documentation trên GitHub/GitLab

---

## 📚 Tài Liệu Liên Quan

**Database:**
- [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md) - Tài liệu schema chi tiết
- [DESIGNER_GUIDE.md](DESIGNER_GUIDE.md) - Hướng dẫn phpMyAdmin Designer
- [clean_foreign_keys.sql](../database/sql/clean_foreign_keys.sql) - SQL script FK

**Use Cases:**
- [DANH_GIA_DU_AN.md](DANH_GIA_DU_AN.md) - Đánh giá dự án
- [NOI_DUNG_TRINH_BAY_PPTX.md](NOI_DUNG_TRINH_BAY_PPTX.md) - Nội dung trình bày

---

## 🎯 Checklist

### ERD
- [x] PlantUML version created
- [x] Mermaid version created
- [x] All 19 tables included
- [x] All 17 relationships mapped
- [x] FK constraints documented
- [x] Data types specified
- [ ] Export PNG (high resolution)
- [ ] Export SVG
- [ ] Include in presentation

### Use Case
- [x] PlantUML complete version
- [x] 4 actors defined
- [x] Actor inheritance
- [x] ~99 use cases
- [x] Grouped by function
- [x] Dependencies (include/extends)
- [ ] Export PNG
- [ ] Include in presentation

---

## 📝 Notes

### ERD Best Practices
- ✅ Primary keys là BOLD + UNDERLINE
- ✅ Foreign keys là ITALIC
- ✅ Unique constraints là GREEN
- ✅ Cardinality rõ ràng (1:1, 1:N, N:N)
- ✅ ON DELETE behaviors documented

### Use Case Best Practices
- ✅ Actor hierarchy (inheritance)
- ✅ System boundary rõ ràng
- ✅ Grouping logical
- ✅ Include/Extends relationships
- ✅ External systems separated
- ✅ Color coding theo actor

---

**Created:** December 25, 2025  
**Project:** MieowShop Comic Book Store  
**Version:** 1.0
