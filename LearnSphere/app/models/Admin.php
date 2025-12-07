<?php
/**
 * Admin Model
 */

class Admin extends Model {
    public $table = 'admin';
    protected $primaryKey = 'id_admin';
    
    /**
     * Update admin profile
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
