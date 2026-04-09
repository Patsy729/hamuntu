<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("
    SELECT cm.*, u.full_name, u.role
    FROM chat_messages cm
    JOIN users u ON u.id = cm.user_id
    WHERE cm.message_type = 'user'
    ORDER BY cm.id ASC
    LIMIT 200
");

foreach ($stmt->fetchAll() as $msg) {
    echo '<div class="mb-2"><strong>' . htmlspecialchars($msg['full_name']) . ' (' . htmlspecialchars($msg['role']) . ')</strong>: ' . htmlspecialchars($msg['message']) . '</div>';
}