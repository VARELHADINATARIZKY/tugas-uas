<?php

class Router
{
    private $routes = [];

    public function get($path, $action)
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post($path, $action)
    {
        $this->routes['POST'][$path] = $action;
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo "404 Not Found";
            exit;
        }

        $action = $this->routes[$method][$path];

        if (is_callable($action)) {
            call_user_func($action);
            return;
        }

        [$controller, $method] = explode('@', $action);
        (new $controller)->$method();
    }
}