
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize User Model
    $user = new User($db);

    echo "<h2>TEST USER MODEL</h2>";

    // Test data
    $email = 'test_model_' . uniqid() . '@gmail.com';

    $data = [
        'full_name' => 'Test User Model',
        'email' => $email,
        'password' => '12345678',
        'role' => 'user',
        'status' => 1
    ];

    // =================================
    // TEST 1: CREATE
    // =================================

    $userId = $user->create($data);

    if ($userId) {
        echo "1. CREATE: PASS<br>";
    } else {
        throw new Exception("CREATE: FAILED");
    }

    // =================================
    // TEST 2: GET ALL
    // =================================

    $users = $user->getAll();

    $found = false;

    foreach ($users as $item) {

        if ($item['id'] == $userId) {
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

    $result = $user->getById($userId);

    if (
        $result &&
        $result['email'] === $email
    ) {
        echo "3. GET BY ID: PASS<br>";
    } else {
        throw new Exception("GET BY ID: FAILED");
    }

    // =================================
    // TEST 4: GET BY EMAIL
    // =================================

    $result = $user->getByEmail($email);

    if (
        $result &&
        $result['id'] == $userId
    ) {
        echo "4. GET BY EMAIL: PASS<br>";
    } else {
        throw new Exception("GET BY EMAIL: FAILED");
    }

    // =================================
    // TEST 5: UPDATE
    // =================================

    $newName = 'Updated Test User Model';

    $updateData = [
        'full_name' => $newName,
        'email' => $email,
        'role' => 'user',
        'status' => 1
    ];

    $result = $user->update($userId, $updateData);

    if (!$result) {
        throw new Exception("UPDATE: FAILED");
    }

    // Verify updated data
    $updatedUser = $user->getById($userId);

    if (
        $updatedUser &&
        $updatedUser['full_name'] === $newName
    ) {
        echo "5. UPDATE: PASS<br>";
    } else {
        throw new Exception("UPDATE VERIFICATION: FAILED");
    }

    // =================================
    // TEST 6: DELETE
    // =================================

    $result = $user->delete($userId);

    if (!$result) {
        throw new Exception("DELETE: FAILED");
    }

    // Verify deleted user
    $deletedUser = $user->getById($userId);

    if ($deletedUser === false) {
        echo "6. DELETE: PASS<br>";
    } else {
        throw new Exception("DELETE VERIFICATION: FAILED");
    }

    // =================================
    // FINAL RESULT
    // =================================

    echo "<h3>ALL TESTS PASSED!</h3>";

} catch (Throwable $e) {

    echo "<p style='color:red'>";
    echo "TEST FAILED: "
        . htmlspecialchars($e->getMessage());
    echo "</p>";

}
