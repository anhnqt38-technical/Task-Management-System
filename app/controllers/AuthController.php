
<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $user;

    // Constructor
    public function __construct($db)
    {
        $this->user = new User($db);
    }


    // Login user
    public function login($email, $password)
    {
        // Find user by email
        $user = $this->user->getByEmail($email);

        // Check user exists
        if (!$user) {
            return false;
        }

        // Check account status
        if ((int)$user['status'] !== 1) {
            return false;
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // Start session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Regenerate session ID
        session_regenerate_id(true);

        // Store user information
        $_SESSION['user'] = [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        return true;
    }

}
