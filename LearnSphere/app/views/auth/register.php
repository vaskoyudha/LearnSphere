<?php ob_start(); ?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <div class="logo-icon">🌐</div>
                <div class="logo-text">
                    <span class="logo-name">LearnSphere</span>
                    <span class="logo-tagline">Your Universe of Knowledge</span>
                </div>
            </div>
            
            <h1 class="auth-title">Mulai Perjalanan Belajar</h1>
            <p class="auth-subtitle">Daftar gratis dan akses ribuan kursus</p>
        </div>
        
        <form method="POST" action="<?= base_url('/register') ?>" class="auth-form" data-validate>
            <?= CSRF::field() ?>
            
            <div class="form-group">
                <label class="form-label">Daftar sebagai</label>
                <div class="user-type-selector">
                    <label class="user-type-option">
                        <input type="radio" name="user_type" value="peserta" checked>
                        <div class="user-type-card">
                            <i class="fas fa-user-graduate"></i>
                            <span>Peserta</span>
                        </div>
                    </label>
                    
                    <label class ="user-type-option">
                        <input type="radio" name="user_type" value="pengajar">
                        <div class="user-type-card">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Pengajar</span>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control <?= has_error('nama') ? 'error' : '' ?>" 
                       value="<?= old('nama') ?>" required placeholder="Nama lengkap Anda">
                <?php if (has_error('nama')): ?>
                    <span class="form-error"><?= error('nama') ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control <?= has_error('email') ? 'error' : '' ?>" 
                       value="<?= old('email') ?>" required placeholder="nama@email.com">
                <?php if (has_error('email')): ?>
                    <span class="form-error"><?= error('email') ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group" id="keahlian-group" style="display: none;">
                <label class="form-label">Keahlian (untuk Pengajar)</label>
                <input type="text" name="keahlian" class="form-control" placeholder="Contoh: Web Development, Data Science">
                <span class="form-help">Pisahkan dengan koma jika lebih dari satu</span>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control <?= has_error('password') ? 'error' : '' ?>" 
                       required placeholder="Minimal 8 karakter">
                <?php if (has_error('password')): ?>
                    <span class="form-error"><?= error('password') ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" 
                       required placeholder="Ketik ulang password">
            </div>
            
            <button type="submit" class="btn btn-gradient btn-lg btn-block">
                <i class="fas fa-user-plus"></i>
                Daftar Sekarang
            </button>
        </form>
        
        <div class="auth-footer">
            <p>Sudah punya akun? <a href="<?= base_url('/login') ?>">Masuk</a></p>
        </div>
    </div>
    
    <div class="auth-decoration">
        <div class="decoration-circle decoration-circle-1"></div>
        <div class="decoration-circle decoration-circle-2"></div>
        <div class="decoration-circle decoration-circle-3"></div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/auth.css') ?>">

<script>
// Show keahlian field for pengajar
document.querySelectorAll('input[name="user_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const keahlianGroup = document.getElementById('keahlian-group');
        if (this.value === 'pengajar') {
            keahlianGroup.style.display = 'block';
        } else {
            keahlianGroup.style.display = 'none';
        }
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Register'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
