<?php

// Import class Database
require_once __DIR__ . '/config/Database.php';

// Create object Database
$database = new Database();

// Call method connect()
$conn = $database->connect();

// Check connection
if ($conn) {
    echo "Connected to MySQL successfully!";
}
