<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../in/config.php';
require_once 'staff_layout.php';

// Kiểm tra quyền staff hoặc admin
if (!isAdminOrStaff()) {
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

startStaffLayout();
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
        background: linear-gradient(135deg, #10b981, #059669);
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
        border: 2px solid rgba(16, 185, 129, 0.3);
        border-radius: 10px;
        color: #ffffff !important;
        font-size: 14px;
        transition: all 0.3s;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #10b981;
        background: rgba(30, 27, 75, 0.8);
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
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
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(16, 185, 129, 0.4);
        border-radius: 6px;
        color: #10b981;
        cursor: pointer;
        font-size: 12px;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .quick-btn:hover {
        background: rgba(16, 185, 129, 0.4);
        border-color: #10b981;
        transform: translateY(-1px);
    }

    .template-list {
        display: grid;
        gap: 12px;
    }

    .template-item {
        padding: 14px;
        background: rgba(16, 185, 129, 0.1);
        border: 2px solid rgba(16, 185, 129, 0.3);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .template-item:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: #10b981;
        transform: translateX(5px);
    }

    .template-item h4 {
        margin: 0 0 6px 0;
        color: #10b981;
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
        background: rgba(16, 185, 129, 0.15);
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #10b981;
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
        background: linear-gradient(135deg, #10b981, #059669);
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
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.5);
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
        border: 3px solid rgba(16, 185, 129, 0.3);
        border-top: 3px solid #10b981;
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
        <p style="color: #9ca3af; margin-top: 8px;">Gửi email thông báo, hỗ trợ khách hàng</p>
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
                <input type="text" name="sender_name" class="form-control" value="MieowShop Support" placeholder="Ví dụ: MieowShop Support" required>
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
                <input type="text" name="subject" class="form-control" placeholder="Ví dụ: Thông báo về đơn hàng của bạn" required>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Nội dung email <span class="required">*</span>
                    <span class="hint">Hỗ trợ HTML. Dùng {name} để hiển thị tên người nhận</span>
                </label>
                <textarea name="message" id="emailMessage" class="form-control" placeholder="Nhập nội dung email ở đây...&#10;&#10;Bạn có thể sử dụng HTML hoặc văn bản thường.&#10;&#10;Ví dụ: Xin chào {name}, chúng tôi cập nhật về đơn hàng của bạn." required></textarea>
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
                <div class="template-item" onclick="useTemplate('order_update')">
                    <h4><i class="fas fa-box"></i> Cập nhật đơn hàng</h4>
                    <p>Thông báo trạng thái đơn hàng</p>
                </div>
                <div class="template-item" onclick="useTemplate('support')">
                    <h4><i class="fas fa-headset"></i> Hỗ trợ khách hàng</h4>
                    <p>Phản hồi yêu cầu hỗ trợ</p>
                </div>
                <div class="template-item" onclick="useTemplate('promotion')">
                    <h4><i class="fas fa-gift"></i> Khuyến mãi</h4>
                    <p>Thông báo ưu đãi đặc biệt</p>
                </div>
                <div class="template-item" onclick="useTemplate('thank_you')">
                    <h4><i class="fas fa-heart"></i> Cảm ơn</h4>
                    <p>Email cảm ơn khách hàng</p>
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
                <p style="margin-bottom: 10px;">• Dùng <code style="background: rgba(16,185,129,0.2); padding: 2px 6px; border-radius: 4px; color: #10b981;">{name}</code> để cá nhân hóa</p>
                <p style="margin-bottom: 10px;">• Kiểm tra chính tả trước khi gửi</p>
                <p style="margin-bottom: 10px;">• Tiêu đề rõ ràng, dễ hiểu</p>
                <p style="margin: 0;">• Nội dung ngắn gọn, súc tích</p>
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
        order_update: {
            subject: 'Cập nhật đơn hàng #[Mã đơn] - MieowShop',
            message: `Xin chào {name},

Chúng tôi xin thông báo về tình trạng đơn hàng của bạn:

📦 Mã đơn hàng: #[Nhập mã đơn]
📍 Trạng thái: [Đang xử lý/Đang giao/Đã giao]
🚚 Thời gian dự kiến: [Ngày giao hàng]

Bạn có thể theo dõi đơn hàng của mình tại trang "Đơn hàng của tôi".

Cảm ơn bạn đã mua sắm tại MieowShop!

Trân trọng,
MieowShop Support Team`
        },
        support: {
            subject: 'Phản hồi yêu cầu hỗ trợ - MieowShop',
            message: `Xin chào {name},

Cảm ơn bạn đã liên hệ với MieowShop!

Chúng tôi đã nhận được yêu cầu hỗ trợ của bạn và xin phản hồi như sau:

[Nhập nội dung phản hồi ở đây]

Nếu bạn cần thêm hỗ trợ, vui lòng liên hệ:
📧 Email: mieowshopsite@gmail.com
📞 Hotline: [Số hotline]

Chúng tôi luôn sẵn sàng phục vụ bạn!

Trân trọng,
MieowShop Support Team`
        },
        promotion: {
            subject: 'Ưu đãi đặc biệt dành cho bạn! 🎁',
            message: `Xin chào {name},

Chúng tôi có tin vui dành cho bạn!

🎯 Ưu đãi đặc biệt:
✓ Giảm [X]% cho tất cả sản phẩm
✓ Freeship đơn từ [X]k
✓ Tặng voucher [X]k

⏰ Thời gian: [Ngày bắt đầu] - [Ngày kết thúc]

Đừng bỏ lỡ cơ hội này!
Mua sắm ngay tại: [Link website]

Trân trọng,
MieowShop Team`
        },
        thank_you: {
            subject: 'Cảm ơn bạn - MieowShop 💝',
            message: `Xin chào {name},

Cảm ơn bạn đã tin tưởng và mua sắm tại MieowShop!

Chúng tôi rất vui khi được phục vụ bạn. Hy vọng bạn hài lòng với sản phẩm và dịch vụ của chúng tôi.

🎁 Đặc biệt dành cho bạn:
- Điểm thưởng: [X] điểm
- Ưu đãi lần mua sau: [X]%

Hẹn gặp lại bạn trong những đơn hàng tiếp theo!

Trân trọng,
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
        const response = await fetch('../admin/process_send_email.php', {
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
renderStaffLayout('Gửi Email');
?>
