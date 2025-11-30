<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Section -->
            <div class="footer-section">
                <div class="footer-brand">
                    <div class="logo-icon">🌐</div>
                    <div>
                        <div class="footer-logo">LearnSphere</div>
                        <div class="footer-tagline">Your Universe of Knowledge</div>
                    </div>
                </div>
                <p class="footer-description">
                    Platform pembelajaran online yang menyediakan kursus berkualitas dengan sistem gamifikasi dan sertifikat digital.
                </p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-section">
                <h4 class="footer-heading">Jelajahi</h4>
                <ul class="footer-links">
                    <li><a href="<?= base_url('/courses') ?>">Semua Kursus</a></li>
                    <li><a href="<?= base_url('/categories') ?>">Kategori</a></li>
                    <li><a href="<?= base_url('/instructors') ?>">Instruktur</a></li>
                    <li><a href="<?= base_url('/certificates/verify') ?>">Verifikasi Sertifikat</a></li>
                </ul>
            </div>
            
            <!-- Support -->
            <div class="footer-section">
                <h4 class="footer-heading">Dukungan</h4>
                <ul class="footer-links">
                    <li><a href="<?= base_url('/help') ?>">Pusat Bantuan</a></li>
                    <li><a href="<?= base_url('/faq') ?>">FAQ</a></li>
                    <li><a href="<?= base_url('/contact') ?>">Hubungi Kami</a></li>
                    <li><a href="<?= base_url('/guidelines') ?>">Panduan</a></li>
                </ul>
            </div>
            
            <!-- Legal -->
            <div class="footer-section">
                <h4 class="footer-heading">Legal</h4>
                <ul class="footer-links">
                    <li><a href="<?= base_url('/terms') ?>">Syarat & Ketentuan</a></li>
                    <li><a href="<?= base_url('/privacy') ?>">Kebijakan Privasi</a></li>
                    <li><a href="<?= base_url('/about') ?>">Tentang Kami</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> LearnSphere. All rights reserved.</p>
            <p>Made with <span class="text-error">❤</span> for education</p>
        </div>
    </div>
</footer>
