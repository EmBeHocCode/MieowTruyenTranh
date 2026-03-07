<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Câu hỏi thường gặp - " . SITE_NAME;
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
                    <i class="fas fa-question-circle"></i> Câu hỏi thường gặp (FAQ)
                </h1>
                <p style="color: var(--text-muted); font-size: 18px;">Giải đáp những thắc mắc phổ biến của khách hàng</p>
            </section>
            
            <div class="content-page">
                <div class="faq-categories">
                    <button class="faq-cat-btn active" onclick="filterFAQ('all')">
                        <i class="fas fa-th"></i> Tất cả
                    </button>
                    <button class="faq-cat-btn" onclick="filterFAQ('order')">
                        <i class="fas fa-shopping-cart"></i> Đặt hàng
                    </button>
                    <button class="faq-cat-btn" onclick="filterFAQ('payment')">
                        <i class="fas fa-credit-card"></i> Thanh toán
                    </button>
                    <button class="faq-cat-btn" onclick="filterFAQ('shipping')">
                        <i class="fas fa-truck"></i> Vận chuyển
                    </button>
                    <button class="faq-cat-btn" onclick="filterFAQ('return')">
                        <i class="fas fa-undo"></i> Đổi trả
                    </button>
                    <button class="faq-cat-btn" onclick="filterFAQ('account')">
                        <i class="fas fa-user"></i> Tài khoản
                    </button>
                </div>
                
                <div class="faq-list">
                    <!-- Đặt hàng -->
                    <div class="faq-item" data-category="order">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Làm thế nào để đặt hàng trên website?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Để đặt hàng, bạn làm theo các bước sau:</p>
                            <ol>
                                <li>Chọn sản phẩm và click "Thêm vào giỏ hàng"</li>
                                <li>Vào giỏ hàng kiểm tra sản phẩm</li>
                                <li>Click "Thanh toán" và điền thông tin giao hàng</li>
                                <li>Chọn phương thức thanh toán</li>
                                <li>Xác nhận đơn hàng</li>
                            </ol>
                            <p>Bạn sẽ nhận được email xác nhận đơn hàng ngay sau đó.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="order">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Tôi có thể đặt hàng không cần tài khoản không?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Có, bạn có thể đặt hàng với tư cách khách (guest checkout). Tuy nhiên, tạo tài khoản sẽ giúp bạn:</p>
                            <ul>
                                <li>Theo dõi đơn hàng dễ dàng</li>
                                <li>Lưu địa chỉ giao hàng</li>
                                <li>Nhận thông báo khuyến mãi</li>
                                <li>Tích điểm thành viên</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="order">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Tôi có thể hủy hoặc sửa đơn hàng sau khi đặt không?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Bạn có thể hủy/sửa đơn hàng trong vòng <strong>30 phút</strong> sau khi đặt bằng cách:</p>
                            <ul>
                                <li>Gọi hotline: <strong>0888941220</strong></li>
                                <li>Email: mieowshopsite@gmail.com</li>
                            </ul>
                            <p>Sau 30 phút, đơn hàng sẽ được xử lý và không thể thay đổi.</p>
                        </div>
                    </div>
                    
                    <!-- Thanh toán -->
                    <div class="faq-item" data-category="payment">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Tôi có thể thanh toán bằng những phương thức nào?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Chúng tôi hỗ trợ các phương thức thanh toán sau:</p>
                            <ul>
                                <li><strong>COD:</strong> Thanh toán khi nhận hàng</li>
                                <li><strong>Chuyển khoản ngân hàng:</strong> Vietcombank, Techcombank, MB Bank...</li>
                                <li><strong>Thẻ tín dụng/ghi nợ:</strong> Visa, Mastercard, JCB</li>
                                <li><strong>Ví điện tử:</strong> Momo, ZaloPay, VNPay, ShopeePay</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="payment">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Có bị tính phí khi thanh toán online không?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p><strong>Không.</strong> Tất cả phí giao dịch thanh toán online đều do MieowShop chịu. Bạn chỉ cần thanh toán đúng giá trị đơn hàng.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="payment">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Tôi đã chuyển khoản nhưng chưa thấy xác nhận?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Thông thường, chúng tôi xác nhận thanh toán trong vòng <strong>30 phút - 2 giờ</strong> trong giờ làm việc. Nếu chuyển khoản ngoài giờ, đơn sẽ được xác nhận vào sáng hôm sau.</p>
                            <p>Nếu quá thời gian trên chưa nhận xác nhận, vui lòng liên hệ hotline: <strong>0123 456 789</strong></p>
                        </div>
                    </div>
                    
                    <!-- Vận chuyển -->
                    <div class="faq-item" data-category="shipping">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Thời gian giao hàng là bao lâu?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <ul>
                                <li><strong>Bình Dương, HCM:</strong> Trong ngày hoặc 1-2 ngày</li>
                                <li><strong>Tỉnh thành khác:</strong> 3-7 ngày</li>
                                <li><strong>Vùng xa, hải đảo:</strong> 8-19 ngày</li>
                            </ul>
                            <p>Thời gian có thể kéo dài hơn trong dịp lễ, tết hoặc thời tiết xấu.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="shipping">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Phí vận chuyển được tính như thế nào?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <ul>
                                <li><strong>Đơn từ 300.000đ:</strong> Miễn phí vận chuyển toàn quốc</li>
                                <li><strong>Đơn dưới 300.000đ:</strong> 15.000đ - 50.000đ tùy khu vực</li>
                                <li><strong>Phí COD:</strong> 15.000đ (miễn phí nếu đơn > 500.000đ)</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="shipping">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Làm sao để theo dõi đơn hàng?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Bạn có thể theo dõi đơn hàng bằng cách:</p>
                            <ol>
                                <li>Đăng nhập tài khoản → Đơn hàng của tôi</li>
                                <li>Click vào link tracking trong email xác nhận</li>
                                <li>Gọi hotline cung cấp mã đơn hàng</li>
                            </ol>
                        </div>
                    </div>
                    
                    <!-- Đổi trả -->
                    <div class="faq-item" data-category="return">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Chính sách đổi trả như thế nào?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Chúng tôi chấp nhận đổi trả trong <strong>7 ngày</strong> kể từ ngày nhận hàng nếu:</p>
                            <ul>
                                <li>Sản phẩm lỗi do nhà sản xuất</li>
                                <li>Giao sai sản phẩm</li>
                                <li>Hàng bị hư hỏng khi vận chuyển</li>
                                <li>Sản phẩm còn nguyên tem, chưa qua sử dụng</li>
                            </ul>
                            <p>Chi tiết xem tại: <a href="return.php">Chính sách đổi trả</a></p>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="return">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Tôi phải trả phí vận chuyển khi đổi trả không?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <ul>
                                <li><strong>Lỗi do shop:</strong> Miễn phí hoàn toàn</li>
                                <li><strong>Khách đổi ý:</strong> Khách chịu phí vận chuyển 2 chiều</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="return">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Bao lâu tôi nhận được tiền hoàn lại?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sau khi chúng tôi nhận và kiểm tra hàng trả (1-2 ngày), tiền sẽ được hoàn:</p>
                            <ul>
                                <li><strong>Chuyển khoản ngân hàng:</strong> 3-5 ngày làm việc</li>
                                <li><strong>Thẻ tín dụng/ví điện tử:</strong> 5-7 ngày làm việc</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Tài khoản -->
                    <div class="faq-item" data-category="account">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Làm sao để đăng ký tài khoản?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <ol>
                                <li>Click "Đăng ký" ở góc phải màn hình</li>
                                <li>Điền email, mật khẩu, số điện thoại</li>
                                <li>Xác nhận qua email</li>
                                <li>Hoàn tất!</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="account">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Tôi quên mật khẩu, phải làm sao?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <ol>
                                <li>Click "Quên mật khẩu" ở trang đăng nhập</li>
                                <li>Nhập email đã đăng ký</li>
                                <li>Kiểm tra email và click link reset</li>
                                <li>Tạo mật khẩu mới</li>
                            </ol>
                            <p>Nếu không nhận được email, kiểm tra thư mục Spam hoặc liên hệ: <strong>0123 456 789</strong></p>
                        </div>
                    </div>
                    
                    <div class="faq-item" data-category="account">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <h3>Chương trình tích điểm thành viên hoạt động ra sao?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Mỗi đơn hàng thành công, bạn nhận:</p>
                            <ul>
                                <li><strong>1 điểm / 10.000đ</strong> giá trị đơn hàng</li>
                                <li><strong>100 điểm = 10.000đ</strong> giảm giá cho đơn sau</li>
                                <li>Điểm tích lũy có hạn 12 tháng</li>
                            </ul>
                            <p>Ví dụ: Đơn 500.000đ → Nhận 50 điểm → Tương đương 5.000đ</p>
                        </div>
                    </div>
                </div>
                
                <div class="still-have-questions">
                    <h2><i class="fas fa-headset"></i> Vẫn còn thắc mắc?</h2>
                    <p>Nếu không tìm thấy câu trả lời, liên hệ ngay với chúng tôi:</p>
                    <div class="contact-options">
                        <a href="tel:0123456789" class="contact-btn">
                            <i class="fas fa-phone"></i>
                            <span>0123 456 789</span>
                        </a>
                        <a href="mailto:mieowshopsite@gmail.com" class="contact-btn">
                            <i class="fas fa-envelope"></i>
                            <span>mieowshopsite@gmail.com</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
    
    <script>
    function toggleAnswer(element) {
        const faqItem = element.parentElement;
        const answer = faqItem.querySelector('.faq-answer');
        const icon = element.querySelector('i');
        
        // Toggle active class
        faqItem.classList.toggle('active');
        
        // Rotate icon
        if (faqItem.classList.contains('active')) {
            icon.style.transform = 'rotate(180deg)';
            answer.style.maxHeight = answer.scrollHeight + 'px';
        } else {
            icon.style.transform = 'rotate(0deg)';
            answer.style.maxHeight = '0';
        }
    }
    
    function filterFAQ(category) {
        const items = document.querySelectorAll('.faq-item');
        const buttons = document.querySelectorAll('.faq-cat-btn');
        
        // Update active button
        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.closest('.faq-cat-btn').classList.add('active');
        
        // Filter items
        items.forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
    </script>
</body>
</html>

<style>
.faq-categories {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 30px;
    padding: 20px;
    background: rgba(30, 27, 75, 0.6);
    border-radius: 15px;
}

.faq-cat-btn {
    padding: 12px 25px;
    background: transparent;
    border: 2px solid rgba(124, 58, 237, 0.5);
    border-radius: 25px;
    color: rgba(255, 255, 255, 0.8);
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.faq-cat-btn:hover,
.faq-cat-btn.active {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border-color: var(--primary-purple);
    color: white;
    transform: translateY(-2px);
}

.faq-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.faq-item {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6), rgba(91, 33, 182, 0.4));
    border-radius: 12px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    overflow: hidden;
    transition: all 0.3s;
}

.faq-item:hover {
    border-color: var(--primary-purple);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
}

.faq-question {
    padding: 20px 25px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.faq-question h3 {
    color: white;
    font-size: 18px;
    margin: 0;
}

.faq-question i {
    color: var(--primary-purple);
    font-size: 20px;
    transition: transform 0.3s;
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
    padding: 0 25px;
}

.faq-item.active .faq-answer {
    padding: 0 25px 20px 25px;
}

.faq-answer p {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.8;
    margin: 10px 0;
}

.faq-answer ul,
.faq-answer ol {
    color: rgba(255, 255, 255, 0.9);
    margin: 10px 0;
    padding-left: 25px;
}

.faq-answer li {
    margin: 8px 0;
    line-height: 1.6;
}

.faq-answer a {
    color: var(--primary-purple);
    text-decoration: none;
}

.still-have-questions {
    margin-top: 50px;
    padding: 40px;
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.3), rgba(236, 72, 153, 0.3));
    border-radius: 20px;
    text-align: center;
    border: 3px solid var(--primary-purple);
}

.still-have-questions h2 {
    color: white;
    font-size: 32px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.still-have-questions p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 18px;
    margin-bottom: 30px;
}

.contact-options {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.contact-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 25px 35px;
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    border-radius: 15px;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
    min-width: 180px;
}

.contact-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.6);
}

.contact-btn i {
    font-size: 35px;
}

.contact-btn span {
    font-size: 16px;
    font-weight: 600;
}
</style>
