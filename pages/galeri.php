<?php
$page_title = 'Galeri';
$base_url = '..';
require_once '../includes/header.php';

$conn = connectDB();

// Pengaturan Paginasi
$limit = 12; // Jumlah gambar per halaman
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$total_galeri = countRecords($conn, 'galeri'); // Assuming all galeri items are public
$total_pages = ceil($total_galeri / $limit);

$all_galeri = getAllGaleri($conn, $limit, $offset);
?>

<main class="container page-content" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="page-header" data-aos="fade-up">
        <h1 class="page-main-title">Galeri Kegiatan</h1>
        <p class="page-subtitle">Lihat momen-momen berharga dan kegiatan seru di SD Negeri 1 Krandegan.</p>
    </div>

    <div class="gallery-grid">
        <?php if (mysqli_num_rows($all_galeri) > 0): ?>
            <?php
            $delay = 0;
            while($foto = mysqli_fetch_assoc($all_galeri)):
            ?>
                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                    <img src="<?php echo $base_url; ?>/assets/img/<?php echo htmlspecialchars($foto['gambar']); ?>" alt="<?php echo htmlspecialchars($foto['judul']); ?>">
                    <div class="gallery-overlay">
                        <h4><?php echo htmlspecialchars($foto['judul']); ?></h4>
                        <p><?php echo ucfirst(htmlspecialchars($foto['kategori'])); ?></p>
                    </div>
                </div>
            <?php
            $delay += 50;
            endwhile;
            ?>
        <?php else: ?>
            <p>Belum ada foto di galeri.</p>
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


