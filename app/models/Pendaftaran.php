<?php
/**
 * Pendaftaran Model
 */

class Pendaftaran extends Model {
    public $table = 'pendaftaran';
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
     * Get user enrollments with full details
     */
    public function getUserEnrollments($userId) {
        $sql = "SELECT pend.*, k.nama_kursus, k.gambar_thumbnail, k.harga, k.poin_kursus, k.tingkat_kesulitan,
                kat.nama_kategori,
                p.nama as nama_pengajar,
                COUNT(DISTINCT m.id_modul) as total_modul,
                COUNT(DISTINCT pm.id_modul) as completed_modul
                FROM pendaftaran pend
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                JOIN kategori kat ON k.id_kategori = kat.id_kategori
                JOIN pengajar p ON k.id_pengajar = p.id_pengajar
                LEFT JOIN modul m ON k.id_kursus = m.id_kursus
                LEFT JOIN progress_modul pm ON m.id_modul = pm.id_modul AND pm.id_pendaftaran = pend.id_pendaftaran AND pm.status_selesai = 1
                WHERE pend.id_peserta = ?
                GROUP BY pend.id_pendaftaran
                ORDER BY pend.tanggal_daftar DESC";
        
        $stmt = $this->query($sql, [$userId]);
        return $stmt->fetchAll();
    }
}
