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

        // Get success message
        $success = $_SESSION['category_success'] ?? '';
        unset($_SESSION['category_success']);

        // Get error message
        $error = $_SESSION['category_error'] ?? '';
        unset($_SESSION['category_error']);

        // Load category view
        require_once __DIR__ . '/../views/categories/index.php';
    }

    // Display create category form
    public function create()
    {
        $this->getUserId();

        $error = $_SESSION['category_error'] ?? '';
        unset($_SESSION['category_error']);

        require_once __DIR__ . '/../views/categories/create.php';
    }

    // Display edit category form
    public function edit($id)
    {
        $userId = $this->getUserId();

        // Get category by ID
        $category = $this->category->getById($id, $userId);

        // Check category
        if (!$category) {
            $_SESSION['category_error'] = 'Category not found!';
            header('Location: index.php?url=categories');
            exit;
        }

        // Load edit view
        require_once __DIR__ . '/../views/categories/edit.php';
    }

    // Store new category
    public function store()
    {
        $userId = $this->getUserId();

        // Only accept POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=categories');
            exit;
        }

        // Get category name
        $name = trim($_POST['name'] ?? '');

        // Validate category name
        if ($name === '') {
            $_SESSION['category_error'] = 'Category name is required!';

            header('Location: index.php?url=categories/create');
            exit;
        }

        // Prepare category data
        $data = [
            'user_id' => $userId,
            'name' => $name
        ];

        // Create category
        $result = $this->category->create($data);

        if ($result) {
            $_SESSION['category_success'] = 'Category created successfully!';
            header('Location: index.php?url=categories');
            exit;
        }

        $_SESSION['category_error'] = 'Failed to create category!';
        header('Location: index.php?url=categories/create');
        exit;
    }

    // Update category
    public function update($id)
    {
        $userId = $this->getUserId();

        // Only accept POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=categories');
            exit;
        }

        // Get category name
        $name = trim($_POST['name'] ?? '');

        // Validate category name
        if ($name === '') {
            $_SESSION['category_error'] = 'Category name is required!';

            header("Location: index.php?url=categories/edit/$id");
            exit;
        }

        // Update category
        $result = $this->category->update($id, $userId, $name);

        if ($result) {
            $_SESSION['category_success'] = 'Category updated successfully!';
        } else {
            $_SESSION['category_error'] = 'Failed to update category!';
        }

        header('Location: index.php?url=categories');
        exit;
    }

    // Delete category
    public function delete($id)
    {
        $userId = $this->getUserId();

        // Only accept POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=categories');
            exit;
        }

        // Delete category
        $result = $this->category->delete($id, $userId);

        if ($result) {
            $_SESSION['category_success'] = 'Category deleted successfully!';
        } else {
            $_SESSION['category_error'] = 'Failed to delete category!';
        }

        header('Location: index.php?url=categories');
        exit;
    }
}