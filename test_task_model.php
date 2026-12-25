
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Task.php';

try {

    // Ket noi database
    $database = new Database();
    $db = $database->connect();

    $task = new Task($db);

    // User dung de kiem thu
    $userId = 1;

    echo "<h2>TEST TASK MODEL</h2>";

    // =================================
    // TEST 1: CREATE
    // =================================

    $data = [
        'user_id' => $userId,
        'category_id' => null,
        'title' => 'Test Task Model',
        'description' => 'Testing all Task Model functions',
        'priority' => 'medium',
        'status' => 'pending',
        'due_date' => null
    ];

    $taskId = $task->create($data);

    if ($taskId) {
        echo "1. CREATE: PASS<br>";
    } else {
        throw new Exception("CREATE: FAILED");
    }

    // =================================
    // TEST 2: GET ALL
    // =================================

    $tasks = $task->getAll($userId);

    $found = false;

    foreach ($tasks as $item) {
        if ($item['id'] == $taskId) {
            $found = true;
            break;
        }
    }

    if ($found) {
        echo "2. GET ALL: PASS<br>";
    } else {
        throw new Exception("GET ALL: FAILED");
    }

    // =================================
    // TEST 3: GET BY ID
    // =================================

    $result = $task->getById($taskId, $userId);

    if ($result && $result['title'] === 'Test Task Model') {
        echo "3. GET BY ID: PASS<br>";
    } else {
        throw new Exception("GET BY ID: FAILED");
    }

    // =================================
    // TEST 4: UPDATE
    // =================================

    $updateData = [
        'category_id' => null,
        'title' => 'Updated Test Task',
        'description' => 'Task information updated',
        'priority' => 'high',
        'status' => 'in_progress',
        'due_date' => null
    ];

    $result = $task->update(
        $taskId,
        $userId,
        $updateData
    );

    if ($result) {
        echo "4. UPDATE: PASS<br>";
    } else {
        throw new Exception("UPDATE: FAILED");
    }

    // =================================
    // TEST 5: UPDATE STATUS
    // =================================

    $result = $task->updateStatus(
        $taskId,
        $userId,
        'completed'
    );

    if ($result) {
        echo "5. UPDATE STATUS: PASS<br>";
    } else {
        throw new Exception("UPDATE STATUS: FAILED");
    }

    // =================================
    // TEST 6: DELETE
    // =================================

    $result = $task->delete($taskId, $userId);

    if ($result) {
        echo "6. DELETE: PASS<br>";
    } else {
        throw new Exception("DELETE: FAILED");
    }

    echo "<h3>ALL TESTS PASSED!</h3>";

} catch (Throwable $e) {

    echo "<p style='color:red'>";
    echo "TEST FAILED: "
        . htmlspecialchars($e->getMessage());
    echo "</p>";

}
