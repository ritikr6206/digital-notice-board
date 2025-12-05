<?php
require_once 'db.php';
$new_pass = 'Admin@123';
$hash = password_hash($new_pass, PASSWORD_DEFAULT);
$email = 'admin@example.com';

$stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
$stmt->bind_param("ss", $hash, $email);

if ($stmt->execute()) {
    echo "Password reset successfully to: " . $new_pass;
} else {
    echo "Error: " . $conn->error;
}
?>
