<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <div class="header-title">
                    <a href="<?= base_url('/admin/categories') ?>" class="back-link">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h1 class="page-title">Edit Kategori</h1>
                </div>
            </div>
            
            <div class="dashboard-card" style="max-width: 800px;">
                <form method="POST" action="<?= base_url('/admin/categories/' . $category['id_kategori'] . '/update') ?>">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    
                    <div class="form-group">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" 
                               value="<?= e($category['nama_kategori']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"><?= e($category['deskripsi']) ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="icon">Icon Class (FontAwesome)</label>
                            <input type="text" id="icon" name="icon" class="form-control" 
                                   value="<?= e($category['icon']) ?>" required>
                            <small class="text-muted">
                                Preview: <i class="<?= e($category['icon']) ?>"></i>
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="urutan">Urutan Tampil</label>
                            <input type="number" id="urutan" name="urutan" class="form-control" 
                                   value="<?= $category['urutan'] ?>" min="0">
                        </div>
                    </div>
                    
                    <div class="form-actions mt-4">
                        <a href="<?= base_url('/admin/categories') ?>" class="btn btn-outline">Batal</a>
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
<?php $title = 'Edit Kategori - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
