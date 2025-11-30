<?php
/**
 * Modul Model
 */

class Modul extends Model {
    protected $table = 'modul';
    protected $primaryKey = 'id_modul';
    
    /**
     * Get modules by course
     */
    public function getByCourse($courseId) {
        $sql = "SELECT * FROM modul 
                WHERE id_kursus = ? 
                ORDER BY urutan ASC";
        
        $stmt = $this->query($sql, [$courseId]);
        return $stmt->fetchAll();
    }
}
