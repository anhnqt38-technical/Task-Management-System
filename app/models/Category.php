
<?php

class Category
{
    // Database connection
    private $conn;

    // Constructor
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all categories
    public function getAll($userId)
    {
        $sql = "SELECT *
                FROM categories
                WHERE user_id = :user_id
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(
            ':user_id',
            $userId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get category by ID
    public function getById($id, $userId)
    {
        $sql = "SELECT *
                FROM categories
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->bindParam(
            ':user_id',
            $userId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    // Create new category
    public function create($data)
    {
        $sql = "INSERT INTO categories (
                    user_id,
                    name
                ) VALUES (
                    :user_id,
                    :name
                )";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':user_id',
            $data['user_id'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':name',
            $data['name'],
            PDO::PARAM_STR
        );

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }


    // Update category
    public function update($id, $userId, $name)
    {
        $sql = "UPDATE categories
                SET name = :name
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':name',
            $name,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':user_id',
            $userId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }


    // Delete category
    public function delete($id, $userId)
    {
        $sql = "DELETE FROM categories
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':user_id',
            $userId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

}
