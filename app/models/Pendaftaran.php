<?php
/**
 * Pendaftaran Model
 */

class Pendaftaran extends Model {
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';
    
    /**
     * Get enrollment with details
     */
    public function getWithDetails($id) {
        $sql = "SELECT pend.*, 
                p.nama as nama_peserta, p.email as email_peserta,
                k.nama_kursus, k.harga,
                t.status_pembayaran, t.jumlah_pembayaran
                FROM pendaftaran pend
                JOIN peserta p ON pend.id_peserta = p.id_peserta
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                LEFT JOIN transaksi t ON pend.id_pendaftaran = t.id_pendaftaran
                WHERE pend.id_pendaftaran = ?";
        
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get user enrollments
     */
    public function getUserEnrollments($userId) {
        $sql = "SELECT pend.*, k.nama_kursus, k.thumbnail, k.tingkat_kesulitan
                FROM pendaftaran pend
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                WHERE pend.id_peserta = ?
                ORDER BY pend.tanggal_daftar DESC";
        
        $stmt = $this->query($sql, [$userId]);
        return $stmt->fetchAll();
    }
}
