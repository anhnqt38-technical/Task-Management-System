
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize User Model
    $user = new User($db);

    // User ID
    $userId = 1;

    // Get user by ID
    $result = $user->getById($userId);

    echo "<h2>USER DETAIL</h2>";

    if ($result) {

        echo "ID: " . $result['id'] . "<br>";

        echo "Full Name: "
            . htmlspecialchars($result['full_name']) . "<br>";

        echo "Email: "
            . htmlspecialchars($result['email']) . "<br>";

        echo "Role: "
            . htmlspecialchars($result['role']) . "<br>";

        echo "Status: "
            . htmlspecialchars((string)$result['status']) . "<br>";

    } else {

        echo "User not found!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
