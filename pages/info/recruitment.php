<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';

$title = "Tuyển dụng - " . SITE_NAME;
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
                    <i class="fas fa-users"></i> Tuyển dụng
                </h1>
                <p style="color: var(--text-muted); font-size: 18px;">Gia nhập đội ngũ <?php echo SITE_NAME; ?> - Nơi đam mê truyện tranh được thắp sáng!</p>
            </section>
            
            <div class="content-page">
                <div class="recruitment-intro">
                    <h2><i class="fas fa-star"></i> Tại sao làm việc tại <?php echo SITE_NAME; ?>?</h2>
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <h3>Lương thưởng hấp dẫn</h3>
                            <p>Mức lương cạnh tranh + Thưởng theo hiệu suất</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-chart-line"></i>
                            <h3>Phát triển sự nghiệp</h3>
                            <p>Đào tạo liên tục, cơ hội thăng tiến rõ ràng</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-umbrella-beach"></i>
                            <h3>Chế độ nghỉ phép</h3>
                            <p>12 ngày phép/năm + Nghỉ lễ theo quy định</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-heartbeat"></i>
                            <h3>Bảo hiểm đầy đủ</h3>
                            <p>BHXH, BHYT, BHTN + Bảo hiểm sức khỏe</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-birthday-cake"></i>
                            <h3>Hoạt động team</h3>
                            <p>Du lịch, team building, sinh nhật tháng</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-book-reader"></i>
                            <h3>Đọc truyện miễn phí</h3>
                            <p>Truy cập không giới hạn tất cả truyện tranh</p>
                        </div>
                    </div>
                </div>
                
                <div class="jobs-section">
                    <h2><i class="fas fa-briefcase"></i> Vị trí đang tuyển</h2>
                    
                    <div class="job-card">
                        <div class="job-header">
                            <h3><i class="fas fa-laptop-code"></i> PHP Developer (Full-time)</h3>
                            <span class="job-badge hot">HOT</span>
                        </div>
                        <div class="job-details">
                            <p><i class="fas fa-map-marker-alt"></i> Bình Dương</p>
                            <p><i class="fas fa-dollar-sign"></i> 15-25 triệu VNĐ</p>
                            <p><i class="fas fa-clock"></i> Đăng ngày: 01/12/2025</p>
                        </div>
                        <div class="job-requirements">
                            <h4>Yêu cầu:</h4>
                            <ul>
                                <li>2+ năm kinh nghiệm PHP/Laravel</li>
                                <li>Thành thạo MySQL, Git</li>
                                <li>Có kinh nghiệm làm E-commerce là lợi thế</li>
                            </ul>
                        </div>
                        <button onclick="applyJob('PHP Developer')" class="btn-apply">Ứng tuyển ngay</button>
                    </div>
                    
                    <div class="job-card">
                        <div class="job-header">
                            <h3><i class="fas fa-paint-brush"></i> UI/UX Designer (Full-time)</h3>
                            <span class="job-badge new">MỚI</span>
                        </div>
                        <div class="job-details">
                            <p><i class="fas fa-map-marker-alt"></i> Bình Dương</p>
                            <p><i class="fas fa-dollar-sign"></i> 12-20 triệu VNĐ</p>
                            <p><i class="fas fa-clock"></i> Đăng ngày: 05/12/2025</p>
                        </div>
                        <div class="job-requirements">
                            <h4>Yêu cầu:</h4>
                            <ul>
                                <li>Thành thạo Figma, Adobe XD, Photoshop</li>
                                <li>Có portfolio thiết kế website/app</li>
                                <li>Am hiểu UX research và user testing</li>
                            </ul>
                        </div>
                        <button onclick="applyJob('UI/UX Designer')" class="btn-apply">Ứng tuyển ngay</button>
                    </div>
                    
                    <div class="job-card">
                        <div class="job-header">
                            <h3><i class="fas fa-chart-bar"></i> Marketing Executive (Full-time)</h3>
                        </div>
                        <div class="job-details">
                            <p><i class="fas fa-map-marker-alt"></i> Bình Dương</p>
                            <p><i class="fas fa-dollar-sign"></i> 10-15 triệu VNĐ</p>
                            <p><i class="fas fa-clock"></i> Đăng ngày: 08/12/2025</p>
                        </div>
                        <div class="job-requirements">
                            <h4>Yêu cầu:</h4>
                            <ul>
                                <li>1+ năm kinh nghiệm Digital Marketing</li>
                                <li>Thành thạo Facebook Ads, Google Ads</li>
                                <li>Yêu thích truyện tranh là lợi thế lớn</li>
                            </ul>
                        </div>
                        <button onclick="applyJob('Marketing Executive')" class="btn-apply">Ứng tuyển ngay</button>
                    </div>
                    
                    <div class="job-card">
                        <div class="job-header">
                            <h3><i class="fas fa-warehouse"></i> Nhân viên kho (Part-time)</h3>
                        </div>
                        <div class="job-details">
                            <p><i class="fas fa-map-marker-alt"></i> Bình Dương</p>
                            <p><i class="fas fa-dollar-sign"></i> Thỏa thuận</p>
                            <p><i class="fas fa-clock"></i> Đăng ngày: 10/12/2025</p>
                        </div>
                        <div class="job-requirements">
                            <h4>Yêu cầu:</h4>
                            <ul>
                                <li>Không yêu cầu kinh nghiệm</li>
                                <li>Chăm chỉ, cẩn thận, có trách nhiệm</li>
                                <li>Làm việc 4-6 giờ/ngày, linh hoạt ca</li>
                            </ul>
                        </div>
                        <button onclick="applyJob('Nhân viên kho')" class="btn-apply">Ứng tuyển ngay</button>
                    </div>
                </div>
                
                <div class="apply-section">
                    <h2><i class="fas fa-paper-plane"></i> Cách thức ứng tuyển</h2>
                    <p>Gửi CV về email: <a href="mailto:mieowshopsite@gmail.com">mieowshopsite@gmail.com</a></p>
                    <p>Tiêu đề email: <strong>[Vị trí ứng tuyển] - Họ tên</strong></p>
                    <p>Hoặc liên hệ hotline: <a href="tel:0888941220">0888 941 220</a> (Dr. Mieow - MR)</p>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../../in/footer.php'; ?>
    
    <script>
    function applyJob(jobTitle) {
        const email = 'hr@mieowshop.com';
        const subject = encodeURIComponent(`[${jobTitle}] - Ứng tuyển`);
        const body = encodeURIComponent(`Kính gửi HR Team,\n\nTôi muốn ứng tuyển vị trí ${jobTitle}.\n\nTrân trọng,`);
        window.location.href = `mailto:${email}?subject=${subject}&body=${body}`;
    }
    </script>
</body>
</html>

<style>
.recruitment-intro h2,
.jobs-section h2,
.apply-section h2 {
    color: var(--primary-purple);
    font-size: 28px;
    margin: 40px 0 25px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 25px 0;
}

.benefit-item {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    border: 2px solid rgba(124, 58, 237, 0.3);
    transition: all 0.3s;
}

.benefit-item:hover {
    transform: translateY(-5px);
    border-color: var(--primary-purple);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
}

.benefit-item i {
    font-size: 40px;
    color: var(--primary-purple);
    margin-bottom: 15px;
}

.benefit-item h3 {
    color: white;
    font-size: 18px;
    margin-bottom: 10px;
}

.benefit-item p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
}

.job-card {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.6));
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
    transition: all 0.3s;
}

.job-card:hover {
    border-color: var(--primary-purple);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
}

.job-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.job-header h3 {
    color: white;
    font-size: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.job-badge {
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.job-badge.hot {
    background: linear-gradient(135deg, #ff6b6b, #ee5a24);
    color: white;
}

.job-badge.new {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.job-details {
    display: flex;
    gap: 30px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.job-details p {
    color: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    gap: 8px;
}

.job-requirements h4 {
    color: var(--primary-purple);
    margin-bottom: 10px;
}

.job-requirements ul {
    list-style: none;
    padding: 0;
}

.job-requirements li {
    color: rgba(255, 255, 255, 0.9);
    padding: 5px 0 5px 25px;
    position: relative;
}

.job-requirements li::before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
}

.btn-apply {
    background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 15px;
    transition: all 0.3s;
}

.btn-apply:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.6);
}

.apply-section {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(236, 72, 153, 0.2));
    padding: 30px;
    border-radius: 15px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-top: 40px;
}

.apply-section p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 16px;
    margin: 10px 0;
}

.apply-section a {
    color: var(--primary-purple);
    text-decoration: none;
    font-weight: bold;
}

.apply-section a:hover {
    color: var(--galaxy-pink);
}
</style>
