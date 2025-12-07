<?php ob_start(); ?>

<div class="module-create-header">
    <h1>Tambah Modul Baru</h1>
    <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus']) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="course-context">
    <p><strong>Kursus:</strong> <?= e($course['nama_kursus']) ?></p>
</div>

<?php if (Session::has('error')): ?>
    <div class="alert alert-error">
        <?= Session::flash('error') ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" action="<?= base_url('/pengajar/modules/store') ?>" enctype="multipart/form-data" class="module-form">
        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
        <input type="hidden" name="id_kursus" value="<?= $course['id_kursus'] ?>">
        <input type="hidden" name="urutan" value="<?= $nextOrder ?>">
        
        <div class="form-section">
            <h3>Informasi Modul</h3>
            
            <div class="form-group">
                <label for="nama_modul">Nama Modul <span class="required">*</span></label>
                <input type="text" id="nama_modul" name="nama_modul" class="form-control" required
                       placeholder="Contoh: Pengenalan React Hooks">
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"
                          placeholder="Jelaskan apa yang akan dipelajari di modul ini..."></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="durasi_menit">Durasi (menit)</label>
                    <input type="number" id="durasi_menit" name="durasi_menit" class="form-control" 
                           min="0" value="15" placeholder="15">
                </div>
                
                <div class="form-group">
                    <label for="poin_modul">Poin Modul</label>
                    <input type="number" id="poin_modul" name="poin_modul" class="form-control" 
                           min="0" value="10" placeholder="10">
                </div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_preview" value="1">
                    <span>Izinkan preview gratis (non-member bisa akses)</span>
                </label>
            </div>
        </div>
        
        <div class="form-section">
            <h3>Konten Modul</h3>
            
            <div class="form-group">
                <label for="tipe_konten">Tipe Konten <span class="required">*</span></label>
                <select id="tipe_konten" name="tipe_konten" class="form-control" required onchange="toggleContentType(this.value)">
                    <option value="">Pilih Tipe</option>
                    <option value="text">Teks</option>
                    <option value="video">Video</option>
                    <option value="file">File/Dokumen</option>
                </select>
            </div>
            
            <!-- Text Content -->
            <div id="textContent" class="content-type" style="display: none;">
                <div class="form-group">
                    <label for="konten">Konten Teks</label>
                    <textarea id="konten" name="konten" class="form-control" rows="10"
                              placeholder="Tulis konten pembelajaran di sini..."></textarea>
                    <small class="form-text">Anda bisa menggunakan HTML untuk formatting</small>
                </div>
            </div>
            
            <!-- Video Content -->
            <div id="videoContent" class="content-type" style="display: none;">
                <div class="form-group">
                    <label for="video_url">URL Video</label>
                    <input type="url" id="video_url" name="video_url" class="form-control"
                           placeholder="https://www.youtube.com/watch?v=...">
                    <small class="form-text">Masukkan URL dari YouTube, Vimeo, atau platform video lainnya</small>
                </div>
            </div>
            
            <!-- File Content -->
            <div id="fileContent" class="content-type" style="display: none;">
                <div class="form-group">
                    <label for="file">Upload File</label>
                    <input type="file" id="file" name="file" class="form-control">
                    <small class="form-text">Format: PDF, DOC, DOCX, PPT, PPTX. Maksimal 10MB</small>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Simpan Modul
            </button>
            <a href="<?= base_url('/pengajar/courses/' . $course['id_kursus']) ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

<style>
.module-create-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-lg);
}

.module-create-header h1 {
    font-size: 2rem;
    color: var(--color-gray-900);
}

.course-context {
    background: var(--color-gray-50);
    padding: var(--spacing-md);
    border-radius: var(--radius-lg);
    margin-bottom: var(--spacing-xl);
}

.course-context p {
    margin: 0;
    color: var(--color-gray-700);
}

.content-type {
    margin-top: var(--spacing-lg);
    padding: var(--spacing-lg);
    background: var(--color-gray-50);
    border-radius: var(--radius-lg);
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    cursor: pointer;
}

.checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}
</style>

<script>
function toggleContentType(type) {
    // Hide all content types
    document.querySelectorAll('.content-type').forEach(el => {
        el.style.display = 'none';
    });
    
    // Show selected content type
    if (type === 'text') {
        document.getElementById('textContent').style.display = 'block';
    } else if (type === 'video') {
        document.getElementById('videoContent').style.display = 'block';
    } else if (type === 'file') {
        document.getElementById('fileContent').style.display = 'block';
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Tambah Modul - ' . e($course['nama_kursus']); ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
