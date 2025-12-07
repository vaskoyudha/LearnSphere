<?php ob_start(); ?>

<div class="students-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-users"></i> Daftar Siswa</h1>
            <p>Siswa yang terdaftar di kursus Anda</p>
        </div>
        
        <?php if (empty($students)): ?>
            <div class="empty-state">
                <i class="fas fa-user-graduate"></i>
                <h2>Belum Ada Siswa</h2>
                <p>Belum ada siswa yang mendaftar di kursus Anda</p>
                <a href="<?= base_url('/pengajar/courses') ?>" class="btn btn-primary">
                    <i class="fas fa-chalkboard"></i> Kelola Kursus
                </a>
            </div>
        <?php else: ?>
            <div class="stats-bar">
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <div>
                        <strong><?= count($students) ?></strong>
                        <span>Total Siswa</span>
                    </div>
                </div>
            </div>
            
            <div class="students-table-container">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Email</th>
                            <th>Kursus Diikuti</th>
                            <th>Progress Rata-Rata</th>
                            <th>Total Poin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <div class="student-name">
                                    <div class="student-avatar">
                                        <?= strtoupper(substr($student['nama'], 0, 1)) ?>
                                    </div>
                                    <?= e($student['nama']) ?>
                                </div>
                            </td>
                            <td><?= e($student['email']) ?></td>
                            <td>
                                <span class="badge badge-primary">
                                    <?= $student['total_courses_enrolled'] ?> Kursus
                                </span>
                            </td>
                            <td>
                                <div class="progress-container">
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?= $student['avg_progress'] ?>%"></div>
                                    </div>
                                    <span><?= round($student['avg_progress']) ?>%</span>
                                </div>
                            </td>
                            <td>
                                <span class="points-badge">
                                    <i class="fas fa-star"></i> 
                                    <?= $student['total_poin'] ?? 0 ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline" onclick="viewStudent(<?= $student['id_peserta'] ?>)">
                                    Detail
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.students-page {
    padding: var(--spacing-2xl) 0;
    background: var(--color-gray-50);
    min-height: 80vh;
}

.page-header {
    margin-bottom: var(--spacing-2xl);
}

.page-header h1 {
    font-size: 2rem;
    color: var(--color-gray-900);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.page-header p {
    color: var(--color-gray-600);
    margin-top: var(--spacing-sm);
}

.stats-bar {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    padding: var(--spacing-lg);
    margin-bottom: var(--spacing-xl);
    display: flex;
    gap: var(--spacing-xl);
}

.stat-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.stat-item i {
    font-size: 2rem;
    color: var(--color-primary);
}

.stat-item strong {
    display: block;
    font-size: 1.5rem;
    color: var(--color-gray-900);
}

.stat-item span {
    font-size: 0.875rem;
    color: var(--color-gray-600);
}

.students-table-container {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.students-table {
    width: 100%;
    border-collapse: collapse;
}

.students-table thead {
    background: var(--color-gray-100);
}

.students-table th {
    padding: var(--spacing-md) var(--spacing-lg);
    text-align: left;
    font-weight: 600;
    color: var(--color-gray-700);
    font-size: 0.875rem;
    text-transform: uppercase;
}

.students-table td {
    padding: var(--spacing-md) var(--spacing-lg);
    border-top: 1px solid var(--color-gray-200);
}

.student-name {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
}

.student-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--color-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.progress-container {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
}

.progress-bar {
    flex: 1;
    height: 8px;
    background: var(--color-gray-200);
    border-radius: var(--radius-full);
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--color-success), var(--color-primary));
    transition: width var(--transition-normal);
}

.points-badge {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-xs);
    color: var(--color-warning);
    font-weight: 600;
}

.empty-state {
    text-align: center;
    padding: var(--spacing-3xl);
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
}

.empty-state i {
    font-size: 5rem;
    color: var(--color-gray-400);
    margin-bottom: var(--spacing-lg);
}

@media (max-width: 768px) {
    .students-table-container {
        overflow-x: auto;
    }
}
</style>

<script>
function viewStudent(id) {
    // TODO: Implement student detail modal or page
    alert('Detail siswa: ' + id);
}
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Daftar Siswa'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
