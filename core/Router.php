
<?php

class Router
{
    private $routes = [];
    private $db;

    // Constructor
    public function __construct($db)
    {
        $this->db = $db;
    }

    // Register GET route
    public function get($route, $controller, $method)
    {
        $this->routes[$route] = [
            'controller' => $controller,
            'method' => $method
        ];
    }

    // Register POST route
    public function post($route, $controller, $method)
    {
        $this->routes[$route] = [
            'controller' => $controller,
            'method' => $method
        ];
    }

    // Dispatch request
    public function dispatch($route)
    {
        // Remove "/" at the beginning and end
        $route = trim($route, '/');

        foreach ($this->routes as $routePattern => $target) {

            // Convert {id} into a dynamic parameter
            $pattern = preg_quote($routePattern, '#');

            $pattern = preg_replace(
                '/\\\\\{[a-zA-Z_][a-zA-Z0-9_]*\\\\\}/',
                '([^/]+)',
                $pattern
            );

            // Check whether URL matches the route
            if (preg_match('#^' . $pattern . '$#', $route, $matches)) {

                // Remove full matched URL
                array_shift($matches);

                $controllerName = $target['controller'];
                $methodName = $target['method'];

                // Get controller file path
                $controllerFile = dirname(__DIR__)
                    . '/app/controllers/'
                    . $controllerName
                    . '.php';

                // Check controller file
                if (!file_exists($controllerFile)) {
                    http_response_code(500);
                    die("Controller file not found: " . $controllerFile);
                }

                // Load controller file
                require_once $controllerFile;

                // Check controller class
                if (!class_exists($controllerName)) {
                    http_response_code(500);
                    die("Controller class not found: " . $controllerName);
                }

                // Create controller object
                $controller = new $controllerName($this->db);

                // Check controller method
                if (!method_exists($controller, $methodName)) {
                    http_response_code(500);
                    die("Controller method not found: " . $methodName);
                }

                // Call controller method and pass URL parameters
                call_user_func_array(
                    [$controller, $methodName],
                    $matches
                );

                return;
            }
        }

        // Route not found
        http_response_code(404);
        echo "404 - Page Not Found!";
    }
}
