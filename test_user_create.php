
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize User Model
    $user = new User($db);

    // User data
    $data = [
        'full_name' => 'Test User',
        'email' => 'testuser2026@gmail.com',
        'password' => '12345678',
        'role' => 'user',
        'status' => 1
    ];

    // Create user
    $result = $user->create($data);

    if ($result) {

        echo "<h2>USER CREATED SUCCESSFULLY!</h2>";

        echo "New User ID: " . $result . "<br>";

        echo "Full Name: "
            . htmlspecialchars($data['full_name']) . "<br>";

        echo "Email: "
            . htmlspecialchars($data['email']) . "<br>";

    } else {

        echo "User creation failed!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
