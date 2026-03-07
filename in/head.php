<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="<?php echo SITE_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo SITE_KEYWORDS; ?>">
    <meta name="theme-color" content="#6366f1">
    <meta name="mobile-web-app-capable" content="yes">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_TITLE; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/avatars/favicon.gif">
    <link rel="shortcut icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/avatars/favicon.gif">
    
    <!-- Bootstrap 5 CSS -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Custom Theme -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/bootstrap-custom.css?v=1.0">
    
    <!-- Custom CSS (sau Bootstrap để override) -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css?v=1.0">
    
    <!-- Header Fix Override (cuối cùng để override mọi thứ) -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/fixes.css?v=1.0">
    
    <!-- Mobile Responsive CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/mobile.css?v=1.0">
    
    <!-- Music Player CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/music-player.css?v=<?php echo ASSET_VERSION; ?>">
    
    <!-- Admin CSS (nếu đang ở admin) -->
    <?php if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false): ?>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>admin/assets/admin-style.css?v=<?php echo time(); ?>">
    <?php endif; ?>
    
    <style>
        /* ==========================================
           PAGE LOADING SCREEN
           ========================================== */
        #pageLoader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #05020f 0%, #0f0a1f 50%, #1a0f3d 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        
        #pageLoader.loaded {
            opacity: 0;
            visibility: hidden;
        }
        
        .loader-content {
            text-align: center;
            animation: fadeInUp 0.6s ease;
        }
        
        .loader-logo {
            width: 100px;
            height: 100px;
            margin-bottom: 30px;
            border-radius: 20px;
            animation: logoPulse 2s ease-in-out infinite;
            box-shadow: 0 10px 40px rgba(124, 58, 237, 0.5);
        }
        
        .loader-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(124, 58, 237, 0.2);
            border-top-color: #7c3aed;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        .loader-text {
            color: #e2e8f0;
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 15px;
            animation: textPulse 1.5s ease-in-out infinite;
        }
        
        .loader-progress {
            width: 250px;
            height: 4px;
            background: rgba(124, 58, 237, 0.2);
            border-radius: 10px;
            overflow: hidden;
            margin: 0 auto;
        }
        
        .loader-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #7c3aed, #ec4899);
            border-radius: 10px;
            animation: progress 2s ease-in-out infinite;
            box-shadow: 0 0 10px rgba(124, 58, 237, 0.5);
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @keyframes logoPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes textPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }
        
        @keyframes progress {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    
    <!-- Lazy Load Images - Mobile Performance -->
    <script defer src="<?php echo SITE_URL; ?>assets/js/lazy-load.js?v=<?php echo ASSET_VERSION; ?>"></script>
</head>
<body>
    <!-- Page Loading Screen -->
    <div id="pageLoader">
        <div class="loader-content">
            <img src="<?php echo SITE_URL; ?>assets/images/avatars/favicon.gif" alt="Loading" class="loader-logo">
            <div class="loader-spinner"></div>
            <div class="loader-text">Đang tải...</div>
            <div class="loader-progress">
                <div class="loader-progress-bar"></div>
            </div>
        </div>
    </div>
    
    <script>
        // Ẩn loader khi page load xong - Inline script nhỏ để không block
        window.addEventListener('load', function() {
            const loader = document.getElementById('pageLoader');
            setTimeout(function() {
                loader.classList.add('loaded');
            }, 200); // Giảm delay từ 300ms → 200ms
        });
        
        // FALLBACK: Auto-hide loader sau 2 giây (giảm từ 3s)
        setTimeout(function() {
            const loader = document.getElementById('pageLoader');
            if (loader && !loader.classList.contains('loaded')) {
                loader.classList.add('loaded');
            }
        }, 2000);
    </script>    
    <!-- Bootstrap 5 JS Bundle - defer để không block rendering -->
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>