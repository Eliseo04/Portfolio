<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand">
                <span class="brand-mark">EA</span><span class="brand-text">.dev</span>
                <p class="footer-tagline">Web Developer &middot; Laravel Developer &middot; Full Stack Enthusiast</p>
            </div>

            <div class="footer-socials" aria-label="Media sosial">
                <a href="{{ $profile['socials']['github'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Github">
                    <i class="bi bi-github"></i>
                </a>
                <a href="{{ $profile['socials']['linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                    <i class="bi bi-linkedin"></i>
                </a>
                <a href="{{ $profile['socials']['instagram'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="mailto:{{ $profile['email'] ?? '' }}" aria-label="Email">
                    <i class="bi bi-envelope"></i>
                </a>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Moh. Eka Ardiansyah. Seluruh hak cipta dilindungi.</p>
            <p class="footer-made">Dibangun dengan <i class="bi bi-heart-fill text-danger"></i> menggunakan Laravel &amp; Bootstrap.</p>
        </div>
    </div>
</footer>
