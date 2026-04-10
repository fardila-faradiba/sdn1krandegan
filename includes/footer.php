    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3 class="footer-title">SD Negeri 1 Krandegan</h3>
                    <p class="footer-text">Sekolah Dasar Negeri yang berdedikasi untuk menciptakan generasi unggul, berakhlak mulia, dan berprestasi.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a>
                        <a href="#" class="social-link" aria-label="YouTube">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#fff"></polygon>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Informasi Kontak</h3>
                    <div class="footer-contact">
                        <div class="contact-info">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <div>
                                <p>Jl. Dipayuda No.23, Krandegan</p>
                                <p>Kec. Banjarnegara, Kab. Banjarnegara</p>
                                <p>Jawa Tengah 53414</p>
                            </div>
                        </div>
                        <div class="contact-info">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <p>(0286) 591268</p>
                        </div>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Link Cepat</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>/pages/sejarah.php">Sejarah Sekolah</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>/pages/visi-misi.php">Visi & Misi</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>/pages/guru-staff.php">Guru & Staff</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>/pages/berita.php">Berita Terkini</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>/pages/galeri.php">Galeri Foto</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> SD Negeri 1 Krandegan. Semua Hak Dilindungi.</p>
                <p>Dikembangkan dengan dedikasi untuk pendidikan Indonesia</p>
            </div>
        </div>
    </footer>
    
    <!-- Main JavaScript -->
    <script src="<?php echo $path_prefix; ?>assets/js/main.js?v=<?php echo time(); ?>"></script>
    
    <!-- ✨ SPLASH SCREEN CONTROLLER - INLINE (HOMEPAGE ONLY) -->
    <?php if ($current_page == 'index'): ?>
    <script>
    (function() {
        'use strict';
        
        // Configuration
        const splashDuration = 3000; // 3 seconds
        const skipOnClick = true;
        
        // Get elements
        const splashScreen = document.getElementById('splashScreen');
        
        if (!splashScreen) {
            console.warn('Splash screen not found');
            return;
        }
        
        // Check if already shown in this session
        if (sessionStorage.getItem('splash_shown')) {
            hideSplashImmediately();
            return;
        }
        
        // Auto hide after duration
        const hideTimeout = setTimeout(hideSplash, splashDuration);
        
        // Skip on click
        if (skipOnClick) {
            splashScreen.addEventListener('click', function() {
                clearTimeout(hideTimeout);
                hideSplash();
            });
        }
        
        // Hide splash function
        function hideSplash() {
            if (!splashScreen || splashScreen.classList.contains('fade-out')) {
                return;
            }
            
            splashScreen.classList.add('fade-out');
            document.body.classList.remove('splash-active');
            
            // Mark as shown
            sessionStorage.setItem('splash_shown', 'true');
        }
        
        // Hide immediately (no animation)
        function hideSplashImmediately() {
            if (splashScreen) {
                splashScreen.style.display = 'none';
                splashScreen.classList.add('fade-out');
            }
            document.body.classList.remove('splash-active');
        }
        
        // Prevent splash on back/forward
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                hideSplashImmediately();
            }
        });
        
        console.log('✅ Splash screen initialized');
    })();
    </script>
    <?php endif; ?>
    
</body>
</html>