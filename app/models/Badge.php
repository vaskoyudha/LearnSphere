<?php
/**
 * Badge Model
 */

class Badge extends Model {
    protected $table = 'badge';
    protected $primaryKey = 'id_badge';
    
    /**
     * Get all active badges
     */
    public function getActive() {
        return $this->where('is_active', 1);
    }
    
    /**
     * Check if user has badge
     */
    public function userHas($userId, $badgeId) {
        $sql = "SELECT COUNT(*) FROM pencapaian_badge 
                WHERE id_peserta = ? AND id_badge = ?";
        
        $stmt = $this->query($sql, [$userId, $badgeId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Award badge to user
     */
    public function awardToUser($userId, $badgeId, $currentPoints) {
        $sql = "INSERT INTO pencapaian_badge (id_peserta, id_badge, poin_saat_diperoleh, tanggal_diperoleh)
                VALUES (?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId, $badgeId, $currentPoints]);
    }
    
    /**
     * Get user badges count
     */
    public function getUserBadgesCount($userId) {
        $sql = "SELECT COUNT(*) FROM pencapaian_badge WHERE id_peserta = ?";
        
        $stmt = $this->query($sql, [$userId]);
        return $stmt->fetchColumn();
    }
}
