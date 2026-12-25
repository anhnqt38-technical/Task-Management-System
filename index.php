
<?php

session_start();

// Import Database and Router
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/core/Router.php';

// Connect Database
$database = new Database();
$db = $database->connect();

// Create Router
$router = new Router($db);

// Register routes
$router->get(
    'home/index',
    'HomeController',
    'index'
);

$router->get(
    'tasks',
    'TaskController',
    'index'
);

// Get URL
$url = $_GET['url'] ?? 'home/index';

// Dispatch request
$router->dispatch($url);
