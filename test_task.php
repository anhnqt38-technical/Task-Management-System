
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Task.php';

try {

    $database = new Database();
    $db = $database->connect();

    $task = new Task($db);

    // Test data
    $taskId = 1;
    $userId = 1;

    // Get task by ID
    $result = $task->getById($taskId, $userId);

    echo "<h2>Task Detail</h2>";

    if ($result) {

        echo "ID: " . htmlspecialchars($result['id']) . "<br>";
        echo "Title: " . htmlspecialchars($result['title']) . "<br>";
        echo "Description: " . htmlspecialchars($result['description'] ?? '') . "<br>";
        echo "Priority: " . htmlspecialchars($result['priority']) . "<br>";
        echo "Status: " . htmlspecialchars($result['status']) . "<br>";
        echo "Category: " . htmlspecialchars($result['category_name'] ?? 'No category') . "<br>";

    } else {

        echo "Task not found!";

    }

} catch (PDOException $e) {

    echo "Database Error: " . $e->getMessage();

}
