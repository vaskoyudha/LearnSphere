<?php ob_start(); ?>

<div class="revenue-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-money-bill-wave"></i> Pendapatan</h1>
            <p>Laporan pendapatan dari kursus Anda</p>
        </div>
        
        <div class="revenue-stats-grid">
            <div class="revenue-stat-card total">
                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-content">
                    <label>Total Pendapatan</label>
                    <h2><?= format_rupiah($totalRevenue) ?></h2>
                </div>
            </div>
            
            <div class="revenue-stat-card verified">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <label>Terverifikasi</label>
                    <h2><?= format_rupiah($verifiedRevenue) ?></h2>
                </div>
            </div>
            
            <div class="revenue-stat-card pending">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <label>Menunggu Verifikasi</label>
                    <h2><?= format_rupiah($pendingRevenue) ?></h2>
                </div>
            </div>
        </div>
        
        <div class="transactions-section">
            <h2>Riwayat Transaksi</h2>
            
            <?php if (empty($transactions)): ?>
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <p>Belum ada transaksi</p>
                </div>
            <?php else: ?>
                <div class="transactions-table-container">
                    <table class="transactions-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Kursus</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($transaction['tanggal_dibuat'])) ?></td>
                                <td><?= e($transaction['nama_peserta']) ?></td>
                                <td><?= e($transaction['nama_kursus']) ?></td>
                                <td class="amount"><?= format_rupiah($transaction['jumlah_pembayaran']) ?></td>
                                <td>
                                    <span class="method-badge">
                                        <?php
                                        $method = [
                                            'transfer_bank' => 'Transfer Bank',
                                            'e-wallet' => 'E-Wallet',
                                            'credit_card' => 'Credit Card',
                                            'free' => 'Gratis'
                                        ];
                                        echo $method[$transaction['metode_pembayaran']] ?? $transaction['metode_pembayaran'];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= $transaction['status_pembayaran'] ?>">
                                        <?php
                                        $status = [
                                            'pending' => 'Menunggu',
                                            'verified' => 'Terverifikasi',
                                            'failed' => 'Gagal',
                                            'expired' => 'Kadaluarsa'
                                        ];
                                        echo $status[$transaction['status_pembayaran']] ?? $transaction['status_pembayaran'];
                                        ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.revenue-page {
    padding: var(--spacing-2xl) 0;
    background: var(--color-gray-50);
    min-height: 80vh;
}

.page-header {
    margin-bottom: var(--spacing-2xl);
}

.page-header h1 {
    font-size: 2rem;
    color: var(--color-gray-900);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.page-header p {
    color: var(--color-gray-600);
    margin-top: var(--spacing-sm);
}

.revenue-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: var(--spacing-xl);
    margin-bottom: var(--spacing-2xl);
}

.revenue-stat-card {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-xl);
    display: flex;
    align-items: center;
    gap: var(--spacing-lg);
}

.revenue-stat-card.total {
    border-left: 4px solid var(--color-primary);
}

.revenue-stat-card.verified {
    border-left: 4px solid var(--color-success);
}

.revenue-stat-card.pending {
    border-left: 4px solid var(--color-warning);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

.revenue-stat-card.total .stat-icon {
    background: var(--color-primary-lighter);
    color: var(--color-primary);
}

.revenue-stat-card.verified .stat-icon {
    background: rgba(16, 185, 129, 0.1);
    color: var(--color-success);
}

.revenue-stat-card.pending .stat-icon {
    background: rgba(251, 191, 36, 0.1);
    color: var(--color-warning);
}

.stat-content label {
    display: block;
    font-size: 0.875rem;
    color: var(--color-gray-600);
    margin-bottom: var(--spacing-xs);
}

.stat-content h2 {
    font-size: 1.75rem;
    color: var(--color-gray-900);
    margin: 0;
}

.transactions-section {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-2xl);
}

.transactions-section h2 {
    font-size: 1.5rem;
    color: var(--color-gray-900);
    margin-bottom: var(--spacing-xl);
    padding-bottom: var(--spacing-md);
    border-bottom: 2px solid var(--color-gray-200);
}

.transactions-table-container {
    overflow-x: auto;
}

.transactions-table {
    width: 100%;
    border-collapse: collapse;
}

.transactions-table thead {
    background: var(--color-gray-100);
}

.transactions-table th {
    padding: var(--spacing-md) var(--spacing-lg);
    text-align: left;
    font-weight: 600;
    color: var(--color-gray-700);
    font-size: 0.875rem;
    text-transform: uppercase;
}

.transactions-table td {
    padding: var(--spacing-md) var(--spacing-lg);
    border-top: 1px solid var(--color-gray-200);
}

.transactions-table td.amount {
    font-weight: 700;
    color: var(--color-success);
}

.method-badge {
    display: inline-block;
    padding: var(--spacing-xs) var(--spacing-sm);
    background: var(--color-gray-100);
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    color: var(--color-gray-700);
}

.status-badge {
    display: inline-block;
    padding: var(--spacing-xs) var(--spacing-sm);
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    font-weight: 600;
}

.status-badge.status-pending {
    background: rgba(251, 191, 36, 0.1);
    color: var(--color-warning);
}

.status-badge.status-verified {
    background: rgba(16, 185, 129, 0.1);
    color: var(--color-success);
}

.status-badge.status-failed {
    background: rgba(239, 68, 68, 0.1);
    color: var(--color-error);
}

.status-badge.status-expired {
    background: var(--color-gray-200);
    color: var(--color-gray-600);
}

.empty-state {
    text-align: center;
    padding: var(--spacing-3xl);
    color: var(--color-gray-500);
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: var(--spacing-md);
}
</style>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Pendapatan'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
