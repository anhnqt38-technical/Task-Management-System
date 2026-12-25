
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Task.php';

try {

    $database = new Database();
    $db = $database->connect();

    $task = new Task($db);

    // Thong tin task can kiem tra
    $taskId = 2;
    $userId = 1;

    // Trang thai moi
    $newStatus = 'completed';

    $result = $task->updateStatus(
        $taskId,
        $userId,
        $newStatus
    );

    if ($result) {
        echo "Task status updated successfully!";
    } else {
        echo "No task status updated!";
    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
