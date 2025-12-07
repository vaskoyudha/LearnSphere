<?php ob_start(); ?>

<div class="page-header-category" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
    <div class="container">
        <div class="category-header-content">
            <div class="category-icon-large">
                <i class="<?= $category['icon'] ?? 'fas fa-folder' ?>"></i>
            </div>
            <div>
                <h1><?= e($category['nama_kategori']) ?></h1>
                <p><?= e($category['deskripsi'] ?? 'Jelajahi kursus-kursus terbaik dalam kategori ini') ?></p>
                <div class="category-meta">
                    <span><i class="fas fa-book"></i> <?= count($courses) ?> Kursus Tersedia</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container category-detail-page">
    <?php if (empty($courses)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>Belum Ada Kursus</h3>
            <p>Belum ada kursus yang tersedia dalam kategori ini.</p>
            <a href="<?= base_url('/categories') ?>" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Kembali ke Kategori
            </a>
        </div>
    <?php else: ?>
        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
            <div class="course-card">
                <div class="course-thumbnail">
                    <?php if (!empty($course['gambar_thumbnail'])): ?>
                        <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                    <?php else: ?>
                        <div class="course-thumbnail-placeholder">
                            <i class="fas fa-book-open"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="course-body">
                    <div class="course-meta-badges">
                        <span class="badge badge-<?= $course['tingkat_kesulitan'] === 'Pemula' ? 'success' : ($course['tingkat_kesulitan'] === 'Menengah' ? 'warning' : 'error') ?>">
                            <?= e($course['tingkat_kesulitan']) ?>
                        </span>
                        <?php if ($course['harga'] == 0): ?>
                            <span class="badge badge-success">GRATIS</span>
                        <?php endif; ?>
                    </div>
                    
                    <h3><?= e($course['nama_kursus']) ?></h3>
                    <p class="course-description"><?= e(truncate($course['deskripsi'], 100)) ?></p>
                    
                    <div class="course-instructor">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <?= e($course['nama_pengajar']) ?>
                    </div>
                    
                    <div class="course-stats">
                        <span>
                            <i class="fas fa-users"></i>
                            <?= $course['jumlah_peserta'] ?? 0 ?>
                        </span>
                        <span>
                            <i class="fas fa-star"></i>
                            <?= number_format($course['rating'] ?? 0, 1) ?>
                        </span>
                        <?php if ($course['harga'] > 0): ?>
                            <span class="course-price"><?= format_rupiah($course['harga']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="course-footer">
                    <a href="<?= base_url('/course/' . $course['id_kursus']) ?>" class="btn btn-primary btn-block">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.page-header- category {
    color: white;
    padding: var(--spacing-3xl) 0;
    margin-bottom: var(--spacing-2xl);
}

.category-header-content {
    display: flex;
    align-items: center;
    gap: var(--spacing-xl);
}

.category-icon-large {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.category-icon-large i {
    font-size: 3rem;
    color: white;
}

.page-header-category h1 {
    font-size: 2.5rem;
    margin-bottom: var(--spacing-sm);
}

.page-header-category p {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: var(--spacing-sm);
}

.category-meta {
    display: flex;
    gap: var(--spacing-lg);
    font-size: 0.875rem;
}

.category-detail-page {
    padding: var(--spacing-2xl) 0;
}

.empty-state {
    text-align: center;
    padding: var(--spacing-3xl);
    background: white;
    border-radius: var(--radius-xl);
}

.empty-state i {
    font-size: 4rem;
    color: var(--color-gray-400);
    margin-bottom: var(--spacing-lg);
}

.courses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: var(--spacing-xl);
}

@media (max-width: 768px) {
    .category-header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .courses-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php $content = ob_get_clean(); ?>
<?php $title = e($category['nama_kategori']) . ' - Kategori'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
