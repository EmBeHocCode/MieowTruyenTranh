<?php
require_once '../in/config.php';

$page_title = 'Chính sách bảo mật';
require_once '../in/head.php';
?>

<div class="privacy-page">
    <div class="container">
        <div class="privacy-header">
            <h1><i class="fas fa-shield-alt"></i> Chính sách bảo mật</h1>
            <p class="last-updated">Cập nhật lần cuối: <?php echo date('d/m/Y'); ?></p>
        </div>

        <div class="privacy-content">
            <section class="privacy-section intro">
                <h2><i class="fas fa-info-circle"></i> Giới thiệu</h2>
                <p><strong>MieowTruyenTranh</strong> cam kết bảo vệ quyền riêng tư và thông tin cá nhân của khách hàng. Chính sách này giải thích cách chúng tôi thu thập, sử dụng, lưu trữ và bảo vệ thông tin của bạn.</p>
                <p>Khi sử dụng dịch vụ của chúng tôi, bạn đồng ý với các điều khoản được nêu trong chính sách này.</p>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-database"></i> 1. Thông tin chúng tôi thu thập</h2>
                
                <h3>1.1. Thông tin cá nhân</h3>
                <ul>
                    <li><strong>Thông tin đăng ký:</strong> Tên đăng nhập, email, mật khẩu (đã mã hóa)</li>
                    <li><strong>Thông tin liên hệ:</strong> Họ tên, số điện thoại, địa chỉ giao hàng</li>
                    <li><strong>Thông tin thanh toán:</strong> Phương thức thanh toán (không lưu thông tin thẻ)</li>
                </ul>

                <h3>1.2. Thông tin tự động thu thập</h3>
                <ul>
                    <li>Địa chỉ IP, loại trình duyệt, thiết bị</li>
                    <li>Lịch sử duyệt web, trang đã xem</li>
                    <li>Cookies và công nghệ theo dõi tương tự</li>
                    <li>Thời gian truy cập, thời lượng sử dụng</li>
                </ul>

                <h3>1.3. Thông tin từ bên thứ ba</h3>
                <ul>
                    <li>Thông tin từ mạng xã hội (nếu đăng nhập qua Facebook, Google)</li>
                    <li>Thông tin từ đối tác vận chuyển</li>
                </ul>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-tasks"></i> 2. Mục đích sử dụng thông tin</h2>
                <ul>
                    <li><strong>Xử lý đơn hàng:</strong> Xác nhận, đóng gói, vận chuyển sản phẩm</li>
                    <li><strong>Thanh toán:</strong> Xử lý giao dịch, xuất hóa đơn</li>
                    <li><strong>Hỗ trợ khách hàng:</strong> Giải đáp thắc mắc, xử lý khiếu nại</li>
                    <li><strong>Marketing:</strong> Gửi thông tin khuyến mãi, sản phẩm mới (nếu đồng ý)</li>
                    <li><strong>Cải thiện dịch vụ:</strong> Phân tích hành vi người dùng để tối ưu trải nghiệm</li>
                    <li><strong>Bảo mật:</strong> Phát hiện và ngăn chặn gian lận, spam</li>
                    <li><strong>Tuân thủ pháp luật:</strong> Đáp ứng yêu cầu từ cơ quan chức năng</li>
                </ul>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-lock"></i> 3. Bảo mật thông tin</h2>
                
                <h3>3.1. Biện pháp bảo mật kỹ thuật</h3>
                <ul>
                    <li><strong>Mã hóa SSL/TLS:</strong> Bảo vệ dữ liệu trong quá trình truyền tải</li>
                    <li><strong>Mã hóa mật khẩu:</strong> Sử dụng thuật toán hash mạnh (bcrypt)</li>
                    <li><strong>Firewall:</strong> Ngăn chặn truy cập trái phép</li>
                    <li><strong>Backup định kỳ:</strong> Sao lưu dữ liệu để phòng mất mát</li>
                    <li><strong>Giám sát 24/7:</strong> Theo dõi và phát hiện bất thường</li>
                </ul>

                <h3>3.2. Biện pháp quản lý</h3>
                <ul>
                    <li>Chỉ nhân viên được ủy quyền mới truy cập thông tin</li>
                    <li>Ký hợp đồng bảo mật với nhân viên và đối tác</li>
                    <li>Đào tạo nhân viên về bảo mật thông tin</li>
                    <li>Kiểm tra an ninh định kỳ</li>
                </ul>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-share-alt"></i> 4. Chia sẻ thông tin với bên thứ ba</h2>
                <p>Chúng tôi <strong>KHÔNG</strong> bán hoặc cho thuê thông tin cá nhân của bạn. Thông tin chỉ được chia sẻ trong các trường hợp sau:</p>
                <ul>
                    <li><strong>Đối tác vận chuyển:</strong> Tên, số điện thoại, địa chỉ để giao hàng</li>
                    <li><strong>Cổng thanh toán:</strong> Thông tin cần thiết để xử lý giao dịch</li>
                    <li><strong>Dịch vụ email/SMS:</strong> Để gửi thông báo đơn hàng</li>
                    <li><strong>Cơ quan pháp luật:</strong> Khi có yêu cầu hợp pháp</li>
                    <li><strong>Đối tác Marketing:</strong> Chỉ khi có sự đồng ý của bạn</li>
                </ul>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-cookie-bite"></i> 5. Cookies và công nghệ theo dõi</h2>
                <h3>5.1. Cookies là gì?</h3>
                <p>Cookies là các file nhỏ được lưu trên thiết bị của bạn để cải thiện trải nghiệm sử dụng.</p>

                <h3>5.2. Chúng tôi sử dụng cookies để:</h3>
                <ul>
                    <li>Ghi nhớ đăng nhập, giỏ hàng</li>
                    <li>Tùy chỉnh nội dung theo sở thích</li>
                    <li>Phân tích lưu lượng truy cập</li>
                    <li>Hiển thị quảng cáo phù hợp</li>
                </ul>

                <h3>5.3. Quản lý cookies</h3>
                <p>Bạn có thể tắt cookies trong cài đặt trình duyệt, nhưng một số tính năng có thể không hoạt động đúng.</p>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-user-shield"></i> 6. Quyền của bạn</h2>
                <ul>
                    <li><strong>Quyền truy cập:</strong> Xem thông tin cá nhân chúng tôi lưu trữ</li>
                    <li><strong>Quyền chỉnh sửa:</strong> Cập nhật thông tin không chính xác</li>
                    <li><strong>Quyền xóa:</strong> Yêu cầu xóa tài khoản và dữ liệu</li>
                    <li><strong>Quyền từ chối:</strong> Không nhận email marketing</li>
                    <li><strong>Quyền hạn chế:</strong> Giới hạn cách chúng tôi sử dụng dữ liệu</li>
                    <li><strong>Quyền khiếu nại:</strong> Liên hệ cơ quan bảo vệ dữ liệu nếu vi phạm</li>
                </ul>
                <div class="info-box">
                    <i class="fas fa-lightbulb"></i>
                    <p>Để thực hiện các quyền trên, vui lòng liên hệ: <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                </div>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-clock"></i> 7. Lưu trữ thông tin</h2>
                <ul>
                    <li><strong>Tài khoản hoạt động:</strong> Lưu trữ vô thời hạn cho đến khi bạn yêu cầu xóa</li>
                    <li><strong>Lịch sử đơn hàng:</strong> Lưu trong 3 năm theo quy định pháp luật</li>
                    <li><strong>Hóa đơn:</strong> Lưu trong 10 năm theo quy định thuế</li>
                    <li><strong>Cookies:</strong> Tự động xóa sau 30-365 ngày tùy loại</li>
                </ul>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-child"></i> 8. Bảo vệ trẻ em</h2>
                <p>Dịch vụ của chúng tôi dành cho người từ 13 tuổi trở lên. Chúng tôi không cố ý thu thập thông tin từ trẻ em dưới 13 tuổi.</p>
                <p>Nếu phát hiện thông tin từ trẻ em, chúng tôi sẽ xóa ngay lập tức. Phụ huynh vui lòng liên hệ nếu phát hiện.</p>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-globe"></i> 9. Chuyển giao dữ liệu quốc tế</h2>
                <p>Dữ liệu của bạn được lưu trữ tại Việt Nam. Trong trường hợp sử dụng dịch vụ cloud quốc tế (Google, AWS), chúng tôi đảm bảo:</p>
                <ul>
                    <li>Nhà cung cấp có chứng nhận bảo mật quốc tế</li>
                    <li>Ký hợp đồng bảo vệ dữ liệu</li>
                    <li>Mã hóa dữ liệu trước khi chuyển</li>
                </ul>
            </section>

            <section class="privacy-section">
                <h2><i class="fas fa-bell"></i> 10. Thay đổi chính sách</h2>
                <p>Chúng tôi có thể cập nhật chính sách này để phản ánh:</p>
                <ul>
                    <li>Thay đổi trong hoạt động kinh doanh</li>
                    <li>Yêu cầu pháp lý mới</li>
                    <li>Công nghệ bảo mật tiên tiến hơn</li>
                </ul>
                <p>Thay đổi quan trọng sẽ được thông báo qua email hoặc banner trên website.</p>
            </section>

            <section class="privacy-section contact-section">
                <h2><i class="fas fa-envelope"></i> 11. Liên hệ</h2>
                <p>Nếu có thắc mắc về chính sách bảo mật, vui lòng liên hệ:</p>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Hotline</strong>
                            <span>0888941220</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Địa chỉ</strong>
                            <span>Thuận An, Bình Dương</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="privacy-footer">
            <div class="footer-badges">
                <div class="badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>Bảo mật SSL</span>
                </div>
                <div class="badge">
                    <i class="fas fa-lock"></i>
                    <span>Mã hóa dữ liệu</span>
                </div>
                <div class="badge">
                    <i class="fas fa-check-circle"></i>
                    <span>Tuân thủ pháp luật</span>
                </div>
            </div>
            <p><i class="fas fa-heart"></i> Chúng tôi cam kết bảo vệ quyền riêng tư của bạn</p>
            <a href="<?php echo SITE_URL; ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại trang chủ
            </a>
        </div>
    </div>
</div>

<style>
.privacy-page {
    padding: 60px 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #1e1b4b 0%, #5b21b6 100%);
}

.privacy-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 40px 20px;
    background: rgba(30, 27, 75, 0.8);
    border-radius: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.privacy-header h1 {
    font-size: 42px;
    background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 15px;
}

.privacy-header .last-updated {
    color: #9ca3af;
    font-size: 14px;
}

.privacy-content {
    background: rgba(30, 27, 75, 0.95);
    border-radius: 20px;
    padding: 40px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    box-shadow: 0 20px 60px rgba(124, 58, 237, 0.3);
}

.privacy-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
}

.privacy-section:last-child {
    border-bottom: none;
}

.privacy-section h2 {
    color: #a78bfa;
    font-size: 24px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.privacy-section h2 i {
    color: #ec4899;
}

.privacy-section h3 {
    color: #fbbf24;
    font-size: 18px;
    margin: 25px 0 15px;
}

.privacy-section p {
    color: #d1d5db;
    line-height: 1.8;
    margin-bottom: 15px;
}

.privacy-section ul {
    list-style: none;
    padding-left: 0;
}

.privacy-section ul li {
    color: #d1d5db;
    line-height: 1.8;
    margin-bottom: 12px;
    padding-left: 25px;
    position: relative;
}

.privacy-section ul li:before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
}

.privacy-section strong {
    color: #fbbf24;
}

.info-box {
    background: rgba(59, 130, 246, 0.1);
    border: 2px solid rgba(59, 130, 246, 0.3);
    border-radius: 12px;
    padding: 20px;
    margin: 20px 0;
    display: flex;
    gap: 15px;
    align-items: flex-start;
}

.info-box i {
    color: #fbbf24;
    font-size: 24px;
    flex-shrink: 0;
}

.info-box p {
    margin: 0;
    color: #d1d5db;
}

.info-box a {
    color: #a78bfa;
    text-decoration: none;
}

.info-box a:hover {
    color: #ec4899;
}

.contact-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.contact-item {
    background: rgba(124, 58, 237, 0.1);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    gap: 15px;
    align-items: center;
}

.contact-item i {
    color: #ec4899;
    font-size: 24px;
}

.contact-item strong {
    display: block;
    color: #a78bfa;
    margin-bottom: 5px;
}

.contact-item span,
.contact-item a {
    color: #d1d5db;
    text-decoration: none;
}

.contact-item a:hover {
    color: #ec4899;
}

.privacy-footer {
    text-align: center;
    margin-top: 50px;
    padding: 30px;
    background: rgba(30, 27, 75, 0.8);
    border-radius: 20px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.footer-badges {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.badge {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: rgba(16, 185, 129, 0.1);
    border: 2px solid rgba(16, 185, 129, 0.3);
    border-radius: 50px;
}

.badge i {
    color: #10b981;
    font-size: 20px;
}

.badge span {
    color: #d1d5db;
    font-weight: 600;
    font-size: 14px;
}

.privacy-footer p {
    color: #9ca3af;
    margin-bottom: 20px;
}

.privacy-footer p i {
    color: #ec4899;
}

.btn-back {
    display: inline-block;
    padding: 14px 30px;
    background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(124, 58, 237, 0.5);
}

@media (max-width: 768px) {
    .privacy-header h1 {
        font-size: 28px;
    }
    
    .privacy-content {
        padding: 20px;
    }
    
    .privacy-section h2 {
        font-size: 20px;
    }
    
    .contact-info {
        grid-template-columns: 1fr;
    }
    
    .footer-badges {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php require_once '../in/footer.php'; ?>
