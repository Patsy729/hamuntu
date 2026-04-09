<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('organizer');

$userId = (int)$_SESSION['user']['id'];
$eventId = (int)($_GET['event_id'] ?? 0);

// Get the event
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? AND organizer_id = ?");
$stmt->execute([$eventId, $userId]);
$event = $stmt->fetch();

if (!$event) {
    die('Event not found or access denied.');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $event_time = trim($_POST['event_time'] ?? '');
    $organizer_announcement = trim($_POST['organizer_announcement'] ?? '');

    if ($title === '' || $category_id <= 0 || $description === '' || $event_date === '') {
        $error = 'Please fill in all required event fields.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE events SET
                category_id = ?,
                title = ?,
                description = ?,
                venue = ?,
                event_date = ?,
                event_time = ?,
                organizer_announcement = ?
            WHERE id = ? AND organizer_id = ?
        ");

        $stmt->execute([
            $category_id,
            $title,
            $description,
            $venue !== '' ? $venue : null,
            $event_date,
            $event_time !== '' ? $event_time : null,
            $organizer_announcement !== '' ? $organizer_announcement : null,
            $eventId,
            $userId
        ]);

        log_activity($pdo, $userId, 'Edit Event', 'Organizer edited event: ' . $title);
        $message = 'Event updated successfully.';
        
        // Refresh event data
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? AND organizer_id = ?");
        $stmt->execute([$eventId, $userId]);
        $event = $stmt->fetch();
    }
}

$categories = $pdo->query("SELECT id, category_name FROM event_categories ORDER BY category_name ASC")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h2 class="mb-3">Edit Event</h2>
          <p class="text-muted">Update your event details and add announcements for attendees.</p>

          <?php if ($message): ?>
            <div class="alert alert-success"><?php echo e($message); ?></div>
          <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Event Title</label>
              <input type="text" name="title" class="form-control" value="<?php echo e($event['title']); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="category_id" class="form-select" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?php echo (int)$category['id']; ?>" <?php echo ((int)$event['category_id'] === (int)$category['id']) ? 'selected' : ''; ?>>
                    <?php echo e($category['category_name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4" required><?php echo e($event['description']); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Organizer Announcement <small class="text-muted">(visible to clients)</small></label>
              <textarea name="organizer_announcement" class="form-control" rows="3" placeholder="Add any important announcements or updates for attendees..."><?php echo e($event['organizer_announcement'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Venue</label>
              <input type="text" name="venue" class="form-control" value="<?php echo e($event['venue'] ?? ''); ?>">
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Event Date</label>
                <input type="date" name="event_date" class="form-control" value="<?php echo e($event['event_date']); ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Event Time</label>
                <input type="time" name="event_time" class="form-control" value="<?php echo e($event['event_time'] ?? ''); ?>">
              </div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Update Event</button>
              <a href="my_events.php" class="btn btn-secondary">Back to My Events</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>