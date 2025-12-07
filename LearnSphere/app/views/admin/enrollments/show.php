<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <div class="header-title">
                    <a href="<?= base_url('/admin/enrollments') ?>" class="back-link">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h1 class="page-title">Detail Pendaftaran</h1>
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
            
            <div class="enrollment-detail-grid">
                <!-- Main Info -->
                <div class="dashboard-card">
                    <div class="detail-header">
                        <div class="status-badge">
                            <span class="badge badge-<?= $enrollment['status_verifikasi'] === 'verified' ? 'success' : ($enrollment['status_verifikasi'] === 'pending' ? 'warning' : 'secondary') ?> badge-lg">
                                <?= ucfirst($enrollment['status_verifikasi']) ?>
                            </span>
                        </div>
                        <div class="enrollment-id">ID: #<?= $enrollment['id_pendaftaran'] ?></div>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-group">
                            <h3>Informasi Peserta</h3>
                            <div class="info-item">
                                <label>Nama</label>
                                <div><?= e($enrollment['nama_peserta']) ?></div>
                            </div>
                            <div class="info-item">
                                <label>Email</label>
                                <div><?= e($enrollment['email']) ?></div>
                            </div>
                            <div class="info-item">
                                <label>Telepon</label>
                                <div><?= e($enrollment['telepon'] ?? '-') ?></div>
                            </div>
                        </div>
                        
                        <div class="info-group">
                            <h3>Informasi Kursus</h3>
                            <div class="info-item">
                                <label>Kursus</label>
                                <div><?= e($enrollment['nama_kursus']) ?></div>
                            </div>
                            <div class="info-item">
                                <label>Pengajar</label>
                                <div><?= e($enrollment['nama_pengajar']) ?></div>
                            </div>
                            <div class="info-item">
                                <label>Harga</label>
                                <div>
                                    <?php if ($enrollment['harga'] > 0): ?>
                                        Rp <?= number_format($enrollment['harga'], 0, ',', '.') ?>
                                    <?php else: ?>
                                        <span class="badge badge-success">Gratis</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="info-group">
                            <h3>Progress Belajar</h3>
                            <div class="info-item">
                                <label>Progress</label>
                                <div class="progress-wrapper">
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?= $enrollment['progress_belajar'] ?>%"></div>
                                    </div>
                                    <span><?= $enrollment['progress_belajar'] ?>%</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <label>Poin Terkumpul</label>
                                <div><?= $enrollment['poin_terkumpul'] ?> Poin</div>
                            </div>
                            <div class="info-item">
                                <label>Tanggal Daftar</label>
                                <div><?= format_date($enrollment['tanggal_daftar'], 'd M Y H:i') ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($enrollment['status_verifikasi'] === 'pending'): ?>
                    <div class="action-section mt-4">
                        <form method="POST" action="<?= base_url('/admin/enrollments/' . $enrollment['id_pendaftaran'] . '/verify') ?>" 
                              onsubmit="return confirm('Verifikasi pendaftaran ini?');">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check-circle"></i> Verifikasi Pendaftaran
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Transaction Info (if any) -->
                <?php if ($transaction): ?>
                <div class="dashboard-card">
                    <h3>Informasi Pembayaran</h3>
                    <div class="transaction-info">
                        <div class="info-item">
                            <label>Metode Pembayaran</label>
                            <div><?= ucfirst(str_replace('_', ' ', $transaction['metode_pembayaran'])) ?></div>
                        </div>
                        <div class="info-item">
                            <label>Jumlah</label>
                            <div>Rp <?= number_format($transaction['jumlah_pembayaran'], 0, ',', '.') ?></div>
                        </div>
                        <div class="info-item">
                            <label>Status</label>
                            <div>
                                <span class="badge badge-<?= $transaction['status_pembayaran'] === 'verified' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($transaction['status_pembayaran']) ?>
                                </span>
                            </div>
                        </div>
                        <?php if ($transaction['bukti_pembayaran']): ?>
                        <div class="mt-3">
                            <label>Bukti Pembayaran</label>
                            <div class="proof-image">
                                <img src="<?= asset('uploads/payments/' . $transaction['bukti_pembayaran']) ?>" alt="Bukti Pembayaran">
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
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

.enrollment-detail-grid {
    display: grid;
    gap: var(--spacing-lg);
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-xl);
    padding-bottom: var(--spacing-md);
    border-bottom: 1px solid var(--color-gray-200);
}

.enrollment-id {
    font-family: monospace;
    color: var(--color-gray-500);
    font-size: 1.1rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: var(--spacing-xl);
}

.info-group h3 {
    font-size: 1.1rem;
    color: var(--color-gray-800);
    margin-bottom: var(--spacing-md);
    padding-bottom: var(--spacing-xs);
    border-bottom: 2px solid var(--color-primary-light);
}

.info-item {
    margin-bottom: var(--spacing-md);
}

.info-item label {
    display: block;
    font-size: 0.875rem;
    color: var(--color-gray-500);
    margin-bottom: 4px;
}

.info-item div {
    font-weight: 500;
    color: var(--color-gray-900);
}

.progress-wrapper {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.progress-bar {
    flex: 1;
    height: 8px;
    background: var(--color-gray-200);
    border-radius: 4px;
    overflow: hidden;
}

.action-section {
    display: flex;
    justify-content: flex-end;
    padding-top: var(--spacing-lg);
    border-top: 1px solid var(--color-gray-200);
}

.proof-image img {
    max-width: 100%;
    border-radius: var(--radius-md);
    border: 1px solid var(--color-gray-200);
}
</style>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Detail Pendaftaran - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
