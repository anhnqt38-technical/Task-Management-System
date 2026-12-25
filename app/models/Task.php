
<?php

class Task
{
    // Database connection
    private $conn;

    // Constructor
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all tasks
    public function getAll($userId)
    {
        $sql = "SELECT 
                    tasks.id,
                    tasks.title,
                    tasks.description,
                    tasks.priority,
                    tasks.status,
                    tasks.due_date,
                    tasks.created_at,
                    tasks.updated_at,
                    categories.name AS category_name
                FROM tasks
                LEFT JOIN categories
                    ON tasks.category_id = categories.id
                    AND tasks.user_id = categories.user_id
                WHERE tasks.user_id = :user_id
                ORDER BY tasks.created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get task by ID
    public function getById($id, $userId)
    {
        $sql = "SELECT
                    tasks.id,
                    tasks.user_id,
                    tasks.category_id,
                    tasks.title,
                    tasks.description,
                    tasks.priority,
                    tasks.status,
                    tasks.due_date,
                    tasks.created_at,
                    tasks.updated_at,
                    categories.name AS category_name
                FROM tasks
                LEFT JOIN categories
                    ON tasks.category_id = categories.id
                    AND tasks.user_id = categories.user_id
                WHERE tasks.id = :id
                AND tasks.user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
