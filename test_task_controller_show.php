
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize TaskController
    $taskController = new TaskController($db);

    // Test data
    $taskId = 2;
    $userId = 1;

    // Get task details
    $task = $taskController->show($taskId, $userId);

    echo "<h2>TASK DETAIL</h2>";

    if ($task) {

        echo "Task ID: "
            . htmlspecialchars((string)$task['id']) . "<br>";

        echo "Title: "
            . htmlspecialchars($task['title']) . "<br>";

        echo "Description: "
            . htmlspecialchars($task['description'] ?? '') . "<br>";

        echo "Priority: "
            . htmlspecialchars($task['priority']) . "<br>";

        echo "Status: "
            . htmlspecialchars($task['status']) . "<br>";

        echo "Category: "
            . htmlspecialchars($task['category_name'] ?? 'No category')
            . "<br>";

        echo "Due Date: "
            . htmlspecialchars($task['due_date'] ?? 'No due date')
            . "<br>";

        echo "<h3>GET TASK DETAIL SUCCESSFULLY!</h3>";

    } else {

        echo "TASK NOT FOUND!";

    }

} catch (Throwable $e) {

    echo "ERROR: "
        . htmlspecialchars($e->getMessage());

}
