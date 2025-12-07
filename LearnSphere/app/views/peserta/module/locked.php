<?php ob_start(); ?>

<div class="module-locked-page">
    <div class="container">
        <div class="locked-content">
            <div class="locked-icon">
                <i class="fas fa-lock"></i>
            </div>
            
            <h1 class="locked-title">Modul Terkunci</h1>
            <h2 class="module-name"><?= e($module['nama_modul']) ?></h2>
            
            <div class="locked-message">
                <i class="fas fa-info-circle"></i>
                <p><?= e($reason) ?></p>
            </div>
            
            <div class="locked-requirements">
                <h3>Yang Perlu Anda Lakukan:</h3>
                <ul>
                    <?php if (strpos($reason, 'terdaftar') !== false): ?>
                        <li><i class="fas fa-shopping-cart text-primary"></i> Daftar ke kursus ini terlebih dahulu</li>
                    <?php elseif (strpos($reason, 'Selesaikan') !== false): ?>
                        <li><i class="fas fa-check-circle text-success"></i> Selesaikan modul sebelumnya</li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="locked-actions">
                <a href="<?= base_url('/peserta/courses') ?>" class="btn btn-outline btn-lg">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Kursus
                </a>
                <?php if (strpos($reason, 'terdaftar') !== false): ?>
                    <a href="<?= base_url('/course/' . $module['id_kursus']) ?>" class="btn btn-gradient btn-lg">
                        <i class="fas fa-eye"></i>
                        Lihat Kursus
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/module.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Modul Terkunci'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
