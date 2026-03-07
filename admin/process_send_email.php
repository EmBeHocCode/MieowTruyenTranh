<?php
/**
 * Xử lý admin gửi email cho users
 */
// BẮT BUỘC: Bắt mọi output trước JSON
ob_start();

// Tắt hiển thị lỗi ra màn hình (ghi vào log thay vì)
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once '../in/config.php';
require_once '../PHPMailer/src/PHPMailer.php';
require_once '../PHPMailer/src/SMTP.php';
require_once '../PHPMailer/src/Exception.php';

// Xóa mọi output không mong muốn từ config.php
ob_clean();

// Bây giờ mới set header JSON
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Kiểm tra quyền admin
if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thực hiện chức năng này!']);
    exit;
}

// Kiểm tra POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Lấy dữ liệu từ form
$sender_name = isset($_POST['sender_name']) ? trim($_POST['sender_name']) : 'MieowShop';
$recipient_emails = isset($_POST['recipient_emails']) ? trim($_POST['recipient_emails']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Xử lý file đính kèm
$attachments = [];
if (isset($_FILES['attachments']) && is_array($_FILES['attachments']['name'])) {
    $fileCount = count($_FILES['attachments']['name']);
    
    for ($i = 0; $i < $fileCount; $i++) {
        if ($_FILES['attachments']['error'][$i] === UPLOAD_ERR_OK) {
            // Kiểm tra kích thước file (max 5MB mỗi file)
            if ($_FILES['attachments']['size'][$i] > 5 * 1024 * 1024) {
                echo json_encode(['success' => false, 'message' => 'File ' . $_FILES['attachments']['name'][$i] . ' quá lớn (max 5MB)']);
                exit;
            }
            
            $attachments[] = [
                'tmp_name' => $_FILES['attachments']['tmp_name'][$i],
                'name' => $_FILES['attachments']['name'][$i]
            ];
        }
    }
}

// Validate dữ liệu
if (empty($sender_name) || empty($recipient_emails) || empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin!']);
    exit;
}

// Parse emails từ textarea (hỗ trợ xuống dòng hoặc dấu phẩy)
$email_list = preg_split('/[\s,;]+/', $recipient_emails, -1, PREG_SPLIT_NO_EMPTY);
$email_list = array_unique(array_filter($email_list, function($email) {
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}));

if (empty($email_list)) {
    echo json_encode(['success' => false, 'message' => 'Không có email hợp lệ nào!']);
    exit;
}

// Gửi email cho từng địa chỉ
$successCount = 0;
$failedCount = 0;
$errors = [];

foreach ($email_list as $recipient_email) {
    $mail = new PHPMailer(true);
    
    try {
        // Cấu hình SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'mieowshopsite@gmail.com';
        $mail->Password = 'epcwmwxuobpvapow'; // Thử password từ ảnh: wcbb nols mapw bnlf
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL thay vì TLS
        $mail->Port = 465; // Đổi sang 465
        $mail->CharSet = 'UTF-8';
        
        // Debug mode - PHẢI TẮT vì làm hỏng JSON response
        $mail->SMTPDebug = 0;
        
        // Thêm options cho Gmail
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        // Người gửi (sử dụng tên tùy chỉnh)
        $mail->setFrom('mieowshopsite@gmail.com', $sender_name);
        
        // Người nhận
        $mail->addAddress($recipient_email);

        // Thay thế {name} trong message (dùng phần trước @ của email làm tên)
        $recipientName = explode('@', $recipient_email)[0];
        $personalizedMessage = str_replace('{name}', $recipientName, $message);
        
        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = $subject;
        
        $emailBody = "
        <!DOCTYPE html>
        <html lang='vi'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                    line-height: 1.6; 
                    color: #1f2937; 
                    background: #f3f4f6;
                    padding: 20px;
                }
                .email-wrapper {
                    max-width: 600px;
                    margin: 0 auto;
                    background: #ffffff;
                    border-radius: 16px;
                    overflow: hidden;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
                }
                .header { 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                    padding: 40px 30px;
                    text-align: center;
                    position: relative;
                }
                .header::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" xmlns=\"http://www.w3.org/2000/svg\"%%3E%3Cpath d=\"M0 0h60v60H0z\" fill=\"none\"/%3E%3Cpath d=\"M30 0L60 30 30 60 0 30z\" fill=\"%23ffffff\" opacity=\"0.05\"/%3E%3C/svg%3E');
                    opacity: 0.5;
                }
                .logo {
                    font-size: 48px;
                    margin-bottom: 12px;
                    animation: float 3s ease-in-out infinite;
                    position: relative;
                    z-index: 1;
                }
                @keyframes float {
                    0%, 100% { transform: translateY(0px); }
                    50% { transform: translateY(-10px); }
                }
                .brand-name {
                    color: white;
                    font-size: 28px;
                    font-weight: 700;
                    margin: 0;
                    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    position: relative;
                    z-index: 1;
                    letter-spacing: 1px;
                }
                .content { 
                    padding: 40px 35px;
                    background: #ffffff;
                }
                .greeting {
                    font-size: 18px;
                    color: #374151;
                    margin-bottom: 20px;
                }
                .greeting strong {
                    color: #667eea;
                    font-weight: 600;
                }
                .message-box {
                    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
                    padding: 25px;
                    border-left: 4px solid #667eea;
                    border-radius: 12px;
                    margin: 25px 0;
                    white-space: pre-wrap;
                    line-height: 1.8;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                    font-size: 15px;
                    color: #374151;
                }
                .divider {
                    height: 1px;
                    background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
                    margin: 30px 0;
                }
                .footer { 
                    background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
                    padding: 30px;
                    text-align: center;
                }
                .footer-content {
                    color: #d1d5db;
                    font-size: 13px;
                    line-height: 1.8;
                }
                .footer-content a {
                    color: #a78bfa;
                    text-decoration: none;
                    font-weight: 500;
                }
                .footer-content a:hover {
                    color: #c4b5fd;
                }
                .social-links {
                    margin: 20px 0 15px;
                }
                .social-links a {
                    display: inline-block;
                    width: 36px;
                    height: 36px;
                    line-height: 36px;
                    background: rgba(167, 139, 250, 0.2);
                    border-radius: 50%;
                    margin: 0 6px;
                    color: #a78bfa;
                    text-decoration: none;
                    font-size: 16px;
                    transition: all 0.3s;
                }
                .copyright {
                    color: #9ca3af;
                    font-size: 12px;
                    margin-top: 15px;
                    padding-top: 15px;
                    border-top: 1px solid rgba(255,255,255,0.1);
                }
                @media only screen and (max-width: 600px) {
                    body { padding: 10px; }
                    .content { padding: 25px 20px; }
                    .header { padding: 30px 20px; }
                    .brand-name { font-size: 24px; }
                    .logo { font-size: 40px; }
                }
            </style>
        </head>
        <body>
            <div class='email-wrapper'>
                <div class='header'>
                    <div class='logo'>🐱</div>
                    <h1 class='brand-name'>MieowShop</h1>
                </div>
                
                <div class='content'>
                    <p class='greeting'>Xin chào <strong>{$recipientName}</strong>,</p>
                    
                    <div class='message-box'>" . nl2br(htmlspecialchars($personalizedMessage)) . "</div>
                    
                    <div class='divider'></div>
                    
                    <p style='color: #6b7280; font-size: 14px; text-align: center;'>
                        Cảm ơn bạn đã đồng hành cùng <strong style='color: #667eea;'>MieowShop</strong>! 🎉
                    </p>
                </div>
                
                <div class='footer'>
                    <div class='footer-content'>
                        <p style='margin-bottom: 8px;'><strong style='color: #fff;'>📧 Email này được gửi từ MieowShop</strong></p>
                        <p>Nếu bạn có thắc mắc, liên hệ: <a href='mailto:mieowshopsite@gmail.com'>mieowshopsite@gmail.com</a></p>
                        
                        <div class='social-links'>
                            <a href='#'>📘</a>
                            <a href='#'>📷</a>
                            <a href='#'>🐦</a>
                        </div>
                        
                        <div class='copyright'>
                            © 2025 MieowShop. All rights reserved.<br>
                            Nơi tri thức hội tụ - Truyện tranh chất lượng cao
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->Body = $emailBody;
        $mail->AltBody = strip_tags($personalizedMessage);

        // Thêm file đính kèm
        if (!empty($attachments)) {
            foreach ($attachments as $file) {
                $mail->addAttachment($file['tmp_name'], $file['name']);
            }
        }

        // Gửi email
        $mail->send();
        $successCount++;
        
    } catch (Exception $e) {
        $failedCount++;
        // Lấy cả SMTP error nếu có
        $errorMsg = $mail->ErrorInfo ?: $e->getMessage();
        $errors[] = $recipient_email . ': ' . $errorMsg;
        
        // Log chi tiết để debug
        error_log("Email send failed to {$recipient_email}: {$errorMsg}");
    }
}

// Trả về kết quả
if ($successCount > 0) {
    $message = "Đã gửi thành công {$successCount} email";
    
    if ($failedCount > 0) {
        $message .= " và thất bại {$failedCount} email.";
        if (!empty($errors)) {
            $message .= " Lỗi: " . implode('; ', array_slice($errors, 0, 3));
        }
    } else {
        $message .= "!";
    }
    
    echo json_encode([
        'success' => true, 
        'message' => $message,
        'stats' => [
            'success' => $successCount,
            'failed' => $failedCount
        ]
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Không gửi được email nào! ' . (!empty($errors) ? implode('; ', $errors) : '')
    ]);
}

// Flush output buffer và kết thúc
ob_end_flush();
?>
