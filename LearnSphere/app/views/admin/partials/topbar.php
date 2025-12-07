<header class="admin-topbar">
    <div class="topbar-left">
        <h1 class="page-title"><?= $pageTitle ?? 'Admin Panel' ?></h1>
    </div>
    
    <div class="topbar-right">
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr(Auth::user()['nama'], 0, 1)) ?>
            </div>
            <div>
                <div class="user-name"><?= e(Auth::user()['nama']) ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="<?= base_url('/logout') ?>" class="btn btn-outline btn-sm">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</header>
