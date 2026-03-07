<?php
// EMERGENCY BYPASS - Turn off maintenance mode
session_start();

// Connect to database
require_once __DIR__ . '/database/config.php';

$db = new Database();
$conn = $db->connect();

// Turn off maintenance mode
$stmt = $conn->prepare("UPDATE site_settings SET setting_value = '0' WHERE setting_key = 'maintenance_mode'");
$stmt->execute();

// Clear session cache
unset($_SESSION['site_settings_cache']);
unset($_SESSION['settings_loaded_time']);

echo "✅ Maintenance mode DISABLED!<br>";
echo "<a href='/'>Go to homepage</a> | <a href='/admin/'>Go to admin</a>";
?>
