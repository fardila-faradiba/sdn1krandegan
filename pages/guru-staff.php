<?php
$page_title = 'Guru & Staff';
$base_url = '..';
require_once '../includes/header.php';

// Data Guru & Staff (Contoh)
$guru_staff = [
    [
        'nama' => 'Drs. Slamet Riyadi, M.Pd.',
        'jabatan' => 'Kepala Sekolah',
        'img' => 'placeholder.png' // Placeholder image
    ],
    [
        'nama' => 'Sri Hartati, S.Pd.',
        'jabatan' => 'Guru Kelas VI',
        'img' => 'placeholder.png'
    ],
    [
        'nama' => 'Ahmad Budi Santoso, S.Pd.',
        'jabatan' => 'Guru Kelas V',
        'img' => 'placeholder.png'
    ],
    [
        'nama' => 'Dewi Lestari, S.Pd.I',
        'jabatan' => 'Guru Pendidikan Agama Islam',
        'img' => 'placeholder.png'
    ],
    [
        'nama' => 'Joko Susilo, S.Pd.Jas',
        'jabatan' => 'Guru Penjaskes',
        'img' => 'placeholder.png'
    ],
    [
        'nama' => 'Siti Aminah, S.Pd.',
        'jabatan' => 'Guru Kelas IV',
        'img' => 'placeholder.png'
    ],
    [
        'nama' => 'Rina Wulandari, S.Pd.',
        'jabatan' => 'Guru Kelas III',
        'img' => 'placeholder.png'
    ],
    [
        'nama' => 'Bambang Irawan, S.Kom',
        'jabatan' => 'Operator Sekolah',
        'img' => 'placeholder.png'
    ],
];
?>

<main class="container page-content" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="page-header" data-aos="fade-up">
        <h1 class="page-main-title">Guru & Tenaga Kependidikan</h1>
        <p class="page-subtitle">Tenaga pendidik profesional yang berdedikasi untuk mencerdaskan anak bangsa.</p>
    </div>

    <div class="teacher-grid" data-aos="fade-up" data-aos-delay="100">
        <?php foreach ($guru_staff as $index => $person): ?>
            <div class="teacher-card" data-aos-delay="<?php echo $index * 50; ?>">
                <div class="teacher-image">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
                <div class="teacher-info">
                    <h3 class="teacher-name"><?php echo htmlspecialchars($person['nama']); ?></h3>
                    <p class="teacher-role"><?php echo htmlspecialchars($person['jabatan']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php
require_once '../includes/footer.php';
?>
