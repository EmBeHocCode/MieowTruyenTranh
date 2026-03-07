<?php
if (!function_exists('isAdmin')) {
    require_once __DIR__ . '/../in/config.php';
}

if (!isAdminOrStaff()) {
    redirect('auth/login.php');
}

$current_page = basename($_SERVER['PHP_SELF']);

function startAdminLayout($page_title = 'Admin Panel') {
    ob_start();
}

function renderAdminLayout($page_title = 'Admin Panel') {
    $page_content = ob_get_clean();
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Admin</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/avatars/favicon.gif">
    <link rel="shortcut icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/avatars/favicon.gif">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Admin Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>admin/assets/admin-style.css?v=2.1">
    
    <style>
    /* Fixed Header khi scroll */
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .admin-main {
        display: flex;
        flex-direction: column;
        height: 100vh;
        overflow: hidden;
    }
    
    .admin-content {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
    }
    
    /* Scrollbar tùy chỉnh */
    .admin-content::-webkit-scrollbar {
        width: 8px;
    }
    
    .admin-content::-webkit-scrollbar-track {
        background: rgba(15, 10, 31, 0.4);
    }
    
    .admin-content::-webkit-scrollbar-thumb {
        background: rgba(124, 58, 237, 0.5);
        border-radius: 4px;
    }
    
    .admin-content::-webkit-scrollbar-thumb:hover {
        background: rgba(124, 58, 237, 0.7);
    }
    
    /* Admin Toggle Button (hidden by default, shown on mobile) */
    .admin-toggle-btn {
        display: none;
    }
    </style>
</head>
<body>
    <!-- Mobile Sidebar Overlay -->
    <div class="mobile-menu-overlay" onclick="toggleAdminSidebar()"></div>
    
    <div class="admin-layout">
        <!-- Sidebar -->
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="admin-main">
            <div class="admin-header">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="admin-toggle-btn" onclick="toggleAdminSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><?php echo $page_title; ?></h1>
                </div>
                <div>
                    <a href="<?php echo SITE_URL; ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                        <i class="fas fa-globe"></i> Xem trang
                    </a>
                </div>
            </div>
            
            <div class="admin-content">
                <?php echo $page_content; ?>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Admin Mobile Menu Script -->
    <script>
    // Admin Sound System
    const adminSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
    adminSuccessSound.volume = 0.5;
    
    const adminErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
    adminErrorSound.volume = 0.5;
    
    function playAdminSuccessSound() {
        try {
            adminSuccessSound.currentTime = 0;
            adminSuccessSound.play().catch(err => console.log('Sound autoplay prevented:', err));
        } catch (err) {
            console.log('Sound error:', err);
        }
    }
    
    function playAdminErrorSound() {
        try {
            adminErrorSound.currentTime = 0;
            adminErrorSound.play().catch(err => console.log('Sound autoplay prevented:', err));
        } catch (err) {
            console.log('Sound error:', err);
        }
    }
    
    // Check for flash messages and play sound
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.alert-success');
        const dangerAlert = document.querySelector('.alert-danger, .alert-error');
        
        if (successAlert) {
            playAdminSuccessSound();
        } else if (dangerAlert) {
            playAdminErrorSound();
        }
    });
    
    function toggleAdminSidebar() {
        const sidebar = document.querySelector('.admin-sidebar');
        const overlay = document.querySelector('.mobile-menu-overlay');
        const body = document.body;
        
        if (sidebar && overlay) {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        }
    }
    
    // Close sidebar when clicking on menu items on mobile
    document.addEventListener('DOMContentLoaded', function() {
        if (window.innerWidth <= 992) {
            const menuLinks = document.querySelectorAll('.admin-sidebar .nav-link');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    toggleAdminSidebar();
                });
            });
        }
    });
    </script>
</body>
</html>
    <?php
}

