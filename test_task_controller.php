
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

try {

    // Connect database
    $database = new Database();
    $db = $database->connect();

    // Initialize TaskController
    $taskController = new TaskController($db);

    if ($taskController instanceof TaskController) {
        echo "<h2>TASK CONTROLLER INITIALIZED SUCCESSFULLY!</h2>";
    } else {
        echo "TASK CONTROLLER INITIALIZATION FAILED!";
    }

} catch (Throwable $e) {

    echo "ERROR: " . htmlspecialchars($e->getMessage());

}
