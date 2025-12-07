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
                    <h1 class="page-title">Detail Kursus</h1>
                </div>
                <div class="header-actions">
                    <a href="<?= base_url('/admin/courses/' . $course['id_kursus'] . '/edit') ?>" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Edit Kursus
                    </a>
                </div>
            </div>
            
            <div class="course-detail-grid">
                <!-- Main Info -->
                <div class="dashboard-card main-info">
                    <div class="course-header">
                        <div class="course-status">
                            <span class="badge badge-<?= $course['status'] === 'published' ? 'success' : ($course['status'] === 'draft' ? 'warning' : 'secondary') ?>">
                                <?= ucfirst($course['status']) ?>
                            </span>
                        </div>
                        <h2><?= e($course['nama_kursus']) ?></h2>
                        <div class="course-meta">
                            <span><i class="fas fa-folder"></i> <?= e($course['nama_kategori'] ?? 'Uncategorized') ?></span>
                            <span><i class="fas fa-user"></i> <?= e($course['nama_pengajar']) ?></span>
                            <span><i class="fas fa-signal"></i> <?= e($course['tingkat_kesulitan']) ?></span>
                        </div>
                    </div>
                    
                    <div class="course-description">
                        <h3>Deskripsi</h3>
                        <p><?= nl2br(e($course['deskripsi'])) ?></p>
                    </div>
                    
                    <div class="course-stats-row">
                        <div class="stat-item">
                            <div class="stat-val"><?= count($modules) ?></div>
                            <div class="stat-lbl">Modul</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-val"><?= $course['durasi_menit'] ?></div>
                            <div class="stat-lbl">Menit</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-val"><?= $course['jumlah_peserta'] ?></div>
                            <div class="stat-lbl">Peserta</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-val"><?= $course['rating'] ?></div>
                            <div class="stat-lbl">Rating</div>
                        </div>
                    </div>
                </div>
                
                <!-- Modules List -->
                <div class="dashboard-card modules-list">
                    <h3>Daftar Modul</h3>
                    <?php if (empty($modules)): ?>
                        <div class="empty-state">
                            <p>Belum ada modul untuk kursus ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="modules-timeline">
                            <?php foreach ($modules as $modul): ?>
                            <div class="module-item">
                                <div class="module-icon">
                                    <?php if ($modul['tipe_konten'] === 'video'): ?>
                                        <i class="fas fa-play-circle"></i>
                                    <?php elseif ($modul['tipe_konten'] === 'quiz'): ?>
                                        <i class="fas fa-question-circle"></i>
                                    <?php else: ?>
                                        <i class="fas fa-file-alt"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="module-content">
                                    <h4><?= e($modul['nama_modul']) ?></h4>
                                    <div class="module-meta">
                                        <span><?= ucfirst($modul['tipe_konten']) ?></span>
                                        <span><?= $modul['durasi_menit'] ?> menit</span>
                                        <span><?= $modul['poin_modul'] ?> poin</span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Enrollments -->
                <div class="dashboard-card enrollments-list">
                    <h3>Pendaftaran Terakhir</h3>
                    <?php if (empty($enrollments)): ?>
                        <div class="empty-state">
                            <p>Belum ada peserta yang mendaftar.</p>
                        </div>
                    <?php else: ?>
                        <div class="data-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Peserta</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($enrollments, 0, 5) as $enrollment): ?>
                                    <tr>
                                        <td>
                                            <div class="user-info-sm">
                                                <div class="user-name"><?= e($enrollment['nama_peserta']) ?></div>
                                                <div class="user-email text-muted text-xs"><?= e($enrollment['email']) ?></div>
                                            </div>
                                        </td>
                                        <td><?= format_date($enrollment['tanggal_daftar'], 'd M') ?></td>
                                        <td>
                                            <span class="badge badge-<?= $enrollment['status_verifikasi'] === 'verified' ? 'success' : 'warning' ?>">
                                                <?= $enrollment['status_verifikasi'] ?>
                                            </span>
                                        </td>
                                        <td><?= $enrollment['progress_belajar'] ?>%</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($enrollments) > 5): ?>
                        <div class="text-center mt-3">
                            <a href="<?= base_url('/admin/enrollments?course=' . $course['id_kursus']) ?>" class="btn btn-sm btn-outline">
                                Lihat Semua Pendaftaran
                            </a>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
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

.course-detail-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: var(--spacing-lg);
}

.main-info {
    grid-column: 1 / -1;
}

.course-header {
    border-bottom: 1px solid var(--color-gray-200);
    padding-bottom: var(--spacing-lg);
    margin-bottom: var(--spacing-lg);
}

.course-header h2 {
    font-size: 1.75rem;
    margin: var(--spacing-sm) 0;
    color: var(--color-gray-900);
}

.course-meta {
    display: flex;
    gap: var(--spacing-lg);
    color: var(--color-gray-600);
}

.course-meta span {
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
}

.course-description {
    margin-bottom: var(--spacing-xl);
    line-height: 1.6;
    color: var(--color-gray-700);
}

.course-stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--spacing-md);
    background: var(--color-gray-50);
    padding: var(--spacing-lg);
    border-radius: var(--radius-lg);
}

.stat-item {
    text-align: center;
}

.stat-val {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--color-primary);
}

.stat-lbl {
    font-size: 0.875rem;
    color: var(--color-gray-600);
}

.modules-timeline {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.module-item {
    display: flex;
    gap: var(--spacing-md);
    padding: var(--spacing-md);
    background: var(--color-gray-50);
    border-radius: var(--radius-md);
    border-left: 3px solid var(--color-primary);
}

.module-icon {
    font-size: 1.25rem;
    color: var(--color-primary);
    padding-top: 2px;
}

.module-content h4 {
    margin: 0 0 var(--spacing-xs) 0;
    font-size: 1rem;
}

.module-meta {
    display: flex;
    gap: var(--spacing-md);
    font-size: 0.875rem;
    color: var(--color-gray-600);
}

@media (max-width: 1024px) {
    .course-detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Detail Kursus - Admin'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
