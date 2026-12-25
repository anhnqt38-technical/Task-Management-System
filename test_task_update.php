
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Task.php';

try {

    // Connect Database
    $database = new Database();
    $db = $database->connect();

    // Create Task object
    $task = new Task($db);

    // Task information
    $taskId = 10;

    // Use the same user ID that created task ID 10
    $userId = 1;

    // New task data
    $data = [
        'category_id' => null,
        'title' => 'Complete PHP MVC',
        'description' => 'Practice Task Management System',
        'priority' => 'medium',
        'status' => 'in_progress',
        'due_date' => '2026-12-30'
    ];

    // Update task
    $result = $task->update($taskId, $userId, $data);

    if ($result) {

        echo "Task updated successfully!";

    } else {

        echo "No task updated!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
