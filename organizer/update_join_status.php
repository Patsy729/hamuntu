<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if (!is_logged_in() || $_SESSION['user']['role'] !== 'organizer') {
    exit('Unauthorized');
}

$joinId = (int)$_POST['join_id'];
$status = $_POST['status'];
$comment = trim($_POST['comment'] ?? '');

if (!in_array($status, ['approved', 'rejected'])) {
    exit('Invalid status');
}

// Verify the join belongs to an event owned by this organizer
$userId = (int)$_SESSION['user']['id'];
$stmt = $pdo->prepare("
    SELECT ej.id
    FROM event_joins ej
    JOIN events e ON e.id = ej.event_id
    WHERE ej.id = ? AND e.organizer_id = ?
");
$stmt->execute([$joinId, $userId]);
if (!$stmt->fetch()) {
    exit('Access denied');
}

// Update the join status
$stmt = $pdo->prepare("
    UPDATE event_joins
    SET status = ?, organizer_comment = ?, reviewed_at = NOW(), reviewed_by = ?
    WHERE id = ?
");
$stmt->execute([$status, $comment ?: null, $userId, $joinId]);

// Log the activity
log_activity($pdo, $userId, 'Update Join Status', "Updated join ID {$joinId} to {$status}");

echo 'Success';
?>