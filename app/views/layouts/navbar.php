<!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <div class="navbar-content">
            <!-- Logo -->
            <a href="<?= base_url() ?>" class="navbar-brand">
                <div class="logo-icon">🌐</div>
                <div class="logo-text">
                    <span class="logo-name">LearnSphere</span>
                    <span class="logo-tagline">Your Universe of Knowledge</span>
                </div>
            </a>
            
            <!-- Navigation Links -->
            <div class="navbar-menu">
                <a href="<?= base_url() ?>" class="nav-link">Home</a>
                <a href="<?= base_url('/courses') ?>" class="nav-link">Kursus</a>
                <a href="<?= base_url('/categories') ?>" class="nav-link">Kategori</a>
                <a href="<?= base_url('/about') ?>" class="nav-link">Tentang</a>
            </div>
            
            <!-- Auth Buttons -->
            <div class="navbar-actions">
                <?php if (Auth::check()): ?>
                    <div class="user-dropdown">
                        <button class="user-button">
                            <div class="user-avatar">
                                <?= strtoupper(substr(Auth::user()['nama'], 0, 1)) ?>
                            </div>
                            <span><?= e(Auth::user()['nama']) ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu">
                            <?php if (Auth::isPeserta()): ?>
                                <a href="<?= base_url('/peserta/dashboard') ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
                                <a href="<?= base_url('/peserta/courses') ?>"><i class="fas fa-book"></i> Kursus Saya</a>
                                <a href="<?= base_url('/peserta/badges') ?>"><i class="fas fa-trophy"></i> Badge</a>
                                <a href="<?= base_url('/peserta/certificates') ?>"><i class="fas fa-certificate"></i> Sertifikat</a>
                            <?php elseif (Auth::isPengajar()): ?>
                                <a href="<?= base_url('/pengajar/dashboard') ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
                                <a href="<?= base_url('/pengajar/courses') ?>"><i class="fas fa-chalkboard"></i> Kursus Saya</a>
                                <a href="<?= base_url('/pengajar/students') ?>"><i class="fas fa-users"></i> Siswa</a>
                            <?php elseif (Auth::isAdmin()): ?>
                                <a href="<?= base_url('/admin/dashboard') ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                                <a href="<?= base_url('/admin/users') ?>"><i class="fas fa-users-cog"></i> Kelola User</a>
                                <a href="<?= base_url('/admin/courses') ?>"><i class="fas fa-book-open"></i> Kelola Kursus</a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a href="<?= base_url('/profile') ?>"><i class="fas fa-user"></i> Profil</a>
                            <a href="<?= base_url('/settings') ?>"><i class="fas fa-cog"></i> Pengaturan</a>
                            <a href="<?= base_url('/logout') ?>" class="text-error"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('/login') ?>" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="<?= base_url('/register') ?>" class="btn btn-primary btn-sm">Daftar</a>
                <?php endif; ?>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</nav>
