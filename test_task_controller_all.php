
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {
    // 1. Connect database
    $database = new Database();
    $db = $database->connect();

    // 2. Initialize controller
    $controller = new TaskController($db);

    // Test user
    $userId = 1;

    echo "<h2>TEST TASK CONTROLLER - ALL FUNCTIONS</h2>";

    // =====================================
    // TEST 1: CREATE
    // =====================================

    $data = [
        'user_id' => $userId,
        'category_id' => null,
        'title' => 'Test Task Controller All',
        'description' => 'Testing all controller functions',
        'priority' => 'medium',
        'status' => 'pending',
        'due_date' => '2027-01-30'
    ];

    $taskId = $controller->create($data);

    echo "1. CREATE: "
        . ($taskId ? "PASS" : "FAIL") . "<br>";

    if (!$taskId) {
        die("Cannot continue because CREATE failed!");
    }

    // =====================================
    // TEST 2: INDEX
    // =====================================

    $tasks = $controller->index($userId);

    $testIndex = false;

    foreach ($tasks as $task) {
        if ($task['id'] == $taskId) {
            $testIndex = true;
            break;
        }
    }

    echo "2. INDEX: "
        . ($testIndex ? "PASS" : "FAIL") . "<br>";

    // =====================================
    // TEST 3: SHOW
    // =====================================

    $task = $controller->show($taskId, $userId);

    $testShow = $task
        && $task['id'] == $taskId;

    echo "3. SHOW: "
        . ($testShow ? "PASS" : "FAIL") . "<br>";

    // =====================================
    // TEST 4: UPDATE
    // =====================================

    $updateData = [
        'category_id' => null,
        'title' => 'Updated Test Task Controller',
        'description' => 'Updated successfully',
        'priority' => 'high',
        'status' => 'in_progress',
        'due_date' => '2027-02-15'
    ];

    $controller->update($taskId, $userId, $updateData);

    $updatedTask = $controller->show($taskId, $userId);

    $testUpdate = $updatedTask
        && $updatedTask['title'] === 'Updated Test Task Controller'
        && $updatedTask['priority'] === 'high';

    echo "4. UPDATE: "
        . ($testUpdate ? "PASS" : "FAIL") . "<br>";

    // =====================================
    // TEST 5: UPDATE STATUS
    // =====================================

    $controller->updateStatus(
        $taskId,
        $userId,
        'completed'
    );

    $statusTask = $controller->show($taskId, $userId);

    $testStatus = $statusTask
        && $statusTask['status'] === 'completed';

    echo "5. UPDATE STATUS: "
        . ($testStatus ? "PASS" : "FAIL") . "<br>";

    // =====================================
    // TEST 6: SECURITY
    // =====================================

    $otherUserTask = $controller->show($taskId, 9999);

    $testSecurity = $otherUserTask === false;

    echo "6. OTHER USER CANNOT VIEW: "
        . ($testSecurity ? "PASS" : "FAIL") . "<br>";

    // =====================================
    // TEST 7: DELETE
    // =====================================

    $deleteResult = $controller->delete($taskId, $userId);

    $deletedTask = $controller->show($taskId, $userId);

    $testDelete = $deleteResult
        && $deletedTask === false;

    echo "7. DELETE: "
        . ($testDelete ? "PASS" : "FAIL") . "<br>";

    // =====================================
    // FINAL RESULT
    // =====================================

    $results = [
        $taskId !== false,
        $testIndex,
        $testShow,
        $testUpdate,
        $testStatus,
        $testSecurity,
        $testDelete
    ];

    $passed = count(array_filter($results));
    $total = count($results);

    echo "<h3>RESULT: $passed/$total TESTS PASSED</h3>";

    if ($passed === $total) {
        echo "<h2>ALL TESTS PASSED!</h2>";
    } else {
        echo "<h2>SOME TESTS FAILED!</h2>";
    }

} catch (PDOException $e) {
    echo "Database Error: "
        . htmlspecialchars($e->getMessage());
}
