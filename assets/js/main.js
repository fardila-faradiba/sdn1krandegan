document.addEventListener('DOMContentLoaded', function() {
    const header = document.getElementById('header');
    
    if (header) {
        // Sesuaikan nilai offset jika header-top lebih tinggi
        const stickyOffset = header.offsetTop + document.querySelector('.header-top').offsetHeight;

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > stickyOffset) {
                header.classList.add('sticky');
            } else {
                header.classList.remove('sticky');
            }
        });
    }

    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.getElementById('navMenu');

    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            mobileMenuToggle.classList.toggle('active'); // Untuk animasi ikon burger jika ada
        });
    }
});