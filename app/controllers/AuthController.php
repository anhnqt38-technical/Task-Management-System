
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


    // Logout user
    public function logout()
    {
        // Start session if not active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Remove all session data
        $_SESSION = [];

        // Delete session cookie
        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Destroy session
        session_destroy();

        return true;
    }

}
