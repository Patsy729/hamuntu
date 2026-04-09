<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if (!is_logged_in() || $_SESSION['user']['role'] !== 'client') {
    exit('Unauthorized');
}

$message = trim($_POST['message'] ?? '');
$recipientId = (int)$_POST['recipient_id'];

if ($message !== '' && $recipientId > 0) {
    // Verify recipient is organizer
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'organizer'");
    $stmt->execute([$recipientId]);
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO private_messages (sender_id, recipient_id, message) VALUES (?, ?, ?)");
        $stmt->execute([(int)$_SESSION['user']['id'], $recipientId, $message]);
    }
}
?>