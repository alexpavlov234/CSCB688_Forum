<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $requestUri = parse_url($requestUri, PHP_URL_PATH);

        // Използваме същата логика като в index.php за намиране на папката
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $scriptDir = str_replace('/index.php', '', $scriptName);

        // Ако URL-ът започва с папката на проекта, я махаме, за да получим чистия път
        if ($scriptDir !== '' && strpos($requestUri, $scriptDir) === 0) {
            $path = substr($requestUri, strlen($scriptDir));
        } else {
            $path = $requestUri;
        }

        // Уверяваме се, че пътят е валиден
        if ($path === '' || $path === false) {
            $path = '/';
        }

        // Махаме trailing slash ако има (освен ако не е само /)
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = rtrim($path, '/');
        }

        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            echo "404 Not Found<br>";
            echo "Търсен път: " . htmlspecialchars($path);
            return;
        }

        if (is_array($callback)) {
            $controller = new $callback[0]();
            $action = $callback[1];
            call_user_func([$controller, $action]);
        }
    }
}