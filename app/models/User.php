
<?php

class User
{
    // Database connection
    private $conn;

    // Constructor
    public function __construct($db)
    {
        $this->conn = $db;
    }
    
}
