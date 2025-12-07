<?php ob_start(); ?>

<div class="course-detail-header">
    <div class="header-content">
        <a href="<?= base_url('/pengajar/courses') ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <div class="header-actions">
            <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus'] . '/edit') ?>" class="btn btn-info">
                <i class="fas fa-edit"></i> Edit Kursus
            </a>
            <?php if ($course['status'] === 'draft'): ?>
                <button class="btn btn-success" onclick="publishCourse()">
                    <i class="fas fa-check"></i> Publish
                </button>
            <?php else: ?>
                <span class="badge badge-success">Published</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="course-detail-container">
    <!-- Course Overview -->
    <div class="course-overview">
        <div class="course-thumbnail-large">
            <?php if (!empty($course['gambar_thumbnail'])): ?>
                <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
            <?php else: ?>
                <div class="thumbnail-placeholder-large">
                    <i class="fas fa-book-open"></i>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="course-info-detailed">
            <h1><?= e($course['nama_kursus']) ?></h1>
            
            <div class="course-meta-badges">
                <span class="badge badge-<?= $course['tingkat_kesulitan'] === 'Pemula' ? 'success' : ($course['tingkat_kesulitan'] === 'Menengah' ? 'warning' : 'error') ?>">
                    <?= e($course['tingkat_kesulitan']) ?>
                </span>
                <span class="badge badge-info">
                    <i class="fas fa-folder"></i> <?= e($course['nama_kategori']) ?>
                </span>
                <?php if ($course['harga'] == 0): ?>
                    <span class="badge badge-success">GRATIS</span>
                <?php else: ?>
                    <span class="badge badge-primary"><?= format_rupiah($course['harga']) ?></span>
                <?php endif; ?>
            </div>
            
            <p class="course-description"><?= nl2br(e($course['deskripsi'])) ?></p>
            
            <div class="course-stats-detailed">
                <div class="stat-card">
                    <i class="fas fa-users text-primary"></i>
                    <div>
                        <strong><?= $course['jumlah_peserta'] ?></strong>
                        <span>Siswa Terdaftar</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-book text-warning"></i>
                    <div>
                        <strong><?= $course['total_modul'] ?></strong>
                        <span>Total Modul</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock text-info"></i>
                    <div>
                        <strong><?= $course['durasi_menit'] ?> mnt</strong>
                        <span>Durasi Estimasi</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-award text-success"></i>
                    <div>
                        <strong><?= $course['poin_kursus'] ?></strong>
                        <span>Poin Reward</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Course Modules -->
    <div class="modules-section">
        <div class="section-header">
            <h2>Modul Pembelajaran</h2>
            <a href="<?= base_url('/pengajar/modules/create?course=' . $course['id_kursus']) ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Modul
            </a>
        </div>
        
        <?php if (empty($modules)): ?>
            <div class="empty-modules">
                <i class="fas fa-book-open"></i>
                <h3>Belum Ada Modul</h3>
                <p>Tambahkan modul pembelajaran untuk kursus ini</p>
                <a href="<?= base_url('/pengajar/modules/create?course=' . $course['id_kursus']) ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Modul Pertama
                </a>
            </div>
        <?php else: ?>
            <div class="modules-list">
                <?php foreach ($modules as $index => $module): ?>
                <div class="module-item">
                    <div class="module-number"><?= $index + 1 ?></div>
                    <div class="module-info">
                        <h4><?= e($module['nama_modul']) ?></h4>
                        <div class="module-meta">
                            <span><i class="fas fa-clock"></i> <?= $module['durasi_menit'] ?? 0 ?> menit</span>
                            <span><i class="fas fa-award"></i> <?= $module['poin_modul'] ?? 0 ?> poin</span>
                            <?php if (isset($module['is_preview']) && $module['is_preview']): ?>
                                <span class="badge badge-success">Preview</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="module-actions">
                        <a href="<?= base_url('/pengajar/modules/' . $module['id_modul'] . '/edit') ?>" class="btn btn-sm btn-info">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="deleteModule(<?= $module['id_modul'] ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Module Form -->
<form id="deleteModuleForm" method="POST" action="<?= base_url('/pengajar/modules/delete') ?>" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
    <input type="hidden" name="id" id="deleteModuleId">
</form>

<style>
.course-detail-header {
    background: white;
    padding: var(--spacing-lg);
    margin-bottom: var(--spacing-xl);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-sm);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-actions {
    display: flex;
    gap: var(--spacing-sm);
}

.course-detail-container {
    max-width: 1200px;
    margin: 0 auto;
}

.course-overview {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-2xl);
    margin-bottom: var(--spacing-2xl);
}

.course-thumbnail-large {
    width: 100%;
    max-width: 800px;
    height: 400px;
    margin: 0 auto var(--spacing-xl);
    border-radius: var(--radius-xl);
    overflow: hidden;
}

.course-thumbnail-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumbnail-placeholder-large {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 5rem;
}

.course-info-detailed h1 {
    font-size: 2rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-md);
}

.course-meta-badges {
    display: flex;
    gap: var(--spacing-sm);
    flex-wrap: wrap;
    margin-bottom: var(--spacing-lg);
}

.course-description {
    font-size: 1.125rem;
    line-height: 1.8;
    color: var(--color-gray-700);
    margin-bottom: var(--spacing-xl);
}

.course-stats-detailed {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--spacing-lg);
}

.stat-card {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-lg);
    background: var(--color-gray-50);
    border-radius: var(--radius-lg);
}

.stat-card i {
    font-size: 2rem;
}

.stat-card strong {
    display: block;
    font-size: 1.5rem;
    color: var(--color-gray-900);
}

.stat-card span {
    font-size: 0.875rem;
    color: var(--color-gray-600);
}

.modules-section {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-2xl);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-xl);
    padding-bottom: var(--spacing-lg);
    border-bottom: 2px solid var(--color-gray-200);
}

.section-header h2 {
    font-size: 1.5rem;
    color: var(--color-gray-900);
}

.empty-modules {
    text-align: center;
    padding: var(--spacing-3xl);
}

.empty-modules i {
    font-size: 4rem;
    color: var(--color-gray-400);
    margin-bottom: var(--spacing-lg);
}

.empty-modules h3 {
    font-size: 1.5rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
}

.empty-modules p {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-lg);
}

.modules-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.module-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-lg);
    padding: var(--spacing-lg);
    border: 2px solid var(--color-gray-200);
    border-radius: var(--radius-lg);
    transition: all var(--transition-fast);
}

.module-item:hover {
    border-color: var(--color-primary);
    box-shadow: var(--shadow-sm);
}

.module-number {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--color-primary);
    color: white;
    font-size: 1.25rem;
    font-weight: 700;
    border-radius: var(--radius-lg);
    flex-shrink: 0;
}

.module-info {
    flex: 1;
}

.module-info h4 {
    font-size: 1.125rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-xs);
}

.module-meta {
    display: flex;
    gap: var(--spacing-md);
    font-size: 0.875rem;
    color: var(--color-gray-600);
}

.module-meta span {
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
}

.module-actions {
    display: flex;
    gap: var(--spacing-sm);
}

@media (max-width: 768px) {
    .course-stats-detailed {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .module-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .module-actions {
        width: 100%;
    }
}
</style>

<script>
function publishCourse() {
    if (confirm('Publish kursus ini? Kursus akan terlihat oleh peserta.')) {
        // TODO: Implement publish functionality
        alert('Fitur publish akan segera ditambahkan');
    }
}

function deleteModule(id) {
    if (confirm('Yakin ingin menghapus modul ini? Tindakan ini tidak dapat dibatalkan.')) {
        document.getElementById('deleteModuleId').value = id;
        document.getElementById('deleteModuleForm').submit();
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = e($course['nama_kursus']) . ' - Detail Kursus'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
