<?php
$page_title = 'Ekstrakurikuler';
$base_url = '..';
require_once '../includes/header.php';

// Data Ekstrakurikuler (Contoh)
$ekstrakurikuler = [
    [
        'nama' => 'Pramuka',
        'deskripsi' => 'Membentuk karakter mandiri, disiplin, dan cinta alam melalui kegiatan kepramukaan yang seru dan menantang.',
        'icon' => '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>'
    ],
    [
        'nama' => 'Seni Tari',
        'deskripsi' => 'Mengenal dan melestarikan budaya bangsa melalui seni tari tradisional. Siswa belajar teknik, ekspresi, dan kekompakan.',
        'icon' => '<path d="M12 22a2 2 0 0 0 2-2c0-1.1-.9-2-2-2s-2 .9-2 2a2 2 0 0 0 2 2z"></path><path d="M19.8 14.5c-1-2-2.9-3.5-5.8-3.5s-4.8 1.5-5.8 3.5"></path><path d="M15.5 10.5c-1-2-2.9-3.5-5.5-3.5S5.5 8.5 4.5 10.5"></path>'
    ],
    [
        'nama' => 'Dalang Cilik',
        'deskripsi' => 'Menumbuhkan kecintaan pada seni pewayangan dan melatih keterampilan bercerita serta kepercayaan diri di depan umum.',
        'icon' => '<path d="M12 8c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6z"></path><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path>'
    ],
    [
        'nama' => 'Klub Sains',
        'deskripsi' => 'Mengeksplorasi dunia sains melalui eksperimen dan penelitian sederhana. Mengasah rasa ingin tahu dan berpikir kritis.',
        'icon' => '<path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0L12 2.69z"></path><path d="M12 22V12"></path>'
    ],
    [
        'nama' => 'Catur',
        'deskripsi' => 'Mengembangkan kemampuan berpikir strategis, konsentrasi, dan sportifitas melalui permainan catur.',
        'icon' => '<path d="M2 2h20v20H2z"></path><path d="M8 8h8v8H8z"></path>'
    ],
    [
        'nama' => 'Baca Tulis Al-Quran (BTA)',
        'deskripsi' => 'Memperdalam pemahaman dan kecintaan terhadap Al-Quran melalui bimbingan membaca dan menulis huruf hijaiyah.',
        'icon' => '<path d="M2 3h8a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>'
    ],
];
?>

<main class="container page-content" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="page-header">
        <h1 class="page-main-title">Kegiatan Ekstrakurikuler</h1>
        <p class="page-subtitle">Wadah bagi siswa untuk mengembangkan minat, bakat, dan potensi di luar jam pelajaran.</p>
    </div>

    <div class="extracurricular-grid">
        <?php foreach ($ekstrakurikuler as $kegiatan): ?>
            <div class="extracurricular-card">
                <div class="extracurricular-header">
                    <div class="extracurricular-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <?php echo $kegiatan['icon']; ?>
                        </svg>
                    </div>
                    <h3 class="extracurricular-name"><?php echo htmlspecialchars($kegiatan['nama']); ?></h3>
                </div>
                <div class="extracurricular-body">
                    <p class="extracurricular-desc"><?php echo htmlspecialchars($kegiatan['deskripsi']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php
require_once '../includes/footer.php';
?>
