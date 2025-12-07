<?php ob_start(); ?>

<div class="admin-layout">
    <!-- Sidebar -->
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <!-- Content -->
        <div class="admin-content">
            <div class="content-header">
                <h1 class="page-title">Kelola Kursus</h1>
                <div class="header-actions">
                    <a href="<?= base_url('/pengajar/courses/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Kursus
                    </a>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="filter-bar">
                <form method="GET" action="<?= base_url('/admin/courses') ?>" class="filter-form">
                    <div class="filter-group">
                        <input type="text" name="search" placeholder="Cari kursus..." 
                               value="<?= e($currentSearch ?? '') ?>" class="form-control">
                    </div>
                    
                    <div class="filter-group">
                        <select name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id_kategori'] ?>" 
                                        <?= ($currentKategori ?? '') == $cat['id_kategori'] ? 'selected' : '' ?>>
                                    <?= e($cat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="draft" <?= ($currentStatus ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= ($currentStatus ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="archived" <?= ($currentStatus ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    
                    <a href="<?= base_url('/admin/courses') ?>" class="btn btn-outline">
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
            
            <!-- Courses Table -->
            <div class="dashboard-card">
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Kursus</th>
                                <th>Kategori</th>
                                <th>Pengajar</th>
                                <th>Peserta</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($courses)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        Tidak ada kursus ditemukan
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td>
                                        <div class="course-info">
                                            <strong><?= e($course['nama_kursus']) ?></strong>
                                            <div class="text-muted text-sm">
                                                <?= e(substr($course['deskripsi'], 0, 60)) ?>...
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= e($course['nama_kategori'] ?? '-') ?></td>
                                    <td><?= e($course['nama_pengajar']) ?></td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?= $course['jumlah_peserta_aktif'] ?? 0 ?> peserta
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($course['harga'] > 0): ?>
                                            Rp <?= number_format($course['harga'], 0, ',', '.') ?>
                                        <?php else: ?>
                                            <span class="badge badge-success">Gratis</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $course['status'] === 'published' ? 'success' : ($course['status'] === 'draft' ? 'warning' : 'secondary') ?>">
                                            <?= ucfirst($course['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= format_date($course['tanggal_dibuat'], 'd M Y') ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= base_url('/admin/courses/' . $course['id_kursus']) ?>" 
                                               class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('/admin/courses/' . $course['id_kursus'] . '/edit') ?>" 
                                               class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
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
<?php $title = 'Kelola Kursus - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
