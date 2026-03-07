<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Giới thiệu - " . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="vi">
<?php include '../../in/head.php'; ?>
<body>
    <?php include '../../in/header.php'; ?>
    
    <main class="page-wrapper">
        <div class="container" style="padding: 60px 20px;">
            <section class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-info-circle"></i> Giới thiệu về <?php echo SITE_NAME; ?>
                </h1>
            </section>
            
            <div class="content-page">
                <div class="about-section">
                    <h2><i class="fas fa-star"></i> Về chúng tôi</h2>
                    <p><?php echo SITE_NAME; ?> là cửa hàng truyện tranh hàng đầu tại Việt Nam, chuyên cung cấp các đầu truyện đa dạng từ Manga Nhật Bản, Manhwa Hàn Quốc, Manhua Trung Quốc đến Comic phương Tây.</p>
                    <p>Với hơn <strong>10.000+ đầu truyện</strong> và <strong>100.000+ khách hàng</strong> tin tưởng, chúng tôi tự hào là điểm đến yêu thích của các fan hâm mộ truyện tranh trên toàn quốc.</p>
                </div>
                
                <div class="about-section">
                    <h2><i class="fas fa-bullseye"></i> Sứ mệnh</h2>
                    <p>Mang đến cho độc giả Việt Nam những bộ truyện tranh chất lượng cao nhất với giá cả hợp lý nhất. Chúng tôi cam kết:</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check"></i> Sản phẩm chính hãng 100%</li>
                        <li><i class="fas fa-check"></i> Giá cả cạnh tranh, nhiều ưu đãi</li>
                        <li><i class="fas fa-check"></i> Giao hàng nhanh chóng toàn quốc</li>
                        <li><i class="fas fa-check"></i> Hỗ trợ khách hàng 24/7</li>
                        <li><i class="fas fa-check"></i> Đổi trả dễ dàng trong 7 ngày</li>
                    </ul>
                </div>
                
                <div class="about-section">
                    <h2><i class="fas fa-eye"></i> Tầm nhìn</h2>
                    <p>Trở thành nền tảng mua sắm truyện tranh số 1 Việt Nam, nơi kết nối cộng đồng yêu thích truyện tranh và văn hóa đọc truyện.</p>
                </div>
                
                <div class="about-section">
                    <h2><i class="fas fa-trophy"></i> Giá trị cốt lõi</h2>
                    <div class="values-grid">
                        <div class="value-item">
                            <i class="fas fa-heart"></i>
                            <h3>Tận tâm</h3>
                            <p>Phục vụ khách hàng bằng cả trái tim</p>
                        </div>
                        <div class="value-item">
                            <i class="fas fa-shield-alt"></i>
                            <h3>Uy tín</h3>
                            <p>Sản phẩm chính hãng, minh bạch</p>
                        </div>
                        <div class="value-item">
                            <i class="fas fa-rocket"></i>
                            <h3>Sáng tạo</h3>
                            <p>Không ngừng đổi mới trải nghiệm</p>
                        </div>
                        <div class="value-item">
                            <i class="fas fa-users"></i>
                            <h3>Cộng đồng</h3>
                            <p>Kết nối fan truyện tranh Việt</p>
                        </div>
                    </div>
                </div>
                
                <div class="about-section">
                    <h2><i class="fas fa-map-marker-alt"></i> Thông tin liên hệ</h2>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> <strong>Địa chỉ:</strong> 123 Đường ABC, Phường XYZ, Bình Dương, Việt Nam</p>
                        <p><i class="fas fa-phone"></i> <strong>Hotline:</strong> <a href="tel:0888941220">0888 941 220</a></p>
                        <p><i class="fas fa-envelope"></i> <strong>Email:</strong> <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                        <p><i class="fas fa-clock"></i> <strong>Giờ làm việc:</strong> 8:00 - 22:00 (Tất cả các ngày trong tuần)</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.content-page {
    background: rgba(30, 27, 75, 0.6);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 40px;
    margin-top: 30px;
}

.about-section {
    margin-bottom: 40px;
}

.about-section h2 {
    color: var(--primary-purple);
    font-size: 24px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.about-section p {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.8;
    margin-bottom: 15px;
    font-size: 16px;
}

.feature-list {
    list-style: none;
    padding: 0;
}

.feature-list li {
    color: rgba(255, 255, 255, 0.9);
    padding: 10px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
}

.feature-list li i {
    color: #10b981;
    font-size: 18px;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.value-item {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 30px 20px;
    border-radius: 15px;
    text-align: center;
    border: 2px solid rgba(124, 58, 237, 0.3);
    transition: all 0.3s;
}

.value-item:hover {
    transform: translateY(-5px);
    border-color: var(--primary-purple);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
}

.value-item i {
    font-size: 40px;
    color: var(--primary-purple);
    margin-bottom: 15px;
}

.value-item h3 {
    color: white;
    font-size: 20px;
    margin-bottom: 10px;
}

.value-item p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
}

.contact-info p {
    padding: 10px 0;
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
}

.contact-info p:last-child {
    border-bottom: none;
}

.contact-info a {
    color: var(--primary-purple);
    text-decoration: none;
}

.contact-info a:hover {
    color: var(--galaxy-pink);
}
</style>
