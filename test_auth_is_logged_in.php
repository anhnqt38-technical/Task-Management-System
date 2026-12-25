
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
        'id' => 99,
        'full_name' => 'Test User',
        'email' => 'test@gmail.com',
        'role' => 'user'
    ];

    $result = $auth->isLoggedIn();

    if ($result === true) {
        echo "1. LOGGED IN: PASS<br>";
    } else {
        throw new Exception("LOGGED IN: FAILED");
    }

    // =================================
    // TEST 2: USER NOT LOGGED IN
    // =================================

    unset($_SESSION['user']);

    $result = $auth->isLoggedIn();

    if ($result === false) {
        echo "2. NOT LOGGED IN: PASS<br>";
    } else {
        throw new Exception("NOT LOGGED IN: FAILED");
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
