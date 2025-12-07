<?php ob_start(); ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-background">
        <div class="hero-circle hero-circle-1"></div>
        <div class="hero-circle hero-circle-2"></div>
        <div class="hero-circle hero-circle-3"></div>
    </div>
    
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <span class="badge badge-primary">
                        <i class="fas fa-rocket"></i> Platform Pembelajaran #1 di Indonesia
                    </span>
                </div>
                
                <h1 class="hero-title">
                    Jelajahi <span class="gradient-text">Universe</span> Ilmu Pengetahuan Anda
                </h1>
                
                <p class="hero-description">
                    Bergabunglah dengan ribuan pelajar yang sudah meningkatkan skill mereka melalui kursus berkualitas, sistem gamifikasi yang seru, dan sertifikat terverifikasi.
                </p>
                
                <div class="hero-buttons">
                    <a href="<?= base_url('/register') ?>" class="btn btn-gradient btn-lg">
                        <i class="fas fa-user-plus"></i>
                        Daftar Sekarang
                    </a>
                    <a href="<?= base_url('/courses') ?>" class="btn btn-outline btn-lg">
                        <i class="fas fa-book-open"></i>
                        Jelajahi Kursus
                    </a>
                </div>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">10,000+</div>
                        <div class="stat-label">Siswa Aktif</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Kursus Tersedia</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Instruktur Ahli</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">4.9/5</div>
                        <div class="stat-label">Rating Rata-rata</div>
                    </div>
                </div>
            </div>
            
            <div class="hero-image">
                <div class="hero-image-card">
                    <div class="floating-card floating-card-1">
                        <i class="fas fa-trophy"></i>
                        <div>
                            <div class="fc-title">Dapatkan Badge</div>
                            <div class="fc-subtitle">Setiap pencapaian</div>
                        </div>
                    </div>
                    
                    <div class="floating-card floating-card-2">
                        <i class="fas fa-certificate"></i>
                        <div>
                            <div class="fc-title">Sertifikat Digital</div>
                            <div class="fc-subtitle">Terverifikasi QR Code</div>
                        </div>
                    </div>
                    
                    <div class="floating-card floating-card-3">
                        <i class="fas fa-star"></i>
                        <div>
                            <div class="fc-title">Level Up!</div>
                            <div class="fc-subtitle">Naik ke Explorer</div>
                        </div>
                    </div>
                    
                    <div class="hero-main-illustration">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">Mengapa Memilih <span class="gradient-text">LearnSphere</span>?</h2>
            <p class="section-subtitle">Platform pembelajaran yang dirancang untuk kesuksesan Anda</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-gamepad"></i>
                </div>
                <h3 class="feature-title">Sistem Gamifikasi</h3>
                <p class="feature-description">
                    Kumpulkan poin, raih badge, dan naik level sambil belajar. Belajar jadi lebih seru!
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3 class="feature-title">Sertifikat Terverifikasi</h3>
                <p class="feature-description">
                    Dapatkan sertifikat digital dengan QR code yang dapat diverifikasi oleh siapa saja.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-comments"></i>
                </div>
                <h3 class="feature-title">Forum Diskusi Interaktif</h3>
                <p class="feature-description">
                    Berinteraksi dengan instruktur dan sesama siswa dalam forum diskusi yang aktif.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3 class="feature-title">Instruktur Berpengalaman</h3>
                <p class="feature-description">
                    Belajar dari para ahli dengan pengalaman industri yang terbukti.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3 class="feature-title">Materi Berkualitas</h3>
                <p class="feature-description">
                    Video, teks, dan kuis interaktif yang dirancang untuk pembelajaran optimal.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="feature-title">Belajar Fleksibel</h3>
                <p class="feature-description">
                    Akses kapan saja, di mana saja. Sesuaikan dengan jadwal Anda sendiri.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses -->
<?php if (!empty($featuredCourses)): ?>
<section class="section bg-light">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">Kursus <span class="gradient-text">Unggulan</span></h2>
            <p class="section-subtitle">Kursus terpopuler yang dipilih ribuan siswa</p>
        </div>
        
        <div class="courses-grid">
            <?php foreach ($featuredCourses as $course): ?>
            <div class="course-card">
                <div class="course-thumbnail">
                    <?php if (!empty($course['gambar_thumbnail'])): ?>
                        <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                    <?php else: ?>
                        <div class="course-thumbnail-placeholder">
                            <i class="fas fa-book-open"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="course-badge">
                        <span class="badge badge-<?= $course['tingkat_kesulitan'] === 'Pemula' ? 'success' : ($course['tingkat_kesulitan'] === 'Menengah' ? 'warning' : 'error') ?>">
                            <?= e($course['tingkat_kesulitan']) ?>
                        </span>
                    </div>
                </div>
                
                <div class="course-body">
                    <div class="course-meta">
                        <span class="course-category">
                            <i class="fas fa-folder"></i>
                            <?= e($course['nama_kategori']) ?>
                        </span>
                        <span class="course-students">
                            <i class="fas fa-users"></i>
                            <?= $course['jumlah_peserta'] ?> siswa
                        </span>
                    </div>
                    
                    <h3 class="course-title">
                        <a href="<?= base_url('/course/' . $course['id_kursus']) ?>">
                            <?= e($course['nama_kursus']) ?>
                        </a>
                    </h3>
                    
                    <p class="course-description">
                        <?= truncate(e($course['deskripsi']), 100) ?>
                    </p>
                    
                    <div class="course-footer">
                        <div class="course-instructor">
                            <div class="instructor-avatar">
                                <?= strtoupper(substr($course['nama_pengajar'], 0, 1)) ?>
                            </div>
                            <span><?= e($course['nama_pengajar']) ?></span>
                        </div>
                        
                        <div class="course-price">
                            <?php if ($course['harga'] > 0): ?>
                                <span class="price"><?= format_rupiah($course['harga']) ?></span>
                            <?php else: ?>
                                <span class="price free">GRATIS</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <a href="<?= base_url('/course/' . $course['id_kursus']) ?>" class="btn btn-primary btn-block">
                        <i class="fas fa-arrow-right"></i>
                        Lihat Detail
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= base_url('/courses') ?>" class="btn btn-outline btn-lg">
                Lihat Semua Kursus
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Categories -->
<?php if (!empty($categories)): ?>
<section class="section">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">Kategori <span class="gradient-text">Populer</span></h2>
            <p class="section-subtitle">Temukan kursus berdasarkan minat Anda</p>
        </div>
        
        <div class="categories-grid">
            <?php foreach ($categories as $index => $category): ?>
            <a href="<?= base_url('/category/' . $category['slug']) ?>" class="category-card">
                <div class="category-icon" style="background: <?= ['var(--gradient-primary)', 'var(--gradient-secondary)', 'var(--gradient-success)', 'var(--gradient-warm)'][$index % 4] ?>;">
                    <i class="fas fa-<?= $category['icon'] ?? 'folder' ?>"></i>
                </div>
                <h3 class="category-name"><?= e($category['nama_kategori']) ?></h3>
                <p class="category-count"><?= $category['jumlah_kursus'] ?> kursus</p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Siap Memulai Perjalanan Belajar Anda?</h2>
            <p class="cta-description">
                Bergabunglah dengan ribuan siswa yang sudah merasakan pengalaman belajar yang luar biasa di LearnSphere
            </p>
            <div class="cta-buttons">
                <a href="<?= base_url('/register') ?>" class="btn btn-gradient btn-lg">
                    <i class="fas fa-rocket"></i>
                    Mulai Belajar Gratis
                </a>
                <a href="<?= base_url('/about') ?>" class="btn btn-outline btn-lg" style="border-color: rgba(255,255,255,0.5); color: white; background: rgba(255,255,255,0.1);">
                    <i class="fas fa-info-circle"></i>
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </div>
</section>

<?php $content = ob_get_clean(); ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
