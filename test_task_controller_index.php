
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize TaskController
    $taskController = new TaskController($db);

    // Test user ID
    $userId = 1;

    // Get all tasks
    $tasks = $taskController->index($userId);

    echo "<h2>LIST OF TASKS</h2>";

    if (!empty($tasks)) {

        foreach ($tasks as $task) {

            echo "<hr>";

            echo "Task ID: "
                . htmlspecialchars((string)$task['id']) . "<br>";

            echo "Title: "
                . htmlspecialchars($task['title']) . "<br>";

            echo "Priority: "
                . htmlspecialchars($task['priority']) . "<br>";

            echo "Status: "
                . htmlspecialchars($task['status']) . "<br>";

            echo "Category: "
                . htmlspecialchars($task['category_name'] ?? 'No category')
                . "<br>";
        }

        echo "<h3>GET TASKS SUCCESSFULLY!</h3>";

    } else {

        echo "No tasks found for this user.";

    }

} catch (Throwable $e) {

    echo "ERROR: "
        . htmlspecialchars($e->getMessage());

}
