<?php
/**
 * Peserta Model
 */

class Peserta extends Model {
    public $table = 'peserta';
    protected $primaryKey = 'id_peserta';
    
    /**
     * Create new peserta
     */
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['tanggal_daftar'] = date('Y-m-d');
        $data['total_poin'] = 0;
        $data['level'] = 'Newbie';
        $data['streak_days'] = 0;
        
        return $this->create($data);
    }
    
    /**
     * Get peserta with statistics
     */
    public function getWithStats($id) {
        $sql = "SELECT p.*,
                COUNT(DISTINCT pend.id_pendaftaran) as total_enrollments,
                COUNT(DISTINCT CASE WHEN pend.status_verifikasi = 'verified' THEN pend.id_pendaftaran END) as active_courses,
                COUNT(DISTINCT CASE WHEN pend.tanggal_selesai IS NOT NULL THEN pend.id_pendaftaran END) as completed_courses
                FROM peserta p
                LEFT JOIN pendaftaran pend ON p.id_peserta = pend.id_peserta
                WHERE p.id_peserta = ?
                GROUP BY p.id_peserta";
        
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    /**
     * Update level based on points
     */
    public function updateLevel($id) {
        $peserta = $this->find($id);
        $points = $peserta['total_poin'];
        
        $level = 'Newbie';
        if ($points >= 1000) {
            $level = 'Legend';
        } elseif ($points >= 500) {
            $level = 'Master';
        } elseif ($points >= 100) {
            $level = 'Explorer';
        }
        
        $this->update($id, ['level' => $level]);
    }
    
    /**
     * Update peserta profile
     */
    public function updateProfile($id, $data) {
        $updateData = [];
        
        if (isset($data['nama'])) {
            $updateData['nama'] = $data['nama'];
        }
        if (isset($data['email'])) {
            $updateData['email'] = $data['email'];
        }
        if (isset($data['telepon'])) {
            $updateData['telepon'] = $data['telepon'];
        }
        
        return $this->update($id, $updateData);
    }
}
