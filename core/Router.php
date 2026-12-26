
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

            // Check whether the URL matches the route
            if (preg_match('#^' . $pattern . '$#', $route, $matches)) {

                // Remove the full matched URL
                array_shift($matches);

                $controllerName = $target['controller'];
                $methodName = $target['method'];

                // Load controller file
                require_once __DIR__ . '/../app/controllers/'
                    . $controllerName . '.php';

                // Create controller with database connection
                $controller = new $controllerName($this->db);

                // Call method and pass URL parameters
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
