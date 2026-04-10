<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

$path_prefix = BASE_URL;
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$version = time(); // Cache buster
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>SD Negeri 1 Krandegan</title>
    <meta name="description" content="Website Resmi SD Negeri 1 Krandegan, Banjarnegara, Jawa Tengah. Sekolah Dasar Negeri berkualitas dengan pendidikan karakter dan prestasi.">
    <meta name="keywords" content="SD Negeri Krandegan, SD Krandegan, Sekolah Dasar Banjarnegara">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>assets/css/style.css?v=<?php echo $version; ?>">
    
    <!-- ✨ TAMBAHAN BARU - Splash Screen CSS (HANYA DI HOMEPAGE) -->
    <?php if ($current_page == 'index'): ?>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>assets/css/splash-screen.css?v=<?php echo $version; ?>">
    <?php endif; ?>
    <!-- ✨ END TAMBAHAN -->
    
    <?php if ($current_page == 'ppdb'): ?>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>assets/css/ppdb.css?v=<?php echo $version; ?>">
    <?php endif; ?>
</head>
<body <?php echo ($current_page == 'index') ? 'class="splash-active"' : ''; ?>>
    <div class="site-background"></div>
    
    <!-- ========================================
         ✨ TAMBAHAN BARU - SPLASH SCREEN HTML
         (HANYA MUNCUL DI HOMEPAGE)
         ======================================== -->
    <?php if ($current_page == 'index'): ?>
    <div class="splash-screen" id="splashScreen">
        <!-- Decorative Background -->
        <div class="splash-decoration decoration-1"></div>
        <div class="splash-decoration decoration-2"></div>
        
        <!-- Logo - PILIH SALAH SATU -->
        
        <!-- OPSI 1: Pakai Logo Image (UNCOMMENT JIKA SUDAH PUNYA LOGO) -->
        <div class="splash-logo">
            <img src="<?php echo $path_prefix; ?>assets/img/logoss.png" alt="Logo SD Negeri 1 Krandegan">
        </div>
        
        <!-- OPSI 2: Pakai SVG Placeholder (COMMENT/HAPUS JIKA SUDAH PAKAI LOGO IMAGE) -->
        <!-- <div class="splash-logo-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
            </svg>
        </div> -->
        
        <!-- School Name -->
        <h1 class="splash-title">SD Negeri 1 Krandegan</h1>
        
        <!-- Tagline -->
        <p class="splash-tagline">Unggul dalam Prestasi, Santun dalam Budi Pekerti</p>
        
        <!-- Loading Dots -->
        <div class="splash-loader">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        
        <!-- Progress Bar -->
        <div class="splash-progress">
            <div class="progress-bar"></div>
        </div>
    </div>
    <?php endif; ?>
    <!-- ✨ END TAMBAHAN SPLASH SCREEN -->
    
    <!-- Preloader -->
    <!-- <div class="preloader">
        <div class="spinner"></div>
    </div> -->
    <!-- Preloader (TIDAK TAMPIL DI HOMEPAGE) -->
    <!-- <?php if ($current_page != 'index'): ?>
    <div class="preloader">
        <div class="spinner"></div>
    </div>
    <?php endif; ?> -->

    <!-- Header -->
    <header class="header" id="header">
        <div class="header-top">
            <div class="logo-section">
                <img src="<?php echo $path_prefix; ?>assets/img/logo.png" alt="Logo SD Negeri 1 Krandegan" class="logo">
                <div class="school-info">
                    <h1 class="school-name">SD Negeri 1 Krandegan</h1>
                    <p class="school-tagline">Unggul dalam Prestasi, Santun dalam Budi Pekerti</p>
                </div>
            </div>
            <div class="header-contact">
                <div class="contact-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <span>(0286) 591268</span>
                </div>
                <div class="contact-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span>Banjarnegara, Jawa Tengah</span>
                </div>
            </div>
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        <nav class="navbar" id="navbar">
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo $path_prefix; ?>index.php" class="<?php echo $current_page == 'index' ? 'active' : ''; ?>">Beranda</a></li>
                <li class="dropdown">
                    <a href="<?php echo $path_prefix; ?>pages/sejarah.php" class="<?php echo in_array($current_page, ['sejarah', 'visi-misi', 'guru-staff']) ? 'active' : ''; ?>">
                        Profil
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $path_prefix; ?>pages/sejarah.php">Sejarah</a></li>
                        <li><a href="<?php echo $path_prefix; ?>pages/visi-misi.php">Visi & Misi</a></li>
                        <li><a href="<?php echo $path_prefix; ?>pages/guru-staff.php">Guru & Staff</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="<?php echo $path_prefix; ?>pages/kurikulum.php" class="<?php echo in_array($current_page, ['kurikulum', 'ekstrakurikuler']) ? 'active' : ''; ?>">
                        Akademik
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $path_prefix; ?>pages/kurikulum.php">Kurikulum</a></li>
                        <li><a href="<?php echo $path_prefix; ?>pages/ekstrakurikuler.php">Ekstrakurikuler</a></li>
                    </ul>
                </li>
                <li><a href="<?php echo $path_prefix; ?>pages/berita.php" class="<?php echo in_array($current_page, ['berita', 'detail-berita']) ? 'active' : ''; ?>">Berita</a></li>
                <li><a href="<?php echo $path_prefix; ?>pages/galeri.php" class="<?php echo $current_page == 'galeri' ? 'active' : ''; ?>">Galeri</a></li>
                <li><a href="<?php echo $path_prefix; ?>pages/ppdb.php" class="<?php echo $current_page == 'ppdb' ? 'active' : ''; ?>">PPDB</a></li>
                <li><a href="<?php echo $path_prefix; ?>pages/kontak.php" class="<?php echo $current_page == 'kontak' ? 'active' : ''; ?>">Kontak</a></li>
            </ul>
        </nav>
    </header>

        