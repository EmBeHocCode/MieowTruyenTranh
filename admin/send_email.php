<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../in/config.php';
require_once 'admin_layout.php';

// Kiểm tra quyền admin
if (!isAdmin()) {
    redirect('/');
}

// Lấy danh sách users
try {
    $db = new Database();
    $conn = $db->connect();
    
    $stmt = $conn->query("SELECT id, username, email, full_name FROM users WHERE email IS NOT NULL AND email != '' ORDER BY username ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_users = count($users);
} catch (Exception $e) {
    $users = [];
    $total_users = 0;
}

startAdminLayout();
?>

<style>
    .email-composer {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 30px;
        margin-top: 20px;
    }

    .composer-main {
        background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
        border-radius: 15px;
        padding: 30px;
        border: 2px solid rgba(124, 58, 237, 0.3);
    }

    .composer-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .sidebar-card {
        background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
        border-radius: 15px;
        padding: 20px;
        border: 2px solid rgba(124, 58, 237, 0.3);
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(124, 58, 237, 0.3);
    }

    .card-icon {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #7c3aed, #ec4899);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: white;
    }

    .card-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #e5e7eb;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #e5e7eb;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .form-label .required {
        color: #ec4899;
    }

    .form-label .hint {
        font-size: 12px;
        font-weight: 400;
        color: #9ca3af;
        margin-left: 5px;
    }

    .form-control {
        width: 100%;
        padding: 14px 16px;
        background: rgba(30, 27, 75, 0.6);
        border: 2px solid rgba(124, 58, 237, 0.3);
        border-radius: 10px;
        color: #ffffff !important;
        font-size: 14px;
        transition: all 0.3s;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #7c3aed;
        background: rgba(30, 27, 75, 0.8);
        box-shadow: 0 0 15px rgba(124, 58, 237, 0.3);
        color: #ffffff !important;
    }

    .form-control::placeholder {
        color: #6b7280;
    }

    textarea.form-control {
        min-height: 400px;
        resize: vertical;
        font-family: system-ui, -apple-system, sans-serif;
        line-height: 1.6;
        color: #ffffff !important;
    }

    textarea.email-recipients {
        min-height: 150px !important;
        font-size: 15px;
        letter-spacing: 0.3px;
    }

    .quick-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .quick-btn {
        padding: 6px 14px;
        background: rgba(124, 58, 237, 0.2);
        border: 1px solid rgba(124, 58, 237, 0.4);
        border-radius: 6px;
        color: #a78bfa;
        cursor: pointer;
        font-size: 12px;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .quick-btn:hover {
        background: rgba(124, 58, 237, 0.4);
        border-color: #7c3aed;
        transform: translateY(-1px);
    }

    .template-list {
        display: grid;
        gap: 12px;
    }

    .template-item {
        padding: 14px;
        background: rgba(124, 58, 237, 0.1);
        border: 2px solid rgba(124, 58, 237, 0.3);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .template-item:hover {
        background: rgba(124, 58, 237, 0.2);
        border-color: #7c3aed;
        transform: translateX(5px);
    }

    .template-item h4 {
        margin: 0 0 6px 0;
        color: #a78bfa;
        font-size: 14px;
        font-weight: 600;
    }

    .template-item p {
        margin: 0;
        font-size: 12px;
        color: #9ca3af;
        line-height: 1.4;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 15px;
    }

    .stat-box {
        background: rgba(124, 58, 237, 0.15);
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        border: 1px solid rgba(124, 58, 237, 0.3);
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #a78bfa;
        display: block;
    }

    .stat-label {
        font-size: 11px;
        color: #9ca3af;
        margin-top: 4px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-send {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #7c3aed, #ec4899);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-send:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(124, 58, 237, 0.5);
    }

    .btn-send:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: none;
        align-items: center;
        gap: 12px;
    }

    .alert.show {
        display: flex;
        animation: slideDown 0.3s ease;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.2);
        border: 2px solid rgba(16, 185, 129, 0.4);
        color: #10b981;
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.2);
        border: 2px solid rgba(239, 68, 68, 0.4);
        color: #ef4444;
    }

    .loading {
        border: 3px solid rgba(124, 58, 237, 0.3);
        border-top: 3px solid #7c3aed;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 1200px) {
        .email-composer {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1><i class="fas fa-envelope"></i> Gửi Email</h1>
        <p style="color: #9ca3af; margin-top: 8px;">Gửi email marketing, thông báo đến khách hàng</p>
    </div>
</div>

<div id="alertBox" class="alert">
    <i class="fas fa-check-circle" style="font-size: 20px;"></i>
    <span id="alertMessage"></span>
</div>

<div class="email-composer">
    <!-- Main Composer -->
    <div class="composer-main">
        <form id="emailForm" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">
                    Tên người gửi <span class="required">*</span>
                    <span class="hint">Tên hiển thị trong email</span>
                </label>
                <input type="text" name="sender_name" class="form-control" value="MieowShop Admin" placeholder="Ví dụ: MieowShop Support" required>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Email người nhận <span class="required">*</span>
                    <span class="hint">Nhiều email cách nhau bởi dấu phẩy hoặc xuống dòng</span>
                </label>
                <textarea name="recipient_emails" id="recipientEmails" class="form-control email-recipients" rows="8" placeholder="email1@example.com, email2@example.com&#10;hoặc mỗi email một dòng" required></textarea>
                <div class="quick-actions">
                    <button type="button" class="quick-btn" onclick="selectAllUsers()">
                        <i class="fas fa-users"></i> Chọn tất cả (<?php echo $total_users; ?>)
                    </button>
                    <button type="button" class="quick-btn" onclick="clearRecipients()">
                        <i class="fas fa-times"></i> Xóa tất cả
                    </button>
                    <button type="button" class="quick-btn" onclick="showUserList()">
                        <i class="fas fa-list"></i> Danh sách users
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Tiêu đề email <span class="required">*</span>
                </label>
                <input type="text" name="subject" class="form-control" placeholder="Ví dụ: Ưu đãi đặc biệt dành cho bạn" required>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Nội dung email <span class="required">*</span>
                    <span class="hint">Hỗ trợ HTML. Dùng {name} để hiển thị tên người nhận</span>
                </label>
                <textarea name="message" id="emailMessage" class="form-control" placeholder="Nhập nội dung email ở đây...&#10;&#10;Bạn có thể sử dụng HTML hoặc văn bản thường.&#10;&#10;Ví dụ: Xin chào {name}, chúng tôi có ưu đãi đặc biệt dành cho bạn!" required></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-paperclip"></i> File đính kèm (tùy chọn)
                    <span class="hint">Tối đa 5MB/file</span>
                </label>
                <input type="file" name="attachments[]" id="fileInput" class="form-control" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="padding: 10px;">
            </div>

            <button type="submit" id="sendBtn" class="btn-send">
                <i class="fas fa-paper-plane"></i>
                <span>Gửi Email Ngay</span>
            </button>
        </form>
    </div>

    <!-- Sidebar -->
    <div class="composer-sidebar">
        <!-- Templates -->
        <div class="sidebar-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3>Mẫu Email</h3>
            </div>
            <div class="template-list">
                <div class="template-item" onclick="useTemplate('welcome')">
                    <h4><i class="fas fa-star"></i> Chào mừng</h4>
                    <p>Email chào mừng khách hàng mới</p>
                </div>
                <div class="template-item" onclick="useTemplate('promotion')">
                    <h4><i class="fas fa-gift"></i> Khuyến mãi</h4>
                    <p>Thông báo chương trình ưu đãi</p>
                </div>
                <div class="template-item" onclick="useTemplate('update')">
                    <h4><i class="fas fa-bell"></i> Cập nhật</h4>
                    <p>Thông báo cập nhật mới</p>
                </div>
                <div class="template-item" onclick="useTemplate('newsletter')">
                    <h4><i class="fas fa-newspaper"></i> Tin tức</h4>
                    <p>Bản tin định kỳ cho khách hàng</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="sidebar-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Thống kê</h3>
            </div>
            <div class="stats-grid">
                <div class="stat-box">
                    <span class="stat-value"><?php echo $total_users; ?></span>
                    <span class="stat-label">Tổng Users</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value" id="selectedCount">0</span>
                    <span class="stat-label">Đã chọn</span>
                </div>
            </div>
        </div>

        <!-- Tips -->
        <div class="sidebar-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3>Mẹo</h3>
            </div>
            <div style="color: #9ca3af; font-size: 13px; line-height: 1.6;">
                <p style="margin-bottom: 10px;">• Dùng <code style="background: rgba(124,58,237,0.2); padding: 2px 6px; border-radius: 4px; color: #a78bfa;">{name}</code> để cá nhân hóa</p>
                <p style="margin-bottom: 10px;">• Test với 1-2 email trước</p>
                <p style="margin-bottom: 10px;">• Tiêu đề ngắn gọn, hấp dẫn</p>
                <p style="margin: 0;">• Tránh spam words</p>
            </div>
        </div>
    </div>
</div>

<script>
const allUsers = <?php echo json_encode($users); ?>;

function selectAllUsers() {
    const emails = allUsers.map(u => u.email).join(', ');
    document.getElementById('recipientEmails').value = emails;
    updateSelectedCount();
}

function clearRecipients() {
    document.getElementById('recipientEmails').value = '';
    updateSelectedCount();
}

function updateSelectedCount() {
    const text = document.getElementById('recipientEmails').value;
    const emails = text.split(/[\s,;]+/).filter(e => e.includes('@'));
    document.getElementById('selectedCount').textContent = emails.length;
}

document.getElementById('recipientEmails').addEventListener('input', updateSelectedCount);

function showUserList() {
    let list = 'Danh sách ' + allUsers.length + ' users:\n\n';
    allUsers.forEach((u, i) => {
        list += `${i+1}. ${u.full_name || u.username} - ${u.email}\n`;
    });
    alert(list);
}

function useTemplate(type) {
    const templates = {
        welcome: {
            subject: 'Chào mừng bạn đến với MieowShop! 🎉',
            message: `Xin chào {name},

Cảm ơn bạn đã đăng ký tài khoản tại MieowShop! 

Chúng tôi rất vui được đồng hành cùng bạn trong hành trình khám phá thế giới truyện tranh đầy màu sắc.

🎁 Đặc biệt cho bạn:
- Giảm 10% cho đơn hàng đầu tiên
- Miễn phí vận chuyển với đơn từ 200k
- Điểm thưởng tích lũy cho mỗi đơn hàng

Hãy bắt đầu mua sắm ngay hôm nay!

Trân trọng,
MieowShop Team`
        },
        promotion: {
            subject: 'Ưu đãi độc quyền - Giảm đến 50%! 🔥',
            message: `Xin chào {name},

Chương trình KHUYẾN MÃI LỚN đang chờ bạn!

🎯 Ưu đãi đặc biệt:
✓ Giảm 50% cho truyện bestseller
✓ Mua 2 tặng 1 cho truyện manga
✓ Freeship toàn quốc

⏰ Chỉ còn 3 ngày!
Đừng bỏ lỡ cơ hội này!

Mua ngay: [Link]

Trân trọng,
MieowShop Team`
        },
        update: {
            subject: 'Cập nhật mới từ MieowShop 📢',
            message: `Xin chào {name},

Chúng tôi có tin tức mới muốn chia sẻ với bạn!

📌 Có gì mới:
- Ra mắt bộ sưu tập truyện mới nhất
- Cải thiện trải nghiệm mua sắm
- Thêm phương thức thanh toán

Ghé thăm website để khám phá ngay!

Cảm ơn bạn đã ủng hộ MieowShop.

Trân trọng,
MieowShop Team`
        },
        newsletter: {
            subject: 'Bản tin tuần này - Top truyện hot 📚',
            message: `Xin chào {name},

Đây là bản tin tuần này từ MieowShop!

📚 TOP TRUYỆN HOT NHẤT:
1. One Piece tập mới nhất
2. Spy x Family
3. Chainsaw Man
4. Jujutsu Kaisen

💝 Đặc biệt tuần này:
- Flash sale mỗi ngày
- Tích điểm x2
- Quà tặng cho đơn từ 500k

Chúc bạn một tuần vui vẻ!

MieowShop Team`
        }
    };

    const template = templates[type];
    if (template) {
        document.querySelector('[name="subject"]').value = template.subject;
        document.getElementById('emailMessage').value = template.message;
    }
}

// Handle form submission
document.getElementById('emailForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('sendBtn');
    const originalHTML = btn.innerHTML;
    
    // Show loading
    btn.disabled = true;
    btn.innerHTML = '<div class="loading"></div> <span>Đang gửi...</span>';
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('process_send_email.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Play success sound
            const emailSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
            emailSuccessSound.volume = 0.5;
            emailSuccessSound.play().catch(err => console.log('Sound prevented:', err));
            
            showAlert(result.message, 'success');
            this.reset();
            updateSelectedCount();
        } else {
            // Play error sound
            const emailErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
            emailErrorSound.volume = 0.5;
            emailErrorSound.play().catch(err => console.log('Sound prevented:', err));
            
            showAlert(result.message, 'error');
        }
    } catch (error) {
        // Play error sound
        const emailErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
        emailErrorSound.volume = 0.5;
        emailErrorSound.play().catch(err => console.log('Sound prevented:', err));
        
        showAlert('Lỗi: ' + error.message, 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    }
});

function showAlert(message, type) {
    const alertBox = document.getElementById('alertBox');
    const alertMessage = document.getElementById('alertMessage');
    const icon = alertBox.querySelector('i');
    
    alertMessage.textContent = message;
    alertBox.className = 'alert show alert-' + type;
    
    if (type === 'success') {
        icon.className = 'fas fa-check-circle';
    } else {
        icon.className = 'fas fa-exclamation-circle';
    }
    
    setTimeout(() => {
        alertBox.classList.remove('show');
    }, 5000);
}
</script>

<?php
renderAdminLayout('Gửi Email');
?>
