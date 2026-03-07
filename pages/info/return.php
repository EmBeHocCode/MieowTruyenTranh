<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Chính sách đổi trả - " . SITE_NAME;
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
                    <i class="fas fa-undo-alt"></i> Chính sách đổi trả hàng
                </h1>
                <p style="color: var(--text-muted); font-size: 18px;">Cam kết 100% đổi trả nếu sản phẩm lỗi hoặc không đúng mô tả</p>
            </section>
            
            <div class="content-page">
                <div class="return-intro">
                    <p>Tại <?php echo SITE_NAME; ?>, sự hài lòng của khách hàng là ưu tiên hàng đầu. Chúng tôi cam kết hỗ trợ đổi trả hàng một cách nhanh chóng và thuận tiện nhất.</p>
                </div>
                
                <div class="return-section">
                    <h2><i class="fas fa-clock"></i> Thời gian đổi trả</h2>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker">7</div>
                            <div class="timeline-content">
                                <h4>Trong vòng 7 ngày</h4>
                                <p>Kể từ ngày nhận hàng (dựa vào hóa đơn hoặc vận đơn)</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="return-section">
                    <h2><i class="fas fa-check-double"></i> Điều kiện đổi trả</h2>
                    <div class="conditions-grid">
                        <div class="condition-item accept">
                            <i class="fas fa-check-circle"></i>
                            <h4>Chấp nhận đổi trả</h4>
                            <ul>
                                <li>Sản phẩm bị lỗi do nhà sản xuất</li>
                                <li>Giao sai sản phẩm, sai màu, sai size</li>
                                <li>Sản phẩm bị hư hỏng trong quá trình vận chuyển</li>
                                <li>Không giống hình ảnh, mô tả trên website</li>
                                <li>Còn nguyên tem, nhãn mác, bao bì</li>
                                <li>Chưa qua sử dụng, còn mới 100%</li>
                                <li>Có hóa đơn hoặc email xác nhận đơn hàng</li>
                            </ul>
                        </div>
                        
                        <div class="condition-item reject">
                            <i class="fas fa-times-circle"></i>
                            <h4>Không chấp nhận đổi trả</h4>
                            <ul>
                                <li>Quá 7 ngày kể từ ngày nhận hàng</li>
                                <li>Sản phẩm đã qua sử dụng, có dấu hiệu bẩn, hư hỏng</li>
                                <li>Mất tem, nhãn mác, bao bì sản phẩm</li>
                                <li>Sản phẩm khuyến mãi giảm giá > 50%</li>
                                <li>Không có hóa đơn hoặc chứng từ mua hàng</li>
                                <li>Sản phẩm đặt làm riêng theo yêu cầu</li>
                                <li>Lỗi do người dùng gây ra</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="return-section">
                    <h2><i class="fas fa-clipboard-list"></i> Quy trình đổi trả</h2>
                    <div class="process-steps">
                        <div class="process-step">
                            <div class="step-num">1</div>
                            <div class="step-info">
                                <h4>Liên hệ yêu cầu đổi trả</h4>
                                <p>Gọi hotline <a href="tel:0888941220">0888 941 220</a> hoặc email <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                                <p>Cung cấp: Mã đơn hàng, lý do đổi trả, hình ảnh sản phẩm (nếu lỗi)</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-num">2</div>
                            <div class="step-info">
                                <h4>Xác nhận yêu cầu</h4>
                                <p>Bộ phận CSKH sẽ kiểm tra và phản hồi trong vòng 24 giờ</p>
                                <p>Nếu đủ điều kiện, chúng tôi sẽ cung cấp địa chỉ gửi trả hàng</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-num">3</div>
                            <div class="step-info">
                                <h4>Gửi hàng trả lại</h4>
                                <p><strong>Tùy chọn 1:</strong> Chúng tôi sẽ đến lấy hàng tận nơi (miễn phí nội thành HN, phí áp dụng ngoại thành)</p>
                                <p><strong>Tùy chọn 2:</strong> Bạn tự gửi qua bưu điện/đơn vị vận chuyển (phí vận chuyển do khách hàng chi trả, hoàn lại nếu lỗi do shop)</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-num">4</div>
                            <div class="step-info">
                                <h4>Kiểm tra hàng trả</h4>
                                <p>Sau khi nhận hàng, chúng tôi kiểm tra sản phẩm trong 1-2 ngày làm việc</p>
                                <p>Thông báo kết quả qua điện thoại/email</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-num">5</div>
                            <div class="step-info">
                                <h4>Hoàn tất đổi/trả</h4>
                                <p><strong>Đổi hàng:</strong> Giao sản phẩm mới trong 2-3 ngày</p>
                                <p><strong>Trả hàng:</strong> Hoàn tiền trong 3-5 ngày làm việc</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="return-section">
                    <h2><i class="fas fa-money-check-alt"></i> Chính sách hoàn tiền</h2>
                    <div class="refund-info">
                        <div class="refund-item">
                            <i class="fas fa-wallet"></i>
                            <div>
                                <h4>Hoàn tiền qua phương thức thanh toán gốc</h4>
                                <p>Nếu thanh toán online → Hoàn về tài khoản/thẻ/ví (3-5 ngày)</p>
                                <p>Nếu COD → Chuyển khoản ngân hàng (cung cấp STK)</p>
                            </div>
                        </div>
                        <div class="refund-item">
                            <i class="fas fa-percentage"></i>
                            <div>
                                <h4>Số tiền hoàn lại</h4>
                                <p>100% giá trị sản phẩm nếu lỗi do shop</p>
                                <p>Trừ phí vận chuyển nếu đổi ý (không lỗi)</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="return-section">
                    <h2><i class="fas fa-shipping-fast"></i> Phí vận chuyển</h2>
                    <table class="shipping-fee-table">
                        <thead>
                            <tr>
                                <th>Trường hợp</th>
                                <th>Phí lấy hàng</th>
                                <th>Phí gửi hàng mới</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lỗi do shop (giao sai, hàng lỗi)</td>
                                <td class="free">Miễn phí</td>
                                <td class="free">Miễn phí</td>
                            </tr>
                            <tr>
                                <td>Khách đổi ý (hàng không lỗi)</td>
                                <td class="paid">Khách trả</td>
                                <td class="paid">Khách trả</td>
                            </tr>
                            <tr>
                                <td>Đổi size, đổi màu</td>
                                <td class="paid">Khách trả</td>
                                <td class="free">Miễn phí</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="contact-return">
                    <h2><i class="fas fa-headset"></i> Hỗ trợ đổi trả</h2>
                    <div class="contact-box">
                        <p>Nếu có bất kỳ thắc mắc nào về chính sách đổi trả, vui lòng liên hệ:</p>
                        <div class="contact-methods">
                            <p><i class="fas fa-phone"></i> <strong>Hotline:</strong> <a href="tel:0888941220">0888 941 220</a> (8:00 - 22:00)</p>
                            <p><i class="fas fa-envelope"></i> <strong>Email:</strong> <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                            <p><i class="fab fa-facebook-messenger"></i> <strong>Messenger:</strong> <a href="#">m.me/mieowshop</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.return-intro {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.3), rgba(236, 72, 153, 0.3));
    padding: 25px;
    border-radius: 15px;
    border-left: 5px solid var(--primary-purple);
    margin-bottom: 40px;
}

.return-intro p {
    color: rgba(255, 255, 255, 0.95);
    font-size: 17px;
    line-height: 1.8;
    margin: 0;
}

.return-section h2 {
    color: var(--primary-purple);
    font-size: 28px;
    margin: 40px 0 25px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.timeline {
    display: flex;
    justify-content: center;
    margin: 30px 0;
}

.timeline-item {
    display: flex;
    align-items: center;
    gap: 20px;
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.3), rgba(236, 72, 153, 0.3));
    padding: 25px 40px;
    border-radius: 15px;
    border: 3px solid var(--primary-purple);
}

.timeline-marker {
    min-width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: bold;
    color: white;
}

.timeline-content h4 {
    color: white;
    font-size: 20px;
    margin-bottom: 8px;
}

.timeline-content p {
    color: rgba(255, 255, 255, 0.8);
}

.conditions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
    margin: 25px 0;
}

.condition-item {
    padding: 25px;
    border-radius: 15px;
    border: 3px solid;
}

.condition-item.accept {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.2));
    border-color: #10b981;
}

.condition-item.reject {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(220, 38, 38, 0.2));
    border-color: #ef4444;
}

.condition-item i {
    font-size: 40px;
    margin-bottom: 15px;
}

.condition-item.accept i {
    color: #10b981;
}

.condition-item.reject i {
    color: #ef4444;
}

.condition-item h4 {
    color: white;
    font-size: 20px;
    margin-bottom: 15px;
}

.condition-item ul {
    list-style: none;
    padding: 0;
}

.condition-item ul li {
    color: rgba(255, 255, 255, 0.9);
    padding: 8px 0 8px 25px;
    position: relative;
}

.condition-item.accept ul li::before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
}

.condition-item.reject ul li::before {
    content: "✗";
    position: absolute;
    left: 0;
    color: #ef4444;
    font-weight: bold;
}

.process-steps {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.process-step {
    display: flex;
    gap: 20px;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    padding: 25px;
    border-radius: 15px;
    border-left: 4px solid var(--primary-purple);
}

.step-num {
    min-width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    color: white;
    flex-shrink: 0;
}

.step-info h4 {
    color: white;
    font-size: 18px;
    margin-bottom: 10px;
}

.step-info p {
    color: rgba(255, 255, 255, 0.9);
    margin: 8px 0;
    line-height: 1.6;
}

.step-info a {
    color: var(--primary-purple);
    text-decoration: none;
    font-weight: bold;
}

.refund-info {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.refund-item {
    display: flex;
    gap: 20px;
    background: rgba(30, 27, 75, 0.6);
    padding: 25px;
    border-radius: 12px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.refund-item i {
    font-size: 40px;
    color: var(--primary-purple);
}

.refund-item h4 {
    color: white;
    font-size: 18px;
    margin-bottom: 10px;
}

.refund-item p {
    color: rgba(255, 255, 255, 0.8);
    margin: 5px 0;
}

.shipping-fee-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    background: rgba(30, 27, 75, 0.6);
    border-radius: 10px;
    overflow: hidden;
}

.shipping-fee-table thead {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
}

.shipping-fee-table th,
.shipping-fee-table td {
    padding: 15px;
    text-align: left;
    color: white;
    border-bottom: 1px solid rgba(124, 58, 237, 0.3);
}

.shipping-fee-table td.free {
    color: #10b981;
    font-weight: bold;
}

.shipping-fee-table td.paid {
    color: #fbbf24;
    font-weight: bold;
}

.contact-return .contact-box {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 30px;
    border-radius: 15px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.contact-methods p {
    color: rgba(255, 255, 255, 0.9);
    margin: 12px 0;
    font-size: 16px;
}

.contact-methods a {
    color: var(--primary-purple);
    text-decoration: none;
}

.contact-methods a:hover {
    color: var(--galaxy-pink);
}
</style>
