
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize Auth Controller
    $auth = new AuthController($db);

    // Create test session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['user'] = [
        'id' => 99,
        'full_name' => 'Test Logout User',
        'email' => 'logout_test@gmail.com',
        'role' => 'user'
    ];

    echo "<h3>BEFORE LOGOUT</h3>";

    echo "Session User ID: "
        . $_SESSION['user']['id'] . "<br>";

    // Test logout
    $result = $auth->logout();

    if (
        $result &&
        session_status() === PHP_SESSION_NONE
    ) {

        echo "<h2>LOGOUT SUCCESSFULLY!</h2>";

        echo "Session destroyed successfully!";

    } else {

        echo "LOGOUT FAILED!";

    }

} catch (Throwable $e) {

    echo "Error: "
        . htmlspecialchars($e->getMessage());

}
