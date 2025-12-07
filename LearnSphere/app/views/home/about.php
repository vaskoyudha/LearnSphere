<?php ob_start(); ?>

<div class="about-page">
    <div class="about-hero">
        <div class="container">
            <h1>Tentang LearnSphere</h1>
            <p class="lead">Platform pembelajaran online terpercaya untuk meningkatkan keterampilan Anda</p>
        </div>
    </div>
    
    <div class="container about-content">
        <section class="about-section">
            <h2>Siapa Kami?</h2>
            <p>LearnSphere adalah platform pembelajaran online yang dirancang untuk memudahkan siapa saja dalam mengakses pendidikan berkualitas. Kami menghubungkan pengajar ahli dengan siswa yang ingin belajar di berbagai bidang.</p>
        </section>
        
        <section class="about-section">
            <h2>Misi Kami</h2>
            <div class="mission-grid">
                <div class="mission-card">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Pendidikan Berkualitas</h3>
                    <p>Menyediakan akses ke pendidikan berkualitas tinggi untuk semua orang</p>
                </div>
                <div class="mission-card">
                    <i class="fas fa-users"></i>
                    <h3>Komunitas Pembelajaran</h3>
                    <p>Membangun komunitas belajar yang aktif dan saling mendukung</p>
                </div>
                <div class="mission-card">
                    <i class="fas fa-trophy"></i>
                    <h3>Pencapaian</h3>
                    <p>Membantu siswa mencapai tujuan pembelajaran mereka</p>
                </div>
            </div>
        </section>
        
        <section class="about-section">
            <h2>Kenapa Memilih LearnSphere?</h2>
            <div class="features-list">
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Pengajar Berpengalaman</h4>
                        <p>Belajar dari instruktur yang ahli di bidangnya</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Materi Berkualitas</h4>
                        <p>Konten pembelajaran yang terstruktur dan mudah dipahami</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Sertifikat</h4>
                        <p>Dapatkan sertifikat setelah menyelesaikan kursus</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Harga Terjangkau</h4>
                        <p>Berbagai pilihan kursus gratis dan berbayar yang terjangkau</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="about-section cta-section">
            <h2>Siap Memulai Perjalanan Belajar Anda?</h2>
            <p>Bergabunglah dengan ribuan siswa lainnya dan mulai belajar hari ini!</p>
            <div class="cta-buttons">
                <a href="<?= base_url('/courses') ?>" class="btn btn-gradient btn-lg" style="background: white; color: var(--color-primary);">
                    <i class="fas fa-book"></i> Jelajahi Kursus
                </a>
                <?php if (!Auth::check()): ?>
                <a href="<?= base_url('/register') ?>" class="btn btn-outline btn-lg" style="border-color: rgba(255,255,255,0.5); color: white; background: rgba(255,255,255,0.1);">
                    <i class="fas fa-user-plus"></i> Daftar Gratis
                </a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<style>
.about-hero {
    background: linear-gradient(135deg, #6366f1 0%, #7c3aed 50%, #9333ea 100%);
    color: white;
    padding: var(--spacing-3xl) 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.about-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
    opacity: 0.3;
}

.about-hero h1 {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: var(--spacing-md);
    position: relative;
    z-index: 1;
    color: white;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.about-hero .lead {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.15);
    font-weight: 400;
    line-height: 1.6;
    letter-spacing: 0.01em;
    position: relative;
    z-index: 1;
}

.about-content {
    padding: var(--spacing-3xl) 0;
}

.about-section {
    margin-bottom: var(--spacing-3xl);
}

.about-section:last-child {
    margin-bottom: 0;
}

.about-section h2 {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-lg);
    text-align: center;
}

.about-section > p {
    font-size: 1.125rem;
    line-height: 1.8;
    color: var(--color-gray-700);
    max-width: 800px;
    margin: 0 auto var(--spacing-xl);
    text-align: center;
}

.mission-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: var(--spacing-xl);
    margin-top: var(--spacing-xl);
}

.mission-card {
    background: white;
    padding: var(--spacing-2xl);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    text-align: center;
    transition: all var(--transition-base);
    border: 1px solid var(--color-gray-200);
    position: relative;
    overflow: hidden;
}

.mission-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transition: transform var(--transition-base);
}

.mission-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--color-primary-light);
}

.mission-card:hover::before {
    transform: scaleX(1);
}

.mission-card i {
    font-size: 3.5rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: var(--spacing-lg);
    display: inline-block;
}

.mission-card h3 {
    font-size: 1.375rem;
    font-weight: 700;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
}

.mission-card p {
    color: var(--color-gray-600);
    line-height: 1.7;
    margin: 0;
}

.features-list {
    display: grid;
    gap: var(--spacing-lg);
    margin-top: var(--spacing-xl);
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: var(--spacing-lg);
    background: white;
    padding: var(--spacing-xl);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    transition: all var(--transition-base);
    border: 1px solid var(--color-gray-200);
}

.feature-item:hover {
    transform: translateX(8px);
    box-shadow: var(--shadow-lg);
    border-color: var(--color-success-light);
}

.feature-item i {
    font-size: 2rem;
    color: var(--color-success);
    flex-shrink: 0;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--color-success-lighter);
    border-radius: var(--radius-lg);
}

.feature-item h4 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-xs);
}

.feature-item p {
    color: var(--color-gray-600);
    line-height: 1.7;
    margin: 0;
}

.cta-section {
    text-align: center;
    background: var(--gradient-primary);
    padding: var(--spacing-3xl);
    border-radius: var(--radius-2xl);
    color: white;
    position: relative;
    overflow: hidden;
}

.cta-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
    opacity: 0.3;
}

.cta-section h2 {
    color: white;
    position: relative;
    z-index: 1;
}

.cta-section p {
    color: rgba(255, 255, 255, 0.95);
    font-size: 1.125rem;
    position: relative;
    z-index: 1;
}

.cta-buttons {
    display: flex;
    gap: var(--spacing-md);
    justify-content: center;
    margin-top: var(--spacing-xl);
    position: relative;
    z-index: 1;
}

@media (max-width: 768px) {
    .about-hero h1 {
        font-size: 2rem;
    }
    
    .about-section h2 {
        font-size: 2rem;
    }
    
    .mission-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .feature-item {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Tentang Kami'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
