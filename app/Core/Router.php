<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function get($uri, $handler) {
        $this->routes['GET'][$uri] = $handler;
    }

    public function post($uri, $handler) {
        $this->routes['POST'][$uri] = $handler;
    }

    public function dispatch($method, $uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // حذف پیشوند مسیر پروژه
        $basePath = '/iran/public'; 
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        $uri = '/' . trim($uri, '/');

        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $routeUri => $handler) {
                // تبدیل روت‌های دارای {param} به الگوی Regex
                // مثلا: /products/edit/{id} تبدیل می‌شود به #^/products/edit/([^/]+)$#
                $pattern = preg_replace('/\{[a-zA-Z]+\}/', '([^/]+)', $routeUri);
                $pattern = '#^' . $pattern . '$#';

                if (preg_match($pattern, $uri, $matches)) {
                    // حذف اولین مورد (خودِ کل رشته) و نگه داشتن پارامترها
                    array_shift($matches);
                    $this->executeHandler($handler, $matches);
                    return;
                }
            }
        }

        http_response_code(404);
        echo "404 - Page Not Found";
    }

    private function executeHandler($handler, $params = []) {
        list($controllerName, $method) = explode('@', $handler);

        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $method)) {
                // ارسال پارامترهای استخراج شده از URL به متد کنترلر
                call_user_func_array([$controller, $method], $params);
            } else {
                die("Method $method not found in $controllerName");
            }
        } else {
            die("Controller $controllerName not found");
        }
    }
}
