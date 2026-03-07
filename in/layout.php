<?php
/**
 * Main Layout Template
 * 
 * Usage:
 * renderLayout($title, $content_file, $extra_css, $extra_js)
 */

function renderLayout($title, $content_file, $extra_css = '', $extra_js = '') {
    // Start output buffering
    ob_start();
    
    // Include header
    $page_title = $title;
    include __DIR__ . '/head.php';
    include __DIR__ . '/header.php';
    
    // Main content area
    echo '<main class="main-content">';
    
    // Include the content file
    if (file_exists($content_file)) {
        include $content_file;
    } else {
        echo '<div class="container"><p class="text-danger">Content file not found: ' . $content_file . '</p></div>';
    }
    
    echo '</main>';
    
    // Include footer
    include __DIR__ . '/footer.php';
    
    // Output extra JS if provided
    if ($extra_js) {
        echo '<script>' . $extra_js . '</script>';
    }
    
    // Get buffered content and return
    return ob_get_clean();
}

/**
 * Render a section with default styling
 */
function renderSection($title, $content, $icon = 'fas fa-star') {
    ?>
    <section class="content-section">
        <div class="container">
            <?php if ($title): ?>
                <h2 class="section-title">
                    <i class="<?php echo $icon; ?>"></i>
                    <?php echo $title; ?>
                </h2>
            <?php endif; ?>
            
            <div class="section-content">
                <?php echo $content; ?>
            </div>
        </div>
    </section>
    
    <style>
    .main-content {
        min-height: calc(100vh - 200px);
        padding: 30px 0;
    }
    
    .content-section {
        margin-bottom: 50px;
    }
    
    .section-title {
        font-size: 32px;
        background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
        text-align: center;
        justify-content: center;
    }
    
    .section-content {
        background: linear-gradient(135deg, rgba(30, 27, 75, 0.3) 0%, rgba(91, 33, 182, 0.2) 100%);
        border-radius: 20px;
        padding: 30px;
        border: 2px solid rgba(124, 58, 237, 0.2);
        backdrop-filter: blur(10px);
    }
    </style>
    <?php
}

/**
 * Simple content wrapper
 */
function wrapContent($content) {
    return '<div class="container">' . $content . '</div>';
}
