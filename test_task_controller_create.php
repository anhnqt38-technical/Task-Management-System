
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize TaskController
    $taskController = new TaskController($db);

    // Prepare task data
    $data = [
        'user_id' => 1,
        'category_id' => null,
        'title' => 'Test TaskController Create',
        'description' => 'Testing create task function',
        'priority' => 'high',
        'status' => 'pending',
        'due_date' => '2027-01-10'
    ];

    // Create task
    $taskId = $taskController->create($data);

    if ($taskId) {

        echo "<h2>TASK CREATED SUCCESSFULLY!</h2>";

        echo "New Task ID: "
            . htmlspecialchars((string)$taskId) . "<br>";

        echo "Title: "
            . htmlspecialchars($data['title']) . "<br>";

        echo "Priority: "
            . htmlspecialchars($data['priority']) . "<br>";

        echo "Status: "
            . htmlspecialchars($data['status']) . "<br>";

    } else {

        echo "TASK CREATION FAILED!";

    }

} catch (Throwable $e) {

    echo "ERROR: "
        . htmlspecialchars($e->getMessage());

}

