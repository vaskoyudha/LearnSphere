<?php
/**
 * Session Management Class
 */

class Session {
    /**
     * Set session value
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    /**
     * Get session value
     */
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Check if session key exists
     */
    public static function has($key) {
        return isset($_SESSION[$key]);
    }
    
    /**
     * Remove session key
     */
    public static function remove($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    /**
     * Flash message (available for one request)
     */
    public static function flash($key, $value = null) {
        if ($value === null) {
            // Get flash message
            $message = self::get('_flash_' . $key);
            self::remove('_flash_' . $key);
            return $message;
        } else {
            // Set flash message
            self::set('_flash_' . $key, $value);
        }
    }
    
    /**
     * Destroy session
     */
    public static function destroy() {
        session_unset();
        session_destroy();
    }
    
    /**
     * Regenerate session ID
     */
    public static function regenerate() {
        session_regenerate_id(true);
    }
}
