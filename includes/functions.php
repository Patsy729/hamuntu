<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(?string $role = null): void {
    if (!isset($_SESSION['user'])) {
        header('Location: /hamuntu/index.php');
        exit;
    }

    if ($role !== null && ($_SESSION['user']['role'] ?? '') !== $role) {
        header('Location: /hamuntu/index.php');
        exit;
    }
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function log_activity(PDO $pdo, int $userId, string $activity, ?string $details = null): void {
    $stmt = $pdo->prepare('INSERT INTO activity_logs (user_id, activity, details) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $activity, $details]);
}

function redirect_by_role(string $role): void {
    switch ($role) {
        case 'admin':
            header('Location: admin/dashboard.php');
            break;
        case 'organizer':
            header('Location: organizer/dashboard.php');
            break;
        case 'client':
            header('Location: client/dashboard.php');
            break;
        default:
            header('Location: index.php');
    }
    exit;
}
