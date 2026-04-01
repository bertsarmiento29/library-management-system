<?php
/**
 * Router
 * Simple URL routing system
 */

class Router {
    private $routes = [];
    private $notFoundHandler;
    
    /**
     * Register a GET route
     */
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    
    /**
     * Register a POST route
     */
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }
    
    /**
     * Register a PUT route
     */
    public function put($path, $handler) {
        $this->routes['PUT'][$path] = $handler;
    }
    
    /**
     * Register a DELETE route
     */
    public function delete($path, $handler) {
        $this->routes['DELETE'][$path] = $handler;
    }
    
    /**
     * Set not found handler
     */
    public function notFound($handler) {
        $this->notFoundHandler = $handler;
    }
    
    /**
     * Dispatch the request
     */
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->parseUri();
        
        // Check for matching route
        if (isset($this->routes[$method][$uri])) {
            $this->execute($this->routes[$method][$uri]);
            return;
        }
        
        // Check for parameterized routes
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $params = $this->matchRoute($route, $uri);
            if ($params !== false) {
                $this->execute($handler, $params);
                return;
            }
        }
        
        // Route not found
        if ($this->notFoundHandler) {
            $this->execute($this->notFoundHandler);
        } else {
            http_response_code(404);
            echo "404 - Page not found";
        }
    }
    
    /**
     * Parse URI from request
     */
    private function parseUri() {
        // Check for URL in query parameter first (index.php/url)
        if (isset($_GET['url'])) {
            $uri = '/' . $_GET['url'];
        } 
        // Check PATH_INFO (index.php/path)
        elseif (isset($_SERVER['PATH_INFO'])) {
            $uri = $_SERVER['PATH_INFO'];
        }
        // Parse from REQUEST_URI
        else {
            $uri = $_SERVER['REQUEST_URI'];
            $uri = str_replace('/library-system/public', '', $uri);
            $uri = parse_url($uri, PHP_URL_PATH);
        }
        $uri = rtrim($uri, '/');
        
        return $uri ?: '/';
    }
    
    /**
     * Match route with parameters
     */
    private function matchRoute($route, $uri) {
        $routeParts = explode('/', trim($route, '/'));
        $uriParts = explode('/', trim($uri, '/'));
        
        if (count($routeParts) !== count($uriParts)) {
            return false;
        }
        
        $params = [];
        
        foreach ($routeParts as $index => $part) {
            if (strpos($part, ':') === 0) {
                $params[substr($part, 1)] = $uriParts[$index];
            } elseif ($part !== $uriParts[$index]) {
                return false;
            }
        }
        
        return $params;
    }
    
    /**
     * Execute handler
     */
    private function execute($handler, $params = []) {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
        } elseif (is_array($handler)) {
            list($controller, $method) = $handler;
            $controllerFile = dirname(__DIR__) . '/controllers/' . $controller . '.php';
            
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $controllerInstance = new $controller();
                call_user_func_array([$controllerInstance, $method], $params);
            } else {
                throw new Exception("Controller not found: {$controller}");
            }
        }
    }
}