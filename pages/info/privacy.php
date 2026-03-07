<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Chính sách bảo mật - " . SITE_NAME;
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
                    <i class="fas fa-user-shield"></i> Chính sách bảo mật
                </h1>
            </section>
            
            <div class="content-page">
                <div class="privacy-section">
                    <p class="intro">Tại <?php echo SITE_NAME; ?>, chúng tôi cam kết bảo vệ thông tin cá nhân của bạn. Chính sách này giải thích cách chúng tôi thu thập, sử dụng và bảo vệ dữ liệu của bạn.</p>
                    
                    <h2><i class="fas fa-database"></i> 1. Thông tin chúng tôi thu thập</h2>
                    <p>Khi bạn sử dụng dịch vụ của chúng tôi, chúng tôi có thể thu thập:</p>
                    <ul class="privacy-list">
                        <li><strong>Thông tin cá nhân:</strong> Họ tên, email, số điện thoại, địa chỉ</li>
                        <li><strong>Thông tin đơn hàng:</strong> Lịch sử mua hàng, phương thức thanh toán</li>
                        <li><strong>Thông tin kỹ thuật:</strong> Địa chỉ IP, loại trình duyệt, thiết bị</li>
                        <li><strong>Cookies:</strong> Để cải thiện trải nghiệm người dùng</li>
                    </ul>
                    
                    <h2><i class="fas fa-tasks"></i> 2. Mục đích sử dụng thông tin</h2>
                    <ul class="privacy-list">
                        <li>Xử lý và giao hàng đơn đặt hàng</li>
                        <li>Gửi thông báo về đơn hàng và chương trình khuyến mãi</li>
                        <li>Cải thiện chất lượng dịch vụ</li>
                        <li>Phân tích hành vi người dùng để tối ưu trải nghiệm</li>
                        <li>Tuân thủ các quy định pháp luật</li>
                    </ul>
                    
                    <h2><i class="fas fa-share-alt"></i> 3. Chia sẻ thông tin</h2>
                    <p>Chúng tôi <strong>KHÔNG</strong> bán thông tin cá nhân của bạn. Thông tin chỉ được chia sẻ với:</p>
                    <ul class="privacy-list">
                        <li>Đối tác vận chuyển để giao hàng</li>
                        <li>Cổng thanh toán để xử lý giao dịch</li>
                        <li>Cơ quan có thẩm quyền khi được yêu cầu theo pháp luật</li>
                    </ul>
                    
                    <h2><i class="fas fa-lock"></i> 4. Bảo mật thông tin</h2>
                    <p>Chúng tôi áp dụng các biện pháp bảo mật:</p>
                    <ul class="privacy-list">
                        <li>Mã hóa SSL/TLS cho kết nối an toàn</li>
                        <li>Mật khẩu được hash và bảo mật</li>
                        <li>Tường lửa và hệ thống phòng chống xâm nhập</li>
                        <li>Sao lưu dữ liệu định kỳ</li>
                        <li>Giới hạn quyền truy cập nội bộ</li>
                    </ul>
                    
                    <h2><i class="fas fa-cookie-bite"></i> 5. Cookies</h2>
                    <p>Website sử dụng cookies để:</p>
                    <ul class="privacy-list">
                        <li>Ghi nhớ thông tin đăng nhập</li>
                        <li>Phân tích lưu lượng truy cập</li>
                        <li>Cá nhân hóa nội dung và quảng cáo</li>
                    </ul>
                    <p>Bạn có thể tắt cookies trong cài đặt trình duyệt, nhưng một số tính năng có thể không hoạt động.</p>
                    
                    <h2><i class="fas fa-user-edit"></i> 6. Quyền của bạn</h2>
                    <p>Bạn có quyền:</p>
                    <ul class="privacy-list">
                        <li>Xem, chỉnh sửa thông tin cá nhân</li>
                        <li>Yêu cầu xóa tài khoản và dữ liệu</li>
                        <li>Từ chối nhận email marketing</li>
                        <li>Rút lại sự đồng ý bất kỳ lúc nào</li>
                    </ul>
                    
                    <h2><i class="fas fa-child"></i> 7. Người dùng dưới 18 tuổi</h2>
                    <p>Dịch vụ không dành cho trẻ em dưới 13 tuổi. Người dùng 13-18 tuổi cần sự đồng ý của phụ huynh.</p>
                    
                    <h2><i class="fas fa-sync"></i> 8. Cập nhật chính sách</h2>
                    <p>Chúng tôi có thể cập nhật chính sách này. Thay đổi quan trọng sẽ được thông báo qua email.</p>
                    
                    <h2><i class="fas fa-envelope"></i> 9. Liên hệ</h2>
                    <div class="contact-box">
                        <p>Nếu có thắc mắc về chính sách bảo mật, vui lòng liên hệ:</p>
                        <p><i class="fas fa-envelope"></i> <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                        <p><i class="fas fa-phone"></i> <a href="tel:0123456789">0123 456 789</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
</body>
</html>

<style>
.intro {
    font-size: 18px;
    color: rgba(255, 255, 255, 0.95);
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 20px;
    border-left: 4px solid var(--primary-purple);
    border-radius: 8px;
    margin-bottom: 30px;
}

.privacy-section h2 {
    color: var(--primary-purple);
    font-size: 22px;
    margin: 30px 0 15px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.privacy-section p {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.8;
    margin-bottom: 15px;
}

.privacy-list {
    list-style: none;
    padding-left: 0;
}

.privacy-list li {
    padding: 10px 0 10px 30px;
    position: relative;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.9);
}

.privacy-list li::before {
    content: "🔒";
    position: absolute;
    left: 0;
    font-size: 16px;
}
</style>