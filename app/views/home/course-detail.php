<?php ob_start(); ?>

<div class="course-detail-page">
    <!-- Course Header -->
    <section class="course-header">
        <div class="container">
            <div class="course-header-content">
                <div class="course-header-info">
                    <nav class="breadcrumb">
                        <a href="<?= base_url() ?>">Home</a>
                        <i class="fas fa-chevron-right"></i>
                        <a href="<?= base_url('/courses') ?>">Kursus</a>
                        <i class="fas fa-chevron-right"></i>
                        <span><?= e($course['nama_kategori']) ?></span>
                    </nav>
                    
                    <h1 class="course-detail-title"><?= e($course['nama_kursus']) ?></h1>
                    
                    <p class="course-detail-description"><?= e($course['deskripsi']) ?></p>
                    
                    <div class="course-meta-row">
                        <div class="meta-item">
                            <i class="fas fa-star text-warning"></i>
                            <span><strong><?= number_format($course['rating_pengajar'], 1) ?></strong> Rating</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users text-primary"></i>
                            <span><strong><?= $course['jumlah_peserta'] ?></strong> Siswa</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock text-success"></i>
                            <span><strong><?= round($course['durasi_menit'] / 60, 1) ?></strong> Jam</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-signal text-info"></i>
                            <span><?= e($course['tingkat_kesulitan']) ?></span>
                        </div>
                    </div>
                    
                    <div class="instructor-info-small">
                        <div class="instructor-avatar-large">
                            <?= strtoupper(substr($course['nama_pengajar'], 0, 1)) ?>
                        </div>
                        <div>
                            <div class="instructor-label">Instruktur</div>
                            <div class="instructor-name-large"><?= e($course['nama_pengajar']) ?></div>
                            <?php if ($course['keahlian']): ?>
                                <div class="instructor-expertise"><?= e($course['keahlian']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="course-header-card">
                    <div class="course-thumbnail-large">
                        <?php if (!empty($course['gambar_thumbnail'])): ?>
                            <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                        <?php else: ?>
                            <div class="thumbnail-placeholder-large">
                                <i class="fas fa-book-open"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="enrollment-card">
                        <div class="price-section">
                            <?php if ($course['harga'] > 0): ?>
                                <div class="price-large"><?= format_rupiah($course['harga']) ?></div>
                            <?php else: ?>
                                <div class="price-large free">GRATIS</div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (Auth::check() && Auth::isPeserta()): ?>
                            <a href="<?= base_url('/peserta/enroll/' . $course['id_kursus']) ?>" class="btn btn-gradient btn-lg btn-block">
                                <i class="fas fa-shopping-cart"></i>
                                Daftar Sekarang
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('/register') ?>" class="btn btn-gradient btn-lg btn-block">
                                <i class="fas fa-user-plus"></i>
                                Daftar untuk Mengikuti
                            </a>
                        <?php endif; ?>
                        
                        <div class="course-includes">
                            <h4>Kursus ini termasuk:</h4>
                            <ul>
                                <li><i class="fas fa-video text-primary"></i> <?= $course['total_modul'] ?> Video Pembelajaran</li>
                                <li><i class="fas fa-file-alt text-success"></i> Materi Downloadable</li>
                                <li><i class="fas fa-infinity text-warning"></i> Akses Selamanya</li>
                                <li><i class="fas fa-mobile-alt text-info"></i> Akses Mobile & Desktop</li>
                                <li><i class="fas fa-certificate text-secondary"></i> Sertifikat Penyelesaian</li>
                                <li><i class="fas fa-trophy text-accent"></i> <?= $course['poin_kursus'] ?> Poin & Badge</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Course Content -->
    <section class="course-content-section">
        <div class="container">
            <div class="course-content-grid">
                <div class="content-main">
                    <!-- What You'll Learn -->
                    <div class="content-card">
                        <h2>Yang Akan Anda Pelajari</h2>
                        <div class="learning-outcomes">
                            <div class="outcome-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Memahami fundamental dan konsep-konsep penting</span>
                            </div>
                            <div class="outcome-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Praktik langsung dengan project real-world</span>
                            </div>
                            <div class="outcome-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Menguasai best practices dan teknik profesional</span>
                            </div>
                            <div class="outcome-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Membangun portfolio yang impressive</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Course Curriculum -->
                    <div class="content-card">
                        <h2>Kurikulum Kursus</h2>
                        <div class="curriculum-info">
                            <span><?= count($modules) ?> Modul</span>
                            <span>•</span>
                            <span><?= round($course['durasi_menit'] / 60, 1) ?> Jam Total</span>
                        </div>
                        
                        <div class="modules-list">
                            <?php foreach ($modules as $index => $module): ?>
                            <div class="module-item">
                                <div class="module-header">
                                    <div class="module-number"><?= $index + 1 ?></div>
                                    <div class="module-info">
                                        <h4><?= e($module['nama_modul']) ?></h4>
                                        <p><?= e($module['deskripsi']) ?></p>
                                    </div>
                                    <div class="module-meta">
                                        <span class="badge badge-primary">
                                            <i class="fas fa-star"></i> <?= $module['poin_modul'] ?> poin
                                        </span>
                                        <span class="module-duration">
                                            <i class="fas fa-clock"></i> <?= $module['durasi_menit'] ?> menit
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Course Description -->
                    <div class="content-card">
                        <h2>Deskripsi Kursus</h2>
                        <div class="course-full-description">
                            <p><?= nl2br(e($course['deskripsi'])) ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="content-sidebar">
                    <!-- Instructor Card -->
                    <div class="sidebar-card">
                        <h3>Tentang Instruktur</h3>
                        <div class="instructor-card-full">
                            <div class="instructor-avatar-xl">
                                <?= strtoupper(substr($course['nama_pengajar'], 0, 1)) ?>
                            </div>
                            <h4><?= e($course['nama_pengajar']) ?></h4>
                            <p class="instructor-bio"><?= e($course['keahlian']) ?></p>
                            <div class="instructor-stats">
                                <div class="stat">
                                    <i class="fas fa-star text-warning"></i>
                                    <span><?= number_format($course['rating_pengajar'], 1) ?> Rating</span>
                                </div>
                                <div class="stat">
                                    <i class="fas fa-book text-primary"></i>
                                    <span>Kursus</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Category -->
                    <div class="sidebar-card">
                        <h3>Kategori</h3>
                        <a href="<?= base_url('/category/' . $course['slug']) ?>" class="category-link">
                            <i class="fas fa-<?= $course['kategori_icon'] ?? 'folder' ?>"></i>
                            <?= e($course['nama_kategori']) ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<link rel="stylesheet" href="<?= asset('css/course-detail.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = e($course['nama_kursus']); ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
