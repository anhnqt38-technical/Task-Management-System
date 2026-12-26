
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


    // Register new user
    public function register($data)
    {
        // Get user information
        $fullName = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        // Validate required fields
        if (
            empty($fullName) ||
            empty($email) ||
            empty($password)
        ) {
            return false;
        }

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Validate password length
        if (strlen($password) < 8) {
            return false;
        }

        // Check existing email
        $existingUser = $this->user->getByEmail($email);

        if ($existingUser) {
            return false;
        }

        // Prepare user data
        $userData = [
            'full_name' => $fullName,
            'email' => $email,
            'password' => $password,
            'role' => 'user',
            'status' => 1
        ];

        // Create user
        return $this->user->create($userData);
    }


    // Check user login status
    public function isLoggedIn()
    {
        // Check session exists
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check user session
        if (
            isset($_SESSION['user']) &&
            isset($_SESSION['user']['id'])
        ) {
            return true;
        }

        return false;
    }


    // Check admin role
    public function isAdmin()
    {
        // Check login session
        if (!$this->isLoggedIn()) {
            return false;
        }

        // Check user role
        if ($_SESSION['user']['role'] === 'admin') {
            return true;
        }

        return false;
    }


    // Get current logged-in user
    public function getCurrentUser()
    {
        // Check login status
        if (!$this->isLoggedIn()) {
            return null;
        }

        // Return current user information
        return $_SESSION['user'];
    }
    
    // Display login page
    public function showLogin()
    {
        if ($this->isLoggedIn()) {
            header('Location: index.php?url=tasks');
            exit;
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    // Process login form
    public function loginProcess()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=auth/login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->login($email, $password)) {
            header('Location: index.php?url=tasks');
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['login_error'] =
            'Invalid email or password, or your account is inactive.';

        header('Location: index.php?url=auth/login');
        exit;
    }

    // Process logout
    public function logoutProcess()
    {
        $this->logout();

        header('Location: index.php?url=auth/login');
        exit;
    }

}
