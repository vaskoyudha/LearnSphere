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
                    <h1 class="page-title">Edit Badge</h1>
                </div>
            </div>
            
            <div class="dashboard-card" style="max-width: 800px;">
                <form method="POST" action="<?= base_url('/admin/badges/' . $badge['id_badge'] . '/update') ?>">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    
                    <div class="form-group">
                        <label for="nama_badge">Nama Badge</label>
                        <input type="text" id="nama_badge" name="nama_badge" class="form-control" 
                               value="<?= e($badge['nama_badge']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"><?= e($badge['deskripsi']) ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="icon">Icon Class (FontAwesome)</label>
                            <input type="text" id="icon" name="icon" class="form-control" 
                                   value="<?= e($badge['icon']) ?>" required>
                            <small class="text-muted">
                                Preview: <i class="<?= e($badge['icon']) ?>"></i>
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="tingkat">Tingkat</label>
                            <select id="tingkat" name="tingkat" class="form-control" required>
                                <option value="bronze" <?= $badge['tingkat'] === 'bronze' ? 'selected' : '' ?>>Bronze</option>
                                <option value="silver" <?= $badge['tingkat'] === 'silver' ? 'selected' : '' ?>>Silver</option>
                                <option value="gold" <?= $badge['tingkat'] === 'gold' ? 'selected' : '' ?>>Gold</option>
                                <option value="platinum" <?= $badge['tingkat'] === 'platinum' ? 'selected' : '' ?>>Platinum</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="poin_minimum">Poin Minimum</label>
                            <input type="number" id="poin_minimum" name="poin_minimum" class="form-control" 
                                   value="<?= $badge['poin_minimum'] ?>" min="0" required>
                            <small class="text-muted">Poin minimum yang diperlukan untuk mendapatkan badge ini</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="is_active">Status</label>
                            <select id="is_active" name="is_active" class="form-control" required>
                                <option value="1" <?= $badge['is_active'] ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= !$badge['is_active'] ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions mt-4">
                        <a href="<?= base_url('/admin/badges') ?>" class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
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
<?php $title = 'Edit Badge - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>

