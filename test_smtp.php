<?php
/**
 * Test SMTP Gmail Connection
 * Chạy file này để xem lỗi chi tiết: http://localhost/MieowTruyenTranh/test_smtp.php
 */

require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

echo "<h2>Test SMTP Gmail Connection</h2>";
echo "<pre>";

$mail = new PHPMailer(true);

try {
    // Cấu hình SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'mieowshopsite@gmail.com';
    $mail->Password = 'epcwmwxuobpvapow'; // Password hiện tại
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
    $mail->Port = 465;
    $mail->CharSet = 'UTF-8';
    
    // BẬT DEBUG - Hiển thị chi tiết
    $mail->SMTPDebug = 3; // Level 3 = rất chi tiết
    $mail->Debugoutput = 'html'; // Hiển thị trên browser
    
    // Thêm options cho Gmail
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    echo "\n=== TESTING CONNECTION ===\n";
    
    // Test kết nối SMTP
    if (!$mail->smtpConnect()) {
        throw new Exception("SMTP Connection Failed!");
    }
    
    echo "\n✅ SMTP Connection: SUCCESS\n";
    echo "✅ Authentication: SUCCESS\n";
    
    // Thử gửi email test
    $mail->setFrom('mieowshopsite@gmail.com', 'MieowShop Test');
    $mail->addAddress('mieowshopsite@gmail.com'); // Gửi cho chính mình
    $mail->isHTML(true);
    $mail->Subject = 'Test Email - ' . date('Y-m-d H:i:s');
    $mail->Body = '<h1>Test thành công!</h1><p>Email được gửi lúc: ' . date('Y-m-d H:i:s') . '</p>';
    
    $mail->send();
    
    echo "\n✅✅✅ EMAIL SENT SUCCESSFULLY! ✅✅✅\n";
    echo "Kiểm tra hộp thư: mieowshopsite@gmail.com\n";
    
} catch (Exception $e) {
    echo "\n❌ LỖI: {$mail->ErrorInfo}\n";
    echo "\n❌ CHI TIẾT: {$e->getMessage()}\n";
}

echo "</pre>";
?>
