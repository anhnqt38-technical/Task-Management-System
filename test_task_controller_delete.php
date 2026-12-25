
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize controller
    $taskController = new TaskController($db);

    $taskId = 12;

    // Test 1: Other user cannot delete
    $wrongUserId = 2;

    $result = $taskController->delete(
        $taskId,
        $wrongUserId
    );

    if ($result === false) {
        echo "1. OTHER USER CANNOT DELETE: PASS<br>";
    } else {
        throw new Exception("Security test failed!");
    }

    // Test 2: Owner can delete
    $ownerId = 1;

    $result = $taskController->delete(
        $taskId,
        $ownerId
    );

    if ($result) {
        echo "2. OWNER DELETE TASK: PASS<br>";
        echo "Deleted Task ID: " . $taskId . "<br>";
    } else {
        throw new Exception("Delete task failed!");
    }

    echo "<h3>ALL TESTS PASSED!</h3>";

} catch (Throwable $e) {

    echo "ERROR: " . htmlspecialchars($e->getMessage());

}
