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

    // Get all tasks with search and filters
    public function getAll($userId, $keyword = '', $filters = [])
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
                WHERE tasks.user_id = :user_id";

        // Search by title
        if ($keyword !== '') {
            $sql .= " AND tasks.title LIKE :keyword";
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $sql .= " AND tasks.status = :status";
        }

        // Filter by priority
        if (!empty($filters['priority'])) {
            $sql .= " AND tasks.priority = :priority";
        }

        // Filter by category
        if (!empty($filters['category_id'])) {
            $sql .= " AND tasks.category_id = :category_id";
        }

        $sql .= " ORDER BY tasks.created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        if ($keyword !== '') {
            $stmt->bindValue(':keyword', '%' . $keyword . '%', PDO::PARAM_STR);
        }

        if (!empty($filters['status'])) {
            $stmt->bindValue(':status', $filters['status'], PDO::PARAM_STR);
        }

        if (!empty($filters['priority'])) {
            $stmt->bindValue(':priority', $filters['priority'], PDO::PARAM_STR);
        }

        if (!empty($filters['category_id'])) {
            $stmt->bindValue(':category_id', $filters['category_id'], PDO::PARAM_INT);
        }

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

    // Create new task
    public function create($data)
    {
        $sql = "INSERT INTO tasks (
                    user_id,
                    category_id,
                    title,
                    description,
                    priority,
                    status,
                    due_date
                ) VALUES (
                    :user_id,
                    :category_id,
                    :title,
                    :description,
                    :priority,
                    :status,
                    :due_date
                )";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':user_id', $data['user_id'], PDO::PARAM_INT);

        $stmt->bindValue(
            ':category_id',
            $data['category_id'] ?? null,
            isset($data['category_id']) ? PDO::PARAM_INT : PDO::PARAM_NULL
        );

        $stmt->bindValue(':title', $data['title'], PDO::PARAM_STR);

        $stmt->bindValue(
            ':description',
            $data['description'] ?? null,
            isset($data['description']) ? PDO::PARAM_STR : PDO::PARAM_NULL
        );

        $stmt->bindValue(':priority', $data['priority'] ?? 'medium', PDO::PARAM_STR);
        $stmt->bindValue(':status', $data['status'] ?? 'pending', PDO::PARAM_STR);

        $stmt->bindValue(
            ':due_date',
            $data['due_date'] ?? null,
            isset($data['due_date']) ? PDO::PARAM_STR : PDO::PARAM_NULL
        );

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    // Update task
    public function update($id, $userId, $data)
    {
        $sql = "UPDATE tasks SET
                    category_id = :category_id,
                    title = :title,
                    description = :description,
                    priority = :priority,
                    status = :status,
                    due_date = :due_date
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(
            ':category_id',
            $data['category_id'] ?? null,
            isset($data['category_id']) ? PDO::PARAM_INT : PDO::PARAM_NULL
        );

        $stmt->bindValue(':title', $data['title'], PDO::PARAM_STR);

        $stmt->bindValue(
            ':description',
            $data['description'] ?? null,
            isset($data['description']) ? PDO::PARAM_STR : PDO::PARAM_NULL
        );

        $stmt->bindValue(':priority', $data['priority'] ?? 'medium', PDO::PARAM_STR);
        $stmt->bindValue(':status', $data['status'] ?? 'pending', PDO::PARAM_STR);

        $stmt->bindValue(
            ':due_date',
            $data['due_date'] ?? null,
            isset($data['due_date']) ? PDO::PARAM_STR : PDO::PARAM_NULL
        );

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        $stmt->execute();

        // If the database changed the task, the update succeeded.
        if ($stmt->rowCount() > 0) {
            return true;
        }

        // If no values changed, check whether this task exists
        // and belongs to the current user.
        $task = $this->getById($id, $userId);

        return $task !== false;
    }

    // Delete task
    public function delete($id, $userId)
    {
        $sql = "DELETE FROM tasks
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Update task status
    public function updateStatus($id, $userId, $status)
    {
        // List of valid statuses
        $allowedStatuses = [
            'pending',
            'in_progress',
            'completed'
        ];

        // Validate status
        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $sql = "UPDATE tasks
                SET status = :status
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
