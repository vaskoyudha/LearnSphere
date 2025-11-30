<?php
/**
 * Authentication Class
 */

class Auth {
    /**
     * Attempt login for Peserta
     */
    public static function attemptPeserta($email, $password) {
        $pesertaModel = new Peserta();
        $user = $pesertaModel->findBy('email', $email);
        
        if ($user && password_verify($password, $user['password'])) {
            self::loginPeserta($user);
            
            // Update streak days
            self::updateStreak($user['id_peserta']);
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Attempt login for Pengajar
     */
    public static function attemptPengajar($email, $password) {
        $pengajarModel = new Pengajar();
        $user = $pengajarModel->findBy('email', $email);
        
        if ($user && password_verify($password, $user['password'])) {
            self::loginPengajar($user);
            return true;
        }
        
        return false;
    }
    
    /**
     * Attempt login for Admin
     */
    public static function attemptAdmin($email, $password) {
        $adminModel = new Admin();
        $user = $adminModel->findBy('email', $email);
        
        if ($user && password_verify($password, $user['password'])) {
            self::loginAdmin($user);
            return true;
        }
        
        return false;
    }
    
    /**
     * Login Peserta
     */
    private static function loginPeserta($user) {
        Session::set('user_id', $user['id_peserta']);
        Session::set('user_type', 'peserta');
        Session::set('user_name', $user['nama']);
        Session::set('user_email', $user['email']);
        Session::regenerate();
    }
    
    /**
     * Login Pengajar
     */
    private static function loginPengajar($user) {
        Session::set('user_id', $user['id_pengajar']);
        Session::set('user_type', 'pengajar');
        Session::set('user_name', $user['nama']);
        Session::set('user_email', $user['email']);
        Session::regenerate();
    }
    
    /**
     * Login Admin
     */
    private static function loginAdmin($user) {
        Session::set('user_id', $user['id_admin']);
        Session::set('user_type', 'admin');
        Session::set('user_name', $user['nama']);
        Session::set('user_email', $user['email']);
        Session::regenerate();
    }
    
    /**
     * Check if user is authenticated
     */
    public static function check() {
        return Session::has('user_id') && Session::has('user_type');
    }
    
    /**
     * Get current user ID
     */
    public static function id() {
        return Session::get('user_id');
    }
    
    /**
     * Get current user type
     */
    public static function type() {
        return Session::get('user_type');
    }
    
    /**
     * Get current user data
     */
    public static function user() {
        if (!self::check()) {
            return null;
        }
        
        $type = self::type();
        $id = self::id();
        
        switch ($type) {
            case 'peserta':
                $model = new Peserta();
                return $model->find($id);
            case 'pengajar':
                $model = new Pengajar();
                return $model->find($id);
            case 'admin':
                $model = new Admin();
                return $model->find($id);
            default:
                return null;
        }
    }
    
    /**
     * Check if user is Peserta
     */
    public static function isPeserta() {
        return self::type() === 'peserta';
    }
    
    /**
     * Check if user is Pengajar
     */
    public static function isPengajar() {
        return self::type() === 'pengajar';
    }
    
    /**
     * Check if user is Admin
     */
    public static function isAdmin() {
        return self::type() === 'admin';
    }
    
    /**
     * Logout
     */
    public static function logout() {
        Session::destroy();
    }
    
    /**
     * Update student login streak
     */
    private static function updateStreak($pesertaId) {
        $pesertaModel = new Peserta();
        $peserta = $pesertaModel->find($pesertaId);
        
        $today = date('Y-m-d');
        $lastLogin = $peserta['last_login_date'];
        
        if ($lastLogin) {
            $daysDiff = (strtotime($today) - strtotime($lastLogin)) / 86400;
            
            if ($daysDiff == 1) {
                // Consecutive day - increase streak
                $newStreak = $peserta['streak_days'] + 1;
            } elseif ($daysDiff > 1) {
                // Streak broken - reset
                $newStreak = 1;
            } else {
                // Same day - no change
                $newStreak = $peserta['streak_days'];
            }
        } else {
            $newStreak = 1;
        }
        
        $pesertaModel->update($pesertaId, [
            'last_login_date' => $today,
            'streak_days' => $newStreak
        ]);
    }
}
