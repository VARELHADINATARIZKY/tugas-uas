<?php
class App {
    protected $controller = 'DashboardController'; // default controller
    protected $method = 'index'; // default method
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Controller
        if(file_exists(__DIR__ . '/../Controllers/' . ucfirst($url[0]) . 'Controller.php')){
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }
        require_once __DIR__ . '/../Controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Method
        if(isset($url[1])){
            if(method_exists($this->controller, $url[1])){
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Params
        $this->params = $url ? array_values($url) : [];

        // Jalankan controller + method + params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    // Parse URL
    public function parseUrl() {
        if(isset($_GET['url'])){
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
