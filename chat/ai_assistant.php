<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in()) {
    echo json_encode(['reply' => 'Please log in first before using AI support.']);
    exit;
}

$question = trim($_POST['question'] ?? '');
$q = strtolower($question);

if ($q === '') {
    echo json_encode(['reply' => 'Please type your question first.']);
    exit;
}

function contains_any(string $text, array $keywords): bool {
    foreach ($keywords as $keyword) {
        if (strpos($text, $keyword) !== false) {
            return true;
        }
    }
    return false;
}

function getUpcomingEvents(PDO $pdo, int $limit = 5): array {
    $stmt = $pdo->prepare("
        SELECT e.title, e.event_date, e.event_time, e.venue, c.category_name
        FROM events e
        INNER JOIN event_categories c ON c.id = e.category_id
        WHERE e.status = 'approved'
          AND e.is_posted = 1
          AND e.event_date >= CURDATE()
        ORDER BY e.event_date ASC, e.event_time ASC
        LIMIT ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$reply = "Welcome to HAMUNTU support. You can ask about events, joining, creating, comments, categories, and approvals.";

if (contains_any($q, ['hello', 'hi', 'hey'])) {
    $reply = "Hello! Welcome to HAMUNTU. How can I help you today?";
} elseif (contains_any($q, ['join', 'accept', 'attend', 'participate'])) {
    $reply = "To join an event, log in as a client, open the event details, and tap the Accept or Join button.";
} elseif (contains_any($q, ['create event', 'post event', 'make event', 'add event', 'organizer'])) {
    $reply = "Organizers can create events from the Organizer Dashboard and submit them for admin approval.";
} elseif (contains_any($q, ['approve', 'approval', 'admin', 'reject'])) {
    $reply = "Admin reviews organizer-created events and approves them before they are posted publicly.";
} elseif (contains_any($q, ['comment', 'comments', 'discussion'])) {
    $reply = "Clients can open an event page and post comments in the discussion section.";
} elseif (contains_any($q, ['category', 'categories', 'birthday', 'wedding', 'seminar', 'others'])) {
    $reply = "HAMUNTU event categories are Birthday, Weddings, Seminars, and Others.";
} elseif (contains_any($q, ['upcoming', 'latest events', 'available events', 'show events', 'posted events'])) {
    $events = getUpcomingEvents($pdo, 5);

    if ($events) {
        $lines = [];
        foreach ($events as $event) {
            $date = date('F j, Y', strtotime($event['event_date']));
            $time = !empty($event['event_time']) ? date('g:i A', strtotime($event['event_time'])) : 'Time not set';
            $venue = !empty($event['venue']) ? $event['venue'] : 'Venue not set';
            $lines[] = "{$event['title']} ({$event['category_name']}) on {$date} at {$time}, venue: {$venue}";
        }
        $reply = "Here are the upcoming approved events: " . implode(" | ", $lines);
    } else {
        $reply = "There are currently no upcoming approved events posted in HAMUNTU.";
    }
} else {
    $reply = "I can help with joining events, creating events, comments, categories, approvals, and upcoming events.";
}

echo json_encode(['reply' => $reply]);