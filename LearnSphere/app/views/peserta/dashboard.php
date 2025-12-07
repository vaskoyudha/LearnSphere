<?php ob_start(); ?>

<div class="student-layout">
    <!-- Top Navigation -->
    <nav class="student-navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="<?= base_url() ?>" class="navbar-brand-small">
                    <div class="logo-icon">🌐</div>
                    <span>LearnSphere</span>
                </a>
                
                <div class="navbar-menu">
                    <a href="<?= base_url('/peserta/dashboard') ?>" class="nav-link active">
                        <i class="fas fa-chart-line"></i>
                        Dashboard
                    </a>
                    <a href="<?= base_url('/peserta/courses') ?>" class="nav-link">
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
                            <?= strtoupper(substr($student['nama'], 0, 1)) ?>
                        </div>
                        <span><?= e($student['nama']) ?></span>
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
    <div class="student-content">
        <div class="container">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="welcome-text">
                    <h1 class="welcome-title">Selamat Datang, <?= e($student['nama']) ?>! 👋</h1>
                    <p class="welcome-subtitle">Lanjutkan perjalanan belajar Anda hari ini</p>
                </div>
                
                <div class="streak-badge">
                    <?php if ($student['streak_days'] > 0): ?>
                        <div class="streak-flame">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div>
                            <div class="streak-number"><?= $student['streak_days'] ?> Hari</div>
                            <div class="streak-label">Login Streak</div>
                        </div>
                    <?php else: ?>
                        <div class="streak-inactive">
                            <i class="fas fa-calendar-check"></i>
                            <span>Mulai Streak Anda!</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Stats Grid -->
            <div class="student-stats-grid">
                <div class="stat-card-large level-card">
                    <div class="level-icon">
                        <?php
                        $levelIcons = [
                            'Newbie' => '🌱',
                            'Explorer' => '🚀',
                            'Master' => '⭐',
                            'Legend' => '👑'
                        ];
                        echo $levelIcons[$student['level']] ?? '🌱';
                        ?>
                    </div>
                    <div class="level-details">
                        <div class="level-name"><?= e($student['level']) ?></div>
                        <div class="level-points"><?= number_format($student['total_poin']) ?> Poin</div>
                        <?php if ($nextLevelPoints['points_needed'] > 0): ?>
                            <div class="level-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?= ($student['total_poin'] % 100) ?>%"></div>
                                </div>
                                <small class="text-muted">
                                    <?= $nextLevelPoints['points_needed'] ?> poin lagi ke <?= $nextLevelPoints['next_level'] ?>
                                </small>
                            </div>
                        <?php else: ?>
                            <div class="level-max">
                                <i class="fas fa-crown"></i> Level Maksimal!
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="stat-card-small" style="--card-gradient: var(--gradient-primary);">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $student['total_enrollments'] ?></div>
                        <div class="stat-label">Total Kursus</div>
                    </div>
                </div>
                
                <div class="stat-card-small" style="--card-gradient: var(--gradient-success);">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $student['active_courses'] ?></div>
                        <div class="stat-label">Kursus Aktif</div>
                    </div>
                </div>
                
                <div class="stat-card-small" style="--card-gradient: var(--gradient-secondary);">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= count($userBadges) ?></div>
                        <div class="stat-label">Badge Terkumpul</div>
                    </div>
                </div>
                
                <div class="stat-card-small" style="--card-gradient: var(--gradient-warm);">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $student['completed_courses'] ?></div>
                        <div class="stat-label">Kursus Selesai</div>
                    </div>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="dashboard-content-grid">
                <!-- Enrolled Courses -->
                <div class="content-section">
                    <div class="section-header">
                        <h2>Kursus Saya</h2>
                        <a href="<?= base_url('/peserta/courses') ?>" class="btn btn-outline btn-sm">
                            Lihat Semua
                        </a>
                    </div>
                    
                    <?php if (empty($enrolledCourses)): ?>
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            <h3>Belum Ada Kursus</h3>
                            <p>Ayo mulai belajar dengan mendaftar kursus pertama Anda!</p>
                            <a href="<?= base_url('/courses') ?>" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                                Jelajahi Kursus
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="enrolled-courses-list">
                            <?php foreach (array_slice($enrolledCourses, 0, 3) as $course): ?>
                            <div class="enrolled-course-card">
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
                                    <div class="progress-info">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?= $course['progress_belajar'] ?>%"></div>
                                        </div>
                                        <span class="progress-text"><?= number_format($course['progress_belajar'], 0) ?>% Selesai</span>
                                    </div>
                                    <div class="course-meta">
                                        <span class="badge badge-<?= $course['tingkat_kesulitan'] === 'Pemula' ? 'success' : ($course['tingkat_kesulitan'] === 'Menengah' ? 'warning' : 'error') ?>">
                                            <?= e($course['tingkat_kesulitan']) ?>
                                        </span>
                                        <span class="text-muted">Poin: <?= $course['poin_terkumpul'] ?></span>
                                    </div>
                                </div>
                                
                                <div class="course-action">
                                    <a href="<?= base_url('/peserta/courses/' . $course['id_kursus'] . '/learn') ?>" class="btn btn-primary">
                                        <?= $course['progress_belajar'] > 0 ? 'Lanjutkan' : 'Mulai Belajar' ?>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Sidebar -->
                <div class="sidebar-section">
                    <!-- Badges -->
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-trophy text-warning"></i> Badge Terbaru</h3>
                        </div>
                        <div class="card-body">
                            <?php if (empty($userBadges)): ?>
                                <div class="empty-state-small">
                                    <i class="fas fa-trophy"></i>
                                    <p>Belum ada badge</p>
                                    <small class="text-muted">Raih badge dengan menyelesaikan kursus!</small>
                                </div>
                            <?php else: ?>
                                <div class="badges-list">
                                    <?php foreach (array_slice($userBadges, 0, 4) as $badge): ?>
                                    <div class="badge-item">
                                        <div class="badge-icon-large" style="background: linear-gradient(135deg, 
                                            <?= $badge['tingkat'] === 'platinum' ? '#C0C0C0, #E8E8E8' : 
                                               ($badge['tingkat'] === 'gold' ? '#FFD700, #FFA500' : 
                                               ($badge['tingkat'] === 'silver' ? '#C0C0C0, #E8E8E8' : '#CD7F32, #8B4513')) ?>);">
                                            <i class="fas fa-trophy"></i>
                                        </div>
                                        <div class="badge-details">
                                            <div class="badge-name"><?= e($badge['nama_badge']) ?></div>
                                            <div class="badge-date"><?= time_ago($badge['tanggal_diperoleh']) ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <a href="<?= base_url('/peserta/badges') ?>" class="btn btn-outline btn-sm btn-block mt-2">
                                    Lihat Semua Badge
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Recent Activity -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h3><i class="fas fa-history text-primary"></i> Aktivitas Terbaru</h3>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recentActivity)): ?>
                                <div class="empty-state-small">
                                    <i class="fas fa-clock"></i>
                                    <p>Belum ada aktivitas</p>
                                </div>
                            <?php else: ?>
                                <div class="activity-list">
                                    <?php foreach ($recentActivity as $activity): ?>
                                    <div class="activity-item">
                                        <div class="activity-icon">
                                            <i class="fas fa-check-circle text-success"></i>
                                        </div>
                                        <div class="activity-details">
                                            <div class="activity-title"><?= e($activity['title']) ?></div>
                                            <div class="activity-time"><?= time_ago($activity['date']) ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/student.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Dashboard Peserta'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
