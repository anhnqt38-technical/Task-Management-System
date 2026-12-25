
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize User Model
    $user = new User($db);

    // Get all users
    $users = $user->getAll();

    echo "<h2>LIST OF USERS</h2>";

    if (count($users) > 0) {

        foreach ($users as $item) {

            echo "ID: " . $item['id'] . "<br>";

            echo "Full Name: "
                . htmlspecialchars($item['full_name']) . "<br>";

            echo "Email: "
                . htmlspecialchars($item['email']) . "<br>";

            echo "Role: "
                . htmlspecialchars($item['role']) . "<br>";

            echo "Status: "
                . htmlspecialchars((string)$item['status']) . "<br>";

            echo "-------------------------<br>";

        }

    } else {

        echo "No users found!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
