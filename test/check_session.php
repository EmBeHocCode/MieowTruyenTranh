<?php
session_start();
require_once './in/config.php';

echo "<h1>🔍 Debug Session & Login</h1>";
echo "<hr>";

echo "<h2>Session Info:</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? '✅ ACTIVE' : '❌ NOT ACTIVE') . "\n";
echo "\nSession Data:\n";
print_r($_SESSION);
echo "</pre>";

echo "<hr>";

echo "<h2>User Status:</h2>";
if (isset($_SESSION['user_id'])) {
    echo "<div style='background: #d1fae5; padding: 15px; border-left: 4px solid #10b981;'>";
    echo "<strong>✅ USER LOGGED IN</strong><br>";
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "Username: " . ($_SESSION['username'] ?? 'N/A') . "<br>";
    echo "</div>";
    
    echo "<br>";
    echo "<a href='./pages/user/wishlist.php' style='padding: 10px 20px; background: #7c3aed; color: white; text-decoration: none; border-radius: 5px;'>
            ➡️ Go to Wishlist
          </a>";
} else {
    echo "<div style='background: #fee2e2; padding: 15px; border-left: 4px solid #dc2626;'>";
    echo "<strong>❌ USER NOT LOGGED IN</strong><br>";
    echo "You need to login first to access wishlist page.";
    echo "</div>";
    
    echo "<br>";
    echo "<a href='./auth/login.php' style='padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 5px;'>
            ➡️ Go to Login
          </a>";
}

echo "<hr>";

echo "<h2>Config Check:</h2>";
echo "<pre>";
echo "SITE_URL: " . SITE_URL . "\n";
echo "SITE_NAME: " . SITE_NAME . "\n";
echo "SITE_TITLE: " . SITE_TITLE . "\n";
echo "</pre>";

echo "<hr>";

echo "<h2>Test Links:</h2>";
echo "<ul>";
echo "<li><a href='./'>Home Page</a></li>";
echo "<li><a href='./auth/login.php'>Login Page</a></li>";
echo "<li><a href='./auth/register.php'>Register Page</a></li>";
echo "<li><a href='./pages/user/wishlist.php'>Wishlist Page (requires login)</a></li>";
echo "<li><a href='./pages/shop/cart.php'>Cart Page</a></li>";
echo "</ul>";

echo "<hr>";

echo "<h2>Quick Actions:</h2>";
if (isset($_SESSION['user_id'])) {
    echo "<a href='./auth/logout.php' style='padding: 10px 20px; background: #dc2626; color: white; text-decoration: none; border-radius: 5px;'>
            🚪 Logout
          </a>";
}

echo "<style>
body { font-family: Arial, sans-serif; padding: 30px; background: #f3f4f6; }
pre { background: #1e293b; color: #10b981; padding: 15px; border-radius: 8px; overflow: auto; }
</style>";
?>
