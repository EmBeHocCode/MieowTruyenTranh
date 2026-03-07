<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../in/config.php';

// Kiểm tra quyền admin
if (!isAdmin()) {
    redirect('/');
}

// Lấy danh sách users
try {
    $db = new Database();
    $conn = $db->connect();
    
    $stmt = $conn->query("SELECT id, username, email, full_name FROM users ORDER BY username ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $users = [];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gửi Email - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- TinyMCE Editor -->
    <script src="https://cdn.tiny.mce.com/1/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        :root {
            --primary-purple: #7c3aed;
            --dark-purple: #5b21b6;
            --light-purple: #a78bfa;
            --galaxy-pink: #ec4899;
            --galaxy-blue: #3b82f6;
            --success-green: #10b981;
            --warning-yellow: #f59e0b;
            --galaxy-dark: #0f0a1f;
            --galaxy-darker: #1a0b2e;
            --text-light: #e5e7eb;
            --text-muted: #9ca3af;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--galaxy-darker) 0%, var(--galaxy-dark) 100%);
            color: var(--text-light);
            margin: 0;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-main {
            margin-left: 260px;
            flex: 1;
            padding: 0;
            background: linear-gradient(135deg, var(--galaxy-darker) 0%, var(--galaxy-dark) 100%);
            min-height: 100vh;
        }

        .admin-header {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.95) 0%, rgba(91, 33, 182, 0.95) 100%);
            padding: 30px 40px;
            border-bottom: 2px solid rgba(124, 58, 237, 0.3);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .admin-header h1 {
            margin: 0;
            font-size: 32px;
            background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .breadcrumb {
            color: var(--text-muted);
            font-size: 14px;
        }

        .breadcrumb a {
            color: var(--light-purple);
            text-decoration: none;
        }

        .admin-content {
            padding: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .email-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        .email-form-section {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
            border-radius: 15px;
            padding: 30px;
            border: 2px solid rgba(124, 58, 237, 0.3);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(124, 58, 237, 0.3);
        }

        .section-header h2 {
            margin: 0;
            font-size: 20px;
            color: var(--text-light);
        }

        .section-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 10px;
            font-size: 15px;
        }
        
        .form-label .required {
            color: var(--galaxy-pink);
        }

        .form-label .hint {
            font-size: 12px;
            font-weight: 400;
            color: var(--text-muted);
            margin-left: 5px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 14px 16px;
            background: rgba(30, 27, 75, 0.6);
            border: 2px solid rgba(124, 58, 237, 0.3);
            border-radius: 10px;
            color: var(--text-light);
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary-purple);
            background: rgba(30, 27, 75, 0.8);
            box-shadow: 0 0 15px rgba(124, 58, 237, 0.3);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
            font-family: 'Courier New', monospace;
        }

        .quick-select {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .quick-select-btn {
            padding: 6px 12px;
            background: rgba(124, 58, 237, 0.2);
            border: 1px solid rgba(124, 58, 237, 0.4);
            border-radius: 6px;
            color: var(--light-purple);
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .quick-select-btn:hover {
            background: rgba(124, 58, 237, 0.4);
            border-color: var(--primary-purple);
        }

        /* Rich Editor Wrapper */
        .editor-wrapper {
            border: 2px solid rgba(124, 58, 237, 0.3);
            border-radius: 10px;
            overflow: hidden;
            background: rgba(30, 27, 75, 0.6);
        }

        /* Templates */
        .templates-section {
            display: grid;
            gap: 15px;
            margin-bottom: 20px;
        }

        .template-card {
            padding: 15px;
            background: rgba(124, 58, 237, 0.1);
            border: 2px solid rgba(124, 58, 237, 0.3);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .template-card:hover {
            background: rgba(124, 58, 237, 0.2);
            border-color: var(--primary-purple);
            transform: translateY(-2px);
        }

        .template-card h4 {
            margin: 0 0 8px 0;
            color: var(--light-purple);
            font-size: 14px;
        }

        .template-card p {
            margin: 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        /* File Upload */
        .file-upload-area {
            border: 2px dashed rgba(124, 58, 237, 0.4);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            background: rgba(30, 27, 75, 0.4);
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload-area:hover {
            border-color: var(--primary-purple);
            background: rgba(30, 27, 75, 0.6);
        }

        .file-upload-area i {
            font-size: 32px;
            color: var(--light-purple);
            margin-bottom: 10px;
        }

        .uploaded-files {
            margin-top: 15px;
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            background: rgba(124, 58, 237, 0.1);
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .file-remove {
            color: var(--galaxy-pink);
            cursor: pointer;
            padding: 5px 10px;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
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
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Sidebar Panel */
        .sidebar-panel {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .panel-card {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
            border-radius: 15px;
            padding: 20px;
            border: 2px solid rgba(124, 58, 237, 0.3);
        }

        .panel-card h3 {
            margin: 0 0 15px 0;
            font-size: 16px;
            color: var(--light-purple);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .stat-item {
            background: rgba(124, 58, 237, 0.1);
            padding: 12px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--light-purple);
        }

        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border: 2px solid rgba(16, 185, 129, 0.4);
            color: var(--success-green);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.2);
            border: 2px solid rgba(239, 68, 68, 0.4);
            color: #ef4444;
        }

        .loading-spinner {
            border: 3px solid rgba(124, 58, 237, 0.3);
            border-top: 3px solid var(--primary-purple);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .email-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .admin-main {
                margin-left: 0;
            }
            
            .admin-content {
                padding: 20px;
            }
        }
            margin: 5px;
            font-size: 14px;
        }
        
        .user-badge .remove-user {
            cursor: pointer;
            font-size: 16px;
            opacity: 0.8;
            transition: opacity 0.3s;
        }
        
        .user-badge .remove-user:hover {
            opacity: 1;
        }
        
        .selected-users {
            min-height: 60px;
            padding: 15px;
            background: rgba(30, 27, 75, 0.3);
            border: 2px dashed rgba(124, 58, 237, 0.4);
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        .template-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }
        
        .template-btn {
            padding: 10px 20px;
            border: 2px solid var(--primary-purple);
            background: rgba(124, 58, 237, 0.1);
            color: var(--light-purple);
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 600;
        }
        
        .template-btn:hover {
            background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.4);
        }
        
        .file-list {
            margin-top: 10px;
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            background: rgba(30, 27, 75, 0.5);
            border: 1px solid rgba(124, 58, 237, 0.3);
            border-radius: 8px;
            margin-bottom: 8px;
            color: var(--text-light);
        }

        .file-item .remove-file {
            cursor: pointer;
            color: var(--galaxy-pink);
            transition: all 0.3s;
        }

        .file-item .remove-file:hover {
            transform: scale(1.2);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-purple), var(--galaxy-pink));
            border: none;
            padding: 14px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.5);
        }

        .btn-secondary {
            background: rgba(124, 58, 237, 0.2);
            border: 2px solid var(--primary-purple);
            padding: 12px 30px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 10px;
            color: var(--light-purple);
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: rgba(124, 58, 237, 0.4);
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 2px solid;
            display: none;
        }

        .alert.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border-color: rgba(34, 197, 94, 0.5);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.5);
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border-color: rgba(59, 130, 246, 0.5);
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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--light-purple);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            margin-bottom: 20px;
        }

        .back-link:hover {
            color: var(--galaxy-pink);
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-book"></i> MieowTruyenTranh</h2>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="products.php" class="nav-item">
                <i class="fas fa-book"></i>
                <span>Sản phẩm</span>
            </a>
            <a href="categories.php" class="nav-item">
                <i class="fas fa-th-large"></i>
                <span>Chủ đề</span>
            </a>
            <a href="orders.php" class="nav-item">
                <i class="fas fa-shopping-cart"></i>
                <span>Đơn hàng</span>
            </a>
            <a href="users.php" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Người dùng</span>
            </a>
            <a href="reviews.php" class="nav-item">
                <i class="fas fa-star"></i>
                <span>Đánh giá</span>
            </a>
            <a href="shipping_partners.php" class="nav-item">
                <i class="fas fa-truck"></i>
                <span>Đối tác vận chuyển</span>
            </a>
            <a href="settings.php" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Cài đặt</span>
            </a>
            <a href="send_email.php" class="nav-item active">
                <i class="fas fa-envelope"></i>
                <span>Gửi Email</span>
            </a>
            <hr>
            <a href="../index.php" class="nav-item">
                <i class="fas fa-home"></i>
                <span>Trang chủ</span>
            </a>
            <a href="../auth/logout.php" class="nav-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Đăng xuất</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <h1><i class="fas fa-envelope"></i> Gửi Email</h1>
            <div class="admin-user">
                <i class="fas fa-user-shield"></i>
                Admin
            </div>
        </header>

        <div class="admin-content">
            <div id="alertBox" class="alert"></div>

            <div class="email-section">
                
                <form id="sendEmailForm" enctype="multipart/form-data">
                    <!-- Tên người gửi -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i> Tên người gửi <span class="required">*</span>
                        </label>
                        <input type="text" class="form-control" name="sender_name" id="senderName" required 
                               placeholder="VD: MieowShop, Admin Nguyễn Văn A..." value="MieowShop Admin">
                        <small style="color: var(--text-muted); display: block; margin-top: 8px;">
                            <i class="fas fa-info-circle"></i> Tên hiển thị khi khách hàng nhận email
                        </small>
                    </div>

                    <!-- Email người nhận -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i> Email người nhận <span class="required">*</span>
                        </label>
                        <textarea class="form-control" name="recipient_emails" id="recipientEmails" 
                                  rows="4" required 
                                  placeholder="Nhập email người nhận, mỗi email một dòng:
nguyenvana@gmail.com
tranthib@gmail.com
levanc@yahoo.com"></textarea>
                        <small style="color: var(--text-muted); display: block; margin-top: 8px;">
                            <i class="fas fa-info-circle"></i> Nhập mỗi email trên một dòng, hoặc cách nhau bằng dấu phẩy
                        </small>
                    </div>
                    
                    <!-- Tiêu đề -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-heading"></i> Tiêu đề email <span class="required">*</span>
                        </label>
                        <input type="text" class="form-control" name="subject" id="subject" required 
                               placeholder="VD: Khuyến mãi đặc biệt - Giảm 50%">
                    </div>
                    
                    <!-- Templates mẫu -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-bookmark"></i> Mẫu có sẵn:
                        </label>
                        <div class="template-buttons">
                            <button type="button" class="template-btn" onclick="useTemplate('welcome')">
                                <i class="fas fa-user-plus"></i> Chào mừng
                            </button>
                            <button type="button" class="template-btn" onclick="useTemplate('promotion')">
                                <i class="fas fa-tag"></i> Khuyến mãi
                            </button>
                            <button type="button" class="template-btn" onclick="useTemplate('notification')">
                                <i class="fas fa-bell"></i> Thông báo
                            </button>
                            <button type="button" class="template-btn" onclick="useTemplate('thankyou')">
                                <i class="fas fa-heart"></i> Cảm ơn
                            </button>
                        </div>
                    </div>
                    
                    <!-- Nội dung -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-file-alt"></i> Nội dung email <span class="required">*</span>
                        </label>
                        <textarea class="form-control" name="message" id="message" required 
                                  placeholder="Nhập nội dung email..."></textarea>
                        <small style="color: var(--text-muted); display: block; margin-top: 8px;">
                            <i class="fas fa-info-circle"></i> 
                            Sử dụng {name} để thay tên người nhận
                        </small>
                    </div>
                    
                    <!-- File đính kèm -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-paperclip"></i> File đính kèm (tùy chọn)
                        </label>
                        <div style="position: relative;">
                            <input type="file" class="form-control" name="attachments[]" id="attachments" 
                                   multiple accept="image/*,.pdf,.doc,.docx,.txt" 
                                   style="display: none;">
                            <button type="button" class="btn-secondary" onclick="document.getElementById('attachments').click()" 
                                    style="width: 100%; padding: 15px; display: flex; align-items: center; justify-content: center; gap: 10px;">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 20px;"></i>
                                <span>Chọn file để đính kèm</span>
                            </button>
                        </div>
                        <small style="color: var(--text-muted); display: block; margin-top: 8px;">
                            <i class="fas fa-info-circle"></i> Tối đa 5 files, mỗi file max 5MB (hỗ trợ: ảnh, PDF, Word, Text)
                        </small>
                        <div id="fileList" class="file-list"></div>
                    </div>
                    
                    <!-- Buttons -->
                    <div style="display: flex; gap: 15px; margin-top: 30px;">
                        <button type="submit" class="btn-primary" id="sendBtn">
                            <i class="fas fa-paper-plane"></i> Gửi Email
                        </button>
                        <a href="index.php" class="btn-secondary" style="text-decoration: none;">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
    <script>
        // Hiển thị files đã chọn
        document.getElementById('attachments').addEventListener('change', function(e) {
            const fileList = document.getElementById('fileList');
            const files = Array.from(e.target.files);
            
            if (files.length === 0) {
                fileList.innerHTML = '';
                return;
            }
            
            fileList.innerHTML = files.map((file, index) => `
                <div class="file-item">
                    <div>
                        <i class="fas fa-file"></i> ${file.name} (${formatFileSize(file.size)})
                    </div>
                    <span class="remove-file" onclick="removeFile(${index})">
                        <i class="fas fa-times-circle"></i>
                    </span>
                </div>
            `).join('');
        });
        
        function removeFile(index) {
            const input = document.getElementById('attachments');
            const dt = new DataTransfer();
            const files = Array.from(input.files);
            
            files.forEach((file, i) => {
                if (i !== index) dt.items.add(file);
            });
            
            input.files = dt.files;
            input.dispatchEvent(new Event('change'));
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }
        
        // Templates mẫu
        function useTemplate(type) {
            const templates = {
                welcome: {
                    subject: 'Chào mừng bạn đến với MieowShop!',
                    message: `Xin chào {name},\n\nChúng tôi rất vui mừng chào đón bạn đến với MieowShop!\n\nĐây là nơi bạn có thể tìm thấy những cuốn truyện tranh hay nhất với giá cả ưu đãi.\n\nĐặc biệt dành cho bạn: Giảm 10% cho đơn hàng đầu tiên!\n\nTrân trọng,\nMieowShop Team`
                },
                promotion: {
                    subject: '🔥 Flash Sale - Giảm đến 50%!',
                    message: `Xin chào {name},\n\n🎉 KHUYẾN MÃI ĐẶC BIỆT - CHỈ HÔM NAY!\n\n✨ Giảm đến 50% cho tất cả truyện tranh\n⏰ Thời gian có hạn: 24 giờ\n🚚 Miễn phí ship cho đơn từ 200k\n\nNhanh tay đặt hàng ngay hôm nay!\n\nTrân trọng,\nMieowShop Team`
                },
                notification: {
                    subject: 'Thông báo quan trọng từ MieowShop',
                    message: `Xin chào {name},\n\nChúng tôi có thông báo quan trọng:\n\n[Nội dung thông báo ở đây]\n\nNếu có thắc mắc, vui lòng liên hệ với chúng tôi.\n\nTrân trọng,\nMieowShop Team`
                },
                thankyou: {
                    subject: 'Cảm ơn bạn đã mua hàng tại MieowShop',
                    message: `Xin chào {name},\n\n💝 Cảm ơn bạn đã tin tưởng và mua hàng tại MieowShop!\n\nChúng tôi hy vọng bạn hài lòng với sản phẩm.\n\nĐừng quên chia sẻ trải nghiệm của bạn và nhận thêm ưu đãi!\n\nHẹn gặp lại bạn trong những đơn hàng tiếp theo.\n\nTrân trọng,\nMieowShop Team`
                }
            };
            
            const template = templates[type];
            document.getElementById('subject').value = template.subject;
            document.getElementById('message').value = template.message;
        }
        
        // Submit form
        document.getElementById('sendEmailForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const emails = document.getElementById('recipientEmails').value.trim();
            if (!emails) {
                showAlert('danger', 'Vui lòng nhập email người nhận!');
                return;
            }
            
            const sendBtn = document.getElementById('sendBtn');
            const originalText = sendBtn.innerHTML;
            
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('process_send_email.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert('success', result.message);
                    document.getElementById('sendEmailForm').reset();
                    document.getElementById('fileList').innerHTML = '';
                    document.getElementById('senderName').value = 'MieowShop Admin';
                } else {
                    showAlert('danger', result.message);
                }
                
            } catch (error) {
                showAlert('danger', 'Có lỗi xảy ra: ' + error.message);
            } finally {
                sendBtn.disabled = false;
                sendBtn.innerHTML = originalText;
            }
        });
        
        function showAlert(type, message) {
            const alertBox = document.getElementById('alertBox');
            alertBox.className = 'alert alert-' + type + ' show';
            alertBox.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i> ${message}`;
            
            // Scroll to top to see alert
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 5000);
        }
    </script>
</body>
</html>
