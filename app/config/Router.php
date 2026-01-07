<?php

namespace App\Config;

class Router
{
    private $routes = [];
    private $currentRoute = null;

    public function add($method, $path, $controller, $action)
    {
        $path = trim($path, '/');
        $this->routes[$method][$path] = ['controller' => $controller, 'action' => $action];
    }

    public function get($path, $controller, $action)
    {
        $this->add('GET', $path, $controller, $action);
    }

    public function post($path, $controller, $action)
    {
        $this->add('POST', $path, $controller, $action);
    }

    public function put($path, $controller, $action)
    {
        $this->add('PUT', $path, $controller, $action);
    }

    public function delete($path, $controller, $action)
    {
        $this->add('DELETE', $path, $controller, $action);
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = isset($_GET['route']) ? trim($_GET['route'], '/') : '';

        if (isset($this->routes[$method][$path])) {
            $route = $this->routes[$method][$path];
            return $this->executeRoute($route);
        }

        // Handle dynamic routes
        foreach ($this->routes[$method] ?? [] as $routePath => $route) {
            if ($this->matchRoute($routePath, $path, $params)) {
                $_GET = array_merge($_GET, $params);
                return $this->executeRoute($route);
            }
        }

        http_response_code(404);
        return $this->render404();
    }

    private function matchRoute($pattern, $path, &$params)
    {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $path, $matches)) {
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return true;
        }

        return false;
    }

    private function executeRoute($route)
    {
        $controllerName = 'App\Controllers\\' . $route['controller'];
        $action = $route['action'];

        if (!class_exists($controllerName)) {
            return "Controller not found: $controllerName";
        }

        $controller = new $controllerName();
        if (!method_exists($controller, $action)) {
            return "Action not found: $action";
        }

        return $controller->$action();
    }

    private function render404()
    {
        return "404 - Page Not Found";
    }
}
