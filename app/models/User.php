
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


    // Create new user
    public function create($data)
    {
        // Hash password
        $hashedPassword = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users (
                    full_name,
                    email,
                    password,
                    role,
                    status
                ) VALUES (
                    :full_name,
                    :email,
                    :password,
                    :role,
                    :status
                )";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':full_name',
            $data['full_name'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':email',
            $data['email'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':password',
            $hashedPassword,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':role',
            $data['role'] ?? 'user',
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':status',
            $data['status'] ?? 1,
            PDO::PARAM_INT
        );

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }


    // Update user
    public function update($id, $data)
    {
        $sql = "UPDATE users SET
                    full_name = :full_name,
                    email = :email,
                    role = :role,
                    status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':full_name',
            $data['full_name'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':email',
            $data['email'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':role',
            $data['role'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':status',
            $data['status'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }


    // Delete user
    public function delete($id)
    {
        $sql = "DELETE FROM users
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

}
