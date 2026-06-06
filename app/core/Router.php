<?php

class Router {
    protected static $routes = [
        'GET' => [],
        'POST' => []
    ];

    public static $routesName = [];

    private static $lastAddedRoute;

    public static function get($path, $handler) {
        $formattedPath = self::formatRoute($path);
        self::$routes['GET'][$formattedPath] = $handler;
        self::$lastAddedRoute = $formattedPath;
        return new static;
    }

    public static function post($path, $handler) {
        $formattedPath = self::formatRoute($path);
        self::$routes['POST'][$formattedPath] = $handler;
        self::$lastAddedRoute = $formattedPath;
        return new static;
    }

    protected static function formatRoute($route) {
        return '/' . trim($route, '/');
    }

    public static function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $cleanedRequest = self::formatRoute($requestUri);

        if(self::match($method, $cleanedRequest)) {
            $handler = self::match($method, $cleanedRequest);
            list($controller, $action) = explode('@', $handler['handler']);
            $params = $handler['params'];
            self::callAction($controller, $action, $params);
        } else {
            http_response_code(404);
            self::render404();
        }
    }

    public static function render404() {
        render('errors/404');
    }

    public static function match($method, $requestUri) {
        foreach (self::$routes[$method] as $route => $handler) {
            $pattern = preg_replace('#\{[a-zA-Z0-9_]+}#', '([a-zA-Z0-9_]+)', $route);
            if(preg_match('#^' . $pattern . '$#', $requestUri, $matches)){
                array_shift($matches);
                return [
                    'handler'=> $handler,
                    'params' => $matches
                ];
            };
        }
        return false;
    }

    protected static function callAction($controller, $action, $params = []) {
        require_once base_path('/app/controllers/'). '/' . $controller . '.php';
        $controllerInstance = new $controller();
        call_user_func_array([$controllerInstance, $action], $params);
    }

    /**
     * @throws Exception
     */
    public static function name($name) {
        if (self::$lastAddedRoute !== null) {
            self::$routesName[$name] = self::$lastAddedRoute;
            self::$lastAddedRoute = null;
        } else {
            throw new Exception("No Route Exists to naming");
        }
        return new static;
    }

    /**
     * @throws Exception
     */
    public static function route($name, $params = []) {
        if (array_key_exists($name, self::$routesName)) {
            $route = self::$routesName[$name];

            foreach ($params as $param => $value) {
                $route = str_replace('{' . $param . '}', $value, $route);
            }

            return $route;
        }
        throw new Exception("Route '{$name}' does not exist");
    }
}