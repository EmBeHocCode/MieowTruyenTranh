<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../../in/config.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <?php include '../../in/head.php'; ?>
    <title>Liên hệ - <?php echo SITE_NAME; ?></title>
    <style>
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 40px 0;
        }
        
        .contact-info {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.95), rgba(91, 33, 182, 0.95));
            padding: 40px;
            border-radius: 15px;
        }
        
        .contact-info h3 {
            color: white;
            font-size: 24px;
            margin-bottom: 30px;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
            color: white;
        }
        
        .info-item i {
            font-size: 24px;
            color: var(--primary-purple);
            width: 30px;
        }
        
        .info-item div h4 {
            margin-bottom: 5px;
            font-size: 16px;
        }
        
        .info-item div p {
            color: var(--text-muted);
            margin: 0;
        }
        
        .contact-form {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.95), rgba(91, 33, 182, 0.95));
            padding: 40px;
            border-radius: 15px;
        }
        
        .contact-form h3 {
            color: white;
            font-size: 24px;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: white;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-group label span {
            color: #ff6b6b;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid rgba(124, 58, 237, 0.3);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 15px rgba(124, 58, 237, 0.4);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.4);
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            display: none;
        }
        
        .alert.show {
            display: block;
            animation: slideInDown 0.3s ease;
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border: 2px solid #10b981;
            color: #6ee7b7;
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.2);
            border: 2px solid #ef4444;
            color: #fca5a5;
        }
        
        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .btn-submit .spinner {
            display: none;
            width: 16px;
            height: 16px;
            border: 2px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        
        .btn-submit.loading .spinner {
            display: inline-block;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-input-label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border: 2px dashed rgba(124, 58, 237, 0.3);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-input-label:hover {
            border-color: var(--primary-purple);
            background: rgba(124, 58, 237, 0.1);
        }
        
        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: -9999px;
        }
        
        .file-name {
            color: var(--text-muted);
            font-size: 14px;
        }
        
        .selected-files {
            margin-top: 10px;
        }
        
        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            background: rgba(124, 58, 237, 0.1);
            border: 1px solid rgba(124, 58, 237, 0.3);
            border-radius: 6px;
            margin-bottom: 8px;
        }
        
        .file-item-info {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
        }
        
        .file-item-info i {
            color: var(--primary-purple);
        }
        
        .file-item-name {
            color: white;
            font-size: 14px;
        }
        
        .file-item-size {
            color: var(--text-muted);
            font-size: 12px;
        }
        
        .file-item-remove {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid #ef4444;
            color: #fca5a5;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-item-remove:hover {
            background: #ef4444;
            color: white;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .social-links a {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(124, 58, 237, 0.2);
            border-radius: 50%;
            color: white;
            font-size: 20px;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: var(--primary-purple);
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../../in/header.php'; ?>
    
    <div class="page-wrapper">
        <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
            <section class="page-header">
                <h2 class="section-title">
                    <i class="fas fa-headset"></i> Liên hệ với chúng tôi
                </h2>
                <p class="result-count">
                    Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7
                </p>
            </section>
            
            <div class="contact-container">
                <div class="contact-info">
                    <h3><i class="fas fa-info-circle"></i> Thông tin liên hệ</h3>
                    
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Địa chỉ</h4>
                            <p><?php echo htmlspecialchars($site_settings['contact_address'] ?? '123 Đường ABC, Phường XYZ, Bình Dương, Việt Nam'); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Điện thoại</h4>
                            <?php if (!empty($site_settings['contact_hotline'])): ?>
                            <p>Hotline: <?php echo htmlspecialchars($site_settings['contact_hotline']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($site_settings['contact_mobile'])): ?>
                            <p>Mobile: <?php echo htmlspecialchars($site_settings['contact_mobile']); ?></p>
                            <?php elseif (!empty($site_settings['contact_phone'])): ?>
                            <p><?php echo htmlspecialchars($site_settings['contact_phone']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <?php if (!empty($site_settings['contact_email'])): ?>
                            <p><?php echo htmlspecialchars($site_settings['contact_email']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($site_settings['contact_email_secondary'])): ?>
                            <p><?php echo htmlspecialchars($site_settings['contact_email_secondary']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Giờ làm việc</h4>
                            <?php if (!empty($site_settings['working_hours_weekday'])): ?>
                            <p><?php echo htmlspecialchars($site_settings['working_hours_weekday']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($site_settings['working_hours_weekend'])): ?>
                            <p><?php echo htmlspecialchars($site_settings['working_hours_weekend']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div style="margin-top: 40px;">
                        <h4 style="color: white; margin-bottom: 15px;">Theo dõi chúng tôi</h4>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                    <h3><i class="fas fa-paper-plane"></i> Gửi tin nhắn</h3>
                    
                    <div id="alertBox" class="alert"></div>
                    
                    <form id="contactForm" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Họ và tên <span>*</span></label>
                            <input type="text" name="name" id="name" required placeholder="Nhập họ và tên của bạn">
                        </div>
                        
                        <div class="form-group">
                            <label>Email <span>*</span></label>
                            <input type="email" name="email" id="email" required placeholder="example@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="phone" id="phone" placeholder="0123 456 789">
                        </div>
                        
                        <div class="form-group">
                            <label>Tiêu đề</label>
                            <input type="text" name="subject" id="subject" placeholder="Tiêu đề tin nhắn">
                        </div>
                        
                        <div class="form-group">
                            <label>Nội dung <span>*</span></label>
                            <textarea name="message" id="message" required placeholder="Nhập nội dung tin nhắn của bạn..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>File đính kèm (tùy chọn - tối đa 5 files, mỗi file max 5MB)</label>
                            <div class="file-input-wrapper">
                                <label class="file-input-label" for="attachments">
                                    <i class="fas fa-paperclip"></i>
                                    <span class="file-name">Chọn nhiều file</span>
                                </label>
                                <input type="file" name="attachments[]" id="attachments" accept="image/*,.pdf,.doc,.docx,.txt" multiple>
                            </div>
                            <div id="selectedFiles" class="selected-files"></div>
                        </div>
                        
                        <button type="submit" class="btn-submit" id="submitBtn">
                            <span class="spinner"></span>
                            <i class="fas fa-paper-plane"></i> Gửi tin nhắn
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../../in/footer.php'; ?>
    
    <script>
    // Biến lưu trữ files đã chọn
    let selectedFiles = [];
    
    // Hàm format kích thước file
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
    
    // Xử lý hiển thị files khi chọn
    document.getElementById('attachments').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const maxFiles = 5;
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        // Kiểm tra số lượng file
        if (selectedFiles.length + files.length > maxFiles) {
            alert(`Chỉ được chọn tối đa ${maxFiles} files!`);
            return;
        }
        
        // Kiểm tra kích thước và thêm vào danh sách
        files.forEach(file => {
            if (file.size > maxSize) {
                alert(`File "${file.name}" quá lớn (max 5MB)!`);
                return;
            }
            
            selectedFiles.push(file);
        });
        
        // Hiển thị danh sách files
        displaySelectedFiles();
        
        // Reset input
        e.target.value = '';
    });
    
    // Hàm hiển thị danh sách files đã chọn
    function displaySelectedFiles() {
        const container = document.getElementById('selectedFiles');
        const fileNameSpan = document.querySelector('.file-name');
        
        if (selectedFiles.length === 0) {
            container.innerHTML = '';
            fileNameSpan.textContent = 'Chọn nhiều file';
            return;
        }
        
        fileNameSpan.textContent = `Đã chọn ${selectedFiles.length} file(s)`;
        
        container.innerHTML = selectedFiles.map((file, index) => `
            <div class="file-item">
                <div class="file-item-info">
                    <i class="fas fa-file"></i>
                    <div>
                        <div class="file-item-name">${file.name}</div>
                        <div class="file-item-size">${formatFileSize(file.size)}</div>
                    </div>
                </div>
                <button type="button" class="file-item-remove" onclick="removeFile(${index})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `).join('');
    }
    
    // Hàm xóa file
    function removeFile(index) {
        selectedFiles.splice(index, 1);
        displaySelectedFiles();
    }
    
    // Xử lý submit form
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const alertBox = document.getElementById('alertBox');
        
        // Disable button và hiện spinner
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        
        // Ẩn alert cũ
        alertBox.classList.remove('show', 'alert-success', 'alert-error');
        
        // Tạo FormData
        const formData = new FormData(this);
        
        // Thêm các files đã chọn vào FormData
        selectedFiles.forEach((file, index) => {
            formData.append('attachments[]', file);
        });
        
        try {
            const response = await fetch('send_contact.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            // Hiện thông báo
            alertBox.classList.add('show');
            
            if (result.success) {
                // Play success sound
                const contactSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
                contactSuccessSound.volume = 0.5;
                contactSuccessSound.play().catch(err => console.log('Sound prevented:', err));
                
                alertBox.classList.add('alert-success');
                alertBox.innerHTML = '<i class="fas fa-check-circle"></i> ' + result.message;
                
                // Reset form
                document.getElementById('contactForm').reset();
                
                // Reset files
                selectedFiles = [];
                displaySelectedFiles();
                
                // Scroll to top để thấy thông báo
                document.querySelector('.contact-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                alertBox.classList.add('alert-error');
                alertBox.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + result.message;
            }
            
        } catch (error) {
            alertBox.classList.add('show', 'alert-error');
            alertBox.innerHTML = '<i class="fas fa-exclamation-circle"></i> Có lỗi xảy ra: ' + error.message;
        } finally {
            // Enable button và ẩn spinner
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
        }
    });
    </script>
</body>
</html>
