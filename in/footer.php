<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-col">
                <h3>Về <?php echo $site_settings['site_name'] ?? SITE_NAME; ?></h3>
                <p><?php echo htmlspecialchars($site_settings['site_description'] ?? 'Cửa hàng truyện tranh hàng đầu Việt Nam với hàng nghìn đầu truyện đa dạng từ Manga, Manhwa, Manhua đến Comic.'); ?></p>
                <div class="social-links">
                    <?php if (!empty($site_settings['facebook_url'])): ?>
                    <a href="<?php echo htmlspecialchars($site_settings['facebook_url']); ?>" target="_blank"><i class="fab fa-facebook"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($site_settings['instagram_url'])): ?>
                    <a href="<?php echo htmlspecialchars($site_settings['instagram_url']); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($site_settings['tiktok_url'])): ?>
                    <a href="<?php echo htmlspecialchars($site_settings['tiktok_url']); ?>" target="_blank"><i class="fab fa-tiktok"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($site_settings['youtube_url'])): ?>
                    <a href="<?php echo htmlspecialchars($site_settings['youtube_url']); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-col">
                <h3>Thông tin</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>pages/info/about.php">Giới thiệu</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/info/terms.php">Điều khoản dịch vụ</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/info/privacy.php">Chính sách bảo mật</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/info/recruitment.php">Tuyển dụng</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Hỗ trợ</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>pages/info/guide.php">Hướng dẫn mua hàng</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/shop/payment.php">Phương thức thanh toán</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/info/return.php">Chính sách đổi trả</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/info/faq.php">Câu hỏi thường gặp</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Liên hệ</h3>
                <?php if (!empty($site_settings['contact_phone'])): ?>
                <p><i class="fas fa-phone"></i> Hotline: <a href="tel:<?php echo preg_replace('/\s+/', '', $site_settings['contact_phone']); ?>"><?php echo htmlspecialchars($site_settings['contact_phone']); ?></a></p>
                <?php endif; ?>
                <?php if (!empty($site_settings['contact_email'])): ?>
                <p><i class="fas fa-envelope"></i> Email: <a href="mailto:<?php echo htmlspecialchars($site_settings['contact_email']); ?>"><?php echo htmlspecialchars($site_settings['contact_email']); ?></a></p>
                <?php endif; ?>
                <?php if (!empty($site_settings['contact_address'])): ?>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($site_settings['contact_address']); ?></p>
                <?php endif; ?>
                <div class="payment-methods">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fas fa-university"></i>
                </div>
            </div>
        </div>

        <div class="footer-shipping">
            <h4><i class="fas fa-shipping-fast"></i> Đối tác vận chuyển</h4>
            <div class="shipping-logos">
                <div class="ship-logo" title="GHN Express">
                    <i class="fas fa-shipping-fast"></i>
                    <span>GHN</span>
                </div>
                <div class="ship-logo" title="GHTK">
                    <i class="fas fa-truck-loading"></i>
                    <span>GHTK</span>
                </div>
                <div class="ship-logo" title="J&T Express">
                    <i class="fas fa-box"></i>
                    <span>J&T</span>
                </div>
                <div class="ship-logo" title="ViettelPost">
                    <i class="fas fa-mail-bulk"></i>
                    <span>Viettel</span>
                </div>
                <div class="ship-logo" title="Vietnam Post">
                    <i class="fas fa-envelope"></i>
                    <span>VNPost</span>
                </div>
                <div class="ship-logo" title="Lalamove">
                    <i class="fas fa-motorcycle"></i>
                    <span>Lala</span>
                </div>
                <div class="ship-logo" title="AhaMove">
                    <i class="fas fa-truck"></i>
                    <span>Aha</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $site_settings['site_name'] ?? SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Mobile Menu Functions (inline để load ngay) -->
<script>
window.toggleMobileMenu = function() {
    const nav = document.querySelector('.main-nav');
    const overlay = document.querySelector('.mobile-menu-overlay');
    const body = document.body;
    
    if (nav && overlay) {
        nav.classList.toggle('active');
        overlay.classList.toggle('active');
        body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
    }
}

window.closeMobileMenu = function() {
    const nav = document.querySelector('.main-nav');
    const overlay = document.querySelector('.mobile-menu-overlay');
    const body = document.body;
    
    if (nav && overlay) {
        nav.classList.remove('active');
        overlay.classList.remove('active');
        body.style.overflow = '';
    }
}

// Define SITE_URL for JavaScript
const SITE_URL = '<?php echo SITE_URL; ?>';
</script>

<!-- Music Player -->
<div class="music-player-icon" title="Nghe nhạc">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
    </svg>
</div>

<div class="music-player-popup">
    <h3>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
        </svg>
        Điều khiển nhạc
    </h3>
    
    <!-- Playlist Selector -->
    <div class="playlist-selector">
        <label>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M15 6H3v2h12V6zm0 4H3v2h12v-2zM3 16h8v-2H3v2zM17 6v8.18c-.31-.11-.65-.18-1-.18-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3V8h3V6h-5z"/>
            </svg>
            Chọn playlist:
        </label>
        <select id="playlistSelector">
            <option value="">Đang tải...</option>
        </select>
    </div>
    
    <!-- Player Controls -->
    <div class="player-controls">
        <button id="prevBtn" title="Bài trước">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/>
            </svg>
        </button>
        
        <!-- Vinyl Disc -->
        <div class="vinyl-disc" id="vinylDisc">
            <img src="<?php echo SITE_URL; ?>assets/images/icons/dianhac.png" alt="Vinyl Disc">
        </div>
        
        <button id="playBtn" class="play-btn" title="Play/Pause">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <defs>
                    <symbol id="icon-play">
                        <path d="M8 5v14l11-7z"/>
                    </symbol>
                    <symbol id="icon-pause">
                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                    </symbol>
                </defs>
                <use href="#icon-play"/>
            </svg>
        </button>
        
        <button id="nextBtn" title="Bài sau">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/>
            </svg>
        </button>
    </div>
    
    <!-- Now Playing -->
    <div class="now-playing">
        <p>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
            </svg>
            Đang phát:
        </p>
        <div class="song-title">Chọn playlist để bắt đầu</div>
    </div>
    
    <!-- Timeline -->
    <div class="timeline-section">
        <div class="timeline-label">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
            </svg>
            Thời gian:
        </div>
        <div class="timeline-container">
            <input type="range" id="timeline" min="0" max="100" value="0" step="0.1">
            <span class="time-display" id="timeDisplay">0:00 / 0:00</span>
        </div>
    </div>
    
    <!-- Volume Control -->
    <div class="volume-section">
        <div class="volume-label">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/>
            </svg>
            Âm lượng:
        </div>
        <div class="volume-container">
            <div class="volume-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                </svg>
            </div>
            <input type="range" id="volumeSlider" min="0" max="1" step="0.01" value="0.5">
        </div>
    </div>
    
    <!-- Playback Speed Control -->
    <div class="speed-section">
        <div class="speed-label">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M20.38 8.57l-1.23 1.85a8 8 0 0 1-.22 7.58H5.07A8 8 0 0 1 15.58 6.85l1.85-1.23A10 10 0 0 0 3.35 19a2 2 0 0 0 1.72 1h13.85a2 2 0 0 0 1.74-1 10 10 0 0 0-.27-10.44z"/>
                <path d="M10.59 15.41a2 2 0 0 0 2.83 0l5.66-8.49-8.49 5.66a2 2 0 0 0 0 2.83z"/>
            </svg>
            Tốc độ:
        </div>
        <div class="speed-container">
            <span class="speed-value" id="speedValue">1.00x</span>
            <input type="range" id="speedSlider" min="0.25" max="2" step="0.05" value="1">
            <button id="resetSpeedBtn" class="btn-reset-speed" title="Reset về 1x">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 5V1L7 6l5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6H4c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Error Display -->
    <div class="music-player-error"></div>
</div>

<!-- JavaScript -->
<script defer src="<?php echo SITE_URL; ?>assets/js/script.js?v=1.0"></script>
<script defer src="<?php echo SITE_URL; ?>assets/js/music-player.js?v=<?php echo ASSET_VERSION; ?>"></script>
</body>
</html>