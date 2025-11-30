<?php
/**
 * Kategori Model
 */

class Kategori extends Model {
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    
    /**
     * Get categories with course count
     */
    public function getAllWithCount() {
        $sql = "SELECT k.*, COUNT(kur.id_kursus) as jumlah_kursus
                FROM kategori k
                LEFT JOIN kursus kur ON k.id_kategori = kur.id_kategori AND kur.status = 'published'
                GROUP BY k.id_kategori
                ORDER BY k.nama_kategori ASC";
        
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
}
