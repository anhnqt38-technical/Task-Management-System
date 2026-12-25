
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

        $stmt->bindValue(
            ':user_id',
            $data['user_id'],
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':category_id',
            $data['category_id'] ?? null,
            isset($data['category_id'])
                ? PDO::PARAM_INT
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':title',
            $data['title'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':description',
            $data['description'] ?? null,
            isset($data['description'])
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':priority',
            $data['priority'] ?? 'medium',
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':status',
            $data['status'] ?? 'pending',
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':due_date',
            $data['due_date'] ?? null,
            isset($data['due_date'])
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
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
            isset($data['category_id'])
                ? PDO::PARAM_INT
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':title',
            $data['title'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':description',
            $data['description'] ?? null,
            isset($data['description'])
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':priority',
            $data['priority'] ?? 'medium',
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':status',
            $data['status'] ?? 'pending',
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':due_date',
            $data['due_date'] ?? null,
            isset($data['due_date'])
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->bindValue(
            ':user_id',
            $userId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }


    // Delete task
    public function delete($id, $userId)
    {
        $sql = "DELETE FROM tasks
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->bindValue(
            ':user_id',
            $userId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }


    // Update task status
    public function updateStatus($id, $userId, $status)
    {
        // Danh sach trang thai hop le
        $allowedStatuses = [
            'pending',
            'in_progress',
            'completed'
        ];

        // Kiem tra trang thai
        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        // Cau lenh SQL
        $sql = "UPDATE tasks
                SET status = :status
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        // Truyen du lieu vao SQL
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        // Thuc thi
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
    
}
