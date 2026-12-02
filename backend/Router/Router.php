<?php

class Router
{
    private array $routes = [];

    public function get(string $path, object $controller, string $action): void
    {
        $this->addRoute('GET', $path, $controller, $action);
    }

    public function post(string $path, object $controller, string $action): void
    {
        $this->addRoute('POST', $path, $controller, $action);
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $path = '/' . trim($path, '/');
        $pathExists = false;

        foreach ($this->routes as $route) {
            if ($route['path'] === $path) {
                $pathExists = true;

                if ($route['method'] === $method) {
                    $controller = $route['controller'];
                    $action = $route['action'];
                    $controller->$action();
                    return;
                }
            }
        }

        $status = $pathExists ? 405 : 404;
        $message = $pathExists ? 'Méthode non autorisée' : 'Route introuvable';

        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    }

    private function addRoute(string $method, string $path, object $controller, string $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => '/' . trim($path, '/'),
            'controller' => $controller,
            'action' => $action,
        ];
    }
}
