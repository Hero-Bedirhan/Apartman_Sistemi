<?php
/**
 * Router - Basit URL Yönlendirici
 */

// UTF-8 Encoding
header('Content-Type: text/html; charset=utf-8');

class Router {
    private array $routes = [];
    private string $basePath = '';
    
    public function __construct(string $basePath = '') {
        $this->basePath = rtrim($basePath, '/');
    }
    
    public function get(string $path, callable|array $handler): self {
        $this->addRoute('GET', $path, $handler);
        return $this;
    }
    
    public function post(string $path, callable|array $handler): self {
        $this->addRoute('POST', $path, $handler);
        return $this;
    }
    
    public function any(string $path, callable|array $handler): self {
        $this->addRoute('GET', $path, $handler);
        $this->addRoute('POST', $path, $handler);
        return $this;
    }
    
    private function addRoute(string $method, string $path, callable|array $handler): void {
        $path = $this->basePath . '/' . trim($path, '/');
        $path = $path === '/' ? '/' : rtrim($path, '/');
        
        // Parametre pattern'ini regex'e çevir
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }
    
    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = $uri === '/' ? '/' : rtrim($uri, '/');
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if (preg_match($route['pattern'], $uri, $matches)) {
                // Sayısal olmayan parametreleri al
                $params = array_filter($matches, function($key) {
                    return !is_numeric($key);
                }, ARRAY_FILTER_USE_KEY);
                
                $this->callHandler($route['handler'], $params);
                return;
            }
        }
        
        // 404 Not Found - Giriş sayfasına yönlendir
        header('Location: /login');
        exit;
    }
    
    private function callHandler(callable|array $handler, array $params): void {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = new $class();
            call_user_func_array([$controller, $method], $params);
        } else {
            call_user_func_array($handler, $params);
        }
    }
}
