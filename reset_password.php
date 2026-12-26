<?php

require_once __DIR__ . '/config/Database.php';

$database = new Database();
$db = $database->connect();

// Email tài khoản cần đặt lại mật khẩu
$email = 'anhnqt38@gmail.com';

// Tự chọn mật khẩu mới tại đây
$newPassword = '@Ta04022007';

// Hash mật khẩu
$hashedPassword = password_hash(
    $newPassword,
    PASSWORD_DEFAULT
);

// Update database
$sql = "UPDATE users
        SET password = :password
        WHERE email = :email";

$stmt = $db->prepare($sql);

$result = $stmt->execute([
    ':password' => $hashedPassword,
    ':email' => $email
]);

if ($result && $stmt->rowCount() > 0) {
    echo "Password reset successfully!";
} else {
    echo "Password reset failed or no account found!";
}