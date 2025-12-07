<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1 class="page-title">Kelola Pendaftaran</h1>
            </div>
            
            <!-- Filters -->
            <div class="filter-bar">
                <form method="GET" action="<?= base_url('/admin/enrollments') ?>" class="filter-form">
                    <div class="filter-group">
                        <select name="course" class="form-control">
                            <option value="">Semua Kursus</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= $course['id_kursus'] ?>" 
                                        <?= ($currentCourse ?? '') == $course['id_kursus'] ? 'selected' : '' ?>>
                                    <?= e($course['nama_kursus']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= ($currentStatus ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="verified" <?= ($currentStatus ?? '') === 'verified' ? 'selected' : '' ?>>Verified</option>
                            <option value="expired" <?= ($currentStatus ?? '') === 'expired' ? 'selected' : '' ?>>Expired</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    
                    <a href="<?= base_url('/admin/enrollments') ?>" class="btn btn-outline">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </form>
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
                                <th>Peserta</th>
                                <th>Kursus</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($enrollments)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Tidak ada data pendaftaran
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td>
                                        <div class="user-info-sm">
                                            <div class="user-name"><?= e($enrollment['nama_peserta']) ?></div>
                                            <div class="user-email text-muted text-xs"><?= e($enrollment['email']) ?></div>
                                        </div>
                                    </td>
                                    <td><?= e($enrollment['nama_kursus']) ?></td>
                                    <td><?= format_date($enrollment['tanggal_daftar'], 'd M Y') ?></td>
                                    <td>
                                        <span class="badge badge-<?= $enrollment['status_verifikasi'] === 'verified' ? 'success' : ($enrollment['status_verifikasi'] === 'pending' ? 'warning' : 'secondary') ?>">
                                            <?= ucfirst($enrollment['status_verifikasi']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="progress-bar-sm">
                                            <div class="progress-fill" style="width: <?= $enrollment['progress_belajar'] ?>%"></div>
                                        </div>
                                        <span class="text-xs text-muted"><?= $enrollment['progress_belajar'] ?>%</span>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('/admin/enrollments/' . $enrollment['id_pendaftaran']) ?>" 
                                           class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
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

<style>
.progress-bar-sm {
    height: 6px;
    background: var(--color-gray-200);
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 4px;
}
</style>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Kelola Pendaftaran - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
