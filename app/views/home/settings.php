<?php ob_start(); ?>

<div class="settings-page">
    <div class="container">
        <div class="settings-header">
            <h1><i class="fas fa-cog"></i> Pengaturan</h1>
        </div>
        
        <?php if (Session::has('success')): ?>
            <div class="alert alert-success">
                <?= Session::flash('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if (Session::has('error')): ?>
            <div class="alert alert-error">
                <?= Session::flash('error') ?>
            </div>
        <?php endif; ?>
        
        <div class="settings-content">
            <div class="settings-card">
                <h2>Informasi Pribadi</h2>
                <form method="POST" action="<?= base_url('/settings/update-profile') ?>" class="settings-form">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" 
                               value="<?= e($user['nama']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?= e($user['email']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telepon">Telepon</label>
                        <input type="tel" id="telepon" name="telepon" class="form-control" 
                               value="<?= e($user['telepon'] ?? '') ?>">
                    </div>
                    
                    <?php if (Auth::isPengajar()): ?>
                    <div class="form-group">
                        <label for="keahlian">Keahlian</label>
                        <textarea id="keahlian" name="keahlian" class="form-control" rows="3"><?= e($user['keahlian'] ?? '') ?></textarea>
                    </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
            
            <div class="settings-card">
                <h2>Keamanan</h2>
                <form method="POST" action="<?= base_url('/settings/change-password') ?>" class="settings-form">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    
                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" 
                               class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">Password Baru</label>
                        <input type="password" id="new_password" name="new_password" 
                               class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password Baru</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-key"></i> Ganti Password
                    </button>
                </form>
            </div>
            
            <div class="settings-card danger-zone">
                <h2>Zona Bahaya</h2>
                <p>Tindakan berikut bersifat permanen dan tidak dapat dibatalkan.</p>
                <button class="btn btn-error" onclick="deleteAccount()">
                    <i class="fas fa-trash"></i> Hapus Akun
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.settings-page {
    padding: var(--spacing-2xl) 0;
    background: var(--color-gray-50);
    min-height: 80vh;
}

.settings-header {
    margin-bottom: var(--spacing-2xl);
}

.settings-header h1 {
    font-size: 2rem;
    color: var(--color-gray-900);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.settings-content {
    max-width: 800px;
    margin: 0 auto;
}

.settings-card {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-2xl);
    margin-bottom: var(--spacing-xl);
}

.settings-card h2 {
    font-size: 1.5rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-lg);
    padding-bottom: var(--spacing-md);
    border-bottom: 2px solid var(--color-gray-200);
}

.settings-form {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-lg);
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    color: var(--color-gray-700);
    margin-bottom: var(--spacing-sm);
}

.form-control {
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

.danger-zone {
    border: 2px solid var(--color-error);
}

.danger-zone h2 {
    color: var(--color-error);
}

.danger-zone p {
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-lg);
}
</style>

<script>
function deleteAccount() {
    if (confirm('PERINGATAN: Tindakan ini akan menghapus akun Anda secara permanen!\n\nApakah Anda yakin ingin melanjutkan?')) {
        if (confirm('Semua data Anda, termasuk kursus dan progress, akan hilang.\n\nKlik OK untuk mengkonfirmasi penghapusan akun.')) {
            // TODO: Implement account deletion
            alert('Fitur hapus akun akan segera ditambahkan');
        }
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Pengaturan Akun'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
