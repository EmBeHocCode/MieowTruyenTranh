<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Hướng dẫn mua hàng - " . SITE_NAME;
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
                    <i class="fas fa-shopping-cart"></i> Hướng dẫn mua hàng
                </h1>
            </section>
            
            <div class="content-page">
                <div class="guide-steps">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h3><i class="fas fa-search"></i> Tìm kiếm sản phẩm</h3>
                            <p>Sử dụng thanh tìm kiếm hoặc duyệt theo danh mục để tìm truyện tranh yêu thích.</p>
                            <ul>
                                <li>Tìm kiếm theo tên truyện</li>
                                <li>Lọc theo thể loại: Manga, Manhwa, Manhua...</li>
                                <li>Sắp xếp theo: Mới nhất, Bán chạy, Giá</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h3><i class="fas fa-plus-circle"></i> Thêm vào giỏ hàng</h3>
                            <p>Click vào sản phẩm để xem chi tiết, sau đó bấm "Thêm vào giỏ".</p>
                            <ul>
                                <li>Chọn số lượng mong muốn</li>
                                <li>Kiểm tra giá và khuyến mãi</li>
                                <li>Có thể thêm nhiều sản phẩm vào giỏ</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h3><i class="fas fa-shopping-bag"></i> Kiểm tra giỏ hàng</h3>
                            <p>Click vào icon giỏ hàng ở góc phải màn hình để xem chi tiết.</p>
                            <ul>
                                <li>Xem lại sản phẩm đã chọn</li>
                                <li>Cập nhật số lượng hoặc xóa sản phẩm</li>
                                <li>Áp dụng mã giảm giá (nếu có)</li>
                                <li>Xem tổng tiền tạm tính</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h3><i class="fas fa-clipboard-list"></i> Điền thông tin giao hàng</h3>
                            <p>Nhập đầy đủ thông tin để chúng tôi có thể giao hàng chính xác.</p>
                            <ul>
                                <li><strong>Họ tên người nhận:</strong> Tên đầy đủ</li>
                                <li><strong>Số điện thoại:</strong> Để liên hệ giao hàng</li>
                                <li><strong>Địa chỉ:</strong> Địa chỉ chi tiết (số nhà, đường, phường/xã)</li>
                                <li><strong>Ghi chú:</strong> Yêu cầu đặc biệt (nếu có)</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">5</div>
                        <div class="step-content">
                            <h3><i class="fas fa-credit-card"></i> Chọn phương thức thanh toán</h3>
                            <p>Chúng tôi hỗ trợ nhiều hình thức thanh toán tiện lợi:</p>
                            <ul>
                                <li><i class="fas fa-money-bill-wave"></i> <strong>COD:</strong> Thanh toán khi nhận hàng</li>
                                <li><i class="fas fa-university"></i> <strong>Chuyển khoản:</strong> Qua ngân hàng</li>
                                <li><i class="fab fa-cc-visa"></i> <strong>Thẻ:</strong> Visa/Mastercard</li>
                                <li><i class="fas fa-wallet"></i> <strong>Ví điện tử:</strong> Momo, ZaloPay, VNPay</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">6</div>
                        <div class="step-content">
                            <h3><i class="fas fa-check-circle"></i> Xác nhận đơn hàng</h3>
                            <p>Kiểm tra lại toàn bộ thông tin và hoàn tất đặt hàng.</p>
                            <ul>
                                <li>Nhận email xác nhận đơn hàng</li>
                                <li>Mã đơn hàng để tra cứu</li>
                                <li>Link theo dõi trạng thái đơn</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">7</div>
                        <div class="step-content">
                            <h3><i class="fas fa-truck"></i> Nhận hàng</h3>
                            <p>Đơn hàng sẽ được giao trong 2-7 ngày tùy khu vực.</p>
                            <ul>
                                <li>Shipper sẽ gọi trước khi giao</li>
                                <li>Kiểm tra hàng trước khi thanh toán (COD)</li>
                                <li>Ký xác nhận đã nhận hàng</li>
                                <li>Giữ hóa đơn để đổi/trả (nếu cần)</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="tips-section">
                    <h2><i class="fas fa-lightbulb"></i> Mẹo mua hàng hiệu quả</h2>
                    <div class="tips-grid">
                        <div class="tip-item">
                            <i class="fas fa-tag"></i>
                            <p>Theo dõi chương trình khuyến mãi để mua với giá tốt nhất</p>
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-box"></i>
                            <p>Mua số lượng lớn để được freeship và giảm giá</p>
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-bell"></i>
                            <p>Bật thông báo để không bỏ lỡ flash sale</p>
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-star"></i>
                            <p>Đọc đánh giá từ người mua trước để chọn đúng sản phẩm</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-help">
                    <h2><i class="fas fa-headset"></i> Cần hỗ trợ?</h2>
                    <p>Nếu gặp khó khăn trong quá trình mua hàng, liên hệ ngay:</p>
                    <div class="help-contacts">
                        <p><i class="fas fa-phone"></i> Hotline: <a href="tel:0888941220">0888 941 220</a> (8:00 - 22:00)</p>
                        <p><i class="fas fa-envelope"></i> Email: <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                        <p><i class="fab fa-facebook-messenger"></i> Facebook: <a href="#">m.me/mieowshop</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.guide-steps {
    margin: 30px 0;
}

.step-item {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    padding: 25px;
    border-radius: 15px;
    border-left: 4px solid var(--primary-purple);
    transition: all 0.3s;
}

.step-item:hover {
    transform: translateX(10px);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
}

.step-number {
    min-width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: bold;
    color: white;
    flex-shrink: 0;
}

.step-content h3 {
    color: white;
    font-size: 20px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.step-content p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 15px;
    line-height: 1.6;
}

.step-content ul {
    list-style: none;
    padding: 0;
}

.step-content ul li {
    color: rgba(255, 255, 255, 0.8);
    padding: 5px 0 5px 25px;
    position: relative;
}

.step-content ul li::before {
    content: "→";
    position: absolute;
    left: 0;
    color: var(--primary-purple);
    font-weight: bold;
}

.tips-section h2,
.contact-help h2 {
    color: var(--primary-purple);
    font-size: 28px;
    margin: 40px 0 25px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.tips-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.tip-item {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.tip-item i {
    font-size: 35px;
    color: var(--primary-purple);
    margin-bottom: 15px;
}

.tip-item p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 15px;
    line-height: 1.5;
}

.contact-help {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 30px;
    border-radius: 15px;
    margin-top: 40px;
}

.contact-help p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 20px;
}

.help-contacts p {
    margin: 10px 0;
    font-size: 16px;
}

.help-contacts a {
    color: var(--primary-purple);
    text-decoration: none;
    font-weight: bold;
}

.help-contacts a:hover {
    color: var(--galaxy-pink);
}
</style>
