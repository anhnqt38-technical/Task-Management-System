
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Category.php';

try {

    $database = new Database();
    $db = $database->connect();

    $category = new Category($db);

    // Category information
    $categoryId = 7;
    $userId = 1;

    // Delete category
    $result = $category->delete(
        $categoryId,
        $userId
    );

    if ($result) {

        echo "<h2>CATEGORY DELETED SUCCESSFULLY!</h2>";

        echo "Deleted Category ID: " . $categoryId;

    } else {

        echo "No category deleted!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
