<?php
/**
 * CSRF Protection Class
 */

class CSRF {
    /**
     * Generate CSRF token
     */
    public static function generateToken() {
        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return Session::get('csrf_token');
    }
    
    /**
     * Validate CSRF token
     */
    public static function validateToken($token) {
        if (!Session::has('csrf_token')) {
            return false;
        }
        
        return hash_equals(Session::get('csrf_token'), $token);
    }
    
    /**
     * Get CSRF field HTML
     */
    public static function field() {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
    
    /**
     * Get CSRF meta tag
     */
    public static function meta() {
        $token = self::generateToken();
        return '<meta name="csrf-token" content="' . htmlspecialchars($token) . '">';
    }
}
