<?php
require_once __DIR__ . '/config/database.php';

// Get admin user
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->execute(['admin@hamuntu.com']);
$user = $stmt->fetch();

if ($user) {
    echo "User found:\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Role: " . $user['role'] . "\n";
    echo "Status: " . $user['status'] . "\n";
    echo "Password Hash: " . $user['password'] . "\n\n";
    
    // Test password verification
    $password = 'admin123';
    $result = password_verify($password, $user['password']);
    
    echo "Testing password 'admin123': " . ($result ? 'PASS' : 'FAIL') . "\n";
    
    // Try to generate correct hash for admin123
    $newHash = password_hash('admin123', PASSWORD_DEFAULT);
    echo "New hash for admin123: " . $newHash . "\n";
} else {
    echo "Admin user not found\n";
}
?>
