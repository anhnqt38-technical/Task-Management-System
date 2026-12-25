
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
    $userId = 1;

    // Delete task
    $result = $task->delete($taskId, $userId);

    if ($result) {

        echo "Task deleted successfully!";

    } else {

        echo "No task deleted!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
