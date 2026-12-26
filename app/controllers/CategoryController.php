<?php

require_once __DIR__ . '/../models/Category.php';

class CategoryController
{
    private $category;

    // Constructor
    public function __construct($db)
    {
        $this->category = new Category($db);
    }
    // Get current user ID
    private function getUserId()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user']['id'])) {
            header('Location: index.php?url=auth/login');
            exit;
        }

        return (int) $_SESSION['user']['id'];
    }

    // Display all categories
    public function index()
    {
        $userId = $this->getUserId();

        // Get all categories of current user
        $categories = $this->category->getAll($userId);

        // Load category view
        require_once __DIR__ . '/../views/categories/index.php';
    }
}