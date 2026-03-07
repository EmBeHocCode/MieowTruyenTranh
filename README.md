# MieowTruyenTranh

MieowTruyenTranh la mot ung dung web PHP thuần cho cua hang truyen tranh, ket hop catalog san pham, gio hang, dat hang, quan ly tai khoan, wishlist, danh gia, voucher/coupon, dashboard admin/staff va mot so tinh nang van hanh nhu maintenance mode, popup thong bao, slider trang chu, VietQR va webhook SePay.

README nay chi mo ta codebase `MieowTruyenTranh` hien dang o thu muc goc. Cac ma nguon tach rieng khac khong nam trong pham vi tai lieu nay.

## 1. Tong quan nhanh

- Entry point chinh: `index.php`
- Kieu ung dung: PHP + MySQL + session + render server-side, co them mot so API JSON nho cho AJAX
- Giao dien: HTML/CSS/JS thuan, Bootstrap tuy bien, Font Awesome, Chart.js
- DB chinh: MySQL/MariaDB
- Thu muc van hanh quan trong:
  - `in/`: config, layout, helper, component
  - `pages/`: cac trang front-end
  - `api/`: endpoint AJAX/JSON
  - `admin/`: khu quan tri
  - `staff/`: khu nhan vien xu ly don
  - `database/`: config DB, dump SQL, tai lieu schema
  - `assets/`: CSS, JS, anh sach, avatar, emoji, music, sound
  - `storage/`: session va log loi

## 2. Tinh nang chinh

### Khach truy cap / mua hang

- Xem trang chu voi:
  - popup thong bao va popup uu dai lay tu DB
  - hero slider lay tu bang `slider`
  - menu danh muc lay tu bang `chude`
  - bo loc `trending`, `new`, `featured`, `sale`
  - tim kiem theo `q`
- Xem danh sach san pham, chi tiet san pham, san pham lien quan
- Them vao gio hang bang session
- Mua hang va checkout
- Ap dung voucher don hang (`vouchers`)
- Ap dung coupon ca nhan cho sach / phi ship (`discount_coupons`, `user_coupons`)
- Theo doi don hang da dat
- Thanh toan COD hoac chuyen khoan qua VietQR
- Xac nhan don online qua webhook SePay
- Wishlist:
  - guest: luu trong session
  - user dang nhap: luu DB bang `wishlist`

### Tai khoan nguoi dung

- Dang ky, dang nhap, logout, quen mat khau, reset mat khau
- Remember me bang cookie
- Ho so tai khoan:
  - cap nhat thong tin
  - doi mat khau
  - upload avatar
  - quan ly dia chi giao hang
  - xem thong ke don hang
  - xem coupon da duoc cap
- Email:
  - email chao mung
  - email reset mat khau
  - email xac nhan don hang
  - email cap nhat trang thai don hang

### Danh gia va tuong tac

- Danh gia sach theo sao + noi dung
- Loc/sap xep review theo rating, moi nhat, huu ich
- Vote huu ich cho review
- Emoji reaction cho review sach qua `review_reactions`
- Danh gia shop rieng (`shop_reviews`)
- Xoa review voi phan quyen phu hop:
  - admin/staff: xoa duoc tat ca
  - customer: chi xoa review cua chinh minh

### Admin

- Dashboard thong ke:
  - tong sach, tong don, tong user, doanh thu
  - don hom nay, don cho xu ly
  - ton kho thap, het hang
  - top san pham ban chay
  - bieu do doanh thu va trang thai don
- Quan ly sach
- Quan ly nguoi dung
- Quan ly don hang
- Quan ly voucher don hang
- Quan ly phiếu giam gia ca nhan
- Quan ly email gui cho khach
- Quan ly doi tac van chuyen
- Quan ly nhac / playlist upload vao `assets/music`
- Quan ly setting website
- Quan ly coupon chao mung thanh vien moi

### Staff

- Dashboard gon cho xu ly van hanh don hang
- Danh sach don + cap nhat trang thai
- Gui email ho tro khach

## 3. Kien truc thu muc

```text
MieowTruyenTranh/
|-- index.php
|-- admin/
|-- api/
|-- assets/
|   |-- css/
|   |-- images/
|   |-- js/
|   |-- music/
|   `-- sound/
|-- auth/
|-- database/
|   |-- config.php
|   |-- README.md
|   `-- sql/
|-- docx/
|-- errors/
|-- in/
|   |-- components/
|   |-- models/
|   |-- config.php
|   |-- cart_functions.php
|   |-- coupon_functions.php
|   |-- email_functions.php
|   |-- header.php
|   `-- music_helpers.php
|-- pages/
|   |-- info/
|   |-- shop/
|   `-- user/
|-- staff/
|-- storage/
|   `-- sessions/
|-- test/
|-- Dockerfile
|-- docker-compose.yml
|-- emergency_off.php
`-- INSTALL_EMOJI_REACTIONS.sql
```

## 4. Stack ky thuat

- PHP server-side render
- PDO MySQL
- Session file-based (`storage/sessions`)
- PHPMailer (`PHPMailer/`)
- Chart.js cho dashboard
- VietQR image API de tao QR chuyen khoan
- Apache `.htaccess`:
  - gzip
  - browser caching
  - custom error pages
- Dockerfile + `docker-compose.yml` co san, nhung can luu y cau hinh DB hien tai van dang doc truc tiep tu `database/config.php`

## 5. Cac route/chuc nang quan trong

### Front-end

- `/` -> trang chu, bo loc, slider, popup
- `/pages/shop/products.php` -> danh sach san pham
- `/pages/shop/product-detail.php?id=...` -> chi tiet san pham
- `/pages/shop/cart.php` -> gio hang
- `/pages/shop/checkout.php` -> checkout
- `/pages/shop/process_checkout.php` -> tao don
- `/pages/user/profile.php` -> trang tai khoan
- `/pages/user/order_detail.php?id=...` -> chi tiet don
- `/pages/user/wishlist.php` -> danh sach yeu thich
- `/pages/info/shop-review.php` -> danh gia shop
- `/pages/info/contact.php` -> lien he
- `/pages/info/terms.php` va `/pages/info/privacy.php` -> dieu khoan/chinh sach

### Auth

- `/auth/process_login.php`
- `/auth/process_register.php`
- `/auth/process_forgot_password.php`
- `/auth/reset_password.php`

### API/AJAX

- `/api/cart.php`
- `/api/wishlist.php`
- `/api/voucher.php`
- `/api/addresses.php`
- `/api/update_profile.php`
- `/api/get_orders.php`
- `/api/review_reactions.php`
- `/api/delete_book_review.php`
- `/api/sepay_webhook.php`
- `/api/create_playlist.php`
- `/api/upload_music.php`
- `/api/get_music_files.php`
- `/api/delete_music.php`
- `/api/delete_playlist.php`

### Backoffice

- `/admin/`
- `/admin/books.php`
- `/admin/users.php`
- `/admin/orders.php`
- `/admin/vouchers.php`
- `/admin/discount_coupons.php`
- `/admin/shipping_partners.php`
- `/admin/welcome_coupon_settings.php`
- `/admin/music_manager.php`
- `/admin/settings.php`
- `/staff/`
- `/staff/orders.php`
- `/staff/send_email.php`

## 6. Co so du lieu

### Dump chinh

File nen dung de khoi tao nhanh:

- `database/sql/shoptruyen_with_fk.sql`

Theo `database/README.md`, dump nay bao gom cac bang nghiep vu chinh:

- `users`
- `sach`
- `chude`
- `donhang`
- `chitietdonhang`
- `wishlist`
- `cart`
- `addresses`
- `book_reviews`
- `shop_reviews`
- `vouchers`
- `voucher_usage`
- `discount_coupons`
- `user_coupons`
- `site_settings`
- `shipping_partners`
- `slider`
- `popup_announcements`
- `popup_offers`

### SQL bo sung can de y

Code hien tai con goi toi mot so bang/phu tro ngoai dump chinh:

- `review_reactions`
  - duoc dung boi `api/review_reactions.php`
  - tao bang bang file `INSTALL_EMOJI_REACTIONS.sql`
- `coupon_newauto`
  - duoc dung boi `admin/welcome_coupon_settings.php` va `in/coupon_functions.php`
  - khong thay script tao bang ro rang trong dump chinh
  - neu muon dung coupon chao mung tu dong, ban can tao bang nay voi it nhat cac cot:
    - `is_enabled`
    - `coupon_type`
    - `discount_type`
    - `discount_value`
    - `min_order_value`
    - `validity_days`
    - `updated_at`

### Thu muc tai lieu DB

Xem them trong:

- `database/README.md`
- `docx/DATABASE_SCHEMA.md`
- `docx/MIGRATION_COMPLETE.md`
- `docx/OPTIMIZATION_GUIDE.md`

## 7. Cai dat tren localhost voi XAMPP

### Yeu cau toi thieu

- Apache
- PHP co cac extension:
  - `pdo_mysql`
  - `mbstring`
  - `fileinfo`
  - `gd`
- MySQL/MariaDB

### Cac buoc

1. Dat source vao:

   ```text
   C:\xampp\htdocs\MieowTruyenTranh
   ```

2. Tao database moi, vi du:

   ```sql
   CREATE DATABASE shoptruyen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Import dump:

   ```bash
   mysql -u root -p shoptruyen < database/sql/shoptruyen_with_fk.sql
   ```

4. Chay SQL bo sung cho reaction:

   ```bash
   mysql -u root -p shoptruyen < INSTALL_EMOJI_REACTIONS.sql
   ```

5. Chinh sua `database/config.php` de trung voi DB local cua ban.

6. Chinh `SITE_URL` trong `in/config.php`.

   Goi y:

   ```php
   define('SITE_URL', '/MieowTruyenTranh/');
   ```

7. Dam bao co the ghi vao:

   - `storage/`
   - `storage/sessions/`
   - `assets/images/avatars/`
   - `assets/music/`

8. Truy cap:

   ```text
   http://localhost/MieowTruyenTranh/
   ```

## 8. Chay bang Docker

Du an co `Dockerfile` va `docker-compose.yml`, tuy nhien hien trang co mot diem quan trong:

- `docker-compose.yml` truyen bien moi truong DB
- nhung `database/config.php` dang hard-code host/user/pass/db
- vi vay app se khong tu dong doc bien moi truong khi dung Docker

Neu ban muon chay Docker ngay, can sua `database/config.php` de khop voi:

- host: `db`
- database: `shoptruyen`
- user/password theo `docker-compose.yml`

Sau do:

```bash
docker compose up --build
```

Port mac dinh:

- app: `http://localhost:8080`
- phpMyAdmin: `http://localhost:8081`
- MySQL host port: `3307`

## 9. Cau hinh quan trong

### `in/config.php`

Noi chua:

- `SITE_NAME`
- `SITE_URL`
- `ASSET_VERSION`
- timezone
- session path
- maintenance mode
- helper chung
- VietQR helper
- tai `site_settings` cache vao session

### `database/config.php`

Noi chua:

- thong tin ket noi DB
- class `Database`

### `.htaccess`

Da cau hinh:

- gzip
- cache static asset
- UTF-8
- custom error pages trong `errors/`

## 10. Doi tuong van hanh va quy trinh nghiep vu

### Dat hang

1. User them san pham vao gio
2. Checkout tinh:
   - tam tinh
   - phi ship
   - voucher
   - coupon sach
   - coupon ship
3. `pages/shop/process_checkout.php`:
   - tao `donhang`
   - tao `chitietdonhang`
   - tru ton kho
   - tang `SoLuongBan`
   - cap nhat usage voucher/coupon
   - gui email xac nhan

### Thanh toan online

1. User chon `online`
2. He thong hien thong tin VietQR
3. Trang chi tiet don sinh transfer code bang `buildTransferCode()`
4. `api/sepay_webhook.php` doc payload thanh toan
5. Neu hop le:
   - xac dinh `order_id`
   - doi trang thai don tu `pending` -> `confirmed`

### Coupon chao mung

1. User dang ky tai `auth/process_register.php`
2. He thong doc cau hinh tu `coupon_newauto`
3. Neu bat:
   - tao coupon ca nhan hoa
   - gan vao `user_coupons`
4. Front-end hien thong bao ma vua duoc tang

## 11. Thu muc tai lieu/ho tro dang co

- `CHANGELOG.md`: ghi chu cac lan cap nhat va luu y deploy
- `HUONG_DAN_DEPLOY_123HOST.md`: huong dan deploy shared hosting
- `WELCOME_COUPON_README.md`: tai lieu rieng cho he thong coupon chao mung
- `docx/`: tai lieu phan tich, schema, ERD, huong dan designer
- `test/`: cac file HTML/PHP test thu cong
- `backup/`: noi chua file luu/phuc hoi bo sung

## 12. Ghi chu hien trang / han che da quan sat

README nay duoc viet dua tren code hien co, nen can luu y mot so diem sau:

- `database/config.php` dang hard-code thong tin ket noi, chua ho tro `.env`
- `docker-compose.yml` co san nhung app chua tu dong doc bien moi truong DB
- `pages/user/order_detail.php` dang goi `api/cancel_order.php`, nhung file nay hien khong co trong thu muc `api/`
- `review_reactions` duoc su dung trong code nhung khong nam trong dump chinh, can import rieng bang `INSTALL_EMOJI_REACTIONS.sql`
- `coupon_newauto` duoc su dung cho welcome coupon nhung khong thay script tao bang day du trong repo
- Trong code co mot so file backup / `.php-backup` / noi dung bi loi encoding, day la dau hieu cua qua trinh chinh sua tren hosting thuc te
- Email SMTP, thong tin ngan hang va mot so gia tri production dang duoc dat truc tiep trong code, nen tach ra config rieng neu muon mo rong hoac open-source

## 13. Goi y neu tiep tuc phat trien

- Tach config production/local sang `.env`
- Dong bo schema DB voi code bang migration ro rang
- Bo sung test cho checkout, voucher, webhook
- Tao endpoint huy don neu can duy tri nut "Huy don hang" tren trang chi tiet don
- Tach JS/CSS inline ra file rieng de de bao tri
- Chuan hoa encoding UTF-8 cho cac file dang bi loi dau tieng Viet

## 14. Lenh thao tac huu ich

### Backup database

```bash
mysqldump -u root -p shoptruyen > backup.sql
```

### Import dump chinh

```bash
mysql -u root -p shoptruyen < database/sql/shoptruyen_with_fk.sql
```

### Import reactions

```bash
mysql -u root -p shoptruyen < INSTALL_EMOJI_REACTIONS.sql
```

### Tat maintenance mode khan cap

Truy cap:

```text
/emergency_off.php
```

File nay se cap nhat truc tiep `site_settings.maintenance_mode = 0`.

## 15. File nen doc dau tien neu onboarding

- `index.php`
- `in/config.php`
- `in/header.php`
- `in/models/Book.php`
- `pages/shop/process_checkout.php`
- `api/sepay_webhook.php`
- `admin/index.php`
- `admin/settings.php`
- `database/README.md`

---

Neu ban dang tiep quan du an nay de bao tri, hay uu tien kiem tra:

1. `SITE_URL` trong `in/config.php`
2. ket noi DB trong `database/config.php`
3. dump DB da import du bang chua
4. quyen ghi cua `storage/` va `assets/`
5. cac bang phu tro ngoai dump chinh (`review_reactions`, `coupon_newauto`)
