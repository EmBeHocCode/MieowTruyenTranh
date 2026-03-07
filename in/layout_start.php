<?php
/**
 * Frontend Layout Start Helper
 * Sử dụng cùng với layout_end.php
 * 
 * Cách dùng:
 * <?php
 * $page_title = "Tên trang";
 * require_once '../in/layout_start.php';
 * ?>
 * 
 * <!-- Nội dung trang ở đây -->
 * 
 * <?php require_once '../in/layout_end.php'; ?>
 */

if (!defined('SITE_URL')) {
    require_once __DIR__ . '/config.php';
}

// Set default page title nếu chưa có
if (!isset($page_title)) {
    $page_title = SITE_TITLE;
}

// Site settings đã được load trong config.php

?>
<!DOCTYPE html>
<html lang="vi">
<?php require_once __DIR__ . '/head.php'; ?>
<body>
    <!-- Page Loader -->
    <div id="pageLoader">
        <div class="loader-spinner"></div>
        <div class="loader-text">Đang tải...</div>
    </div>

    <?php require_once __DIR__ . '/header.php'; ?>
    
    <main class="page-wrapper">
