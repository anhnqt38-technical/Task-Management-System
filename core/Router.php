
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
        if (isset($this->routes[$route])) {

            $controllerName = $this->routes[$route]['controller'];
            $methodName = $this->routes[$route]['method'];

            require_once __DIR__ . '/../app/controllers/'
                . $controllerName . '.php';

            // Create controller
            $controller = new $controllerName($this->db);

            // Call controller method
            $controller->$methodName();

        } else {

            http_response_code(404);
            echo "404 - Page Not Found!";
        }
    }
}
