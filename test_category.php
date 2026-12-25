
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Category.php';

try {

    $database = new Database();
    $db = $database->connect();

    $category = new Category($db);

    $userId = 1;

    $categories = $category->getAll($userId);

    echo "<h2>LIST CATEGORIES</h2>";

    if (count($categories) > 0) {

        foreach ($categories as $item) {

            echo "ID: " . $item['id'] . "<br>";
            echo "Name: " . htmlspecialchars($item['name']) . "<br>";
            echo "-------------------<br>";

        }

    } else {

        echo "No categories found!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
