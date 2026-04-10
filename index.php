<?php
$page_title = 'Beranda';
$base_url = '';
require_once 'includes/header.php';

$conn = connectDB();
$latest_berita = getLatestBerita($conn, 3);
$pengumuman = getActivePengumuman($conn, 3);
$galeri = getGaleri($conn, null, 6);
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title" data-aos="fade-up">Website Resmi SD Negeri 1 Krandegan</h1>
            <p class="hero-tagline" data-aos="fade-up" data-aos-delay="100">Unggul dalam Prestasi, Santun dalam Budi Pekerti</p>
            <p class="hero-description" data-aos="fade-up" data-aos-delay="200">
                Media informasi resmi mengenai kegiatan akademik, kesiswaan, dan pengumuman terbaru dari sekolah.
            </p>
            <div class="hero-buttons" data-aos="fade-up" data-aos-delay="300">
                <a href="pages/sejarah.php" class="btn btn-primary">Profil Sekolah</a>
                <a href="pages/ppdb.php" class="btn btn-outline">Informasi PPDB</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item" data-aos="fade-up">
                <div class="stat-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">350+</h3>
                    <p class="stat-label">Siswa Aktif</p>
                </div>
            </div>
            
            <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">25+</h3>
                    <p class="stat-label">Guru & Staff</p>
                </div>
            </div>
            
            <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">12</h3>
                    <p class="stat-label">Rombongan Belajar</p>
                </div>
            </div>
            
            <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="7"></circle>
                        <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">50+</h3>
                    <p class="stat-label">Prestasi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pengumuman Section -->
<?php if(mysqli_num_rows($pengumuman) > 0): ?>
<section class="announcement-section">
    <div class="container">
        <div class="announcement-banner" data-aos="fade-up">
            <div class="announcement-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
            </div>
            <div class="announcement-content">
                <h3>Pengumuman Penting</h3>
                <div class="announcement-list">
                    <?php while($row = mysqli_fetch_assoc($pengumuman)): ?>
                        <div class="announcement-item">
                            <span class="priority-badge priority-<?php echo $row['prioritas']; ?>">
                                <?php echo ucfirst($row['prioritas']); ?>
                            </span>
                            <p><?php echo $row['judul']; ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Berita Section -->
<section class="news-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Berita Terkini</h2>
            <p class="section-subtitle">Informasi dan kegiatan terbaru dari SD Negeri 1 Krandegan</p>
        </div>
        
        <div class="news-grid">
            <?php 
            $delay = 0;
            while($berita = mysqli_fetch_assoc($latest_berita)): 
            ?>
                <article class="news-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="news-image">
                        <?php if($berita['gambar']): ?>
                            <img src="assets/img/<?php echo $berita['gambar']; ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                        <?php else: ?>
                            <div class="news-placeholder">
                                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <span class="news-category"><?php echo ucfirst($berita['kategori']); ?></span>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span class="news-date">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <?php echo formatTanggal(date('Y-m-d', strtotime($berita['created_at']))); ?>
                            </span>
                            <span class="news-views">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <?php echo $berita['views']; ?>x
                            </span>
                        </div>
                        <h3 class="news-title">
                            <a href="pages/detail-berita.php?slug=<?php echo $berita['slug']; ?>">
                                <?php echo htmlspecialchars($berita['judul']); ?>
                            </a>
                        </h3>
                        <p class="news-excerpt"><?php echo excerpt($berita['konten'], 120); ?></p>
                        <a href="pages/detail-berita.php?slug=<?php echo $berita['slug']; ?>" class="news-link">
                            Baca Selengkapnya
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </article>
            <?php 
            $delay += 100;
            endwhile; 
            ?>
        </div>
        
        <div class="section-cta" data-aos="fade-up">
            <a href="pages/berita.php" class="btn btn-primary">Lihat Semua Berita</a>
        </div>
    </div>
</section>

<!-- Galeri Preview -->
<section class="gallery-preview">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <p class="section-subtitle">Dokumentasi kegiatan dan momen berharga di sekolah</p>
        </div>
        
        <div class="gallery-grid">
            <?php 
            $delay = 0;
            while($foto = mysqli_fetch_assoc($galeri)): 
            ?>
                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                    <img src="assets/img/<?php echo $foto['gambar']; ?>" alt="<?php echo htmlspecialchars($foto['judul']); ?>">
                    <div class="gallery-overlay">
                        <h4><?php echo htmlspecialchars($foto['judul']); ?></h4>
                        <p><?php echo ucfirst($foto['kategori']); ?></p>
                    </div>
                </div>
            <?php 
            $delay += 50;
            endwhile; 
            ?>
        </div>
        
        <div class="section-cta" data-aos="fade-up">
            <a href="pages/galeri.php" class="btn btn-outline">Lihat Galeri Lengkap</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2 class="cta-title">Bergabunglah Bersama Kami</h2>
            <p class="cta-text">SD Negeri 1 Krandegan siap membimbing putra-putri Anda meraih prestasi dan karakter unggul</p>
            <a href="pages/kontak.php" class="btn btn-light">Hubungi Kami</a>
        </div>
    </div>
</section>

<?php
closeDB($conn);
require_once 'includes/footer.php';
?>