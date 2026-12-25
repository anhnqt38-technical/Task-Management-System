
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize User Model
    $user = new User($db);

    // User ID to delete
    $userId = 4;

    // Check user before deleting
    $existingUser = $user->getById($userId);

    if (!$existingUser) {
        echo "User not found!";
        exit;
    }

    // Delete user
    $result = $user->delete($userId);

    if ($result) {

        echo "<h2>USER DELETED SUCCESSFULLY!</h2>";

        echo "Deleted User ID: " . $userId;

    } else {

        echo "No user deleted!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
