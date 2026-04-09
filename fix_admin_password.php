<?php
require_once __DIR__ . '/config/database.php';

// Generate a new password hash for admin123
$newPassword = 'admin123';
$newHash = password_hash($newPassword, PASSWORD_DEFAULT);

echo "New hash: " . $newHash . "\n";

// Update the admin user's password
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = 1");
$stmt->execute([$newHash]);

echo "Password updated successfully.\n";

// Verify it worked
$stmt = $pdo->prepare("SELECT password FROM users WHERE id = 1");
$stmt->execute();
$result = $stmt->fetch();

echo "Verifying with password 'admin123': " . (password_verify($newPassword, $result['password']) ? 'PASS' : 'FAIL') . "\n";
?>
