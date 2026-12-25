
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize Auth Controller
    $auth = new AuthController($db);

    // Start session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // =================================
    // TEST 1: USER LOGGED IN
    // =================================

    $_SESSION['user'] = [
        'id' => 1,
        'full_name' => 'Nguyen Van An',
        'email' => 'an@gmail.com',
        'role' => 'admin'
    ];

    $result = $auth->getCurrentUser();

    if (
        $result &&
        $result['id'] == 1 &&
        $result['email'] === 'an@gmail.com'
    ) {
        echo "1. GET CURRENT USER: PASS<br>";

        echo "Name: "
            . htmlspecialchars($result['full_name']) . "<br>";
    } else {
        throw new Exception("GET CURRENT USER: FAILED");
    }

    // =================================
    // TEST 2: USER NOT LOGGED IN
    // =================================

    unset($_SESSION['user']);

    $result = $auth->getCurrentUser();

    if ($result === null) {
        echo "2. NO CURRENT USER: PASS<br>";
    } else {
        throw new Exception("NO CURRENT USER: FAILED");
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
