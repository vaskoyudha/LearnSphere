<?php
/**
 * Base Controller Class
 */

class Controller {
    /**
     * Render a view with data
     */
    protected function view($view, $data = []) {
        extract($data);
        
        $viewPath = APP_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            die("View {$view} not found");
        }
        
        require_once $viewPath;
    }
    
    /**
     * Return JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Redirect to URL
     */
    protected function redirect($url, $statusCode = 302) {
        header("Location: {$url}", true, $statusCode);
        exit;
    }
    
    /**
     * Get POST data
     */
    protected function input($key, $default = null) {
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET data
     */
    protected function query($key, $default = null) {
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Validate CSRF token
     */
    protected function validateCsrf() {
        $token = $this->input('csrf_token');
        
        if (!CSRF::validateToken($token)) {
            $this->json(['error' => 'Invalid CSRF token'], 403);
        }
    }
}
