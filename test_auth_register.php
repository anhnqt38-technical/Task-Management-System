
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize Auth Controller
    $auth = new AuthController($db);

    // Test data
    $email = 'register_test_' . uniqid() . '@gmail.com';

    $data = [
        'full_name' => 'Register Test User',
        'email' => $email,
        'password' => '12345678'
    ];

    // Test register
    $result = $auth->register($data);

    if ($result) {

        echo "<h2>REGISTER SUCCESSFULLY!</h2>";

        echo "New User ID: " . $result . "<br>";

        echo "Full Name: "
            . htmlspecialchars($data['full_name']) . "<br>";

        echo "Email: "
            . htmlspecialchars($data['email']) . "<br>";

    } else {

        echo "REGISTER FAILED!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
