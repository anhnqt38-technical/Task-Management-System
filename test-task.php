
<?php

// Import Database class
require_once __DIR__ . '/config/Database.php';

// Import Task Model
require_once __DIR__ . '/app/models/Task.php';

try {

    // Create Database object
    $database = new Database();

    // Connect Database
    $db = $database->connect();

    // Create Task object
    $task = new Task($db);

    // User ID for testing
    $userId = 1;

    // Get all tasks
    $tasks = $task->getAll($userId);

    // Display result
    echo "<h2>Task List</h2>";

    if (count($tasks) > 0) {

        foreach ($tasks as $item) {

            echo "<p>";
            echo "ID: " . htmlspecialchars($item['id']) . "<br>";
            echo "Title: " . htmlspecialchars($item['title']) . "<br>";
            echo "Priority: " . htmlspecialchars($item['priority']) . "<br>";
            echo "Status: " . htmlspecialchars($item['status']) . "<br>";
            echo "Category: " . htmlspecialchars($item['category_name'] ?? 'No category');
            echo "</p>";

            echo "<hr>";
        }

    } else {

        echo "No tasks found!";

    }

} catch (PDOException $e) {

    echo "Database Error: " . $e->getMessage();

}
