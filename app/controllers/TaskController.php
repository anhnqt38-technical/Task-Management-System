
<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Category.php';

class TaskController
{
    private $task;
    private $category;

    // Constructor
    public function __construct($db)
    {
        $this->task = new Task($db);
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

    // Display all tasks
    public function index()
    {
        $userId = $this->getUserId();

        // Get search keyword
        $keyword = trim($_GET['keyword'] ?? '');

        // Get filter values
        $filters = [
            'status' => $_GET['status'] ?? '',
            'priority' => $_GET['priority'] ?? '',
            'category_id' => $_GET['category_id'] ?? ''
        ];

        // Validate status
        $allowedStatuses = ['pending', 'in_progress', 'completed'];

        if (!in_array($filters['status'], $allowedStatuses, true)) {
            $filters['status'] = '';
        }

        // Validate priority
        $allowedPriorities = ['low', 'medium', 'high'];

        if (!in_array($filters['priority'], $allowedPriorities, true)) {
            $filters['priority'] = '';
        }

        // Validate category ID
        if (
            $filters['category_id'] !== '' &&
            !ctype_digit((string) $filters['category_id'])
        ) {
            $filters['category_id'] = '';
        }

        // Get categories
        $categories = $this->category->getAll($userId);

        // Get filtered tasks
        $tasks = $this->task->getAll($userId, $keyword, $filters);

        // Get success message
        $success = $_SESSION['task_success'] ?? '';
        unset($_SESSION['task_success']);

        // Get error message
        $error = $_SESSION['task_error'] ?? '';
        unset($_SESSION['task_error']);

        require_once __DIR__ . '/../views/tasks/index.php';
    }

    // Display task details
    public function show($id)
    {
        $userId = $this->getUserId();

        $task = $this->task->getById($id, $userId);

        if (!$task) {
            http_response_code(404);
            echo "404 - Task Not Found!";
            return;
        }

        require_once __DIR__ . '/../views/tasks/show.php';
    }

    // Display create task form
    public function create()
    {
        $userId = $this->getUserId();

        // Get categories of current user
        $categories = $this->category->getAll($userId);

        // Get error message if exists
        $error = $_SESSION['task_error'] ?? '';
        unset($_SESSION['task_error']);

        require_once __DIR__ . '/../views/tasks/create.php';
    }

    // Store new task
    public function store()
    {
        $userId = $this->getUserId();

        // Only accept POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=tasks/create');
            exit;
        }

        // Get form data
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $categoryId = !empty($_POST['category_id'])
            ? (int) $_POST['category_id']
            : null;

        $priority = $_POST['priority'] ?? 'medium';
        $dueDate = !empty($_POST['due_date'])
            ? $_POST['due_date']
            : null;

        // Validate title
        if ($title === '') {
            $_SESSION['task_error'] = 'Task title is required.';
            header('Location: index.php?url=tasks/create');
            exit;
        }

        // Validate priority
        $allowedPriorities = ['low', 'medium', 'high'];

        if (!in_array($priority, $allowedPriorities, true)) {
            $_SESSION['task_error'] = 'Invalid task priority.';
            header('Location: index.php?url=tasks/create');
            exit;
        }

        // Check category ownership
        if ($categoryId !== null) {
            $category = $this->category->getById(
                $categoryId,
                $userId
            );

            if (!$category) {
                $_SESSION['task_error'] = 'Invalid category.';
                header('Location: index.php?url=tasks/create');
                exit;
            }
        }

        // Prepare task data
        $data = [
            'user_id' => $userId,
            'category_id' => $categoryId,
            'title' => $title,
            'description' => $description !== ''
                ? $description
                : null,
            'priority' => $priority,
            'status' => 'pending',
            'due_date' => $dueDate
        ];

        // Create task
        $taskId = $this->task->create($data);

        if ($taskId) {
            header('Location: index.php?url=tasks/show/' . $taskId);
            exit;
        }

        $_SESSION['task_error'] = 'Failed to create task.';
        header('Location: index.php?url=tasks/create');
        exit;
    }

    // Display edit task form
    public function edit($id)
    {
        $userId = $this->getUserId();

        // Get task information
        $task = $this->task->getById($id, $userId);

        if (!$task) {
            http_response_code(404);
            echo "404 - Task Not Found!";
            return;
        }

        // Get categories
        $categories = $this->category->getAll($userId);

        // Get error message
        $error = $_SESSION['task_error'] ?? '';
        unset($_SESSION['task_error']);

        require_once __DIR__ . '/../views/tasks/edit.php';
    }


    // Update existing task
    public function update($id)
    {
        $userId = $this->getUserId();

        // Only accept POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=tasks');
            exit;
        }

        // Check task ownership
        $task = $this->task->getById($id, $userId);

        if (!$task) {
            http_response_code(404);
            echo "404 - Task Not Found!";
            return;
        }

        // Get form data
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $categoryId = !empty($_POST['category_id'])
            ? (int) $_POST['category_id']
            : null;

        $priority = $_POST['priority'] ?? 'medium';

        $dueDate = !empty($_POST['due_date'])
            ? $_POST['due_date']
            : null;

        // Validate title
        if ($title === '') {
            $_SESSION['task_error'] = 'Task title is required.';
            header('Location: index.php?url=tasks/edit/' . $id);
            exit;
        }

        // Validate priority
        $allowedPriorities = ['low', 'medium', 'high'];

        if (!in_array($priority, $allowedPriorities, true)) {
            $_SESSION['task_error'] = 'Invalid task priority.';
            header('Location: index.php?url=tasks/edit/' . $id);
            exit;
        }

        // Check category ownership
        if ($categoryId !== null) {
            $category = $this->category->getById($categoryId, $userId);

            if (!$category) {
                $_SESSION['task_error'] = 'Invalid category.';
                header('Location: index.php?url=tasks/edit/' . $id);
                exit;
            }
        }

        // Prepare updated data
        $data = [
            'category_id' => $categoryId,
            'title' => $title,
            'description' => $description !== '' ? $description : null,
            'priority' => $priority,
            'due_date' => $dueDate
        ];

        // Update task
        $result = $this->task->update($id, $userId, $data);

        if ($result) {
            header('Location: index.php?url=tasks/show/' . $id);
            exit;
        }

        $_SESSION['task_error'] = 'Failed to update task.';
        header('Location: index.php?url=tasks/edit/' . $id);
        exit;
    }

    // Delete task
    public function delete($id)
    {
        $userId = $this->getUserId();

        // Only accept POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=tasks');
            exit;
        }

        // Check whether task belongs to current user
        $task = $this->task->getById($id, $userId);

        if (!$task) {
            http_response_code(404);
            echo "404 - Task Not Found!";
            return;
        }

        // Delete task
        $result = $this->task->delete($id, $userId);

        if ($result) {
            $_SESSION['task_success'] = 'Task deleted successfully!';
        } else {
            $_SESSION['task_error'] = 'Failed to delete task.';
        }

        // Redirect to task list
        header('Location: index.php?url=tasks');
        exit;
    }
    // Update task status
    public function updateStatus($id, $status)
    {
        $userId = $this->getUserId();

        return $this->task->updateStatus(
            $id,
            $userId,
            $status
        );
    }
}
