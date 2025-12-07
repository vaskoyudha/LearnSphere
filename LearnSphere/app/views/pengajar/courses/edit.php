<?php ob_start(); ?>

<div class="instructor-header">
    <h1>Edit Kursus</h1>
    <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus']) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<?php if (Session::has('error')): ?>
    <div class="alert alert-error">
        <?= Session::flash('error') ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" action="<?= base_url('/pengajar/courses/' . $course['id_kursus'] . '/update') ?>" enctype="multipart/form-data" class="course-form">
        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
        
        <div class="form-section">
            <h3>Informasi Dasar</h3>
            
            <div class="form-group">
                <label for="nama_kursus">Nama Kursus <span class="required">*</span></label>
                <input type="text" id="nama_kursus" name="nama_kursus" class="form-control" required 
                       value="<?= e($course['nama_kursus']) ?>" placeholder="Contoh: Master React JS dari Dasar hingga Mahir">
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi <span class="required">*</span></label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required
                          placeholder="Jelaskan apa yang akan dipelajari siswa di kursus ini..."><?= e($course['deskripsi']) ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="id_kategori">Kategori <span class="required">*</span></label>
                    <select id="id_kategori" name="id_kategori" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id_kategori'] ?>" <?= $category['id_kategori'] == $course['id_kategori'] ? 'selected' : '' ?>>
                                <?= e($category['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tingkat_kesulitan">Tingkat Kesulitan <span class="required">*</span></label>
                    <select id="tingkat_kesulitan" name="tingkat_kesulitan" class="form-control" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="Pemula" <?= $course['tingkat_kesulitan'] == 'Pemula' ? 'selected' : '' ?>>Pemula</option>
                        <option value="Menengah" <?= $course['tingkat_kesulitan'] == 'Menengah' ? 'selected' : '' ?>>Menengah</option>
                        <option value="Lanjutan" <?= $course['tingkat_kesulitan'] == 'Lanjutan' ? 'selected' : '' ?>>Lanjutan</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h3>Harga & Poin</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" class="form-control" min="0" 
                           value="<?= $course['harga'] ?>" placeholder="0 untuk kursus gratis">
                    <small class="form-text">Biarkan 0 untuk kursus gratis</small>
                </div>
                
                <div class="form-group">
                    <label for="poin_kursus">Poin Kursus</label>
                    <input type="number" id="poin_kursus" name="poin_kursus" class="form-control" min="0" 
                           value="<?= $course['poin_kursus'] ?>" placeholder="50">
                    <small class="form-text">Poin yang didapat siswa setelah menyelesaikan kursus</small>
                </div>
            </div>
            
            <div class="form-group">
                <label for="durasi_menit">Estimasi Durasi (menit)</label>
                <input type="number" id="durasi_menit" name="durasi_menit" class="form-control" min="0" 
                       value="<?= $course['durasi_menit'] ?>" placeholder="120">
                <small class="form-text">Total estimasi waktu untuk menyelesaikan kursus (opsional)</small>
            </div>
        </div>
        
        <div class="form-section">
            <h3>Gambar Thumbnail</h3>
            
            <?php if (!empty($course['gambar_thumbnail'])): ?>
                <div class="current-thumbnail">
                    <label>Thumbnail Saat Ini:</label>
                    <img src="<?= asset('uploads/courses/' . $course['gambar_thumbnail']) ?>" alt="Current thumbnail">
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="thumbnail">Upload Thumbnail Baru (opsional)</label>
                <input type="file" id="thumbnail" name="thumbnail" class="form-control" accept="image/*"
                       onchange="previewImage(event)">
                <small class="form-text">Format: JPG, PNG. Ukuran maksimal: 2MB. Rekomendasi: 1200x675px</small>
            </div>
            
            <div id="thumbnailPreview" class="thumbnail-preview" style="display: none;">
                <img id="previewImg" src="" alt="Preview">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Update Kursus
            </button>
            <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus']) ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

<style>
.form-container {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-2xl);
}

.form-section {
    margin-bottom: var(--spacing-2xl);
    padding-bottom: var(--spacing-2xl);
    border-bottom: 1px solid var(--color-gray-200);
}

.form-section:last-of-type {
    border-bottom: none;
}

.form-section h3 {
    font-size: 1.25rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-lg);
}

.form-group {
    margin-bottom: var(--spacing-lg);
}

.form-group label {
    display: block;
    font-weight: 600;
    color: var(--color-gray-700);
    margin-bottom: var(--spacing-sm);
}

.required {
    color: var(--color-error);
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--color-gray-300);
    border-radius: var(--radius-lg);
    font-size: 1rem;
    transition: all var(--transition-fast);
}

.form-control:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px var(--color-primary-lighter);
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--spacing-lg);
}

.form-text {
    display: block;
    margin-top: var(--spacing-xs);
    font-size: 0.875rem;
    color: var(--color-gray-600);
}

.current-thumbnail {
    margin-bottom: var(--spacing-lg);
}

.current-thumbnail label {
    display: block;
    margin-bottom: var(--spacing-sm);
    font-weight: 600;
}

.current-thumbnail img {
    max-width: 400px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
}

.thumbnail-preview {
    margin-top: var(--spacing-md);
    border-radius: var(--radius-lg);
    overflow: hidden;
    max-width: 400px;
}

.thumbnail-preview img {
    width: 100%;
    height: auto;
    display: block;
}

.form-actions {
    display: flex;
    gap: var(--spacing-md);
    justify-content: flex-end;
    margin-top: var(--spacing-xl);
    padding-top: var(--spacing-xl);
    border-top: 1px solid var(--color-gray-200);
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column-reverse;
    }
    
    .form-actions button,
    .form-actions a {
        width: 100%;
    }
}
</style>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('thumbnailPreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Edit Kursus - ' . e($course['nama_kursus']); ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
