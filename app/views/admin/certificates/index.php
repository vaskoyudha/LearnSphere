<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1 class="page-title">Kelola Sertifikat</h1>
            </div>
            
            <!-- Filters -->
            <div class="filter-bar">
                <form method="GET" action="<?= base_url('/admin/certificates') ?>" class="filter-form">
                    <div class="filter-group">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= ($currentStatus ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="issued" <?= ($currentStatus ?? '') === 'issued' ? 'selected' : '' ?>>Issued</option>
                            <option value="revoked" <?= ($currentStatus ?? '') === 'revoked' ? 'selected' : '' ?>>Revoked</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    
                    <a href="<?= base_url('/admin/certificates') ?>" class="btn btn-outline">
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
            
            <!-- Pending Enrollments Section -->
            <?php if (!empty($pendingEnrollments)): ?>
            <div class="dashboard-card mb-4">
                <h3 class="card-title">Pendaftaran Siap Diterbitkan Sertifikat</h3>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Kursus</th>
                                <th>Progress</th>
                                <th>Poin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingEnrollments as $enrollment): ?>
                            <tr>
                                <td>
                                    <div class="user-info-sm">
                                        <div class="user-name"><?= e($enrollment['nama_peserta']) ?></div>
                                        <div class="user-email text-muted text-xs"><?= e($enrollment['email']) ?></div>
                                    </div>
                                </td>
                                <td><?= e($enrollment['nama_kursus']) ?></td>
                                <td>
                                    <span class="badge badge-success"><?= $enrollment['progress_belajar'] ?>%</span>
                                </td>
                                <td><?= number_format($enrollment['poin_terkumpul']) ?> poin</td>
                                <td>
                                    <form method="POST" action="<?= base_url('/admin/certificates/' . $enrollment['id_pendaftaran'] . '/issue') ?>" 
                                          onsubmit="return confirm('Yakin ingin menerbitkan sertifikat untuk pendaftaran ini?');" 
                                          style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                        <button type="submit" class="btn btn-sm btn-primary" title="Terbitkan Sertifikat">
                                            <i class="fas fa-certificate"></i> Terbitkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Certificates List -->
            <div class="dashboard-card">
                <h3 class="card-title">Daftar Sertifikat</h3>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Nomor Sertifikat</th>
                                <th>Peserta</th>
                                <th>Kursus</th>
                                <th>Tanggal Terbit</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($certificates)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada sertifikat yang diterbitkan
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($certificates as $cert): ?>
                                <tr>
                                    <td>
                                        <code><?= e($cert['nomor_sertifikat']) ?></code>
                                    </td>
                                    <td>
                                        <div class="user-info-sm">
                                            <div class="user-name"><?= e($cert['nama_peserta']) ?></div>
                                            <div class="user-email text-muted text-xs"><?= e($cert['email']) ?></div>
                                        </div>
                                    </td>
                                    <td><?= e($cert['nama_kursus']) ?></td>
                                    <td><?= $cert['tanggal_terbit'] ? format_date($cert['tanggal_terbit'], 'd M Y') : '-' ?></td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'issued' => 'success',
                                            'revoked' => 'error'
                                        ];
                                        $color = $statusColors[$cert['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge badge-<?= $color ?>">
                                            <?= ucfirst($cert['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('/admin/certificates/' . $cert['id_sertifikat']) ?>" 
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

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Kelola Sertifikat - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>

