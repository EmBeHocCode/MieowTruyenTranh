# 🚀 Hướng Dẫn Tối Ưu Website MieowTruyenTranh

## ✅ Đã Tối Ưu (2025-12-25)

### 1. **Resource Loading**
- ✅ Thêm preconnect tags cho CDN (Bootstrap, Font Awesome, Google Fonts)
- ✅ Thay đổi versioning từ `?v=<?php echo time(); ?>` → `?v=1.0` để browser cache
- ✅ Thêm `defer` attribute cho tất cả JavaScript files

### 2. **Compression & Caching**
- ✅ Gzip compression enabled (.htaccess)
- ✅ Browser caching: 1 năm cho images, 1 tháng cho CSS/JS

### 3. **Images**
- ✅ Lazy loading enabled (`loading="lazy"` attribute)
- ✅ Fallback images (`onerror` handler)
- 📊 Trạng thái: 91 ảnh, 6.65MB, trung bình 75KB/ảnh

### 4. **JavaScript**
- ✅ Bootstrap JS với `defer` attribute
- ✅ jQuery với `defer` attribute
- ✅ Custom script.js với `defer` attribute
- ✅ Giảm page loader timeout từ 3s → 2s

---

## 📈 Khuyến Nghị Tối Ưu Thêm

### 🖼️ **A. Tối Ưu Hình Ảnh (Quan Trọng)**

6 ảnh books có kích thước lớn (>200KB):
```
115.jpg                - 616 KB
h3.png                 - 504 KB
p2od5ab630752d8...jpg  - 452 KB
h2.png                 - 396 KB
IsesumaLNV1.jpg        - 255 KB
Light_Novel_Volume_1...jpg - 231 KB
```

**Cách nén:**

#### Option 1: Online Tool (Dễ nhất)
1. Truy cập: https://tinypng.com hoặc https://squoosh.app
2. Upload các ảnh trên
3. Download về và thay thế file gốc

#### Option 2: Chuyển sang WebP (Giảm 25-35% dung lượng)
- Dùng: https://cloudconvert.com/jpg-to-webp
- Sau đó update code:
```html
<picture>
    <source srcset="image.webp" type="image/webp">
    <img src="image.jpg" alt="Fallback">
</picture>
```

#### Option 3: ImageMagick (Command line)
```bash
# Install ImageMagick từ: https://imagemagick.org/script/download.php#windows
# Sau đó chạy:
magick convert input.jpg -quality 85 output.jpg
magick convert input.jpg output.webp
```

---

### ⚡ **B. Minify CSS/JS** (Tuỳ chọn)

**Online Minify:**
1. CSS: https://www.toptal.com/developers/cssminifier
   - Minify: `assets/css/style.css` (41KB → ~30KB)
   - Minify: `assets/css/bootstrap-custom.css` (11KB → ~8KB)

2. JS: https://www.toptal.com/developers/javascript-minifier
   - Minify: `assets/js/script.js`

**Sau khi minify:**
- Đổi tên file: `style.css` → `style.min.css`
- Update trong `in/head.php`:
```php
<link href="<?php echo SITE_URL; ?>assets/css/style.min.css?v=1.0">
```

---

### 🗄️ **C. Database Optimization**

**Kiểm tra và tối ưu queries:**

```sql
-- 1. Thêm indexes nếu chưa có
ALTER TABLE products ADD INDEX idx_category (category_id);
ALTER TABLE products ADD INDEX idx_status (status);
ALTER TABLE orders ADD INDEX idx_user (user_id);

-- 2. Optimize tables
OPTIMIZE TABLE products;
OPTIMIZE TABLE orders;
OPTIMIZE TABLE users;

-- 3. Kiểm tra slow queries
SHOW PROCESSLIST;
```

**Trong PHP code:**
- Dùng `LIMIT` cho pagination
- Dùng `SELECT` chỉ columns cần thiết (không dùng `SELECT *`)
- Cache database results với memcached/redis (nâng cao)

---

### 🎨 **D. Font Loading Optimization**

Hiện tại đang load Google Fonts. Để tối ưu hơn:

**Option 1: Self-host fonts**
1. Download từ: https://google-webfonts-helper.herokuapp.com/fonts/poppins
2. Upload vào `assets/fonts/`
3. Update `in/head.php`:
```css
@font-face {
  font-family: 'Poppins';
  src: url('<?php echo SITE_URL; ?>assets/fonts/poppins.woff2') format('woff2');
  font-display: swap;
}
```

**Option 2: Giữ Google Fonts + font-display**
Thêm `&display=swap` vào URL:
```html
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
```

---

### 📱 **E. Mobile-Specific Optimization**

**1. Responsive Images:**
```html
<img srcset="small.jpg 480w, medium.jpg 768w, large.jpg 1200w"
     sizes="(max-width: 768px) 100vw, 50vw"
     src="medium.jpg" alt="...">
```

**2. Touch Optimization:**
Đảm bảo buttons/links có kích thước tối thiểu 44x44px (Apple guideline)

**3. Reduce animations on mobile:**
```css
@media (prefers-reduced-motion: reduce) {
  * {
    animation: none !important;
    transition: none !important;
  }
}
```

---

### 🔧 **F. CDN Usage** (Nâng cao)

Khi deploy production, cân nhắc dùng:
- **Cloudflare CDN** (Free plan): Cache static files
- **BunnyCDN**: $1/month, rất nhanh
- Upload images lên CDN thay vì host trên server

---

## 📊 Monitoring & Testing

### Công cụ kiểm tra Performance:

1. **PageSpeed Insights**: https://pagespeed.web.dev
   - Test cả Mobile & Desktop
   - Target: >90 điểm

2. **GTmetrix**: https://gtmetrix.com
   - Detailed waterfall chart
   - Recommendations

3. **WebPageTest**: https://www.webpagetest.org
   - Test từ nhiều locations
   - Filmstrip view

### Cách test:
1. Truy cập: https://jaguar-wesley-bye-facial.trycloudflare.com/MieowTruyenTranh/
2. Run test trên các tools trên
3. Xem "Opportunities" và "Diagnostics"

---

## 🎯 Expected Results

**Trước tối ưu:**
- First Contentful Paint: ~3-4s
- Largest Contentful Paint: ~5-6s
- Speed Index: ~4-5s

**Sau tối ưu (ước tính):**
- First Contentful Paint: ~1.5-2s ⚡ (giảm 50%)
- Largest Contentful Paint: ~2.5-3s ⚡ (giảm 50%)
- Speed Index: ~2-3s ⚡ (giảm 40%)

---

## ⚠️ Lưu Ý

1. **Backup trước khi tối ưu**: Luôn backup files trước khi minify/optimize
2. **Test trên nhiều devices**: iPhone, Android, Tablet
3. **Clear cache**: Sau khi deploy, nhớ clear browser cache để test
4. **Monitor errors**: Kiểm tra Console log xem có lỗi JavaScript không

---

## 📞 Hỗ Trợ

Nếu gặp vấn đề hoặc cần giúp đỡ thêm:
- GitHub Issues: [your-repo]
- Email: [your-email]

---

**Last Updated:** 2025-12-25  
**Version:** 1.0  
**Author:** GitHub Copilot + MieowTruyenTranh Team
