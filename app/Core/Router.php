<?php

declare(strict_types=1);

namespace App\Core;

use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

class Router
{
    private array $routes = [];

    public function get($uri, $handler, array $middleware = []): void
    {
        $this->routes['GET'][$uri] = [
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    public function post($uri, $handler, array $middleware = []): void
    {
        $this->routes['POST'][$uri] = [
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    public function dispatch($method, $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);

        $basePath = '/iran/public';

        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        $uri = '/' . trim($uri, '/');

        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $routeUri => $routeData) {

                $pattern = preg_replace(
                    '/\{[a-zA-Z]+\}/',
                    '([^/]+)',
                    $routeUri
                );

                $pattern = '#^' . $pattern . '$#';

                if (preg_match($pattern, $uri, $matches)) {

                    array_shift($matches);

                    // اجرای Middlewareها
                    foreach ($routeData['middleware'] as $middleware) {

                        if ($middleware === 'auth') {
                            if (!AuthMiddleware::handle()) {
                                header('Location: ' . BASE_URL . '/login');
                                exit;
                            }
                        }

                        if (is_array($middleware) && isset($middleware['role'])) {
                            if (!RoleMiddleware::handle($middleware['role'])) {
                                http_response_code(403);
                                exit('شما اجازه دسترسی به این صفحه را ندارید.');
                            }
                        }
                    }

                    $this->executeHandler(
                        $routeData['handler'],
                        $matches
                    );

                    return;
                }
            }
        }

        http_response_code(404);
        echo "404 - Page Not Found";
    }

    private function executeHandler($handler, $params = []): void
    {
        list($controllerName, $method) = explode('@', $handler);

        if (class_exists($controllerName)) {

            $controller = new $controllerName();

            if (method_exists($controller, $method)) {

                call_user_func_array([$controller, $method], $params);

            } else {
                die("Method $method not found in $controllerName");
            }

        } else {
            die("Controller $controllerName not found");
        }
    }
}
