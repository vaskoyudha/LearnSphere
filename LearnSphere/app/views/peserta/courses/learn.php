<?php ob_start(); ?>

<div class="learn-page">
    <div class="learn-header">
        <div class="container">
            <a href="<?= base_url('/peserta/courses') ?>" class="back-button">
                <i class="fas fa-arrow-left"></i> Kembali ke Kursus Saya
            </a>
            <h1><?= e($course['nama_kursus']) ?></h1>
            <p>Instruktur: <?= e($course['nama_pengajar']) ?></p>
        </div>
    </div>
    
    <div class="learn-container">
        <div class="modules-sidebar">
            <div class="sidebar-header">
                <h3>Daftar Materi</h3>
                <div class="progress-indicator">
                    <?= round($enrollment['progress_belajar']) ?>% Selesai
                </div>
            </div>
            
            <div class="modules-list">
                <?php if (empty($modules)): ?>
                    <div class="empty-modules">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada modul</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($modules as $index => $module): ?>
                    <a href="<?= base_url('/peserta/module/' . $module['id_modul']) ?>" 
                       class="module-item <?= !empty($module['progress']['status_selesai']) ? 'completed' : '' ?>">
                        <div class="module-number"><?= $index + 1 ?></div>
                        <div class="module-info">
                            <div class="module-title"><?= e($module['nama_modul']) ?></div>
                            <div class="module-meta">
                                <span><i class="fas fa-clock"></i> <?= $module['durasi_menit'] ?> menit</span>
                                <span><i class="fas fa-star"></i> <?= $module['poin_modul'] ?> poin</span>
                            </div>
                        </div>
                        <div class="module-status">
                            <?php if (!empty($module['progress']['status_selesai'])): ?>
                                <i class="fas fa-check-circle text-success"></i>
                            <?php elseif ($module['is_free'] || $index == 0): ?>
                                <i class="fas fa-play-circle text-primary"></i>
                            <?php else: ?>
                                <i class="fas fa-lock text-muted"></i>
                            <?php endif; ?>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="learn-content">
            <div class="welcome-card">
                <h2>Selamat Belajar!</h2>
                <p>Pilih modul dari sidebar untuk memulai pembelajaran.</p>
                
                <div class="course-stats">
                    <div class="stat-item">
                        <i class="fas fa-book"></i>
                        <div>
                            <strong><?= count($modules) ?></strong>
                            <span>Total Modul</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-trophy"></i>
                        <div>
                            <strong><?= $course['poin_kursus'] ?></strong>
                            <span>Total Poin</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-star"></i>
                        <div>
                            <strong><?= $enrollment['poin_terkumpul'] ?></strong>
                            <span>Poin Terkumpul</span>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($modules)): ?>
                <a href="<?= base_url('/peserta/module/' . $modules[0]['id_modul']) ?>" 
                   class="btn btn-primary btn-lg">
                    <i class="fas fa-play"></i>
                    <?= $enrollment['progress_belajar'] > 0 ? 'Lanjutkan Belajar' : 'Mulai Belajar' ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.learn-page {
    min-height: 100vh;
    background: var(--color-gray-50);
}

.learn-header {
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    color: white;
    padding: var(--spacing-xl) 0;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-sm);
    color: white;
    text-decoration: none;
    margin-bottom: var(--spacing-md);
    opacity: 0.9;
    transition: opacity var(--transition-fast);
}

.back-button:hover {
    opacity: 1;
}

.learn-header h1 {
    font-size: 2rem;
    margin-bottom: var(--spacing-xs);
}

.learn-container {
    display: grid;
    grid-template-columns: 350px 1fr;
    gap: var(--spacing-xl);
    padding: var(--spacing-xl);
    max-width: 1400px;
    margin: 0 auto;
}

.modules-sidebar {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    height: fit-content;
    position: sticky;
    top: var(--spacing-xl);
}

.sidebar-header {
    padding: var(--spacing-lg);
    border-bottom: 2px solid var(--color-gray-200);
}

.sidebar-header h3 {
    font-size: 1.25rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
}

.progress-indicator {
    display: inline-block;
    padding: var(--spacing-xs) var(--spacing-md);
    background: var(--color-success-lighter);
    color: var(--color-success);
    border-radius: var(--radius-full);
    font-size: 0.875rem;
    font-weight: 600;
}

.modules-list {
    padding: var(--spacing-sm);
}

.module-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-md);
    border-radius: var(--radius-lg);
    text-decoration: none;
    color: inherit;
    transition: all var(--transition-fast);
    margin-bottom: var(--spacing-xs);
}

.module-item:hover {
    background: var(--color-gray-100);
}

.module-item.completed {
    background: var(--color-success-lighter);
}

.module-number {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--color-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    flex-shrink: 0;
}

.module-item.completed .module-number {
    background: var(--color-success);
}

.module-info {
    flex: 1;
}

.module-title {
    font-weight: 600;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-xs);
}

.module-meta {
    display: flex;
    gap: var(--spacing-md);
    font-size: 0.75rem;
    color: var(--color-gray-600);
}

.module-status {
    font-size: 1.25rem;
}

.learn-content {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-2xl);
}

.welcome-card h2 {
    font-size: 1.75rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-md);
}

.course-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--spacing-lg);
    margin: var(--spacing-2xl) 0;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-lg);
    background: var(--color-gray-50);
    border-radius: var(--radius-lg);
}

.stat-item i {
    font-size: 2rem;
    color: var(--color-primary);
}

.stat-item strong {
    display: block;
    font-size: 1.5rem;
    color: var(--color-gray-900);
}

.stat-item span {
    font-size: 0.875rem;
    color: var(--color-gray-600);
}

.empty-modules {
    text-align: center;
    padding: var(--spacing-3xl);
    color: var(--color-gray-500);
}

.empty-modules i {
    font-size: 3rem;
    margin-bottom: var(--spacing-md);
}

@media (max-width: 992px) {
    .learn-container {
        grid-template-columns: 1fr;
    }
    
    .modules-sidebar {
        position: static;
    }
    
    .course-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<?php $content = ob_get_clean(); ?>
<?php $title = e($course['nama_kursus']); ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
