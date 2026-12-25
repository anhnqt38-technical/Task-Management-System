
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize TaskController
    $taskController = new TaskController($db);

    // Task information
    $taskId = 12;
    $userId = 1;

    // New task data
    $data = [
        'category_id' => null,
        'title' => 'Updated TaskController Create - Version 2',
        'description' => 'Testing update function again',
        'priority' => 'high',
        'status' => 'completed',
        'due_date' => '2027-01-20'
    ];

    // Update task
    $result = $taskController->update(
        $taskId,
        $userId,
        $data
    );

    if ($result) {

        echo "<h2>TASK UPDATED SUCCESSFULLY!</h2>";

        echo "Task ID: " . $taskId . "<br>";

        echo "New Title: "
            . htmlspecialchars($data['title']) . "<br>";

        echo "New Priority: "
            . htmlspecialchars($data['priority']) . "<br>";

        echo "New Status: "
            . htmlspecialchars($data['status']) . "<br>";

    } else {

        echo "NO TASK UPDATED!";

    }

} catch (Throwable $e) {

    echo "ERROR: "
        . htmlspecialchars($e->getMessage());

}
