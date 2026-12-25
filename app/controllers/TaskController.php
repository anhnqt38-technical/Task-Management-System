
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


    // Get all tasks of a user
    public function index($userId)
    {
        return $this->task->getAll($userId);
    }

    // Get task details
    public function show($id, $userId)
    {
        return $this->task->getById($id, $userId);
    }

    // Create new task
    public function create($data)
    {
        return $this->task->create($data);
    }

    // Update existing task
    public function update($id, $userId, $data)
    {
        return $this->task->update($id, $userId, $data);
    }

    // Delete task
    public function delete($id, $userId)
    {
        return $this->task->delete($id, $userId);
    }
        // Update task status
    public function updateStatus($id, $userId, $status)
    {
        return $this->task->updateStatus($id, $userId, $status);
    }
}
