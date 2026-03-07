<?php
if (!function_exists('isStaff')) {
    require_once __DIR__ . '/../in/config.php';
}

// Kiểm tra quyền Staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: ' . SITE_URL . 'auth/login.php');
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

function startStaffLayout($page_title = 'Staff Panel') {
    ob_start();
}

function renderStaffLayout($page_title = 'Staff Panel') {
    $page_content = ob_get_clean();
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Staff</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/avatars/favicon.gif">
    <link rel="shortcut icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/avatars/favicon.gif">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Staff Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>staff/assets/staff-style.css?v=<?php echo time(); ?>">
    
    <style>
    /* Fixed Header khi scroll */
    .staff-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .staff-main {
        display: flex;
        flex-direction: column;
        height: 100vh;
        overflow: hidden;
    }
    
    .staff-content {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
    }
    
    /* Scrollbar tùy chỉnh */
    .staff-content::-webkit-scrollbar {
        width: 8px;
    }
    
    .staff-content::-webkit-scrollbar-track {
        background: rgba(15, 10, 31, 0.4);
    }
    
    .staff-content::-webkit-scrollbar-thumb {
        background: rgba(16, 185, 129, 0.5);
        border-radius: 4px;
    }
    
    .staff-content::-webkit-scrollbar-thumb:hover {
        background: rgba(16, 185, 129, 0.7);
    }
    
    /* Staff Toggle Button (hidden by default, shown on mobile) */
    .staff-toggle-btn {
        display: none;
    }
    </style>
</head>
<body>
    <!-- Mobile Sidebar Overlay -->
    <div class="mobile-menu-overlay" onclick="toggleStaffSidebar()"></div>
    
    <div class="staff-layout">
        <!-- Sidebar -->
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="staff-main">
            <div class="staff-header">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="staff-toggle-btn" onclick="toggleStaffSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 style="margin: 0; font-size: 24px; font-weight: 600; color: white;"><?php echo $page_title; ?></h2>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['full_name'] ?? 'Staff'; ?></span>
                </div>
            </div>
            
            <div class="staff-content">
                <?php echo $page_content; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
    // Staff Sound System
    const staffSuccessSound = new Audio('<?php echo SITE_URL; ?>assets/sound/discord-notification.wav');
    staffSuccessSound.volume = 0.5;
    
    const staffErrorSound = new Audio('<?php echo SITE_URL; ?>assets/sound/bong_converted.wav');
    staffErrorSound.volume = 0.5;
    
    function playStaffSuccessSound() {
        try {
            staffSuccessSound.currentTime = 0;
            staffSuccessSound.play().catch(err => console.log('Sound autoplay prevented:', err));
        } catch (err) {
            console.log('Sound error:', err);
        }
    }
    
    function playStaffErrorSound() {
        try {
            staffErrorSound.currentTime = 0;
            staffErrorSound.play().catch(err => console.log('Sound autoplay prevented:', err));
        } catch (err) {
            console.log('Sound error:', err);
        }
    }
    
    // Check for flash messages and play sound
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.alert-success');
        const dangerAlert = document.querySelector('.alert-danger, .alert-error');
        
        if (successAlert) {
            playStaffSuccessSound();
        } else if (dangerAlert) {
            playStaffErrorSound();
        }
    });
    
    function toggleStaffSidebar() {
        document.querySelector('.staff-layout').classList.toggle('sidebar-open');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.staff-sidebar');
        const toggleBtn = document.querySelector('.staff-toggle-btn');
        const layout = document.querySelector('.staff-layout');
        
        if (layout && layout.classList.contains('sidebar-open')) {
            if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                layout.classList.remove('sidebar-open');
            }
        }
    });

    // Auto-close sidebar on mobile after navigation
    document.querySelectorAll('.staff-sidebar a').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                document.querySelector('.staff-layout').classList.remove('sidebar-open');
            }
        });
    });
    </script>
</body>
</html>
<?php
}
?>
