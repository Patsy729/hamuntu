<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('organizer');

$userId = (int)$_SESSION['user']['id'];

$stmt = $pdo->prepare("SELECT full_name, status, organizer_status, bir_document, business_permit FROM users WHERE id = ? AND role = 'organizer' LIMIT 1");
$stmt->execute([$userId]);
$organizer = $stmt->fetch();

if (!$organizer) {
    die('Organizer account not found.');
}

if ($organizer['organizer_status'] !== 'approved') {
    include __DIR__ . '/../includes/header.php';
    include __DIR__ . '/../includes/navbar.php';
    ?>
    <div class="container py-5">
      <div class="alert alert-warning shadow-sm">
        <h4 class="mb-2">Organizer account not yet verified</h4>
        <p class="mb-2">
          You cannot create or post events yet. Please wait for admin to review your BIR and Business Permit documents.
        </p>
        <p class="mb-0">
          Current status:
          <strong><?php echo e(ucfirst((string)$organizer['status'])); ?></strong>
        </p>
      </div>
    </div>
    <?php
    include __DIR__ . '/../includes/footer.php';
    exit;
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
            INSERT INTO events (
                organizer_id,
                category_id,
                title,
                description,
                venue,
                event_date,
                event_time,
                organizer_announcement,
                status,
                is_posted
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 0)
        ");

        $stmt->execute([
            $userId,
            $category_id,
            $title,
            $description,
            $venue !== '' ? $venue : null,
            $event_date,
            $event_time !== '' ? $event_time : null,
            $organizer_announcement !== '' ? $organizer_announcement : null
        ]);

        log_activity($pdo, $userId, 'Create Event', 'Organizer created event: ' . $title);
        $message = 'Event created successfully and is waiting for admin approval.';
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
          <h2 class="mb-3">Create Event</h2>
          <p class="text-muted">Verified organizers can create and submit events for admin approval.</p>

          <div class="alert alert-success">
            Organizer verification status: <strong>Verified</strong>
          </div>

          <?php if ($message): ?>
            <div class="alert alert-success"><?php echo e($message); ?></div>
          <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Event Title</label>
              <input type="text" name="title" class="form-control" value="<?php echo e($_POST['title'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="category_id" class="form-select" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?php echo (int)$category['id']; ?>" <?php echo ((int)($_POST['category_id'] ?? 0) === (int)$category['id']) ? 'selected' : ''; ?>>
                    <?php echo e($category['category_name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4" required><?php echo e($_POST['description'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Organizer Announcement <small class="text-muted">(optional - visible to clients)</small></label>
              <textarea name="organizer_announcement" class="form-control" rows="3" placeholder="Add any important announcements or updates for attendees..."><?php echo e($_POST['organizer_announcement'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Venue</label>
              <input type="text" name="venue" class="form-control" value="<?php echo e($_POST['venue'] ?? ''); ?>">
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Event Date</label>
                <input type="date" name="event_date" class="form-control" value="<?php echo e($_POST['event_date'] ?? ''); ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Event Time</label>
                <input type="time" name="event_time" class="form-control" value="<?php echo e($_POST['event_time'] ?? ''); ?>">
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Submit Event for Approval</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>