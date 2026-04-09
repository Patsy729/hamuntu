<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if (!is_logged_in()) { exit; }
$message = trim($_POST['message'] ?? '');
if ($message !== '') {
    $stmt = $pdo->prepare("INSERT INTO chat_messages (user_id, message, message_type) VALUES (?, ?, 'user')");
    $stmt->execute([(int)$_SESSION['user']['id'], $message]);
}
