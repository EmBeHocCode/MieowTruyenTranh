<?php
/**
 * Xử lý gửi email từ form liên hệ
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../in/config.php';
require_once '../../PHPMailer/src/PHPMailer.php';
require_once '../../PHPMailer/src/SMTP.php';
require_once '../../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Kiểm tra POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Lấy dữ liệu từ form
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Xử lý nhiều file đính kèm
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
                'name' => $_FILES['attachments']['name'][$i],
                'size' => $_FILES['attachments']['size'][$i]
            ];
        }
    }
}

// Validate dữ liệu
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin bắt buộc!']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email không hợp lệ!']);
    exit;
}

// Cấu hình email
$mail = new PHPMailer(true);

try {
    // Cấu hình SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'mieowshopsite@gmail.com';
    $mail->Password = 'epcwmwxuobpvapow'; // App Password đã test thành công
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL thay vì STARTTLS
    $mail->Port = 465; // Port 465 cho SSL
    $mail->CharSet = 'UTF-8';
    $mail->SMTPDebug = 0;
    
    // Options cho Gmail
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    // Người gửi (email của người điền form)
    $mail->setFrom('mieowshopsite@gmail.com', $name);
    $mail->addReplyTo($email, $name);

    // Người nhận (email của bạn - admin)
    $mail->addAddress('mieowshopsite@gmail.com', 'MieowShop Admin');
    // Nội dung email
    $mail->isHTML(true);
    $mail->Subject = 'Liên hệ từ ' . $name . ' - ' . ($subject ?: 'Không có tiêu đề');
    
    $emailBody = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #7c3aed, #5b21b6); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
            .info-row { margin: 15px 0; padding: 10px; background: white; border-left: 4px solid #7c3aed; }
            .label { font-weight: bold; color: #7c3aed; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>📧 Liên hệ mới từ MieowShop</h2>
            </div>
            <div class='content'>
                <div class='info-row'>
                    <span class='label'>👤 Họ và tên:</span> {$name}
                </div>
                <div class='info-row'>
                    <span class='label'>📧 Email:</span> {$email}
                </div>
                <div class='info-row'>
                    <span class='label'>📱 Số điện thoại:</span> " . ($phone ?: 'Không có') . "
                </div>
                <div class='info-row'>
                    <span class='label'>📝 Tiêu đề:</span> " . ($subject ?: 'Không có') . "
                </div>
                <div class='info-row'>
                    <span class='label'>💬 Nội dung:</span><br><br>
                    " . nl2br(htmlspecialchars($message)) . "
                </div>
            </div>
            <div class='footer'>
                <p>Email này được gửi từ form liên hệ trên website MieowShop</p>
                <p>Thời gian: " . date('d/m/Y H:i:s') . "</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $mail->Body = $emailBody;
    $mail->AltBody = "Liên hệ từ: {$name}\nEmail: {$email}\nSố điện thoại: {$phone}\nTiêu đề: {$subject}\n\nNội dung:\n{$message}";

    // Thêm nhiều file đính kèm nếu có
    if (!empty($attachments)) {
        foreach ($attachments as $file) {
            $mail->addAttachment($file['tmp_name'], $file['name']);
        }
    }

    // Gửi email
    if ($mail->send()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Gửi email thành công! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Gửi email thất bại: ' . $mail->ErrorInfo
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Lỗi khi gửi email: ' . $e->getMessage()
    ]);
}
?>
