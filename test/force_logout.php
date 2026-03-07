<?php
session_start();

// Force logout
session_unset();
session_destroy();

// Restart session
session_start();

echo '<h1>✅ Session Cleared!</h1>';
echo '<p>Bạn đã logout. Giờ <strong>login lại</strong> để session được set đúng.</p>';
echo '<br>';
echo '<a href="./" style="padding: 10px 20px; background: #7c3aed; color: white; text-decoration: none; border-radius: 5px;">➡️ Go Home & Login</a>';
?>
