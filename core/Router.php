<?php

class Router {
    private $routes = [];

    public function add($method, $uri, $action, $middleware = null) {
        $this->routes[] = compact('method', 'uri', 'action', 'middleware');
    }

    public function dispatch($requestUri, $requestMethod) {
        foreach ($this->routes as $route) {
            if ($route['method'] == $requestMethod && preg_match("#^{$route['uri']}$#", $requestUri, $params)) {

                if ($route['middleware']) {
                    (new $route['middleware'])();
                }

                array_shift($params);
                [$controller, $method] = explode('@', $route['action']);

                return (new $controller)->$method(...$params);
            }
        }

        Response::json(false, null, "Not Found", 404);
    }
}