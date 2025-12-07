<?php ob_start(); ?>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <div class="logo-icon">🌐</div>
            <div>
                <div class="sidebar-title">LearnSphere</div>
                <div class="sidebar-subtitle">Admin Panel</div>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <a href="<?= base_url('/admin/dashboard') ?>" class="nav-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="nav-section">Manajemen</div>
            
            <a href="<?= base_url('/admin/users') ?>" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Kelola User</span>
            </a>
            
            <a href="<?= base_url('/admin/courses') ?>" class="nav-item">
                <i class="fas fa-book-open"></i>
                <span>Kelola Kursus</span>
            </a>
            
            <a href="<?= base_url('/admin/categories') ?>" class="nav-item">
                <i class="fas fa-folder"></i>
                <span>Kategori</span>
            </a>
            
            <a href="<?= base_url('/admin/enrollments') ?>" class="nav-item">
                <i class="fas fa-user-check"></i>
                <span>Pendaftaran</span>
            </a>
            
            <a href="<?= base_url('/admin/transactions') ?>" class="nav-item">
                <i class="fas fa-money-bill-wave"></i>
                <span>Transaksi</span>
            </a>
            
            <div class="nav-section">Gamifikasi</div>
            
            <a href="<?= base_url('/admin/badges') ?>" class="nav-item">
                <i class="fas fa-trophy"></i>
                <span>Badge</span>
            </a>
            
            <a href="<?= base_url('/admin/certificates') ?>" class="nav-item">
                <i class="fas fa-certificate"></i>
                <span>Sertifikat</span>
            </a>
            
            <div class="nav-section">Lainnya</div>
            
            <a href="<?= base_url('/admin/reports') ?>" class="nav-item">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan</span>
            </a>
            
            <a href="<?= base_url('/admin/settings') ?>" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <a href="<?= base_url() ?>" class="btn btn-outline btn-sm btn-block">
                <i class="fas fa-home"></i>
                Ke Website
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <div class="topbar-left">
                <h1 class="page-title">Dashboard</h1>
            </div>
            
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr(Auth::user()['nama'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="user-name"><?= e(Auth::user()['nama']) ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
                <a href="<?= base_url('/logout') ?>" class="btn btn-outline btn-sm">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </header>
        
        <!-- Dashboard Content -->
        <div class="admin-content">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card" style="--stat-color: var(--color-primary);">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?= number_format($stats['total_peserta']) ?></div>
                        <div class="stat-label">Total Peserta</div>
                    </div>
                </div>
                
                <div class="stat-card" style="--stat-color: var(--color-secondary);">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?= number_format($stats['total_pengajar']) ?></div>
                        <div class="stat-label">Total Pengajar</div>
                    </div>
                </div>
                
                <div class="stat-card" style="--stat-color: var(--color-success);">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?= number_format($stats['total_kursus']) ?></div>
                        <div class="stat-label">Total Kursus</div>
                    </div>
                </div>
                
                <div class="stat-card" style="--stat-color: var(--color-accent);">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?= number_format($stats['total_kursus_published']) ?></div>
                        <div class="stat-label">Kursus Published</div>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-grid">
                <!-- Recent Courses -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Kursus Terbaru</h3>
                        <a href="<?= base_url('/admin/courses') ?>" class="btn btn-sm btn-outline">Lihat Semua</a>
                    </div>
                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Kursus</th>
                                    <th>Pengajar</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentCourses as $course): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($course['nama_kursus']) ?></strong>
                                    </td>
                                    <td><?= e($course['nama_pengajar']) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $course['status'] === 'published' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($course['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= format_date($course['tanggal_dibuat'], 'd M Y') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Recent Students -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Peserta Terbaru</h3>
                        <a href="<?= base_url('/admin/users?type=peserta') ?>" class="btn btn-sm btn-outline">Lihat Semua</a>
                    </div>
                    <div class="user-list">
                        <?php foreach ($recentStudents as $student): ?>
                        <div class="user-item">
                            <div class="user-avatar">
                                <?= strtoupper(substr($student['nama'], 0, 1)) ?>
                            </div>
                            <div class="user-info">
                                <div class="user-name"><?= e($student['nama']) ?></div>
                                <div class="user-email"><?= e($student['email']) ?></div>
                            </div>
                            <div class="user-meta">
                                <span class="badge badge-primary">Level: <?= e($student['level']) ?></span>
                                <div class="text-muted"><?= format_date($student['tanggal_daftar'], 'd M') ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Pending Enrollments -->
            <?php if (!empty($pendingEnrollments)): ?>
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>
                        <i class="fas fa-clock text-warning"></i>
                        Pendaftaran Menunggu Verifikasi
                    </h3>
                    <span class="badge badge-warning"><?= count($pendingEnrollments) ?> pending</span>
                </div>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Kursus</th>
                                <th>Tanggal Daftar</th>
                                <th>Progress</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingEnrollments as $enrollment): ?>
                            <tr>
                                <td><?= e($enrollment['nama_peserta']) ?></td>
                                <td><?= e($enrollment['nama_kursus']) ?></td>
                                <td><?= format_date($enrollment['tanggal_daftar'], 'd M Y H:i') ?></td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?= $enrollment['progress_belajar'] ?>%"></div>
                                    </div>
                                    <span class="text-muted"><?= $enrollment['progress_belajar'] ?>%</span>
                                </td>
                                <td>
                                    <a href="<?= base_url('/admin/enrollments/' . $enrollment['id_pendaftaran']) ?>" class="btn btn-sm btn-primary">
                                        Verifikasi
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Admin Dashboard'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
