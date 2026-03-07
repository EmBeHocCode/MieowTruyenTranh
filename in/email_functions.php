<?php
/**
 * Email Helper Functions
 * Các hàm hỗ trợ gửi email
 */

// QUAN TRỌNG: Require PHPMailer TRƯỚC khi use
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Gửi email chung qua PHPMailer
 * @param string $to Email người nhận
 * @param string $subject Tiêu đề
 * @param string $message Nội dung (HTML)
 * @param string|null $from Reply-to (optional)
 * @return bool
 */
function sendEmail($to, $subject, $message, $from = null) {
    $smtp_host = 'smtp.gmail.com';
    $smtp_user = 'mieowshopsite@gmail.com';
    $smtp_pass = 'epcwmwxuobpvapow'; // App Password từ ảnh: wcbb nols mapw bnlf (xóa space)
    $smtp_port = 465; // Đổi sang 465
    $smtp_secure = PHPMailer::ENCRYPTION_SMTPS; // SSL thay vì STARTTLS

    $from_email = $smtp_user;
    $from_name = $GLOBALS['site_settings']['site_name'] ?? SITE_NAME;
    $reply_to = $from ?: $from_email;

    $mail = new PHPMailer(true);

    try {
        // Cấu hình SMTP
        $mail->isSMTP();
        $mail->Host = $smtp_host;
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_user;
        $mail->Password = str_replace(' ', '', $smtp_pass); // Xóa khoảng trắng
        $mail->SMTPSecure = $smtp_secure;
        $mail->Port = $smtp_port;
        $mail->CharSet = 'UTF-8';
        
        // Debug mode (tắt khi production)
        // $mail->SMTPDebug = 2; // 0 = off, 1 = client, 2 = server
        // $mail->Debugoutput = 'error_log';
        
        // Thêm options cho Gmail
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom($from_email, $from_name);
        if (!empty($reply_to)) {
            $mail->addReplyTo($reply_to);
        }
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Failed to send email: ' . $e->getMessage());
        return false;
    }
}

/**
 * Gửi email reset password
 * @param string $email
 * @param string $token
 * @param string $username
 * @return bool
 */
function sendResetPasswordEmail($email, $token, $username) {
    $reset_link = SITE_URL . "auth/reset_password.php?token=" . $token;
    $site_name = SITE_NAME;

    $subject = "Đặt lại mật khẩu - " . $site_name;

    $message = "
    <!DOCTYPE html>
    <html lang='vi'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px; }
            .button { display: inline-block; padding: 15px 30px; background: #7c3aed; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 20px 0; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Đặt lại mật khẩu</h1>
            </div>
            <div class='content'>
                <p>Xin chào <strong>$username</strong>,</p>
                <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn tại <strong>$site_name</strong>.</p>
                <p>Nhấn vào nút bên dưới để đặt lại mật khẩu:</p>
                <p style='text-align: center;'>
                    <a href='$reset_link' class='button'>Đặt lại mật khẩu</a>
                </p>
                <p>Hoặc copy link sau vào trình duyệt:</p>
                <p style='background: white; padding: 15px; border-radius: 5px; word-break: break-all;'>
                    <a href='$reset_link'>$reset_link</a>
                </p>
                <p><strong>Lưu ý:</strong></p>
                <ul>
                    <li>Link này chỉ có hiệu lực trong vòng 1 giờ</li>
                    <li>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này</li>
                    <li>Không chia sẻ link này với bất kỳ ai</li>
                </ul>
            </div>
            <div class='footer'>
                <p>Email này được gửi từ hệ thống $site_name</p>
                <p>© " . date('Y') . " $site_name. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return sendEmail($email, $subject, $message);
}

/**
 * Send a new password email
 * @param string $email
 * @param string $username
 * @param string $new_password
 * @return bool
 */
function sendNewPasswordEmail($email, $username, $new_password) {
    $site_name = SITE_NAME;
    $username_safe = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    $password_safe = htmlspecialchars($new_password, ENT_QUOTES, 'UTF-8');

    $subject = "Mat khau moi - " . $site_name;

    $message = "
    <!DOCTYPE html>
    <html lang='vi'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px; }
            .password-box { background: #ffffff; border: 2px dashed #7c3aed; padding: 16px; border-radius: 10px; font-size: 18px; font-weight: 700; text-align: center; letter-spacing: 1px; }
            .notice { margin-top: 20px; color: #555; font-size: 14px; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Mat khau moi</h1>
            </div>
            <div class='content'>
                <p>Xin chao <strong>$username_safe</strong>,</p>
                <p>He thong da tao mat khau moi cho tai khoan cua ban tren <strong>$site_name</strong>.</p>
                <p>Mat khau moi cua ban:</p>
                <div class='password-box'>$password_safe</div>
                <div class='notice'>
                    Vui long dang nhap bang mat khau nay va doi mat khau ngay sau khi dang nhap.
                </div>
            </div>
            <div class='footer'>
                <p>Email nay duoc gui tu he thong $site_name</p>
                <p>(c) " . date('Y') . " $site_name. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return sendEmail($email, $subject, $message);
}

/**
 * Gửi email xác nhận đơn hàng
 * @param string $email
 * @param array $order Thông tin đơn hàng
 * @param array $items Danh sách sản phẩm
 * @return bool
 */
function sendOrderConfirmationEmail($email, $order, $items = []) {
    $site_name = SITE_NAME;
    $order_id = str_pad($order['MaDonHang'], 6, '0', STR_PAD_LEFT);

    $subject = "Xác nhận đơn hàng #$order_id - " . $site_name;

    $payment_text = $order['PhuongThucThanhToan'] === 'COD'
        ? 'Thanh toán khi nhận hàng (COD)'
        : 'Chuyển khoản ngân hàng';
    $order_date = date('d/m/Y H:i', strtotime($order['NgayDat']));
    $estimated_delivery = date('d/m/Y', strtotime($order['NgayDat'] . ' +2 days'));

    $rows_html = '';
    foreach ($items as $item) {
        $name = htmlspecialchars($item['name'] ?? '');
        $qty = (int)($item['quantity'] ?? 0);
        $price = (float)($item['price'] ?? 0);
        $subtotal = (float)($item['subtotal'] ?? ($price * $qty));
        $rows_html .= "
            <tr>
                <td>$name</td>
                <td style='text-align: center;'>$qty</td>
                <td style='text-align: right;'>" . number_format($price) . "đ</td>
                <td style='text-align: right;'>" . number_format($subtotal) . "đ</td>
            </tr>
        ";
    }

    if ($rows_html === '') {
        $rows_html = "
            <tr>
                <td colspan='4' style='text-align: center; padding: 20px;'>Không có sản phẩm trong đơn hàng.</td>
            </tr>
        ";
    }

    $message = "
    <!DOCTYPE html>
    <html lang='vi'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #2d2d2d; background: #f2f4f7; margin: 0; padding: 0; }
            .container { max-width: 640px; margin: 0 auto; padding: 24px; }
            .card { background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 30px rgba(20, 20, 20, 0.08); }
            .header { background: linear-gradient(135deg, #c6f600 0%, #7ddf4c 100%); padding: 28px 30px; color: #1f2a18; }
            .header h1 { margin: 0; font-size: 22px; }
            .content { padding: 26px 30px; }
            .greeting { font-size: 16px; margin-bottom: 10px; }
            .order-box { background: #f6fbf2; border-left: 4px solid #98e000; padding: 16px 18px; border-radius: 10px; margin: 18px 0; }
            .order-box h3 { margin: 0 0 12px; font-size: 16px; color: #2b3a1f; }
            .order-row { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 8px; font-size: 14px; }
            .order-row span { color: #4b5563; }
            .order-row strong { color: #111827; text-align: right; }
            .section-title { font-size: 16px; margin: 20px 0 12px; font-weight: 700; }
            table { width: 100%; border-collapse: collapse; }
            th { background: #b6ef2b; color: #2b3a1f; font-size: 13px; padding: 10px; text-align: left; }
            td { border-bottom: 1px solid #e5e7eb; padding: 10px; font-size: 13px; }
            .total-row { text-align: right; font-size: 16px; font-weight: 700; color: #65a30d; margin-top: 12px; }
            .note { margin-top: 18px; font-size: 13px; color: #4b5563; }
            .cta { margin-top: 22px; text-align: center; }
            .cta a { display: inline-block; background: #7ddf4c; color: #1f2a18; padding: 10px 22px; border-radius: 8px; text-decoration: none; font-weight: 700; }
            .footer { text-align: center; padding: 22px 30px; font-size: 12px; color: #6b7280; background: #fbfbfb; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='card'>
                <div class='header'>
                    <h1>Đơn hàng của bạn đã được ghi nhận!</h1>
                </div>
                <div class='content'>
                    <div class='greeting'>Kính chào <strong>{$order['TenNguoiNhan']}</strong>,</div>
                    <p>Cảm ơn bạn đã đặt hàng tại <strong>$site_name</strong>. Chúng tôi đã xác nhận đơn hàng của bạn.</p>

                    <div class='order-box'>
                        <h3>Thông tin đơn hàng #$order_id</h3>
                        <div class='order-row'><span>Ngày đặt:</span><strong>$order_date</strong></div>
                        <div class='order-row'><span>Dự kiến giao:</span><strong>$estimated_delivery</strong></div>
                        <div class='order-row'><span>Phương thức thanh toán:</span><strong>$payment_text</strong></div>
                        <div class='order-row'><span>Địa chỉ giao hàng:</span><strong>{$order['DiaChi']}</strong></div>
                        <div class='order-row'><span>Số điện thoại:</span><strong>{$order['SoDienThoai']}</strong></div>
                    </div>

                    <div class='section-title'>Chi tiết sản phẩm</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th style='text-align: center;'>Số lượng</th>
                                <th style='text-align: right;'>Đơn giá</th>
                                <th style='text-align: right;'>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            $rows_html
                        </tbody>
                    </table>

                    <div class='total-row'>Tổng cộng: " . number_format($order['TongTien']) . "đ</div>

                    <div class='note'>
                        Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất để xác nhận và giao hàng.
                        Nếu cần hỗ trợ, vui lòng liên hệ qua email hoặc số hotline bên dưới.
                    </div>

                    <div class='cta'>
                        <a href='" . SITE_URL . "pages/user/order_detail.php?id={$order['MaDonHang']}'>Xem chi tiết đơn hàng</a>
                    </div>
                </div>
                <div class='footer'>
                    $site_name - Nơi tri thức hội tụ<br>
                    Email: {$GLOBALS['site_settings']['contact_email']} | Hotline: {$GLOBALS['site_settings']['contact_hotline']}
                </div>
            </div>
        </div>
    </body>
    </html>
    ";

    return sendEmail($email, $subject, $message);
}

/**
 * Gửi email chào mừng thành viên mới
 * @param string $email
 * @param string $username
 * @return bool
 */
function sendWelcomeEmail($email, $username) {
    $site_name = SITE_NAME;

    $subject = "Chào mừng bạn đến với " . $site_name;

    $message = "
    <!DOCTYPE html>
    <html lang='vi'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%); color: white; padding: 40px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px; }
            .features { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
            .feature { padding: 15px; border-left: 4px solid #7c3aed; margin: 10px 0; }
            .button { display: inline-block; padding: 15px 30px; background: #7c3aed; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 20px 0; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Chào mừng đến với $site_name!</h1>
            </div>
            <div class='content'>
                <p>Xin chào <strong>$username</strong>,</p>
                <p>Cảm ơn bạn đã đăng ký tài khoản tại <strong>$site_name</strong>! Chúng tôi rất vui khi được phục vụ bạn.</p>
                
                <div class='features'>
                    <h3>Những điều bạn có thể làm:</h3>
                    <div class='feature'>
                        📚 <strong>Khám phá hàng ngàn truyện tranh</strong> - Từ manga Nhật đến manhwa Hàn
                    </div>
                    <div class='feature'>
                        🛒 <strong>Mua sắm dễ dàng</strong> - Thanh toán nhanh chóng, giao hàng tận nơi
                    </div>
                    <div class='feature'>
                        ⭐ <strong>Đánh giá & bình luận</strong> - Chia sẻ cảm nhận về truyện yêu thích
                    </div>
                    <div class='feature'>
                        🎁 <strong>Ưu đãi độc quyền</strong> - Nhận thông báo về các chương trình khuyến mãi
                    </div>
                </div>
                
                <p style='text-align: center;'>
                    <a href='" . SITE_URL . "' class='button'>Bắt đầu mua sắm</a>
                </p>
            </div>
            <div class='footer'>
                <p>Nếu cần hỗ trợ, liên hệ: {$GLOBALS['site_settings']['contact_email']}</p>
                <p>© " . date('Y') . " $site_name. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return sendEmail($email, $subject, $message);
}

/**
 * Gửi email thông báo trạng thái đơn hàng
 * @param string $email
 * @param array $order
 * @param string $status
 * @return bool
 */
function sendOrderStatusEmail($email, $order, $status) {
    $site_name = SITE_NAME;
    $order_id = str_pad($order['MaDonHang'], 6, '0', STR_PAD_LEFT);

    $status_texts = [
        'confirmed' => ['title' => 'Đơn hàng đã được xác nhận', 'icon' => '✅', 'color' => '#10b981'],
        'shipping' => ['title' => 'Đơn hàng đang được giao', 'icon' => '🚚', 'color' => '#3b82f6'],
        'completed' => ['title' => 'Đơn hàng đã giao thành công', 'icon' => '🎉', 'color' => '#7c3aed'],
        'cancelled' => ['title' => 'Đơn hàng đã bị hủy', 'icon' => '❌', 'color' => '#ef4444']
    ];

    $status_info = $status_texts[$status] ?? $status_texts['confirmed'];
    $subject = "{$status_info['icon']} {$status_info['title']} #$order_id";

    $message = "
    <!DOCTYPE html>
    <html lang='vi'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: {$status_info['color']}; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px; }
            .button { display: inline-block; padding: 12px 30px; background: #7c3aed; color: white; text-decoration: none; border-radius: 8px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>{$status_info['icon']} {$status_info['title']}</h1>
            </div>
            <div class='content'>
                <p>Xin chào <strong>{$order['TenNguoiNhan']}</strong>,</p>
                <p>Đơn hàng <strong>#$order_id</strong> của bạn đã được cập nhật trạng thái.</p>
                <p style='text-align: center;'>
                    <a href='" . SITE_URL . "pages/user/order_detail.php?id={$order['MaDonHang']}' class='button'>
                        Xem chi tiết đơn hàng
                    </a>
                </p>
            </div>
        </div>
    </body>
    </html>
    ";

    return sendEmail($email, $subject, $message);
}
