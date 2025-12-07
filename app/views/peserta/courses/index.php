<?php ob_start(); ?>

<div class="student-layout">
    <nav class="student-navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="<?= base_url() ?>" class="navbar-brand-small">
                    <div class="logo-icon">🌐</div>
                    <span>LearnSphere</span>
                </a>
                
                <div class="navbar-menu">
                    <a href="<?= base_url('/peserta/dashboard') ?>" class="nav-link">
                        <i class="fas fa-chart-line"></i>
                        Dashboard
                    </a>
                    <a href="<?= base_url('/peserta/courses') ?>" class="nav-link active">
                        <i class="fas fa-book"></i>
                        Kursus Saya
                    </a>
                    <a href="<?= base_url('/courses') ?>" class="nav-link">
                        <i class="fas fa-search"></i>
                        Jelajahi
                    </a>
                    <a href="<?= base_url('/peserta/badges') ?>" class="nav-link">
                        <i class="fas fa-trophy"></i>
                        Badge
                    </a>
                    <a href="<?= base_url('/peserta/certificates') ?>" class="nav-link">
                        <i class="fas fa-certificate"></i>
                        Sertifikat
                    </a>
                </div>
                
                <div class="user-dropdown">
                    <button class="user-button">
                        <div class="user-avatar">
                            <?= strtoupper(substr(Auth::user()['nama'], 0, 1)) ?>
                        </div>
                        <span><?= e(Auth::user()['nama']) ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= base_url('/profile') ?>"><i class="fas fa-user"></i> Profil</a>
                        <a href="<?= base_url('/settings') ?>"><i class="fas fa-cog"></i> Pengaturan</a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('/logout') ?>" class="text-error"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="student-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Kursus Saya</h1>
                <a href="<?= base_url('/courses') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Tambah Kursus
                </a>
            </div>
            
            <!-- Tabs -->
            <div class="tabs-container">
                <div class="tabs">
                    <button class="tab active" data-tab="active">
                        <i class="fas fa-play-circle"></i>
                        Aktif (<?= count($activeCourses) ?>)
                    </button>
                    <button class="tab" data-tab="completed">
                        <i class="fas fa-check-circle"></i>
                        Selesai (<?= count($completedCourses) ?>)
                    </button>
                    <button class="tab" data-tab="pending">
                        <i class="fas fa-clock"></i>
                        Menunggu (<?= count($pendingCourses) ?>)
                    </button>
                </div>
            </div>
            
            <!-- Active Courses -->
            <div class="tab-content active" data-content="active">
                <?php if (empty($activeCourses)): ?>
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h3>Belum Ada Kursus Aktif</h3>
                        <p>Mulai belajar dengan mendaftar kursus baru!</p>
                        <a href="<?= base_url('/courses') ?>" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                            Jelajahi Kursus
                        </a>
                    </div>
                <?php else: ?>
                    <div class="courses-grid">
                        <?php foreach ($activeCourses as $course): ?>
                        <div class="my-course-card">
                            <div class="course-thumbnail">
                                <?php if (!empty($course['gambar_thumbnail'])): ?>
                                    <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                                <?php else: ?>
                                    <div class="course-thumbnail-placeholder">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="course-progress-overlay">
                                    <div class="progress-circle">
                                        <svg width="60" height="60">
                                            <circle cx="30" cy="30" r="25" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="4"/>
                                            <circle cx="30" cy="30" r="25" fill="none" stroke="#fff" stroke-width="4" 
                                                    stroke-dasharray="<?= 2 * 3.14159 * 25 ?>" 
                                                    stroke-dashoffset="<?= 2 * 3.14159 * 25 * (1 - $course['progress_belajar'] / 100) ?>"
                                                    transform="rotate(-90 30 30)"/>
                                        </svg>
                                        <span class="progress-percentage"><?= round($course['progress_belajar']) ?>%</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="course-body">
                                <h3 class="course-title"><?= e($course['nama_kursus']) ?></h3>
                                
                                <div class="progress-bar-horizontal">
                                    <div class="progress-fill" style="width: <?= $course['progress_belajar'] ?>%"></div>
                                </div>
                                
                                <div class="course-meta">
                                    <span class="badge badge-<?= $course['tingkat_kesulitan'] === 'Pemula' ? 'success' : ($course['tingkat_kesulitan'] === 'Menengah' ? 'warning' : 'error') ?>">
                                        <?= e($course['tingkat_kesulitan']) ?>
                                    </span>
                                    <span class="text-muted">
                                        <i class="fas fa-star text-warning"></i>
                                        <?= $course['poin_terkumpul'] ?> poin
                                    </span>
                                </div>
                                
                                <a href="<?= base_url('/peserta/courses/' . $course['id_kursus'] . '/learn') ?>" class="btn btn-primary btn-block">
                                    <i class="fas fa-play"></i>
                                    Lanjutkan Belajar
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Completed Courses -->
            <div class="tab-content" data-content="completed">
                <?php if (empty($completedCourses)): ?>
                    <div class="empty-state">
                        <i class="fas fa-graduation-cap"></i>
                        <h3>Belum Ada Kursus Selesai</h3>
                        <p>Selesaikan kursus Anda untuk mendapatkan sertifikat!</p>
                    </div>
                <?php else: ?>
                    <div class="courses-grid">
                        <?php foreach ($completedCourses as $course): ?>
                        <div class="my-course-card completed">
                            <div class="completion-badge">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            
                            <div class="course-thumbnail">
                                <?php if (!empty($course['gambar_thumbnail'])): ?>
                                    <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                                <?php else: ?>
                                    <div class="course-thumbnail-placeholder">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="course-body">
                                <h3 class="course-title"><?= e($course['nama_kursus']) ?></h3>
                                
                                <div class="completion-info">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Selesai pada <?= format_date($course['tanggal_selesai'], 'd M Y') ?></span>
                                </div>
                                
                                <div class="course-actions-row">
                                    <a href="<?= base_url('/peserta/certificates/' . $course['id_kursus']) ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-certificate"></i>
                                        Lihat Sertifikat
                                    </a>
                                    <a href="<?= base_url('/peserta/courses/' . $course['id_kursus'] . '/review') ?>" class="btn btn-outline btn-sm">
                                        <i class="fas fa-star"></i>
                                        Beri Rating
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Pending Courses -->
            <div class="tab-content" data-content="pending">
                <?php if (empty($pendingCourses)): ?>
                    <div class="empty-state">
                        <i class="fas fa-clock"></i>
                        <h3>Tidak Ada Pendaftaran Menunggu</h3>
                        <p>Semua pendaftaran Anda sudah diverifikasi!</p>
                    </div>
                <?php else: ?>
                    <div class="courses-grid">
                        <?php foreach ($pendingCourses as $course): ?>
                        <div class="my-course-card pending">
                            <div class="pending-badge">
                                <i class="fas fa-clock"></i>
                                Menunggu Verifikasi
                            </div>
                            
                            <div class="course-thumbnail">
                                <?php if (!empty($course['gambar_thumbnail'])): ?>
                                    <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                                <?php else: ?>
                                    <div class="course-thumbnail-placeholder">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="course-body">
                                <h3 class="course-title"><?= e($course['nama_kursus']) ?></h3>
                                
                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle"></i>
                                    Pendaftaran Anda sedang diverifikasi. Anda akan dapat mengakses kursus setelah pembayaran diverifikasi.
                                </div>
                                
                                <div class="text-muted">
                                    Didaftar pada: <?= format_date($course['tanggal_daftar'], 'd M Y H:i') ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/student.css') ?>">

<script>
// Tab switching
document.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const targetTab = this.dataset.tab;
        
        // Remove active class from all tabs and contents
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        // Add active class to clicked tab and corresponding content
        this.classList.add('active');
        document.querySelector(`[data-content="${targetTab}"]`).classList.add('active');
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Kursus Saya'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
