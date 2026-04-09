<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if (!is_logged_in() || $_SESSION['user']['role'] !== 'client') {
    exit('Unauthorized');
}

$userId = (int)$_SESSION['user']['id'];
$recipientId = (int)$_GET['organizer_id'];

// Verify recipient is organizer
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'organizer'");
$stmt->execute([$recipientId]);
if (!$stmt->fetch()) {
    exit('Invalid recipient');
}

// Get chat messages
$stmt = $pdo->prepare("
    SELECT pm.*, u.full_name as sender_name
    FROM private_messages pm
    JOIN users u ON u.id = pm.sender_id
    WHERE (pm.sender_id = ? AND pm.recipient_id = ?) OR (pm.sender_id = ? AND pm.recipient_id = ?)
    ORDER BY pm.created_at ASC
");
$stmt->execute([$userId, $recipientId, $recipientId, $userId]);

foreach ($stmt->fetchAll() as $msg) {
    $isMine = $msg['sender_id'] == $userId;
    echo '<div class="mb-2 ' . ($isMine ? 'text-end' : '') . '">';
    echo '<strong>' . htmlspecialchars($msg['sender_name']) . ':</strong> ';
    echo htmlspecialchars($msg['message']);
    echo ' <small class="text-muted">' . date('M d, H:i', strtotime($msg['created_at'])) . '</small>';
    echo '</div>';
}
?>