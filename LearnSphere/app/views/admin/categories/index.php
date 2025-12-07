<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1 class="page-title">Kelola Kategori</h1>
                <div class="header-actions">
                    <a href="<?= base_url('/admin/categories/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Kategori
                    </a>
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
            
            <div class="dashboard-card">
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th width="50">Icon</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Kursus</th>
                                <th>Urutan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada kategori
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="text-center">
                                        <i class="<?= e($cat['icon']) ?> fa-lg text-primary"></i>
                                    </td>
                                    <td>
                                        <strong><?= e($cat['nama_kategori']) ?></strong>
                                        <div class="text-muted text-sm">
                                            <?= e(substr($cat['deskripsi'], 0, 50)) ?>...
                                        </div>
                                    </td>
                                    <td><code><?= e($cat['slug']) ?></code></td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?= $cat['course_count'] ?? 0 ?> kursus
                                        </span>
                                    </td>
                                    <td><?= $cat['urutan'] ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= base_url('/admin/categories/' . $cat['id_kategori'] . '/edit') ?>" 
                                               class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <?php if (($cat['course_count'] ?? 0) == 0): ?>
                                            <form method="POST" action="<?= base_url('/admin/categories/delete') ?>" 
                                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?');" 
                                                  style="display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                                <input type="hidden" name="id" value="<?= $cat['id_kategori'] ?>">
                                                <button type="submit" class="btn btn-sm btn-error" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-disabled" title="Tidak bisa dihapus (ada kursus)" disabled>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Kelola Kategori - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
