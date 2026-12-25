
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/Category.php';

try {

    $database = new Database();
    $db = $database->connect();

    $category = new Category($db);

    // Category data
    $data = [
        'user_id' => 1,
        'name' => 'Giải trí'
    ];

    // Create category
    $result = $category->create($data);

    if ($result) {

        echo "<h2>CATEGORY CREATED SUCCESSFULLY!</h2>";

        echo "New Category ID: " . $result . "<br>";
        echo "Category Name: "
            . htmlspecialchars($data['name']);

    } else {

        echo "Category creation failed!";

    }

} catch (PDOException $e) {

    echo "Database Error: "
        . htmlspecialchars($e->getMessage());

}
