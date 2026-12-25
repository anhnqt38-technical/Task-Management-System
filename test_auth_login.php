
<?php

session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize models and controller
    $userModel = new User($db);
    $auth = new AuthController($db);

    // Test account
    $email = 'login_test_' . uniqid() . '@gmail.com';
    $password = '12345678';

    $data = [
        'full_name' => 'Login Test User',
        'email' => $email,
        'password' => $password,
        'role' => 'user',
        'status' => 1
    ];

    // Create test account
    $userId = $userModel->create($data);

    if (!$userId) {
        throw new Exception("Cannot create test account!");
    }

    // Test login
    $result = $auth->login($email, $password);

    if ($result) {

        echo "<h2>LOGIN SUCCESSFULLY!</h2>";

        echo "User ID: " . $_SESSION['user']['id'] . "<br>";

        echo "Name: "
            . htmlspecialchars($_SESSION['user']['full_name'])
            . "<br>";

        echo "Email: "
            . htmlspecialchars($_SESSION['user']['email'])
            . "<br>";

        echo "Role: "
            . htmlspecialchars($_SESSION['user']['role'])
            . "<br>";

    } else {

        echo "LOGIN FAILED!";

    }

    // Clean up test account
    $userModel->delete($userId);

} catch (Throwable $e) {

    echo "Error: " . htmlspecialchars($e->getMessage());

}
