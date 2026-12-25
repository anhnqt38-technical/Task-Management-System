
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize User Model
    $user = new User($db);

    // User ID to update
    $userId = 4;

    // New user information
    $data = [
        'full_name' => 'Test User Updated',
        'email' => 'testuser2026@gmail.com',
        'role' => 'user',
        'status' => 1
    ];

    // Update user
    $result = $user->update($userId, $data);

    if ($result) {

        echo "<h2>USER UPDATED SUCCESSFULLY!</h2>";

        echo "User ID: " . $userId . "<br>";

        echo "New Full Name: "
            . htmlspecialchars($data['full_name']) . "<br>";

        echo "Email: "
            . htmlspecialchars($data['email']) . "<br>";

    } else {

        echo "No user updated!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
