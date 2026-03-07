<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Phương thức thanh toán - " . SITE_NAME;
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
                    <i class="fas fa-credit-card"></i> Phương thức thanh toán
                </h1>
                <p style="color: var(--text-muted); font-size: 18px;">Chúng tôi hỗ trợ nhiều hình thức thanh toán an toàn và tiện lợi</p>
            </section>
            
            <div class="content-page">
                <div class="payment-methods">
                    <div class="payment-method">
                        <div class="method-icon cod">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="method-content">
                            <h3>Thanh toán khi nhận hàng (COD)</h3>
                            <p class="method-desc">Thanh toán trực tiếp cho nhân viên giao hàng</p>
                            <div class="method-details">
                                <h4><i class="fas fa-check-circle"></i> Ưu điểm:</h4>
                                <ul>
                                    <li>An toàn - Kiểm tra hàng trước khi thanh toán</li>
                                    <li>Không cần thẻ ngân hàng hoặc ví điện tử</li>
                                    <li>Phù hợp mọi đối tượng khách hàng</li>
                                </ul>
                                <h4><i class="fas fa-info-circle"></i> Lưu ý:</h4>
                                <ul>
                                    <li>Phí COD: 15.000đ - 30.000đ tùy khu vực</li>
                                    <li>Miễn phí COD cho đơn từ 500.000đ</li>
                                    <li>Vui lòng chuẩn bị tiền lẻ</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="payment-method">
                        <div class="method-icon bank">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="method-content">
                            <h3>Chuyển khoản ngân hàng</h3>
                            <p class="method-desc">Chuyển tiền qua tài khoản ngân hàng của chúng tôi</p>
                            <div class="method-details">
                                <h4><i class="fas fa-info-circle"></i> Thông tin tài khoản:</h4>
                                <div class="bank-info">
                                    <p><strong>Ngân hàng:</strong> MBBank Ngân Hàng Quân Đội - Chi nhánh Bình Dương</p>
                                    <p><strong>Số tài khoản:</strong> 0888941220 </p>
                                    <p><strong>Chủ tài khoản:</strong> CÔNG TY TNHH 1 MÌNH TÔI MIEOWSHOP</p>
                                    <p><strong>Nội dung CK:</strong> [Mã đơn hàng] [Số điện thoại]</p>
                                </div>
                                <h4><i class="fas fa-check-circle"></i> Ưu điểm:</h4>
                                <ul>
                                    <li>Không phí giao dịch</li>
                                    <li>Xử lý nhanh chóng (trong ngày)</li>
                                    <li>Giảm 2% cho đơn từ 1 triệu</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="payment-method">
                        <div class="method-icon card">
                            <i class="fab fa-cc-visa"></i>
                        </div>
                        <div class="method-content">
                            <h3>Thẻ tín dụng / Thẻ ghi nợ</h3>
                            <p class="method-desc">Thanh toán bằng thẻ Visa, Mastercard, JCB</p>
                            <div class="method-details">
                                <h4><i class="fas fa-check-circle"></i> Ưu điểm:</h4>
                                <ul>
                                    <li>Thanh toán tức thì, đơn xử lý nhanh</li>
                                    <li>Bảo mật cao với mã hóa SSL</li>
                                    <li>Tích lũy điểm thẻ từ ngân hàng</li>
                                    <li>Hỗ trợ trả góp 0% (cho đơn từ 3 triệu)</li>
                                </ul>
                                <div class="card-logos">
                                    <i class="fab fa-cc-visa"></i>
                                    <i class="fab fa-cc-mastercard"></i>
                                    <i class="fab fa-cc-jcb"></i>
                                    <i class="fab fa-cc-amex"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="payment-method">
                        <div class="method-icon ewallet">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="method-content">
                            <h3>Ví điện tử</h3>
                            <p class="method-desc">Thanh toán qua Momo, ZaloPay, VNPay, ShopeePay</p>
                            <div class="method-details">
                                <h4><i class="fas fa-check-circle"></i> Ưu điểm:</h4>
                                <ul>
                                    <li>Nhanh chóng, tiện lợi - chỉ cần vài click</li>
                                    <li>Nhiều ưu đãi hoàn tiền từ ví</li>
                                    <li>Bảo mật cao với xác thực 2 lớp</li>
                                    <li>Tích điểm, nhận voucher từ ví</li>
                                </ul>
                                <div class="ewallet-logos">
                                    <div class="ewallet-item">
                                        <i class="fas fa-mobile-alt" style="color: #d82d8b;"></i>
                                        <span>Momo</span>
                                    </div>
                                    <div class="ewallet-item">
                                        <i class="fas fa-qrcode" style="color: #008fe5;"></i>
                                        <span>ZaloPay</span>
                                    </div>
                                    <div class="ewallet-item">
                                        <i class="fas fa-credit-card" style="color: #ee0033;"></i>
                                        <span>VNPay</span>
                                    </div>
                                    <div class="ewallet-item">
                                        <i class="fas fa-shopping-bag" style="color: #ee4d2d;"></i>
                                        <span>ShopeePay</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="security-section">
                    <h2><i class="fas fa-shield-alt"></i> Cam kết bảo mật</h2>
                    <div class="security-grid">
                        <div class="security-item">
                            <i class="fas fa-lock"></i>
                            <h4>Mã hóa SSL</h4>
                            <p>Mọi giao dịch được mã hóa 256-bit</p>
                        </div>
                        <div class="security-item">
                            <i class="fas fa-user-shield"></i>
                            <h4>Bảo vệ thông tin</h4>
                            <p>Không lưu trữ thông tin thẻ</p>
                        </div>
                        <div class="security-item">
                            <i class="fas fa-certificate"></i>
                            <h4>Chứng nhận PCI DSS</h4>
                            <p>Tiêu chuẩn bảo mật quốc tế</p>
                        </div>
                        <div class="security-item">
                            <i class="fas fa-headset"></i>
                            <h4>Hỗ trợ 24/7</h4>
                            <p>Giải đáp mọi thắc mắc</p>
                        </div>
                    </div>
                </div>
                
                <div class="shipping-partners-section">
                    <h2><i class="fas fa-shipping-fast"></i> Đơn vị vận chuyển</h2>
                    <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 25px;">Chúng tôi hợp tác với các đơn vị vận chuyển uy tín hàng đầu Việt Nam</p>
                    <div class="shipping-partners">
                        <div class="partner-item">
                            <div class="partner-logo ghn">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                            <h4>GHN Express</h4>
                            <p>Giao Hàng Nhanh</p>
                        </div>
                        <div class="partner-item">
                            <div class="partner-logo ghtk">
                                <i class="fas fa-truck-loading"></i>
                            </div>
                            <h4>GHTK</h4>
                            <p>Giao Hàng Tiết Kiệm</p>
                        </div>
                        <div class="partner-item">
                            <div class="partner-logo jt">
                                <i class="fas fa-box"></i>
                            </div>
                            <h4>J&T Express</h4>
                            <p>J&T Việt Nam</p>
                        </div>
                        <div class="partner-item">
                            <div class="partner-logo viettel">
                                <i class="fas fa-mail-bulk"></i>
                            </div>
                            <h4>ViettelPost</h4>
                            <p>Chuyển phát Viettel</p>
                        </div>
                        <div class="partner-item">
                            <div class="partner-logo vnpost">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h4>Vietnam Post</h4>
                            <p>Bưu điện Việt Nam</p>
                        </div>
                        <div class="partner-item">
                            <div class="partner-logo lalamove">
                                <i class="fas fa-motorcycle"></i>
                            </div>
                            <h4>Lalamove</h4>
                            <p>Giao hàng nội thành</p>
                        </div>
                        <div class="partner-item">
                            <div class="partner-logo ahamove">
                                <i class="fas fa-truck"></i>
                            </div>
                            <h4>AhaMove</h4>
                            <p>Giao hàng tức thì</p>
                        </div>
                    </div>
                    <div class="shipping-note">
                        <p><i class="fas fa-info-circle"></i> Đơn vị vận chuyển được chọn tự động dựa trên khu vực và trọng lượng đơn hàng để tối ưu chi phí và thời gian giao hàng.</p>
                    </div>
                </div>
                
                <div class="faq-payment">
                    <h2><i class="fas fa-question-circle"></i> Câu hỏi thường gặp</h2>
                    <div class="faq-item">
                        <h4>Q: Tôi có thể thay đổi phương thức thanh toán sau khi đặt hàng không?</h4>
                        <p>A: Có, bạn có thể liên hệ hotline trong vòng 30 phút sau khi đặt hàng để thay đổi.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Q: Khi nào tiền được hoàn lại nếu hủy đơn?</h4>
                        <p>A: 3-5 ngày làm việc đối với thanh toán online, COD không phát sinh hoàn tiền.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Q: Có bị tính phí giao dịch không?</h4>
                        <p>A: Không. Tất cả phí giao dịch do MieowShop chịu.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 25px;
    margin: 30px 0;
}

.payment-method {
    display: flex;
    gap: 25px;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    padding: 30px;
    border-radius: 15px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    transition: all 0.3s;
}

.payment-method:hover {
    border-color: var(--primary-purple);
    box-shadow: 0 5px 25px rgba(124, 58, 237, 0.5);
}

.method-icon {
    min-width: 80px;
    height: 80px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    color: white;
    flex-shrink: 0;
}

.method-icon.cod {
    background: linear-gradient(135deg, #10b981, #059669);
}

.method-icon.bank {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}

.method-icon.card {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.method-icon.ewallet {
    background: linear-gradient(135deg, #ec4899, #db2777);
}

.method-content h3 {
    color: white;
    font-size: 22px;
    margin-bottom: 8px;
}

.method-desc {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 20px;
}

.method-details h4 {
    color: var(--primary-purple);
    font-size: 16px;
    margin: 15px 0 10px 0;
}

.method-details ul {
    list-style: none;
    padding: 0;
}

.method-details ul li {
    color: rgba(255, 255, 255, 0.9);
    padding: 5px 0 5px 25px;
    position: relative;
}

.method-details ul li::before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
}

.bank-info {
    background: rgba(124, 58, 237, 0.2);
    padding: 15px;
    border-radius: 10px;
    margin: 15px 0;
}

.bank-info p {
    color: rgba(255, 255, 255, 0.9);
    margin: 8px 0;
}

.card-logos,
.ewallet-logos {
    display: flex;
    gap: 20px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.card-logos i {
    font-size: 45px;
    color: var(--primary-purple);
}

.ewallet-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.ewallet-item i {
    font-size: 35px;
}

.ewallet-item span {
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
}

.shipping-partners-section h2,
.security-section h2,
.faq-payment h2 {
    color: var(--primary-purple);
    font-size: 28px;
    margin: 40px 0 25px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.shipping-partners {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin: 25px 0;
}

.partner-item {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    padding: 25px 15px;
    border-radius: 15px;
    text-align: center;
    border: 2px solid rgba(124, 58, 237, 0.3);
    transition: all 0.3s;
}

.partner-item:hover {
    transform: translateY(-5px);
    border-color: var(--primary-purple);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.5);
}

.partner-logo {
    width: 70px;
    height: 70px;
    margin: 0 auto 15px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: white;
}

.partner-logo.ghn {
    background: linear-gradient(135deg, #ff6b35, #f7931e);
}

.partner-logo.ghtk {
    background: linear-gradient(135deg, #00b14f, #00984a);
}

.partner-logo.jt {
    background: linear-gradient(135deg, #ed1c24, #c1272d);
}

.partner-logo.viettel {
    background: linear-gradient(135deg, #ed1c24, #b71c1c);
}

.partner-logo.vnpost {
    background: linear-gradient(135deg, #fdb913, #f39c12);
}

.partner-logo.lalamove {
    background: linear-gradient(135deg, #ff6600, #ff8533);
}

.partner-logo.ahamove {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
}

.partner-item h4 {
    color: white;
    font-size: 16px;
    margin-bottom: 5px;
}

.partner-item p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 13px;
}

.shipping-note {
    background: rgba(124, 58, 237, 0.2);
    padding: 20px;
    border-radius: 10px;
    border-left: 4px solid var(--primary-purple);
    margin-top: 25px;
}

.shipping-note p {
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
    line-height: 1.6;
}

.security-section h2,
.faq-payment h2 {
    color: var(--primary-purple);
    font-size: 28px;
    margin: 40px 0 25px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.security-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.security-item {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.security-item i {
    font-size: 40px;
    color: var(--primary-purple);
    margin-bottom: 15px;
}

.security-item h4 {
    color: white;
    font-size: 18px;
    margin-bottom: 10px;
}

.security-item p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
}

.faq-item {
    background: rgba(30, 27, 75, 0.6);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 15px;
    border-left: 4px solid var(--primary-purple);
}

.faq-item h4 {
    color: var(--primary-purple);
    font-size: 16px;
    margin-bottom: 10px;
}

.faq-item p {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.6;
}
</style>
