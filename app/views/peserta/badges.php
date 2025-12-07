<?php ob_start(); ?>

<div class="badges-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-trophy"></i> Badge Saya</h1>
            <p>Kumpulkan badge dengan menyelesaikan kursus dan mencapai milestone!</p>
        </div>
        
        <?php if (!empty($earnedBadges)): ?>
        <div class="earned-badges-section">
            <h2>Badge yang Sudah Diraih (<?= count($earnedBadges) ?>)</h2>
            <div class="badges-grid">
                <?php foreach ($earnedBadges as $badge): ?>
                <div class="badge-card earned">
                    <div class="badge-icon <?= $badge['tingkat'] ?>">
                        <i class="<?= $badge['icon'] ?? 'fas fa-award' ?>"></i>
                    </div>
                    <h3><?= e($badge['nama_badge']) ?></h3>
                    <p><?= e($badge['deskripsi']) ?></p>
                    <div class="badge-meta">
                        <span class="badge-level badge-<?= $badge['tingkat'] ?>">
                            <?= ucfirst($badge['tingkat']) ?>
                        </span>
                        <span class="badge-date">
                            <i class="fas fa-calendar"></i>
                            <?= date('d M Y', strtotime($badge['tanggal_diperoleh'])) ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="all-badges-section">
            <h2>Semua Badge Tersedia</h2>
            <p class="section-desc">Raih badge dengan mengumpulkan poin dari menyelesaikan kursus</p>
            <div class="badges-grid">
                <?php foreach ($allBadges as $badge): ?>
                <?php
                $earned = false;
                foreach ($earnedBadges as $eb) {
                    if ($eb['id_badge'] == $badge['id_badge']) {
                        $earned = true;
                        break;
                    }
                }
                ?>
                <div class="badge-card <?= $earned ? 'earned' : 'locked' ?>">
                    <div class="badge-icon <?= $badge['tingkat'] ?>">
                        <i class="<?= $badge['icon'] ?? 'fas fa-award' ?>"></i>
                        <?php if (!$earned): ?>
                        <div class="lock-overlay">
                            <i class="fas fa-lock"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <h3><?= e($badge['nama_badge']) ?></h3>
                    <p><?= e($badge['deskripsi']) ?></p>
                    <div class="badge-requirement">
                        <i class="fas fa-star"></i>
                        <?= $badge['poin_minimum'] ?> Poin diperlukan
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.badges-page {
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

.earned-badges-section, .all-badges-section {
    margin-bottom: var(--spacing-3xl);
}

.earned-badges-section h2, .all-badges-section h2 {
    font-size: 1.75rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-md);
}

.section-desc {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-xl);
}

.badges-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: var(--spacing-xl);
}

.badge-card {
    background: white;
    border-radius: var(--radius-xl);
    padding: var(--spacing-xl);
    text-align: center;
    box-shadow: var(--shadow-md);
    transition: all var(--transition-normal);
    position: relative;
}

.badge-card.earned {
    border: 2px solid var(--color-success);
}

.badge-card.locked {
    opacity: 0.6;
}

.badge-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.badge-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto var(--spacing-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    position: relative;
}

.badge-icon.bronze {
    background: linear-gradient(135deg, #CD7F32, #B8860B);
}

.badge-icon.silver {
    background: linear-gradient(135deg, #C0C0C0, #A8A8A8);
}

.badge-icon.gold {
    background: linear-gradient(135deg, #FFD700, #FFA500);
}

.badge-icon.platinum {
    background: linear-gradient(135deg, #E5E4E2, #00BFFF);
}

.badge-icon i {
    font-size: 3rem;
    color: white;
}

.lock-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lock-overlay i {
    font-size: 2rem;
}

.badge-card h3 {
    font-size: 1.25rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-sm);
}

.badge-card p {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-md);
    min-height: 60px;
}

.badge-meta {
    display: flex;
    justify-content: center;
    gap: var(--spacing-md);
    flex-wrap: wrap;
}

.badge-level {
    padding: var(--spacing-xs) var(--spacing-md);
    border-radius: var(--radius-full);
    font-size: 0.875rem;
    font-weight: 600;
}

.badge-level.badge-bronze {
    background: #CD7F32;
    color: white;
}

.badge-level.badge-silver {
    background: #C0C0C0;
    color: white;
}

.badge-level.badge-gold {
    background: #FFD700;
    color: #333;
}

.badge-level.badge-platinum {
    background: #E5E4E2;
    color: #333;
}

.badge-date {
    font-size: 0.875rem;
    color: var(--color-gray-600);
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
}

.badge-requirement {
    margin-top: var(--spacing-md);
    padding: var(--spacing-sm);
    background: var(--color-gray-100);
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--color-gray-700);
}

@media (max-width: 768px) {
    .badges-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    }
}
</style>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Badge Saya'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
