<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/models/User.php';

$database = new Database();
$db = $database->connect();

$userModel = new User($db);

$email = 'an@gmail.com';
$password = 'MAT_KHAU_BAN_DANG_NHAP';

$user = $userModel->getByEmail($email);

if (!$user) {
    echo "User not found!";
} else {
    echo "Email: " . htmlspecialchars($user['email']) . "<br>";

    echo "Status: " . (int)$user['status'] . "<br>";

    echo password_verify($password, $user['password'])
        ? "Password: CORRECT"
        : "Password: INCORRECT";
}