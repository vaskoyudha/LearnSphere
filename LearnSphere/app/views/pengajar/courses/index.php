<?php ob_start(); ?>

<div class="instructor-header">
    <h1>Kursus Saya</h1>
    <a href="<?= base_url('/pengajar/courses/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Buat Kursus Baru
    </a>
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

<?php if (empty($courses)): ?>
    <div class="empty-state">
        <i class="fas fa-book-open"></i>
        <h3>Belum Ada Kursus</h3>
        <p>Mulai berbagi ilmu Anda dengan membuat kursus pertama!</p>
        <a href="<?= base_url('/pengajar/courses/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Kursus Pertama
        </a>
    </div>
<?php else: ?>
    <div class="courses-grid">
        <?php foreach ($courses as $course): ?>
        <div class="course-card-instructor">
            <div class="course-header">
                <div class="course-thumbnail-small">
                    <?php if (!empty($course['gambar_thumbnail'])): ?>
                        <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                    <?php else: ?>
                        <div class="thumbnail-placeholder">
                            <i class="fas fa-book-open"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="course-info">
                    <h3><?= e($course['nama_kursus']) ?></h3>
                    <div class="course-badges">
                        <span class="badge badge-<?= $course['status'] === 'published' ? 'success' : 'warning' ?>">
                            <?= ucfirst($course['status']) ?>
                        </span>
                        <span class="badge badge-info">
                            <?= e($course['tingkat_kesulitan']) ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="course-stats">
                <div class="stat-item">
                    <i class="fas fa-users text-primary"></i>
                    <div>
                        <strong><?= $course['total_students'] ?></strong>
                        <span>Siswa</span>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-book text-warning"></i>
                    <div>
                        <strong><?= $course['total_modules'] ?></strong>
                        <span>Modul</span>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-money-bill text-success"></i>
                    <div>
                        <strong><?= format_rupiah($course['revenue']) ?></strong>
                        <span>Pendapatan</span>
                    </div>
                </div>
            </div>
            
            <div class="course-actions">
                <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus']) ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
                <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus'] . '/edit') ?>" class="btn btn-sm btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $course['id_kursus'] ?>)">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Delete Confirmation Form -->
<form id="deleteForm" method="POST" action="<?= base_url('/pengajar/courses/delete') ?>" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
    <input type="hidden" name="id" id="deleteId">
</form>

<style>
.instructor-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-xl);
}

.instructor-header h1 {
    font-size: 2rem;
    color: var(--color-gray-900);
}

.courses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: var(--spacing-xl);
}

.course-card-instructor {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-lg);
    transition: all var(--transition-normal);
}

.course-card-instructor:hover {
    box-shadow: var(--shadow-xl);
    transform: translateY(-4px);
}

.course-header {
    display: flex;
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-lg);
}

.course-thumbnail-small {
    width: 80px;
    height: 80px;
    border-radius: var(--radius-lg);
    overflow: hidden;
    flex-shrink: 0;
}

.course-thumbnail-small img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumbnail-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
}

.course-info h3 {
    font-size: 1.125rem;
    margin-bottom: var(--spacing-xs);
    color: var(--color-gray-900);
}

.course-badges {
    display: flex;
    gap: var(--spacing-xs);
    flex-wrap: wrap;
}

.course-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--spacing-md);
    padding: var(--spacing-lg) 0;
    border-top: 1px solid var(--color-gray-200);
    border-bottom: 1px solid var(--color-gray-200);
    margin-bottom: var(--spacing-lg);
}

.stat-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
}

.stat-item i {
    font-size: 1.5rem;
}

.stat-item div strong {
    display: block;
    font-size: 1.125rem;
    color: var(--color-gray-900);
}

.stat-item div span {
    font-size: 0.8125rem;
    color: var(--color-gray-600);
}

.course-actions {
    display: flex;
    gap: var(--spacing-sm);
}

.empty-state {
    text-align: center;
    padding: var(--spacing-3xl);
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-sm);
}

.empty-state i {
    font-size: 4rem;
    color: var(--color-gray-400);
    margin-bottom: var(--spacing-lg);
}

.empty-state h3 {
    font-size: 1.5rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
}

.empty-state p {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-lg);
}

@media (max-width: 768px) {
    .instructor-header {
        flex-direction: column;
        align-items: stretch;
        gap: var(--spacing-md);
    }
    
    .courses-grid {
        grid-template-columns: 1fr;
    }
    
    .course-stats {
        grid-template-columns: 1fr;
    }
    
    .course-actions {
        flex-direction: column;
    }
}
</style>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kursus ini? Semua modul dan data terkait akan dihapus.')) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Kursus Saya - Pengajar'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
