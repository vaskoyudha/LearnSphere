<?php
/**
 * Pengajar Model
 */

class Pengajar extends Model {
    public $table = 'pengajar';
    protected $primaryKey = 'id_pengajar';
    
    /**
     * Register new pengajar
     */
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['tanggal_bergabung'] = date('Y-m-d');
        $data['rating'] = 0.00;
        
        return $this->create($data);
    }
    
    /**
     * Get pengajar with courses count
     */
    public function getWithStats($id) {
        $sql = "SELECT p.*,
                COUNT(DISTINCT k.id_kursus) as total_courses,
                COUNT(DISTINCT CASE WHEN k.status = 'published' THEN k.id_kursus END) as published_courses,
                COUNT(DISTINCT pend.id_peserta) as total_students
                FROM pengajar p
                LEFT JOIN kursus k ON p.id_pengajar = k.id_pengajar
                LEFT JOIN pendaftaran pend ON k.id_kursus = pend.id_kursus AND pend.status_verifikasi = 'verified'
                WHERE p.id_pengajar = ?
                GROUP BY p.id_pengajar";
        
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    /**
     * Update pengajar profile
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
        if (isset($data['keahlian'])) {
            $updateData['keahlian'] = $data['keahlian'];
        }
        
        return $this->update($id, $updateData);
    }
}
