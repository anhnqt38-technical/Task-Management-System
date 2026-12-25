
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


    // Get user by ID
    public function getById($id)
    {
        $sql = "SELECT
                    id,
                    full_name,
                    email,
                    role,
                    status,
                    created_at
                FROM users
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Get user by email
    public function getByEmail($email)
    {
        $sql = "SELECT
                    id,
                    full_name,
                    email,
                    password,
                    role,
                    status,
                    created_at
                FROM users
                WHERE email = :email
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':email',
            $email,
            PDO::PARAM_STR
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
