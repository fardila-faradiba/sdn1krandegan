<?php
$base_url = '..';
require_once '../includes/header.php';

$conn = connectDB();

$berita = null;
if (isset($_GET['slug'])) {
    $slug = $_GET['slug'];
    $berita = getBeritaBySlug($conn, $slug);

    if ($berita) {
        $page_title = $berita['judul'];
        // Update views only if the page is successfully loaded
        updateBeritaViews($conn, $berita['id']);
    } else {
        $page_title = 'Berita Tidak Ditemukan';
    }
} else {
    $page_title = 'Berita Tidak Ditemukan';
}
?>

<main class="container page-content" style="padding-top: 40px; padding-bottom: 60px;">
    <?php if ($berita): ?>
        <article class="detail-berita-container">
            <header class="detail-berita-header" data-aos="fade-up">
                <h1 class="detail-berita-title"><?php echo htmlspecialchars($berita['judul']); ?></h1>
                <div class="detail-berita-meta">
                    <span class="detail-meta-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <?php echo formatTanggal(date('Y-m-d', strtotime($berita['created_at']))); ?>
                    </span>
                    <span class="detail-meta-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <?php echo htmlspecialchars($berita['views']); ?>x Dilihat
                    </span>
                    <span class="detail-meta-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 14.899A7 7 0 0 1 15 12h3a5 5 0 0 1 0 10H7a9 9 0 0 1-5-7L4 14.899z"></path></svg>
                        Kategori: <?php echo ucfirst(htmlspecialchars($berita['kategori'])); ?>
                    </span>
                </div>
            </header>

            <?php if ($berita['gambar']): ?>
                <div class="detail-berita-image" data-aos="fade-up" data-aos-delay="100">
                    <img src="<?php echo $base_url; ?>/assets/img/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                </div>
            <?php endif; ?>

            <div class="detail-berita-content" data-aos="fade-up" data-aos-delay="200">
                <?php echo $berita['konten']; ?>
            </div>

            <div class="back-to-news" data-aos="fade-up" data-aos-delay="300">
                <a href="berita.php" class="btn btn-outline">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Kembali ke Berita
                </a>
            </div>
        </article>
    <?php else: ?>
        <div class="page-header" data-aos="fade-up">
            <h1 class="page-main-title">Berita Tidak Ditemukan</h1>
            <p class="page-subtitle">Maaf, berita yang Anda cari tidak tersedia atau telah dihapus.</p>
            <div class="section-cta" data-aos="fade-up">
                <a href="berita.php" class="btn btn-primary">Lihat Semua Berita</a>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php
closeDB($conn);
require_once '../includes/footer.php';
?>
