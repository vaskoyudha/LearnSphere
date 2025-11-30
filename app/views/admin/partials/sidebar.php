<aside class="admin-sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">🌐</div>
        <div>
            <div class="sidebar-title">LearnSphere</div>
            <div class="sidebar-subtitle">Admin Panel</div>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <a href="<?= base_url('/admin/dashboard') ?>" class="nav-item <?= $_SERVER['REQUEST_URI'] === '/admin/dashboard' ? 'active' : '' ?>">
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
        
        <div class="nav-section">Gamifikasi</div>
        
        <a href="<?= base_url('/admin/badges') ?>" class="nav-item">
            <i class="fas fa-trophy"></i>
            <span>Badge</span>
        </a>
        
        <a href="<?= base_url('/admin/certificates') ?>" class="nav-item">
            <i class="fas fa-certificate"></i>
            <span>Sertifikat</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <a href="<?= base_url() ?>" class="btn btn-outline btn-sm btn-block">
            <i class="fas fa-home"></i>
            Ke Website
        </a>
    </div>
</aside>
