
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Category.php';

try {

    $database = new Database();
    $db = $database->connect();

    $category = new Category($db);

    // Category information
    $categoryId = 1;
    $userId = 1;

    // Get category
    $result = $category->getById(
        $categoryId,
        $userId
    );

    if ($result) {

        echo "<h2>CATEGORY DETAIL</h2>";

        echo "ID: " . $result['id'] . "<br>";

        echo "Name: "
            . htmlspecialchars($result['name']) . "<br>";

        echo "User ID: " . $result['user_id'];

    } else {

        echo "Category not found!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
