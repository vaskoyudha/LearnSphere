<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1 class="page-title">Kelola Badge</h1>
                <div class="header-actions">
                    <a href="<?= base_url('/admin/badges/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Badge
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
                                <th>Nama Badge</th>
                                <th>Tingkat</th>
                                <th>Poin Minimum</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($badges)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada badge
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($badges as $badge): ?>
                                <tr>
                                    <td class="text-center">
                                        <?php if ($badge['icon']): ?>
                                            <i class="<?= e($badge['icon']) ?> fa-lg text-primary"></i>
                                        <?php else: ?>
                                            <i class="fas fa-trophy fa-lg text-primary"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= e($badge['nama_badge']) ?></strong>
                                        <?php if ($badge['deskripsi']): ?>
                                        <div class="text-muted text-sm">
                                            <?= e(substr($badge['deskripsi'], 0, 50)) ?>...
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $tingkatColors = [
                                            'bronze' => 'warning',
                                            'silver' => 'secondary',
                                            'gold' => 'primary',
                                            'platinum' => 'info'
                                        ];
                                        $color = $tingkatColors[$badge['tingkat']] ?? 'secondary';
                                        ?>
                                        <span class="badge badge-<?= $color ?>">
                                            <?= ucfirst($badge['tingkat']) ?>
                                        </span>
                                    </td>
                                    <td><?= number_format($badge['poin_minimum']) ?> poin</td>
                                    <td>
                                        <?php if ($badge['is_active']): ?>
                                            <span class="badge badge-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge badge-error">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= base_url('/admin/badges/' . $badge['id_badge'] . '/edit') ?>" 
                                               class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <form method="POST" action="<?= base_url('/admin/badges/delete') ?>" 
                                                  onsubmit="return confirm('Yakin ingin menghapus badge ini?');" 
                                                  style="display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                                <input type="hidden" name="id" value="<?= $badge['id_badge'] ?>">
                                                <button type="submit" class="btn btn-sm btn-error" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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
<?php $title = 'Kelola Badge - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>

