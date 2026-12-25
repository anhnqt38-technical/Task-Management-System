
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Category.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    $category = new Category($db);

    // User ID for testing
    $userId = 1;

    echo "<h2>TEST CATEGORY MODEL</h2>";

    // =================================
    // TEST 1: CREATE
    // =================================

    $data = [
        'user_id' => $userId,
        'name' => 'Test Category Model'
    ];

    $categoryId = $category->create($data);

    if ($categoryId) {

        echo "1. CREATE: PASS<br>";

    } else {

        throw new Exception("CREATE: FAILED");

    }

    // =================================
    // TEST 2: GET ALL
    // =================================

    $categories = $category->getAll($userId);

    $found = false;

    foreach ($categories as $item) {

        if ($item['id'] == $categoryId) {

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

    $result = $category->getById(
        $categoryId,
        $userId
    );

    if (
        $result &&
        $result['name'] === 'Test Category Model'
    ) {

        echo "3. GET BY ID: PASS<br>";

    } else {

        throw new Exception("GET BY ID: FAILED");

    }

    // =================================
    // TEST 4: UPDATE
    // =================================

    $newName = 'Updated Test Category';

    $result = $category->update(
        $categoryId,
        $userId,
        $newName
    );

    if ($result) {

        echo "4. UPDATE: PASS<br>";

    } else {

        throw new Exception("UPDATE: FAILED");

    }

    // Verify updated data
    $updatedCategory = $category->getById(
        $categoryId,
        $userId
    );

    if (
        !$updatedCategory ||
        $updatedCategory['name'] !== $newName
    ) {

        throw new Exception("UPDATE VERIFICATION: FAILED");

    }

    // =================================
    // TEST 5: DELETE
    // =================================

    $result = $category->delete(
        $categoryId,
        $userId
    );

    if ($result) {

        echo "5. DELETE: PASS<br>";

    } else {

        throw new Exception("DELETE: FAILED");

    }

    // Verify deleted data
    $deletedCategory = $category->getById(
        $categoryId,
        $userId
    );

    if ($deletedCategory === false) {

        echo "<h3>ALL TESTS PASSED!</h3>";

    } else {

        throw new Exception("DELETE VERIFICATION: FAILED");

    }

} catch (Throwable $e) {

    echo "<p style='color:red'>";
    echo "TEST FAILED: "
        . htmlspecialchars($e->getMessage());
    echo "</p>";

}
