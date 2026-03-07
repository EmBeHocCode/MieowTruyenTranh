<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Điều khoản dịch vụ - " . SITE_NAME;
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
                    <i class="fas fa-file-contract"></i> Điều khoản dịch vụ
                </h1>
            </section>
            
            <div class="content-page">
                <div class="terms-section">
                    <p class="last-updated">Cập nhật lần cuối: <?php echo date('d/m/Y'); ?></p>
                    
                    <h2><i class="fas fa-handshake"></i> 1. Chấp nhận điều khoản</h2>
                    <p>Bằng việc truy cập và sử dụng website <?php echo SITE_NAME; ?>, bạn đồng ý tuân thủ và bị ràng buộc bởi các điều khoản và điều kiện sau đây. Nếu bạn không đồng ý với bất kỳ phần nào của các điều khoản này, vui lòng không sử dụng dịch vụ của chúng tôi.</p>
                    
                    <h2><i class="fas fa-user-check"></i> 2. Tài khoản người dùng</h2>
                    <ul class="terms-list">
                        <li>Bạn phải từ 13 tuổi trở lên để đăng ký tài khoản</li>
                        <li>Thông tin đăng ký phải chính xác và đầy đủ</li>
                        <li>Bạn chịu trách nhiệm bảo mật thông tin tài khoản của mình</li>
                        <li>Không chia sẻ tài khoản cho người khác</li>
                        <li>Thông báo ngay cho chúng tôi nếu phát hiện truy cập trái phép</li>
                    </ul>
                    
                    <h2><i class="fas fa-shopping-cart"></i> 3. Đặt hàng và thanh toán</h2>
                    <ul class="terms-list">
                        <li>Tất cả đơn hàng phải được xác nhận qua email hoặc điện thoại</li>
                        <li>Giá cả có thể thay đổi mà không cần báo trước</li>
                        <li>Chúng tôi có quyền từ chối hoặc hủy đơn hàng trong một số trường hợp</li>
                        <li>Thanh toán phải được thực hiện đầy đủ trước khi giao hàng</li>
                        <li>Hóa đơn VAT chỉ được xuất khi khách hàng yêu cầu trước khi thanh toán</li>
                    </ul>
                    
                    <h2><i class="fas fa-truck"></i> 4. Vận chuyển và giao hàng</h2>
                    <ul class="terms-list">
                        <li>Thời gian giao hàng: 2-5 ngày làm việc (nội thành), 3-7 ngày (ngoại thành)</li>
                        <li>Phí vận chuyển được tính theo khu vực và trọng lượng đơn hàng</li>
                        <li>Miễn phí vận chuyển cho đơn hàng từ 300.000đ trở lên</li>
                        <li>Khách hàng vui lòng kiểm tra hàng hóa trước khi nhận</li>
                        <li>Chúng tôi không chịu trách nhiệm về địa chỉ giao hàng sai do khách cung cấp</li>
                    </ul>
                    
                    <h2><i class="fas fa-undo"></i> 5. Chính sách đổi trả</h2>
                    <ul class="terms-list">
                        <li>Chấp nhận đổi trả trong vòng 7 ngày kể từ ngày nhận hàng</li>
                        <li>Sản phẩm phải còn nguyên vẹn, chưa qua sử dụng</li>
                        <li>Giữ nguyên tem, nhãn mác, bao bì sản phẩm</li>
                        <li>Có hóa đơn mua hàng hoặc email xác nhận đơn hàng</li>
                        <li>Không áp dụng đối với sản phẩm đang khuyến mãi giảm giá > 30%</li>
                    </ul>
                    
                    <h2><i class="fas fa-shield-alt"></i> 6. Quyền sở hữu trí tuệ</h2>
                    <p>Tất cả nội dung trên website bao gồm văn bản, hình ảnh, logo, thiết kế đều thuộc quyền sở hữu của <?php echo SITE_NAME; ?> hoặc các đối tác được cấp phép. Nghiêm cấm sao chép, sử dụng lại mà không có sự cho phép.</p>
                    
                    <h2><i class="fas fa-ban"></i> 7. Hành vi bị cấm</h2>
                    <ul class="terms-list">
                        <li>Sử dụng dịch vụ cho mục đích bất hợp pháp</li>
                        <li>Phát tán virus, malware hoặc mã độc hại</li>
                        <li>Tấn công, hack hoặc phá hoại hệ thống</li>
                        <li>Spam, quấy rối người dùng khác</li>
                        <li>Đăng tải nội dung vi phạm pháp luật</li>
                    </ul>
                    
                    <h2><i class="fas fa-exclamation-triangle"></i> 8. Giới hạn trách nhiệm</h2>
                    <p><?php echo SITE_NAME; ?> không chịu trách nhiệm về:</p>
                    <ul class="terms-list">
                        <li>Thiệt hại gián tiếp phát sinh từ việc sử dụng dịch vụ</li>
                        <li>Gián đoạn dịch vụ do bảo trì hoặc sự cố kỹ thuật</li>
                        <li>Nội dung từ bên thứ ba liên kết từ website</li>
                        <li>Mất mát dữ liệu do lỗi người dùng</li>
                    </ul>
                    
                    <h2><i class="fas fa-edit"></i> 9. Thay đổi điều khoản</h2>
                    <p>Chúng tôi có quyền cập nhật, sửa đổi các điều khoản này bất kỳ lúc nào. Thay đổi sẽ có hiệu lực ngay khi được đăng tải. Việc bạn tiếp tục sử dụng dịch vụ sau khi thay đổi đồng nghĩa với việc chấp nhận các điều khoản mới.</p>
                    
                    <h2><i class="fas fa-phone-alt"></i> 10. Liên hệ</h2>
                    <p>Nếu có bất kỳ thắc mắc nào về Điều khoản dịch vụ, vui lòng liên hệ:</p>
                    <div class="contact-box">
                        <p><i class="fas fa-envelope"></i> Email: <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                        <p><i class="fas fa-phone"></i> Hotline: <a href="tel:0888941220">0888 941 220</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.terms-section {
    color: rgba(255, 255, 255, 0.9);
}

.last-updated {
    color: var(--text-muted);
    font-style: italic;
    margin-bottom: 30px;
    padding: 10px 20px;
    background: rgba(124, 58, 237, 0.2);
    border-left: 4px solid var(--primary-purple);
    border-radius: 5px;
}

.terms-section h2 {
    color: var(--primary-purple);
    font-size: 22px;
    margin: 30px 0 15px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.terms-section p {
    line-height: 1.8;
    margin-bottom: 15px;
}

.terms-list {
    list-style: none;
    padding-left: 0;
}

.terms-list li {
    padding: 10px 0 10px 30px;
    position: relative;
    line-height: 1.6;
}

.terms-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
    font-size: 18px;
}

.contact-box {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 20px;
    border-radius: 10px;
    margin-top: 15px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.contact-box p {
    margin: 10px 0;
}

.contact-box a {
    color: var(--primary-purple);
    text-decoration: none;
}

.contact-box a:hover {
    color: var(--galaxy-pink);
}
</style>
