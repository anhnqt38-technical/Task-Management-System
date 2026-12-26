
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

        $tasks = $this->task->getAll($userId);

        require_once __DIR__ . '/../views/tasks/index.php';
    }

    // Display task details
// Display task details
public function show($id)
{
    // Get current user ID
    $userId = $this->getUserId();

    // Get task details
    $task = $this->task->getById($id, $userId);

    // Check whether task exists
    if (!$task) {
        http_response_code(404);
        echo "404 - Task Not Found!";
        return;
    }

    // Display task detail page
    require_once __DIR__ . '/../views/tasks/show.php';
}

    // Create new task
    public function create($data)
    {
        $userId = $this->getUserId();

        $data['user_id'] = $userId;

        return $this->task->create($data);
    }

    // Update task
    public function update($id, $data)
    {
        $userId = $this->getUserId();

        return $this->task->update($id, $userId, $data);
    }

    // Delete task
    public function delete($id)
    {
        $userId = $this->getUserId();

        return $this->task->delete($id, $userId);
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
