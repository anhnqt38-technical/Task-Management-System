<?php

// Import Router
require_once __DIR__ . '/core/Router.php';

// Create Router
$router = new Router();

// Registe route
$router->get(
    'home/index',
    'HomeController',
    'index'
);

// Get URL from users
$url = $_GET['url'] ?? 'home/index';

// Navigation request
$router->dispatch($url);