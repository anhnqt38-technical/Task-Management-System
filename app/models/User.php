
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
    
    // Get all users
    public function getAll()
    {
        $sql = "SELECT
                    id,
                    full_name,
                    email,
                    role,
                    status,
                    created_at
                FROM users
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
