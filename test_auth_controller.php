
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/models/User.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize
    $auth = new AuthController($db);
    $userModel = new User($db);

    $passed = 0;

    // Generate test account
    $email = 'auth_test_' . uniqid() . '@gmail.com';
    $password = '12345678';

    // TEST 1: REGISTER
    $data = [
        'full_name' => 'Auth Test User',
        'email' => $email,
        'password' => $password
    ];

    $userId = $auth->register($data);

    if ($userId) {
        echo "1. REGISTER: PASS<br>";
        $passed++;
    } else {
        throw new Exception("REGISTER FAILED");
    }

    // TEST 2: LOGIN
    if ($auth->login($email, $password)) {
        echo "2. LOGIN: PASS<br>";
        $passed++;
    } else {
        throw new Exception("LOGIN FAILED");
    }

    // TEST 3: IS LOGGED IN
    if ($auth->isLoggedIn()) {
        echo "3. IS LOGGED IN: PASS<br>";
        $passed++;
    } else {
        throw new Exception("IS LOGGED IN FAILED");
    }

    // TEST 4: GET CURRENT USER
    $currentUser = $auth->getCurrentUser();

    if (
        $currentUser &&
        (int)$currentUser['id'] === (int)$userId &&
        $currentUser['email'] === $email
    ) {
        echo "4. GET CURRENT USER: PASS<br>";
        $passed++;
    } else {
        throw new Exception("GET CURRENT USER FAILED");
    }

    // TEST 5: NORMAL USER IS NOT ADMIN
    if (!$auth->isAdmin()) {
        echo "5. NORMAL USER IS NOT ADMIN: PASS<br>";
        $passed++;
    } else {
        throw new Exception("NORMAL USER CHECK FAILED");
    }

    // TEST 6: ADMIN CHECK
    $_SESSION['user']['role'] = 'admin';

    if ($auth->isAdmin()) {
        echo "6. ADMIN CHECK: PASS<br>";
        $passed++;
    } else {
        throw new Exception("ADMIN CHECK FAILED");
    }

    // TEST 7: LOGOUT
    if ($auth->logout()) {
        echo "7. LOGOUT: PASS<br>";
        $passed++;
    } else {
        throw new Exception("LOGOUT FAILED");
    }

    // TEST 8: CHECK AFTER LOGOUT
    if (
        session_status() === PHP_SESSION_NONE &&
        !$auth->isLoggedIn()
    ) {
        echo "8. CHECK AFTER LOGOUT: PASS<br>";
        $passed++;
    } else {
        throw new Exception("CHECK AFTER LOGOUT FAILED");
    }

    // Clean up test account
    $userModel->delete($userId);

    echo "<h3>ALL TESTS PASSED: $passed/8</h3>";

} catch (Throwable $e) {

    echo "<p style='color:red'>";
    echo "TEST FAILED: "
        . htmlspecialchars($e->getMessage());
    echo "</p>";

}
