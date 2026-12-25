
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Task.php';

try {

    // Connect Database
    $database = new Database();
    $db = $database->connect();

    // Create Task object
    $task = new Task($db);

    // Task data
    $data = [
        'user_id' => 1,
        'category_id' => null,
        'title' => 'Learn PHP OOP',
        'description' => 'Practice MVC and PDO',
        'priority' => 'high',
        'status' => 'pending',
        'due_date' => '2026-12-30'
    ];

    // Create task
    $result = $task->create($data);

    if ($result) {

        echo "Task created successfully!<br>";
        echo "New Task ID: " . htmlspecialchars($result);

    } else {

        echo "Failed to create task!";

    }

} catch (PDOException $e) {

    echo "Database Error: " . htmlspecialchars($e->getMessage());

}
