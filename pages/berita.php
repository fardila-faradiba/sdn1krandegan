<?php
$page_title = 'Berita';
$base_url = '..';
require_once '../includes/header.php';

$conn = connectDB();

// Pengaturan Paginasi
$limit = 6; // Jumlah berita per halaman
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$total_berita = countRecords($conn, 'berita', "status = 'publish'");
$total_pages = ceil($total_berita / $limit);

$all_berita = getAllBerita($conn, $limit, $offset);
?>

<main class="container page-content" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="page-header" data-aos="fade-up">
        <h1 class="page-main-title">Semua Berita</h1>
        <p class="page-subtitle">Ikuti perkembangan terbaru dan kegiatan SD Negeri 1 Krandegan.</p>
    </div>

    <div class="news-grid">
        <?php if (mysqli_num_rows($all_berita) > 0): ?>
            <?php
            $delay = 0;
            while($berita = mysqli_fetch_assoc($all_berita)):
            ?>
                <article class="news-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="news-image">
                        <?php if($berita['gambar']): ?>
                            <img src="<?php echo $base_url; ?>/assets/img/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                        <?php else: ?>
                            <div class="news-placeholder">
                                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <span class="news-category"><?php echo ucfirst(htmlspecialchars($berita['kategori'])); ?></span>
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
                                <?php echo htmlspecialchars($berita['views']); ?>x
                            </span>
                        </div>
                        <h3 class="news-title">
                            <a href="detail-berita.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>">
                                <?php echo htmlspecialchars($berita['judul']); ?>
                            </a>
                        </h3>
                        <p class="news-excerpt"><?php echo excerpt($berita['konten'], 120); ?></p>
                        <a href="detail-berita.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>" class="news-link">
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
        <?php else: ?>
            <p>Belum ada berita yang tersedia.</p>
        <?php endif; ?>
    </div>

    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="btn btn-primary">Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="btn <?php echo ($i == $page) ? 'btn-primary active' : 'btn-outline'; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="btn btn-primary">Next</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php
closeDB($conn);
require_once '../includes/footer.php';
?>
