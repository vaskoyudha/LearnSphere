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
            
            <h1 class="auth-title">Masuk ke Akun Anda</h1>
            <p class="auth-subtitle">Lanjutkan perjalanan belajar Anda</p>
        </div>
        
        <form method="POST" action="<?= base_url('/login') ?>" class="auth-form" data-validate>
            <?= CSRF::field() ?>
            
            <div class="form-group">
                <label  class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="nama@email.com">
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>
            
            <div class="form-group">
                <label class="form-label">Masuk sebagai</label>
                <div class="user-type-selector">
                    <label class="user-type-option">
                        <input type="radio" name="user_type" value="peserta" checked>
                        <div class="user-type-card">
                            <i class="fas fa-user-graduate"></i>
                            <span>Peserta</span>
                        </div>
                    </label>
                    
                    <label class="user-type-option">
                        <input type="radio" name="user_type" value="pengajar">
                        <div class="user-type-card">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Pengajar</span>
                        </div>
                    </label>
                    
                    <label class="user-type-option">
                        <input type="radio" name="user_type" value="admin">
                        <div class="user-type-card">
                            <i class="fas fa-user-shield"></i>
                            <span>Admin</span>
                        </div>
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-gradient btn-lg btn-block">
                <i class="fas fa-sign-in-alt"></i>
                Masuk
            </button>
        </form>
        
        <div class="auth-footer">
            <p>Belum punya akun? <a href="<?= base_url('/register') ?>">Daftar Sekarang</a></p>
            <p><a href="<?= base_url('/forgot-password') ?>">Lupa Password?</a></p>
        </div>
    </div>
    
    <div class="auth-decoration">
        <div class="decoration-circle decoration-circle-1"></div>
        <div class="decoration-circle decoration-circle-2"></div>
        <div class="decoration-circle decoration-circle-3"></div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/auth.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Login'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
