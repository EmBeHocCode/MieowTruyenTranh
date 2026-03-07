<?php
/**
 * Clear Cart - Xóa giỏ hàng (do cập nhật đường dẫn ảnh)
 * Chỉ chạy 1 lần để xóa session cart cũ
 */
session_start();

// Clear cart
$_SESSION['cart'] = [];

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Đã xóa giỏ hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        h1 {
            margin: 0 0 20px 0;
            font-size: 32px;
        }
        p {
            font-size: 18px;
            margin-bottom: 30px;
        }
        a {
            display: inline-block;
            padding: 12px 30px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
        }
        a:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
        }
        .success-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class='container'>
        <div class='success-icon'>✅</div>
        <h1>Đã xóa giỏ hàng!</h1>
        <p>Giỏ hàng cũ đã được xóa để cập nhật đường dẫn hình ảnh mới.</p>
        <p>Bạn có thể thêm sản phẩm vào giỏ lại từ đầu.</p>
        <a href='".dirname($_SERVER['PHP_SELF'])."'>← Về trang chủ</a>
    </div>
</body>
</html>";
?>
