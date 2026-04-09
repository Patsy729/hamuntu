<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('client');
$eventId = (int)($_GET['event_id'] ?? 0);
$stmt = $pdo->prepare('INSERT IGNORE INTO event_joins (event_id, client_id, status) VALUES (?, ?, ?)');
$stmt->execute([$eventId, (int)$_SESSION['user']['id'], 'pending']);
log_activity($pdo, (int)$_SESSION['user']['id'], 'Join Event', 'Joined event ID: ' . $eventId);
header('Location: events.php');
exit;
