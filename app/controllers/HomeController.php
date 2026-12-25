
<?php

class HomeController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Display dashboard
    public function index()
    {
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
