<?php
/**
 * Transaksi Model
 */

class Transaksi extends Model {
    public $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    
    /**
     * Create new transaction
     */
    public function createTransaction($data) {
        return $this->create($data);
    }
    
    /**
     * Get transaction by enrollment ID
     */
    public function getByEnrollmentId($enrollmentId) {
        $sql = "SELECT * FROM {$this->table} WHERE id_pendaftaran = ?";
        $stmt = $this->query($sql, [$enrollmentId]);
        return $stmt->fetch();
    }
}
