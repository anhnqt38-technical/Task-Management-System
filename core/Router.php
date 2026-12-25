<?php

class Router
{
    // Save list router
    private $routes = [];

    // Register a GET route
    public function get($route, $controller, $method)
    {
        $this->routes[$route] = [
            'controller' => $controller,
            'method' => $method
        ];
    }

    // Navigation request
    public function dispatch($route)
    {
        // Check router isset
        if (isset($this->routes[$route])) {

            // Get information controller
            $controllerName = $this->routes[$route]['controller'];

            // Get name method
            $methodName = $this->routes[$route]['method'];

            // Import file controller
            require_once __DIR__ . '/../app/controllers/'
                . $controllerName . '.php';

            // Create object controller
            $controller = new $controllerName();

            // Call method
            $controller->$methodName();

        } else {

            // Can't find route
            http_response_code(404);
            echo "404 - Page Not Found!";
        }
    }
}
