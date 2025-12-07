<?php ob_start(); ?>

<div class="certificates-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-certificate"></i> Sertifikat Saya</h1>
            <p>Sertifikat penyelesaian kursus yang telah Anda raih</p>
        </div>
        
        <?php if (empty($completedCourses)): ?>
            <div class="empty-state">
                <i class="fas fa-graduation-cap"></i>
                <h2>Belum Ada Sertifikat</h2>
                <p>Selesaikan kursus terlebih dahulu untuk mendapatkan sertifikat</p>
                <a href="<?= base_url('/courses') ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-book"></i> Jelajahi Kursus
                </a>
            </div>
        <?php else: ?>
            <div class="certificates-grid">
                <?php foreach ($completedCourses as $course): ?>
                <div class="certificate-card">
                    <div class="certificate-header">
                        <i class="fas fa-award"></i>
                        <h3>Sertifikat Penyelesaian</h3>
                    </div>
                    
                    <div class="certificate-body">
                        <div class="seal">
                            <i class="fas fa-certificate"></i>
                        </div>
                        
                        <h2><?= e($course['nama_kursus']) ?></h2>
                        
                        <div class="certificate-details">
                            <div class="detail-item">
                                <label>Instruktur:</label>
                                <span><?= e($course['nama_pengajar']) ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Tanggal Selesai:</label>
                                <span><?= date('d F Y', strtotime($course['tanggal_daftar'])) ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Poin Diperoleh:</label>
                                <span class="points"><?= $course['poin_terkumpul'] ?> Poin</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="certificate-actions">
                        <button class="btn btn-primary" onclick="downloadCertificate(<?= $course['id_kursus'] ?>)">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <button class="btn btn-outline" onclick="shareCertificate(<?= $course['id_kursus'] ?>)">
                            <i class="fas fa-share-alt"></i> Bagikan
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.certificates-page {
    padding: var(--spacing-2xl) 0;
    background: var(--color-gray-50);
    min-height: 80vh;
}

.page-header {
    text-align: center;
    margin-bottom: var(--spacing-3xl);
}

.page-header h1 {
    font-size: 2.5rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    justify-content: center;
}

.page-header p {
    font-size: 1.125rem;
    color: var(--color-gray-600);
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

.empty-state h2 {
    font-size: 1.75rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
}

.empty-state p {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-xl);
}

.certificates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: var(--spacing-2xl);
}

.certificate-card {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    border: 4px solid var(--color-primary);
}

.certificate-header {
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    color: white;
    text-align: center;
    padding: var(--spacing-lg);
}

.certificate-header i {
    font-size: 2rem;
    margin-bottom: var(--spacing-sm);
}

.certificate-header h3 {
    font-size: 1.25rem;
    margin: 0;
}

.certificate-body {
    padding: var(--spacing-2xl);
    text-align: center;
    position: relative;
}

.seal {
    position: absolute;
    top: var(--spacing-lg);
    right: var(--spacing-lg);
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.seal i {
    font-size: 3rem;
    color: var(--color-primary);
    opacity: 0.2;
}

.certificate-body h2 {
    font-size: 1.5rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-xl);
}

.certificate-details {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
    margin-top: var(--spacing-xl);
}

.detail-item {
    display: flex;
    justify-content: space-between;
    padding: var(--spacing-sm);
    border-bottom: 1px solid var(--color-gray-200);
}

.detail-item label {
    font-weight: 600;
    color: var(--color-gray-700);
}

.detail-item span {
    color: var(--color-gray-900);
}

.detail-item .points {
    color: var(--color-success);
    font-weight: 700;
}

.certificate-actions {
    display: flex;
    gap: var(--spacing-md);
    padding: var(--spacing-lg);
    border-top: 1px solid var(--color-gray-200);
}

.certificate-actions button {
    flex: 1;
}

@media (max-width: 768px) {
    .certificates-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function downloadCertificate(courseId) {
    // TODO: Implement PDF generation
    alert('Fitur download sertifikat akan segera ditambahkan');
}

function shareCertificate(courseId) {
    // TODO: Implement share functionality
    if (navigator.share) {
        navigator.share({
            title: 'Sertifikat LearnSphere',
            text: 'Saya telah menyelesaikan kursus di LearnSphere!',
            url: window.location.href
        });
    } else {
        alert('Fitur bagikan akan segera ditambahkan');
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Sertifikat Saya'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
