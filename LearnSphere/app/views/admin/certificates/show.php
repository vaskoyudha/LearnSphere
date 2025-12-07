<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <div class="header-title">
                    <a href="<?= base_url('/admin/certificates') ?>" class="back-link">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h1 class="page-title">Detail Sertifikat</h1>
                </div>
            </div>
            
            <?php if (Session::has('success')): ?>
                <div class="alert alert-success">
                    <?= Session::flash('success') ?>
                </div>
            <?php endif; ?>
            
            <?php if (Session::has('error')): ?>
                <div class="alert alert-error">
                    <?= Session::flash('error') ?>
                </div>
            <?php endif; ?>
            
            <div class="dashboard-card" style="max-width: 900px;">
                <div class="certificate-detail">
                    <div class="detail-section">
                        <h3>Informasi Sertifikat</h3>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Nomor Sertifikat:</label>
                                <span><code><?= e($certificate['nomor_sertifikat']) ?></code></span>
                            </div>
                            <div class="detail-item">
                                <label>Status:</label>
                                <?php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'issued' => 'success',
                                    'revoked' => 'error'
                                ];
                                $color = $statusColors[$certificate['status']] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $color ?>">
                                    <?= ucfirst($certificate['status']) ?>
                                </span>
                            </div>
                            <div class="detail-item">
                                <label>Tanggal Terbit:</label>
                                <span><?= $certificate['tanggal_terbit'] ? format_date($certificate['tanggal_terbit'], 'd F Y') : '-' ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Tanggal Dibuat:</label>
                                <span><?= format_date($certificate['tanggal_dibuat'], 'd F Y H:i') ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h3>Informasi Peserta</h3>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Nama:</label>
                                <span><?= e($certificate['nama_peserta']) ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Email:</label>
                                <span><?= e($certificate['email']) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h3>Informasi Kursus</h3>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Nama Kursus:</label>
                                <span><?= e($certificate['nama_kursus']) ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Instruktur:</label>
                                <span><?= e($certificate['nama_pengajar']) ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Progress:</label>
                                <span><?= $certificate['progress_belajar'] ?>%</span>
                            </div>
                            <div class="detail-item">
                                <label>Poin Diperoleh:</label>
                                <span class="text-success font-bold"><?= number_format($certificate['poin_terkumpul']) ?> poin</span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($certificate['file_sertifikat']): ?>
                    <div class="detail-section">
                        <h3>File Sertifikat</h3>
                        <a href="<?= asset('uploads/certificates/' . $certificate['file_sertifikat']) ?>" 
                           target="_blank" class="btn btn-primary">
                            <i class="fas fa-download"></i> Download File
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.header-title {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.back-link {
    color: var(--color-gray-600);
    font-size: 1.2rem;
    padding: var(--spacing-xs);
    border-radius: 50%;
    transition: all 0.2s;
}

.back-link:hover {
    background: var(--color-gray-200);
    color: var(--color-primary);
}

.certificate-detail {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-xl);
}

.detail-section h3 {
    font-size: 1.25rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-md);
    padding-bottom: var(--spacing-sm);
    border-bottom: 2px solid var(--color-gray-200);
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--spacing-md);
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-xs);
}

.detail-item label {
    font-weight: 600;
    color: var(--color-gray-700);
    font-size: 0.875rem;
}

.detail-item span {
    color: var(--color-gray-900);
}

.detail-item code {
    background: var(--color-gray-100);
    padding: var(--spacing-xs) var(--spacing-sm);
    border-radius: var(--radius-sm);
    font-family: 'Courier New', monospace;
}

@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Detail Sertifikat - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>

