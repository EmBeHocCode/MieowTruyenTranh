<?php
// Script tự động giải nén file ZIP
set_time_limit(300); // 5 phút

$zipFile = 'mieowshop.zip';
$extractTo = './';

echo "<h2>Giải nén file ZIP</h2>";

if (!file_exists($zipFile)) {
    die("<p style='color:red'>❌ Không tìm thấy file: $zipFile</p>");
}

$zip = new ZipArchive;
$result = $zip->open($zipFile);

if ($result === TRUE) {
    echo "<p>✅ Đã mở file ZIP thành công!</p>";
    echo "<p>📦 Đang giải nén...</p>";
    
    $zip->extractTo($extractTo);
    $zip->close();
    
    echo "<p style='color:green'>✅ GIẢI NÉN THÀNH CÔNG!</p>";
    echo "<p>📁 Tất cả files đã được giải nén vào folder hiện tại.</p>";
    echo "<p><strong>🗑️ Bạn có thể xóa file này (unzip.php) và file mieowshop.zip ngay bây giờ!</strong></p>";
    
    echo "<hr>";
    echo "<p>🌐 <a href='index.php' style='color:blue;font-size:18px;'>Click vào đây để truy cập website</a></p>";
} else {
    echo "<p style='color:red'>❌ Lỗi: Không thể mở file ZIP!</p>";
    echo "<p>Mã lỗi: $result</p>";
}
?>
