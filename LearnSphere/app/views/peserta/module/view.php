<?php ob_start(); ?>

<div class="module-learning-page">
    <!-- Module Header -->
    <div class="module-header">
        <div class="container">
            <nav class="module-breadcrumb">
                <a href="<?= base_url('/peserta/dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <a href="<?= base_url('/peserta/courses') ?>">Kursus Saya</a>
                <i class="fas fa-chevron-right"></i>
                <span><?= e($course['nama_kursus']) ?></span>
            </nav>
            
            <div class="module-header-content">
                <div class="module-info-header">
                    <h1 class="module-title"><?= e($module['nama_modul']) ?></h1>
                    <p class="module-description"><?= e($module['deskripsi']) ?></p>
                    
                    <div class="module-meta">
                        <span class="meta-item">
                            <i class="fas fa-clock text-primary"></i>
                            <?= $module['durasi_menit'] ?> menit
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-star text-warning"></i>
                            <?= $module['poin_modul'] ?> poin
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-<?= $module['tipe_konten'] === 'video' ? 'video' : ($module['tipe_konten'] === 'text' ? 'file-alt' : 'file') ?> text-success"></i>
                            <?= ucfirst($module['tipe_konten']) ?>
                        </span>
                    </div>
                </div>
                
                <?php if ($isCompleted): ?>
                    <div class="completion-badge-large">
                        <i class="fas fa-check-circle"></i>
                        <span>Selesai</span>
                    </div>
                <?php else: ?>
                    <form method="POST" action="<?= base_url('/peserta/module/' . $module['id_modul'] . '/complete') ?>" id="completeForm">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="time_spent" id="timeSpent" value="0">
                        <button type="submit" class="btn btn-gradient btn-lg" id="completeBtn">
                            <i class="fas fa-check"></i>
                            Tandai Selesai
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Module Content -->
    <div class="module-content-wrapper">
        <div class="container-fluid">
            <div class="module-layout">
                <!-- Main Content Area -->
                <div class="module-main-content">
                    <div class="content-card">
                        <?php if ($module['tipe_konten'] === 'video'): ?>
                            <!-- Video Player -->
                            <div class="video-container" id="videoContainer">
                                <?php if (strpos($module['konten_url'], 'youtube.com') !== false || strpos($module['konten_url'], 'youtu.be') !== false): ?>
                                    <!-- YouTube Video -->
                                    <iframe class="video-player" 
                                            src="<?= $module['konten_url'] ?>" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                            allowfullscreen
                                            id="videoPlayer">
                                    </iframe>
                                <?php else: ?>
                                    <!-- HTML5 Video -->
                                    <video class="video-player" controls id="videoPlayer">
                                        <source src="<?= asset('uploads/videos/' . $module['konten_url']) ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php endif; ?>
                            </div>
                            
                        <?php elseif ($module['tipe_konten'] === 'text'): ?>
                            <!-- Text Content -->
                            <div class="text-content">
                                <?= $module['konten_text'] ?>
                            </div>
                            
                        <?php elseif ($module['tipe_konten'] === 'file'): ?>
                            <!-- PDF Viewer or File Download -->
                            <?php if ($module['file_path'] && pathinfo($module['file_path'], PATHINFO_EXTENSION) === 'pdf'): ?>
                                <div class="pdf-container">
                                    <embed src="<?= asset('uploads/modules/' . $module['file_path']) ?>" 
                                           type="application/pdf" 
                                           class="pdf-viewer">
                                </div>
                            <?php else: ?>
                                <div class="file-download-area">
                                    <i class="fas fa-file-download"></i>
                                    <h3>Materi Downloadable</h3>
                                    <p>Download file materi untuk dipelajari offline</p>
                                    <a href="<?= base_url('/peserta/module/file/' . $module['id_modul']) ?>" 
                                       class="btn btn-primary btn-lg">
                                        <i class="fas fa-download"></i>
                                        Download <?=$module['file_path'] ? basename($module['file_path']) : 'File' ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Additional Resources -->
                    <?php if ($module['file_path'] && $module['tipe_konten'] !== 'file'): ?>
                        <div class="resources-card">
                            <h3><i class="fas fa-paperclip text-primary"></i> Materi Tambahan</h3>
                            <div class="resource-item">
                                <div class="resource-icon">
                                    <i class="fas fa-file-pdf text-error"></i>
                                </div>
                                <div class="resource-info">
                                    <div class="resource-name"><?= basename($module['file_path']) ?></div>
                                    <div class="resource-size">Download materi pendukung</div>
                                </div>
                                <a href="<?= base_url('/peserta/module/file/' . $module['id_modul']) ?>" 
                                   class="btn btn-outline btn-sm">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Quiz Section -->
                    <?php if ($quiz): ?>
                        <div class="quiz-section-card">
                            <div class="quiz-header">
                                <div>
                                    <h3><i class="fas fa-clipboard-question text-accent"></i> <?= e($quiz['judul_kuis']) ?></h3>
                                    <p><?= e($quiz['deskripsi']) ?></p>
                                </div>
                                <?php if ($isCompleted): ?>
                                    <a href="<?= base_url('/peserta/quiz/start/' . $quiz['id_kuis']) ?>" 
                                       class="btn btn-gradient">
                                        <i class="fas fa-play"></i>
                                        Mulai Quiz
                                    </a>
                                <?php else: ?>
                                    <div class="quiz-locked">
                                        <i class="fas fa-lock"></i>
                                        <span>Selesaikan modul dulu</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Navigation -->
                    <div class="module-navigation">
                        <?php if ($previousModule): ?>
                            <a href="<?= base_url('/peserta/module/' . $previousModule['id_modul']) ?>" 
                               class="nav-btn prev">
                                <i class="fas fa-arrow-left"></i>
                                <div>
                                    <span class="nav-label">Previous</span>
                                    <span class="nav-title"><?= e(truncate($previousModule['nama_modul'], 40)) ?></span>
                                </div>
                            </a>
                        <?php else: ?>
                            <div></div>
                        <?php endif; ?>
                        
                        <?php if ($nextModule): ?>
                            <a href="<?= base_url('/peserta/module/' . $nextModule['id_modul']) ?>" 
                               class="nav-btn next">
                                <div>
                                    <span class="nav-label">Next</span>
                                    <span class="nav-title"><?= e(truncate($nextModule['nama_modul'], 40)) ?></span>
                                </div>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php else: ?>
                            <div></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="module-sidebar">
                    <!-- Course Progress -->
                    <div class="sidebar-card">
                        <h3><i class="fas fa-tasks text-primary"></i> Progress Kursus</h3>
                        <div class="progress-display">
                            <div class="progress-circle-large">
                                <svg width="120" height="120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e5e7eb" stroke-width="8"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="url(#gradient)" stroke-width="8"
                                            stroke-dasharray="<?= 2 * 3.14159 * 50 ?>"
                                            stroke-dashoffset="<?= 2 * 3.14159 * 50 * (1 - $accessRecord['progress'] / 100) ?>"
                                            transform="rotate(-90 60 60)"/>
                                    <defs>
                                        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <span class="progress-text"><?= round($accessRecord['progress'] ?? 0) ?>%</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Module List -->
                    <div class="sidebar-card">
                        <h3><i class="fas fa-list text-success"></i> Daftar Modul</h3>
                        <div class="module-list-sidebar">
                            <?php foreach ($allModules as $index => $mod): ?>
                                <?php $modAccess = $this->getModuleAccess($mod['id_modul']); ?>
                                <a href="<?= base_url('/peserta/module/' . $mod['id_modul']) ?>" 
                                   class="module-list-item <?= $mod['id_modul'] == $module['id_modul'] ? 'active' : '' ?> <?= $modAccess && $modAccess['is_completed'] ? 'completed' : '' ?>">
                                    <div class="module-number"><?= $index + 1 ?></div>
                                    <div class="module-list-info">
                                        <div class="module-list-title"><?= e($mod['nama_modul']) ?></div>
                                        <div class="module-list-meta">
                                            <span><?= $mod['durasi_menit'] ?> min</span>
                                            <?php if ($modAccess && $modAccess['is_completed']): ?>
                                                <i class="fas fa-check-circle text-success"></i>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/module.css') ?>">
<script src="<?= asset('js/video-player.js') ?>"></script>

<script>
// Track time spent
let startTime = Date.now();

setInterval(function() {
    let timeSpent = Math.floor((Date.now() - startTime) / 1000);
    document.getElementById('timeSpent').value = timeSpent;
}, 5000);

// Auto-enable complete button after reasonable time
setTimeout(function() {
    document.getElementById('completeBtn').disabled = false;
}, <?= $module['durasi_menit'] * 60 * 0.7 * 1000 ?>); // 70% of expected duration
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = e($module['nama_modul']); ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
