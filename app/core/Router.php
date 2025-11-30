<?php
/**
 * Router Class - Handles URL routing
 */

class Router {
    protected $routes = [];
    protected $namedRoutes = [];
    
    public function get($uri, $handler, $middlewares = [], $name = null) {
        $this->addRoute('GET', $uri, $handler, $middlewares, $name);
    }
    
    public function post($uri, $handler, $middlewares = [], $name = null) {
        $this->addRoute('POST', $uri, $handler, $middlewares, $name);
    }
    
    private function addRoute($method, $uri, $handler, $middlewares, $name) {
        $route = [
            'method' => $method,
            'uri' => $uri,
            'handler' => $handler,
            'middlewares' => $middlewares
        ];
        
        $this->routes[] = $route;
        
        if ($name) {
            $this->namedRoutes[$name] = $uri;
        }
    }
    
    public function dispatch($requestUri, $requestMethod) {
        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['uri']);
            
            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Remove full match
                
                // Run middlewares
                foreach ($route['middlewares'] as $middleware) {
                    $middlewareInstance = new $middleware();
                    if (!$middlewareInstance->handle()) {
                        return;
                    }
                }
                
                return $this->callHandler($route['handler'], $matches);
            }
        }
        
        $this->handle404();
    }
    
    private function convertToRegex($uri) {
        // Convert {param} to regex capture groups
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $uri);
        return '#^' . $pattern . '$#';
    }
    
    private function callHandler($handler, $params) {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }
        
        [$controller, $method] = explode('@', $handler);
        
        if (!class_exists($controller)) {
            die("Controller {$controller} not found");
        }
        
        $controllerInstance = new $controller();
        
        if (!method_exists($controllerInstance, $method)) {
            die("Method {$method} not found in controller {$controller}");
        }
        
        return call_user_func_array([$controllerInstance, $method], $params);
    }
    
    private function handle404() {
        http_response_code(404);
        require_once APP_PATH . '/views/errors/404.php';
        exit;
    }
    
    public function route($name, $params = []) {
        if (!isset($this->namedRoutes[$name])) {
            return '#';
        }
        
        $uri = $this->namedRoutes[$name];
        
        foreach ($params as $key => $value) {
            $uri = str_replace('{' . $key . '}', $value, $uri);
        }
        
        return BASE_URL . $uri;
    }
}
