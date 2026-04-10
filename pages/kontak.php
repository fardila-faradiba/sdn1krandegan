<?php
$page_title = 'Kontak';
$base_url = '..';
require_once '../includes/header.php';
?>

<main class="container page-content" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="page-header" data-aos="fade-up">
        <h1 class="page-main-title">Hubungi Kami</h1>
        <p class="page-subtitle">Kami senang mendengar dari Anda. Silakan gunakan informasi di bawah ini untuk menghubungi kami.</p>
    </div>

    <div class="contact-layout">
        <div class="contact-card" data-aos="fade-up" data-aos-delay="100">
            <h2 class="contact-card-title">Informasi Kontak</h2>
            <div class="contact-card-body">
                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <div class="info-text">
                        <strong>Alamat</strong>
                        <p>Jl. Raya Krandegan No. 123, Krandegan, Banjarnegara, Jawa Tengah 53472</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <div class="info-text">
                        <strong>Telepon</strong>
                        <p>(0286) 591268</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                    </div>
                    <div class="info-text">
                        <strong>Email</strong>
                        <p><a href="mailto:info@sdn1krandegan.sch.id">info@sdn1krandegan.sch.id</a></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="map-card" data-aos="fade-up" data-aos-delay="200">
             <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.331299595569!2d109.6019483147759!3d-7.42898899464056!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7aa866d53b497b%3A0x1d02f26d60a5bd7!2sSD%20Negeri%201%20Krandegan!5e0!3m2!1sen!2sid!4v1673852185414!5m2!1sen!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</main>

<?php
require_once '../includes/footer.php';
?>
