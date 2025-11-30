<?php
/**
 * Kursus Model
 */

class Kursus extends Model {
    protected $table = 'kursus';
    protected $primaryKey = 'id_kursus';
    
    /**
     * Get published courses with details
     */
    public function getPublished($limit = null) {
        $sql = "SELECT k.*, 
                kat.nama_kategori, 
                p.nama as nama_pengajar,
                p.rating as rating_pengajar,
                COUNT(DISTINCT pend.id_peserta) as jumlah_peserta
                FROM kursus k
                JOIN kategori kat ON k.id_kategori = kat.id_kategori
                JOIN pengajar p ON k.id_pengajar = p.id_pengajar
                LEFT JOIN pendaftaran pend ON k.id_kursus = pend.id_kursus AND pend.status_verifikasi = 'verified'
                WHERE k.status = 'published'
                GROUP BY k.id_kursus
                ORDER BY k.tanggal_dibuat DESC";
        
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get course by ID with full details
     */
    public function getWithDetails($id) {
        $sql = "SELECT k.*, 
                kat.nama_kategori, 
                kat.icon as kategori_icon,
                p.nama as nama_pengajar,
                p.email as email_pengajar,
                p.rating as rating_pengajar,
                p.keahlian,
                COUNT(DISTINCT pend.id_peserta) as jumlah_peserta,
                COUNT(DISTINCT m.id_modul) as total_modul
                FROM kursus k
                JOIN kategori kat ON k.id_kategori = kat.id_kategori
                JOIN pengajar p ON k.id_pengajar = p.id_pengajar
                LEFT JOIN pendaftaran pend ON k.id_kursus = pend.id_kursus AND pend.status_verifikasi = 'verified'
                LEFT JOIN modul m ON k.id_kursus = m.id_kursus
                WHERE k.id_kursus = ?
                GROUP BY k.id_kursus";
        
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get courses by category
     */
    public function getByCategory($categoryId) {
        $sql = "SELECT k.*, 
                p.nama as nama_pengajar,
                COUNT(DISTINCT pend.id_peserta) as jumlah_peserta
                FROM kursus k
                JOIN pengajar p ON k.id_pengajar = p.id_pengajar
                LEFT JOIN pendaftaran pend ON k.id_kursus = pend.id_kursus
                WHERE k.id_kategori = ? AND k.status = 'published'
                GROUP BY k.id_kursus
                ORDER BY k.tanggal_dibuat DESC";
        
        $stmt = $this->query($sql, [$categoryId]);
        return $stmt->fetchAll();
    }
}
