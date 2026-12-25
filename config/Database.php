
<?php

class Database
{
    // connect database
    private $host = "localhost";
    private $dbname = "task_management";
    private $username = "root";
    private $password = "";

    // save connect
    private $connection;

    // method connect
    public function connect()
    {
        try {

            $this->connection = new PDO(
                "mysql:host=" . $this->host .
                ";dbname=" . $this->dbname .
                ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $this->connection;

        } catch (PDOException $e) {

            die("Database connection failed: " . $e->getMessage());

        }
    }
}
