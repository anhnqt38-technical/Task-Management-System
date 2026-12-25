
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

    // New category name
    $newName = 'Giai tri va thu gian';

    // Update category
    $result = $category->update(
        $categoryId,
        $userId,
        $newName
    );

    if ($result) {

        echo "<h2>CATEGORY UPDATED SUCCESSFULLY!</h2>";

        echo "Category ID: " . $categoryId . "<br>";

        echo "New Category Name: "
            . htmlspecialchars($newName);

    } else {

        echo "No category updated!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
