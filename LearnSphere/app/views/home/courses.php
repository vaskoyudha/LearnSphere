<?php ob_start(); ?>

<!-- Hero Section Small -->
<section class="page-hero">
    <div class="container">
        <div class="hero-content-small">
            <h1 class="hero-title-small">Jelajahi <span class="hero-title-accent">Kursus</span></h1>
            <p class="hero-subtitle-small">Temukan kursus yang tepat untuk meningkatkan keterampilan Anda</p>
        </div>
    </div>
</section>

<!-- Filters & Search -->
<section class="section">
    <div class="container">
        <div class="filter-section">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari kursus..." class="search-input">
            </div>
            
            <div class="filter-group">
                <select id="categoryFilter" class="filter-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id_kategori'] ?>"><?= e($category['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
                
                <select id="levelFilter" class="filter-select">
                    <option value="">Semua Level</option>
                    <option value="Pemula">Pemula</option>
                    <option value="Menengah">Menengah</option>
                    <option value="Lanjutan">Lanjutan</option>
                </select>
                
                <select id="priceFilter" class="filter-select">
                    <option value="">Semua Harga</option>
                    <option value="free">Gratis</option>
                    <option value="paid">Berbayar</option>
                </select>
                
                <select id="sortFilter" class="filter-select">
                    <option value="newest">Terbaru</option>
                    <option value="popular">Terpopuler</option>
                    <option value="price_low">Harga Terendah</option>
                    <option value="price_high">Harga Tertinggi</option>
                </select>
            </div>
        </div>
        
        <!-- Results Info -->
        <div class="results-info">
            <p><strong><?= count($courses) ?></strong> kursus ditemukan</p>
        </div>
        
        <!-- Courses Grid -->
        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3>Belum Ada Kursus</h3>
                <p>Kursus akan segera ditambahkan. Silakan cek kembali nanti!</p>
            </div>
        <?php else: ?>
            <div class="courses-grid" id="coursesGrid">
                <?php foreach ($courses as $course): ?>
                <div class="course-card" 
                     data-category="<?= $course['id_kategori'] ?>"
                     data-level="<?= e($course['tingkat_kesulitan']) ?>"
                     data-price="<?= $course['harga'] > 0 ? 'paid' : 'free' ?>">
                    <div class="course-thumbnail">
                        <?php if (!empty($course['gambar_thumbnail'])): ?>
                            <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="<?= e($course['nama_kursus']) ?>">
                        <?php else: ?>
                            <div class="course-thumbnail-placeholder">
                                <i class="fas fa-book-open"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="course-badge">
                            <span class="badge badge-<?= $course['tingkat_kesulitan'] === 'Pemula' ? 'success' : ($course['tingkat_kesulitan'] === 'Menengah' ? 'warning' : 'error') ?>">
                                <?= e($course['tingkat_kesulitan']) ?>
                            </span>
                        </div>
                        
                        <?php if ($course['harga'] == 0): ?>
                            <div class="free-badge">
                                <span class="badge badge-success">GRATIS</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="course-body">
                        <div class="course-meta">
                            <span class="course-category">
                                <i class="fas fa-folder"></i>
                                <?= e($course['nama_kategori']) ?>
                            </span>
                            <span class="course-students">
                                <i class="fas fa-users"></i>
                                <?= $course['jumlah_peserta'] ?> siswa
                            </span>
                        </div>
                        
                        <h3 class="course-title">
                            <a href="<?= base_url('/course/' . $course['id_kursus']) ?>">
                                <?= e($course['nama_kursus']) ?>
                            </a>
                        </h3>
                        
                        <p class="course-description">
                            <?= truncate(e($course['deskripsi']), 100) ?>
                        </p>
                        
                        <div class="course-footer">
                            <div class="course-instructor">
                                <div class="instructor-avatar">
                                    <?= strtoupper(substr($course['nama_pengajar'], 0, 1)) ?>
                                </div>
                                <div>
                                    <span class="instructor-name"><?= e($course['nama_pengajar']) ?></span>
                                    <?php if ($course['rating_pengajar'] > 0): ?>
                                        <div class="instructor-rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <?= number_format($course['rating_pengajar'], 1) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="course-price-section">
                                <?php if ($course['harga'] > 0): ?>
                                    <span class="price"><?= format_rupiah($course['harga']) ?></span>
                                <?php else: ?>
                                    <span class="price free">GRATIS</span>
                                <?php endif; ?>
                                <a href="<?= base_url('/course/' . $course['id_kursus']) ?>" class="btn btn-primary btn-sm btn-block mt-2">
                                    <i class="fas fa-eye"></i>
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.page-hero {
    background: linear-gradient(135deg, #6366f1 0%, #7c3aed 50%, #9333ea 100%);
    padding: var(--spacing-3xl) 0;
    margin-bottom: var(--spacing-2xl);
    position: relative;
    overflow: hidden;
}

.page-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
    opacity: 0.3;
}

.hero-content-small {
    text-align: center;
    color: white;
    position: relative;
    z-index: 1;
}

.hero-title-small {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: var(--spacing-md);
    color: white;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.hero-title-accent {
    color: rgba(255, 255, 255, 0.98);
    font-weight: 700;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    position: relative;
    display: inline-block;
}

.hero-title-accent::after {
    content: '';
    position: absolute;
    bottom: 4px;
    left: 0;
    right: 0;
    height: 2px;
    background: rgba(255, 255, 255, 0.4);
    border-radius: 1px;
    opacity: 0.6;
}

.hero-subtitle-small {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.15);
    font-weight: 400;
    line-height: 1.6;
    letter-spacing: 0.01em;
}

.filter-section {
    background: white;
    padding: var(--spacing-xl);
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-lg);
    margin-bottom: var(--spacing-xl);
    border: 1px solid var(--color-gray-200);
}

.search-box {
    position: relative;
    margin-bottom: var(--spacing-lg);
}

.search-box i {
    position: absolute;
    left: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--color-gray-400);
    font-size: 1.125rem;
    z-index: 1;
}

.search-input {
    width: 100%;
    padding: 1rem 1rem 1rem 3.5rem;
    border: 2px solid var(--color-gray-300);
    border-radius: var(--radius-xl);
    font-size: 1rem;
    transition: all var(--transition-fast);
    background: var(--color-gray-50);
}

.search-input:focus {
    outline: none;
    border-color: var(--color-primary);
    background: white;
    box-shadow: 0 0 0 4px var(--color-primary-lighter);
}

.filter-group {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--spacing-md);
}

.filter-select {
    padding: 0.875rem 1rem;
    border: 2px solid var(--color-gray-300);
    border-radius: var(--radius-lg);
    font-size: 0.9375rem;
    background: white;
    cursor: pointer;
    transition: all var(--transition-fast);
    font-weight: 500;
}

.filter-select:hover {
    border-color: var(--color-primary-light);
}

.filter-select:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px var(--color-primary-lighter);
}

.results-info {
    margin-bottom: var(--spacing-lg);
    color: var(--color-gray-700);
    font-size: 1rem;
    padding: var(--spacing-sm) 0;
}

.results-info strong {
    color: var(--color-primary);
    font-size: 1.125rem;
}

.free-badge {
    position: absolute;
    top: var(--spacing-md);
    left: var(--spacing-md);
    z-index: 2;
}

.instructor-rating {
    font-size: 0.8125rem;
    color: var(--color-gray-600);
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
    margin-top: var(--spacing-xs);
}

.instructor-rating .text-warning {
    color: var(--color-warning);
}

.course-price-section {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: var(--spacing-sm);
}

@media (max-width: 1024px) {
    .filter-group {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .hero-title-small {
        font-size: 2rem;
    }
    
    .filter-group {
        grid-template-columns: 1fr;
    }
    
    .filter-section {
        padding: var(--spacing-lg);
    }
}
</style>

<script>
// Filter and search functionality
const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const levelFilter = document.getElementById('levelFilter');
const priceFilter = document.getElementById('priceFilter');
const sortFilter = document.getElementById('sortFilter');
const coursesGrid = document.getElementById('coursesGrid');

function filterCourses() {
    const searchTerm = searchInput.value.toLowerCase();
    const selectedCategory = categoryFilter.value;
    const selectedLevel = levelFilter.value;
    const selectedPrice = priceFilter.value;
    
    const courses = Array.from(coursesGrid.querySelectorAll('.course-card'));
    
    courses.forEach(course => {
        const title = course.querySelector('.course-title a').textContent.toLowerCase();
        const description = course.querySelector('.course-description').textContent.toLowerCase();
        const category = course.dataset.category;
        const level = course.dataset.level;
        const price = course.dataset.price;
        
        const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
        const matchesCategory = !selectedCategory || category === selectedCategory;
        const matchesLevel = !selectedLevel || level === selectedLevel;
        const matchesPrice = !selectedPrice || price === selectedPrice;
        
        if (matchesSearch && matchesCategory && matchesLevel && matchesPrice) {
            course.style.display = 'block';
        } else {
            course.style.display = 'none';
        }
    });
}

searchInput.addEventListener('input', filterCourses);
categoryFilter.addEventListener('change', filterCourses);
levelFilter.addEventListener('change', filterCourses);
priceFilter.addEventListener('change', filterCourses);
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Jelajahi Kursus'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
