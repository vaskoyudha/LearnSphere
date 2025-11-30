<?php ob_start(); ?>

<div class="admin-layout">
    <?php include APP_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include APP_PATH . '/views/admin/partials/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1 class="page-title">Kelola User</h1>
                <div class="content-actions">
                    <div class="btn-group">
                        <button class="btn btn-sm <?= $type === 'all' ? 'btn-primary' : 'btn-outline' ?>" 
                                onclick="window.location='<?= base_url('/admin/users?type=all') ?>'">
                            Semua
                        </button>
                        <button class="btn btn-sm <?= $type === 'peserta' ? 'btn-primary' : 'btn-outline' ?>" 
                                onclick="window.location='<?= base_url('/admin/users?type=peserta') ?>'">
                            Peserta
                        </button>
                        <button class="btn btn-sm <?= $type === 'pengajar' ? 'btn-primary' : 'btn-outline' ?>" 
                                onclick="window.location='<?= base_url('/admin/users?type=pengajar') ?>'">
                            Pengajar
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Peserta List -->
            <?php if ($type === 'all' || $type === 'peserta'): ?>
            <div class="dashboard-card mb-3">
                <div class="card-header">
                    <h3>
                        <i class="fas fa-user-graduate"></i>
                        Peserta (<?= count($peserta) ?>)
                    </h3>
                </div>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Level</th>
                                <th>Total Poin</th>
                                <th>Streak</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($peserta as $p): ?>
                            <tr>
                                <td><?= $p['id_peserta'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar" style="width: 2rem; height: 2rem; font-size: 0.875rem;">
                                            <?= strtoupper(substr($p['nama'], 0, 1)) ?>
                                        </div>
                                        <strong><?= e($p['nama']) ?></strong>
                                    </div>
                                </td>
                                <td><?= e($p['email']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $p['level'] === 'Legend' ? 'error' : ($p['level'] === 'Master' ? 'warning' : 'success') ?>">
                                        <?= e($p['level']) ?>
                                    </span>
                                </td>
                                <td><?= number_format($p['total_poin']) ?></td>
                                <td>
                                    <?php if ($p['streak_days'] > 0): ?>
                                        <span class="badge badge-warning">
                                            <i class="fas fa-fire"></i> <?= $p['streak_days'] ?> hari
                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?= format_date($p['tanggal_daftar'], 'd M Y') ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?= base_url('/admin/users/edit/' . $p['id_peserta'] . '/peserta') ?>" 
                                           class="btn btn-sm btn-outline">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteUser(<?= $p['id_peserta'] ?>, 'peserta')" 
                                                class="btn btn-sm btn-error">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Pengajar List -->
            <?php if ($type === 'all' || $type === 'pengajar'): ?>
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>
                        <i class="fas fa-chalkboard-teacher"></i>
                        Pengajar (<?= count($pengajar) ?>)
                    </h3>
                </div>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Keahlian</th>
                                <th>Rating</th>
                                <th>Tanggal Bergabung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pengajar as $pg): ?>
                            <tr>
                                <td><?= $pg['id_pengajar'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar" style="width: 2rem; height: 2rem; font-size: 0.875rem;">
                                            <?= strtoupper(substr($pg['nama'], 0, 1)) ?>
                                        </div>
                                        <strong><?= e($pg['nama']) ?></strong>
                                    </div>
                                </td>
                                <td><?= e($pg['email']) ?></td>
                                <td>
                                    <?php if ($pg['keahlian']): ?>
                                        <span class="text-muted"><?= e(truncate($pg['keahlian'], 30)) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="fas fa-star text-warning"></i>
                                        <strong><?= number_format($pg['rating'], 1) ?></strong>
                                    </div>
                                </td>
                                <td><?= format_date($pg['tanggal_bergabung'], 'd M Y') ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?= base_url('/admin/users/edit/' . $pg['id_pengajar'] . '/pengajar') ?>" 
                                           class="btn btn-sm btn-outline">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteUser(<?= $pg['id_pengajar'] ?>, 'pengajar')" 
                                                class="btn btn-sm btn-error">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" action="<?= base_url('/admin/users/delete') ?>" style="display: none;">
    <?= CSRF::field() ?>
    <input type="hidden" name="user_id" id="delete_user_id">
    <input type="hidden" name="user_type" id="delete_user_type">
</form>

<script>
function deleteUser(userId, userType) {
    if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
        document.getElementById('delete_user_id').value = userId;
        document.getElementById('delete_user_type').value = userType;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">

<?php $content = ob_get_clean(); ?>
<?php $title = 'Kelola User'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
