<?php ob_start(); ?>

<div class="instructor-layout">
    <!-- Top Navigation -->
    <nav class="instructor-navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="<?= base_url() ?>" class="navbar-brand-small">
                    <div class="logo-icon">🌐</div>
                    <span>LearnSphere</span>
                </a>
                
                <div class="navbar-menu">
                    <a href="<?= base_url('/pengajar/dashboard') ?>" class="nav-link active">
                        <i class="fas fa-chart-line"></i>
                        Dashboard
                    </a>
                    <a href="<?= base_url('/pengajar/courses') ?>" class="nav-link">
                        <i class="fas fa-chalkboard"></i>
                        Kursus Saya
                    </a>
                    <a href="<?= base_url('/pengajar/students') ?>" class="nav-link">
                        <i class="fas fa-users"></i>
                        Siswa
                    </a>
                    <a href="<?= base_url('/pengajar/revenue') ?>" class="nav-link">
                        <i class="fas fa-money-bill-wave"></i>
                        Pendapatan
                    </a>
                </div>
                
                <div class="user-dropdown">
                    <button class="user-button">
                        <div class="user-avatar">
                            <?= strtoupper(substr($instructor['nama'], 0, 1)) ?>
                        </div>
                        <span><?= e($instructor['nama']) ?></span>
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
    
    <!-- Main Content -->
    <div class="instructor-content">
        <div class="container">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="welcome-text">
                    <h1 class="welcome-title">Dashboard Pengajar 👨‍🏫</h1>
                    <p class="welcome-subtitle">Kelola kursus dan pantau performa siswa Anda</p>
                </div>
                
                <div class="rating-display">
                    <div class="rating-star">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <div class="rating-value"><?= number_format($instructor['rating'], 1) ?></div>
                        <div class="rating-label">Rating Anda</div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Grid -->
            <div class="instructor-stats-grid">
                <div class="stat-card" style="--stat-gradient: var(--gradient-primary);">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $courseStats['total_courses'] ?></div>
                        <div class="stat-label">Total Kursus</div>
                        <div class="stat-detail">
                            <span class="badge badge-success"><?= $courseStats['published_courses'] ?> Published</span>
                            <span class="badge badge-warning"><?= $courseStats['draft_courses'] ?> Draft</span>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card" style="--stat-gradient: var(--gradient-secondary);">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $courseStats['total_students'] ?></div>
                        <div class="stat-label">Total Siswa</div>
                        <div class="stat-detail text-muted">Across all courses</div>
                    </div>
                </div>
                
                <div class="stat-card" style="--stat-gradient: var(--gradient-success);">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= format_rupiah($totalRevenue) ?></div>
                        <div class="stat-label">Total Pendapatan</div>
                        <div class="stat-detail text-muted">Verified transactions</div>
                    </div>
                </div>
                
                <div class="stat-card" style="--stat-gradient: var(--gradient-warm);">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= number_format($instructor['rating'], 2) ?></div>
                        <div class="stat-label">Rating Rata-rata</div>
                        <div class="stat-detail">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= $instructor['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="dashboard-content-grid">
                <!-- My Courses -->
                <div class="content-section">
                    <div class="section-header">
                        <h2>Kursus Saya</h2>
                        <a href="<?= base_url('/pengajar/courses/create') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i>
                            Buat Kursus Baru
                        </a>
                    </div>
                    
                    <?php if (empty($myCourses)): ?>
                        <div class="empty-state">
                            <i class="fas fa-chalkboard"></i>
                            <h3>Belum Ada Kursus</h3>
                            <p>Mulai berbagi ilmu dengan membuat kursus pertama Anda!</p>
                            <a href="<?= base_url('/pengajar/courses/create') ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Buat Kursus Baru
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="courses-grid-small">
                            <?php foreach ($myCourses as $course): ?>
                            <div class="instructor-course-card">
                                <div class="course-status-badge">
                                    <span class="badge badge-<?= $course['status'] === 'published' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($course['status']) ?>
                                    </span>
                                </div>
                                
                                <div class="course-thumbnail-small">
                                    <?php if (!empty($course['gambar_thumbnail'])): ?>
                                        <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                                    <?php else: ?>
                                        <div class="thumbnail-placeholder">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="course-info">
                                    <h3><?= e($course['nama_kursus']) ?></h3>
                                    <div class="course-stats-small">
                                        <span><i class="fas fa-users"></i> 0 siswa</span>
                                        <span><i class="fas fa-star"></i> 0.0</span>
                                    </div>
                                </div>
                                
                                <div class="course-actions">
                                    <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus'] . '/edit') ?>" class="btn btn-sm btn-outline">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus'] . '/students') ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-users"></i>
                                        Siswa
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Recent Enrollments -->
                <div class="sidebar-section">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-user-plus text-success"></i> Pendaftaran Terbaru</h3>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recentEnrollments)): ?>
                                <div class="empty-state-small">
                                    <i class="fas fa-user-plus"></i>
                                    <p>Belum ada pendaftaran</p>
                                </div>
                            <?php else: ?>
                                <div class="enrollment-list">
                                    <?php foreach ($recentEnrollments as $enrollment): ?>
                                    <div class="enrollment-item">
                                        <div class="user-avatar-small">
                                            <?= strtoupper(substr($enrollment['nama_peserta'], 0, 1)) ?>
                                        </div>
                                        <div class="enrollment-details">
                                            <div class="enrollment-name"><?= e($enrollment['nama_peserta']) ?></div>
                                            <div class="enrollment-course"><?= e(truncate($enrollment['nama_kursus'], 30)) ?></div>
                                            <div class="enrollment-time"><?= time_ago($enrollment['tanggal_daftar']) ?></div>
                                        </div>
                                        <span class="badge badge-<?= $enrollment['status_verifikasi'] === 'verified' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($enrollment['status_verifikasi']) ?>
                                        </span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h3><i class="fas fa-bolt text-warning"></i> Aksi Cepat</h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-actions">
                                <a href="<?= base_url('/pengajar/courses/create') ?>" class="quick-action-btn">
                                    <i class="fas fa-plus-circle"></i>
                                    <span>Buat Kursus</span>
                                </a>
                                <a href="<?= base_url('/pengajar/students') ?>" class="quick-action-btn">
                                    <i class="fas fa-users"></i>
                                    <span>Lihat Siswa</span>
                                </a>
                                <a href="<?= base_url('/pengajar/revenue') ?>" class="quick-action-btn">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Laporan</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/instructor.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Dashboard Pengajar'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
