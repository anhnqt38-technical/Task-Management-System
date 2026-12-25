<?php

class HomeController
{
    // Display home page
    public function index()
    {
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
