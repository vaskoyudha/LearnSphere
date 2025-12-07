<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <div class="header-title">
                    <a href="<?= base_url('/admin/badges') ?>" class="back-link">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h1 class="page-title">Tambah Badge</h1>
                </div>
            </div>
            
            <div class="dashboard-card" style="max-width: 800px;">
                <form method="POST" action="<?= base_url('/admin/badges/store') ?>">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    
                    <div class="form-group">
                        <label for="nama_badge">Nama Badge</label>
                        <input type="text" id="nama_badge" name="nama_badge" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="icon">Icon Class (FontAwesome)</label>
                            <input type="text" id="icon" name="icon" class="form-control" placeholder="fas fa-trophy" required>
                            <small class="text-muted">Contoh: fas fa-trophy, fas fa-medal, fas fa-star</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="tingkat">Tingkat</label>
                            <select id="tingkat" name="tingkat" class="form-control" required>
                                <option value="bronze">Bronze</option>
                                <option value="silver">Silver</option>
                                <option value="gold">Gold</option>
                                <option value="platinum">Platinum</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="poin_minimum">Poin Minimum</label>
                            <input type="number" id="poin_minimum" name="poin_minimum" class="form-control" value="0" min="0" required>
                            <small class="text-muted">Poin minimum yang diperlukan untuk mendapatkan badge ini</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="is_active">Status</label>
                            <select id="is_active" name="is_active" class="form-control" required>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions mt-4">
                        <a href="<?= base_url('/admin/badges') ?>" class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Badge
                        </button>
                    </div>
                </form>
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

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-lg);
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: var(--spacing-md);
}
</style>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Tambah Badge - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>

