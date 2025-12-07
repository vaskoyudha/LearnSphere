<?php ob_start(); ?>

<div class="page-header">
    <div class="container">
        <h1>Kategori Kursus</h1>
        <p>Jelajahi berbagai kategori pembelajaran yang tersedia</p>
    </div>
</div>

<div class="container categories-page">
    <div class="categories-grid">
        <?php foreach ($categories as $category): ?>
        <a href="<?= base_url('/category/' . $category['slug']) ?>" class="category-card">
            <div class="category-icon">
                <i class="<?= $category['icon'] ?? 'fas fa-folder' ?>"></i>
            </div>
            <h3><?= e($category['nama_kategori']) ?></h3>
            <p><?= e($category['deskripsi'] ?? 'Pelajari berbagai kursus dalam kategori ini') ?></p>
            <div class="category-stats">
                <span class="course-count">
                    <i class="fas fa-book"></i>
                    <?= $category['jumlah_kursus'] ?? 0 ?> Kursus
                </span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<style>
.page-header {
    background: linear-gradient(135deg, #6366f1 0%, #7c3aed 50%, #9333ea 100%);
    color: white;
    padding: var(--spacing-3xl) 0;
    text-align: center;
    margin-bottom: var(--spacing-2xl);
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
    opacity: 0.3;
}

.page-header h1 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: var(--spacing-sm);
    position: relative;
    z-index: 1;
    color: white;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.page-header p {
    font-size: 1.125rem;
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.15);
    font-weight: 400;
    line-height: 1.6;
    letter-spacing: 0.01em;
    position: relative;
    z-index: 1;
}

.categories-page {
    padding: var(--spacing-2xl) 0;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: var(--spacing-xl);
}

.category-card {
    background: white;
    border-radius: var(--radius-xl);
    padding: var(--spacing-2xl);
    text-align: center;
    transition: all var(--transition-base);
    box-shadow: var(--shadow-md);
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    border: 1px solid var(--color-gray-200);
    position: relative;
    overflow: hidden;
}

.category-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transition: transform var(--transition-base);
}

.category-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--color-primary-light);
}

.category-card:hover::before {
    transform: scaleX(1);
}

.category-icon {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: var(--spacing-lg);
    font-size: 2.5rem;
    color: white;
    transition: all var(--transition-base);
    position: relative;
    z-index: 1;
}

.category-card:hover .category-icon {
    transform: scale(1.1) rotate(5deg);
}

.category-card h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
}

.category-card p {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-md);
    flex-grow: 1;
    line-height: 1.6;
}

.category-stats {
    padding-top: var(--spacing-md);
    border-top: 1px solid var(--color-gray-200);
    width: 100%;
}

.course-count {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-xs);
    color: var(--color-primary);
    font-weight: 600;
    font-size: 0.9375rem;
}

.course-count i {
    font-size: 1rem;
}

@media (max-width: 768px) {
    .page-header h1 {
        font-size: 2rem;
    }
    
    .categories-grid {
        grid-template-columns: 1fr;
    }
    
    .category-card {
        padding: var(--spacing-xl);
    }
}
</style>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Kategori Kursus'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
