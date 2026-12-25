
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {
    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize controller
    $controller = new TaskController($db);

    // Test user
    $userId = 1;

    // Get existing tasks
    $tasks = $controller->index($userId);

    if (empty($tasks)) {
        die("No task found for testing!");
    }

    // Select first task
    $taskId = $tasks[0]['id'];

    echo "<h2>TEST UPDATE TASK STATUS</h2>";

    // Test 1: Pending
    $test1 = $controller->updateStatus(
        $taskId,
        $userId,
        'pending'
    );

    echo "1. UPDATE TO PENDING: "
        . ($test1 ? "PASS" : "FAIL") . "<br>";

    // Test 2: In progress
    $test2 = $controller->updateStatus(
        $taskId,
        $userId,
        'in_progress'
    );

    echo "2. UPDATE TO IN_PROGRESS: "
        . ($test2 ? "PASS" : "FAIL") . "<br>";

    // Test 3: Completed
    $test3 = $controller->updateStatus(
        $taskId,
        $userId,
        'completed'
    );

    echo "3. UPDATE TO COMPLETED: "
        . ($test3 ? "PASS" : "FAIL") . "<br>";

    // Test 4: Invalid status
    $test4 = $controller->updateStatus(
        $taskId,
        $userId,
        'invalid_status'
    );

    echo "4. INVALID STATUS: "
        . (!$test4 ? "PASS" : "FAIL") . "<br>";

    // Test 5: Other user cannot update
    $test5 = $controller->updateStatus(
        $taskId,
        9999,
        'pending'
    );

    echo "5. OTHER USER CANNOT UPDATE: "
        . (!$test5 ? "PASS" : "FAIL") . "<br>";

    if ($test1 && $test2 && $test3 && !$test4 && !$test5) {
        echo "<h3>ALL TESTS PASSED!</h3>";
    } else {
        echo "<h3>SOME TESTS FAILED!</h3>";
    }

} catch (PDOException $e) {
    echo "Database Error: "
        . htmlspecialchars($e->getMessage());
}
