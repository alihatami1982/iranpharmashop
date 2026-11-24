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
        // 1. حذف Query String (مثل ?id=1)
        $uri = parse_url($uri, PHP_URL_PATH);

        // 2. حذف پیشوند مسیر پروژه (مثلاً /iran/public)
        // بهتر است این مقدار را از یک ثابت مثل BASE_URL که در config تعریف کردید بگیرید
        $basePath = '/iran/public'; 
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // --- بخش اصلاح شده ---
        // 3. حذف اسلش از ابتدا و انتها برای یکسان‌سازی (Normalization)
        // این کار باعث می‌شود '/admin/products/' و '/admin/products' هر دو یکی شوند
        $uri = '/' . trim($uri, '/');
        // ---------------------

        if (isset($this->routes[$method][$uri])) {
            $this->executeHandler($this->routes[$method][$uri]);
        } else {
            // اگر پیدا نشد، یک بار دیگر چک کن که شاید روت بدون اسلش بوده ولی کاربر با اسلش زده
            // اما با کد trim بالا، این مشکل عملاً حل شده است.
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }

    private function executeHandler($handler) {
        list($controllerName, $method) = explode('@', $handler);

        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $method)) {
                $controller->$method();
            } else {
                die("Method $method not found in $controllerName");
            }
        } else {
            die("Controller $controllerName not found");
        }
    }
}
