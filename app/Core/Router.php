
<?php

class Router
{
    private $routes = [];

    public function get($path, $handler)
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler)
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch($method, $uri)
    {
        $path = parse_url($uri, PHP_URL_PATH);

        if (!$path) {
            $path = '/';
        }

        $basePath = defined('BASE_PATH') ? BASE_PATH : '';

        if ($basePath !== '' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }

        $path = '/' . trim($path, '/');

        if ($path === '//') {
            $path = '/';
        }

        $method = strtoupper($method);

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo '404 - Page Not Found';
            return;
        }

        $handler = $this->routes[$method][$path];

        $controller = new $handler[0]();
        $action = $handler[1];

        $controller->$action();
    }
}
