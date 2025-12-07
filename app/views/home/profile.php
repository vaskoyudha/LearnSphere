<?php ob_start(); ?>

<div class="profile-page">
    <div class="container">
        <div class="profile-header">
            <h1><i class="fas fa-user-circle"></i> Profil Saya</h1>
        </div>
        
        <div class="profile-content">
            <div class="profile-card">
                <div class="profile-avatar-section">
                    <div class="profile-avatar-large">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                    <h2><?= e($user['nama']) ?></h2>
                    <p class="user-email"><?= e($user['email']) ?></p>
                    <span class="user-role-badge badge badge-primary">
                        <?php
                        if (Auth::isAdmin()) echo 'Administrator';
                        elseif (Auth::isPengajar()) echo 'Pengajar';
                        else echo 'Peserta';
                        ?>
                    </span>
                </div>
                
                <div class="profile-info-section">
                    <h3>Informasi Akun</h3>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <p><?= e($user['email']) ?></p>
                        </div>
                        
                        <div class="info-item">
                            <label><i class="fas fa-phone"></i> Telepon</label>
                            <p><?= e($user['telepon'] ?? 'Belum diisi') ?></p>
                        </div>
                        
                        <div class="info-item">
                            <label><i class="fas fa-calendar"></i> Bergabung Sejak</label>
                            <p><?= date('d F Y', strtotime($user['tanggal_dibuat'] ?? 'now')) ?></p>
                        </div>
                        
                        <?php if (Auth::isPengajar()): ?>
                        <div class="info-item">
                            <label><i class="fas fa-star"></i> Rating</label>
                            <p><?= number_format($user['rating'] ?? 0, 1) ?> / 5.0</p>
                        </div>
                        
                        <div class="info-item">
                            <label><i class="fas fa-briefcase"></i> Keahlian</label>
                            <p><?= e($user['keahlian'] ?? 'Belum diisi') ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (Auth::isPeserta()): ?>
                        <div class="info-item">
                            <label><i class="fas fa-trophy"></i> Total Poin</label>
                            <p><?= $user['total_poin'] ?? 0 ?> Poin</p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="profile-actions">
                        <a href="<?= base_url('/settings') ?>" class="btn btn-primary">
                            <i class="fas fa-cog"></i> Edit Profil
                        </a>
                        <?php if (Auth::isPengajar()): ?>
                        <a href="<?= base_url('/pengajar/dashboard') ?>" class="btn btn-outline">
                            <i class="fas fa-chart-line"></i> Dashboard
                        </a>
                        <?php elseif (Auth::isPeserta()): ?>
                        <a href="<?= base_url('/peserta/dashboard') ?>" class="btn btn-outline">
                            <i class="fas fa-chart-line"></i> Dashboard
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-page {
    padding: var(--spacing-2xl) 0;
    background: var(--color-gray-50);
    min-height: 80vh;
}

.profile-header {
    margin-bottom: var(--spacing-2xl);
}

.profile-header h1 {
    font-size: 2rem;
    color: var(--color-gray-900);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.profile-card {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.profile-avatar-section {
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    color: white;
    padding: var(--spacing-3xl);
    text-align: center;
}

.profile-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: 700;
    margin: 0 auto var(--spacing-lg);
    border: 4px solid white;
}

.profile-avatar-section h2 {
    font-size: 1.75rem;
    margin-bottom: var(--spacing-xs);
}

.user-email {
    opacity: 0.9;
    margin-bottom: var(--spacing-md);
}

.user-role-badge {
    display: inline-block;
    font-size: 0.875rem;
}

.profile-info-section {
    padding: var(--spacing-2xl);
}

.profile-info-section h3 {
    font-size: 1.5rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-lg);
    padding-bottom: var(--spacing-md);
    border-bottom: 2px solid var(--color-gray-200);
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: var(--spacing-xl);
    margin-bottom: var(--spacing-2xl);
}

.info-item label {
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
    font-weight: 600;
    color: var(--color-gray-700);
    margin-bottom: var(--spacing-xs);
    font-size: 0.875rem;
}

.info-item p {
    font-size: 1.125rem;
    color: var(--color-gray-900);
}

.profile-actions {
    display: flex;
    gap: var(--spacing-md);
    padding-top: var(--spacing-lg);
    border-top: 1px solid var(--color-gray-200);
}

@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .profile-actions {
        flex-direction: column;
    }
}
</style>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Profil Saya'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
