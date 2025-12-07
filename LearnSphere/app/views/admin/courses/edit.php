<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <div class="header-title">
                    <a href="<?= base_url('/admin/courses') ?>" class="back-link">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h1 class="page-title">Edit Kursus</h1>
                </div>
            </div>
            
            <div class="dashboard-card">
                <form method="POST" action="<?= base_url('/admin/courses/' . $course['id_kursus'] . '/update') ?>" class="edit-form">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    
                    <div class="form-section">
                        <h3>Informasi Dasar</h3>
                        
                        <div class="form-group">
                            <label for="nama_kursus">Nama Kursus</label>
                            <input type="text" id="nama_kursus" name="nama_kursus" class="form-control" 
                                   value="<?= e($course['nama_kursus']) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required><?= e($course['deskripsi']) ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="id_kategori">Kategori</label>
                                <select id="id_kategori" name="id_kategori" class="form-control" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id_kategori'] ?>" 
                                                <?= $course['id_kategori'] == $cat['id_kategori'] ? 'selected' : '' ?>>
                                            <?= e($cat['nama_kategori']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="tingkat_kesulitan">Tingkat Kesulitan</label>
                                <select id="tingkat_kesulitan" name="tingkat_kesulitan" class="form-control" required>
                                    <option value="Pemula" <?= $course['tingkat_kesulitan'] === 'Pemula' ? 'selected' : '' ?>>Pemula</option>
                                    <option value="Menengah" <?= $course['tingkat_kesulitan'] === 'Menengah' ? 'selected' : '' ?>>Menengah</option>
                                    <option value="Lanjutan" <?= $course['tingkat_kesulitan'] === 'Lanjutan' ? 'selected' : '' ?>>Lanjutan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="harga">Harga (Rp)</label>
                                <input type="number" id="harga" name="harga" class="form-control" 
                                       value="<?= e($course['harga']) ?>" min="0" step="1000">
                                <small class="text-muted">Isi 0 untuk kursus gratis</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control" required>
                                    <option value="draft" <?= $course['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="published" <?= $course['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                                    <option value="archived" <?= $course['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Informasi Pengajar</h3>
                        <div class="info-box">
                            <div class="info-label">Pengajar Saat Ini</div>
                            <div class="info-value">
                                <?php 
                                    $currentPengajar = array_filter($pengajars, function($p) use ($course) {
                                        return $p['id_pengajar'] == $course['id_pengajar'];
                                    });
                                    $currentPengajar = reset($currentPengajar);
                                    echo $currentPengajar ? e($currentPengajar['nama']) : 'Tidak diketahui';
                                ?>
                            </div>
                            <!-- Note: Changing instructor is not implemented in this simplified view -->
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="<?= base_url('/admin/courses') ?>" class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="dashboard-card danger-zone mt-4">
                <h3>Hapus Kursus</h3>
                <p>Menghapus kursus akan menghapus semua modul, kuis, dan data pendaftaran terkait secara permanen.</p>
                <form method="POST" action="<?= base_url('/admin/courses/delete') ?>" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini secara permanen?');">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    <input type="hidden" name="id" value="<?= $course['id_kursus'] ?>">
                    <button type="submit" class="btn btn-error">
                        <i class="fas fa-trash"></i> Hapus Kursus Permanen
                    </button>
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

.form-section {
    margin-bottom: var(--spacing-xl);
    padding-bottom: var(--spacing-lg);
    border-bottom: 1px solid var(--color-gray-200);
}

.form-section:last-child {
    border-bottom: none;
}

.form-section h3 {
    margin-bottom: var(--spacing-lg);
    color: var(--color-gray-800);
    font-size: 1.1rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-lg);
}

.info-box {
    background: var(--color-gray-50);
    padding: var(--spacing-md);
    border-radius: var(--radius-md);
    border: 1px solid var(--color-gray-200);
}

.info-label {
    font-size: 0.875rem;
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-xs);
}

.info-value {
    font-weight: 600;
    color: var(--color-gray-900);
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: var(--spacing-md);
    margin-top: var(--spacing-xl);
}

.danger-zone {
    border: 1px solid var(--color-error);
    margin-top: var(--spacing-2xl);
}

.danger-zone h3 {
    color: var(--color-error);
    margin-bottom: var(--spacing-sm);
}

.danger-zone p {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-lg);
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Edit Kursus - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
