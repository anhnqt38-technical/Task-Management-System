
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
    // TEST 1: ADMIN
    // =================================

    $_SESSION['user'] = [
        'id' => 1,
        'full_name' => 'Admin Test',
        'email' => 'admin@gmail.com',
        'role' => 'admin'
    ];

    $result = $auth->isAdmin();

    if ($result === true) {
        echo "1. ADMIN: PASS<br>";
    } else {
        throw new Exception("ADMIN: FAILED");
    }

    // =================================
    // TEST 2: NORMAL USER
    // =================================

    $_SESSION['user'] = [
        'id' => 2,
        'full_name' => 'Normal User',
        'email' => 'user@gmail.com',
        'role' => 'user'
    ];

    $result = $auth->isAdmin();

    if ($result === false) {
        echo "2. NORMAL USER: PASS<br>";
    } else {
        throw new Exception("NORMAL USER: FAILED");
    }

    // =================================
    // TEST 3: NOT LOGGED IN
    // =================================

    unset($_SESSION['user']);

    $result = $auth->isAdmin();

    if ($result === false) {
        echo "3. NOT LOGGED IN: PASS<br>";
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
