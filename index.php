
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

$router->get(
    'tasks/show/{id}',
    'TaskController',
    'show'
);

$router->get(
    'auth/login',
    'AuthController',
    'showLogin'
);

$router->get(
    'auth/login-submit',
    'AuthController',
    'loginProcess'
);

$router->get(
    'auth/logout',
    'AuthController',
    'logoutProcess'
);

$router->get(
    'tasks/create',
    'TaskController',
    'create'
);

$router->get(
    'tasks/store',
    'TaskController',
    'store'
);

// Edit task
$router->get(
    'tasks/edit/{id}',
    'TaskController',
    'edit'
);

// Update task
$router->get(
    'tasks/update/{id}',
    'TaskController',
    'update'
);

// Delete task
$router->get(
    'tasks/delete/{id}',
    'TaskController',
    'delete'
);

// Category list
$router->get(
    'categories',
    'CategoryController',
    'index'
);

// Create category
$router->get(
    'categories/create',
    'CategoryController',
    'create'
);

// Store category
$router->post(
    'categories/store',
    'CategoryController',
    'store'
);

// Edit category
$router->get(
    'categories/edit/{id}',
    'CategoryController',
    'edit'
);

// Update category
$router->post(
    'categories/update/{id}',
    'CategoryController',
    'update'
);

// Delete category
$router->post(
    'categories/delete/{id}',
    'CategoryController',
    'delete'
);

// Get URL
$url = $_GET['url'] ?? 'home/index';

// Dispatch request
$router->dispatch($url);
