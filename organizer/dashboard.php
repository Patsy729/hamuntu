<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('organizer');

$userId = (int)$_SESSION['user']['id'];

// Organizer info
$stmt = $pdo->prepare("
    SELECT full_name, status, organizer_status
    FROM users
    WHERE id = ? AND role = 'organizer'
    LIMIT 1
");
$stmt->execute([$userId]);
$organizer = $stmt->fetch();

if (!$organizer) {
    die('Organizer account not found.');
}

// Stats
$stats = [
    'my_events' => 0,
    'pending_events' => 0,
    'approved_events' => 0,
    'pending_joins' => 0,
    'total_comments' => 0,
];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE organizer_id = ?");
$stmt->execute([$userId]);
$stats['my_events'] = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE organizer_id = ? AND status = 'pending'");
$stmt->execute([$userId]);
$stats['pending_events'] = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE organizer_id = ? AND status = 'approved'");
$stmt->execute([$userId]);
$stats['approved_events'] = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM event_joins ej
    INNER JOIN events e ON e.id = ej.event_id
    WHERE e.organizer_id = ? AND ej.status = 'pending'
");
$stmt->execute([$userId]);
$stats['pending_joins'] = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM event_comments ec
    INNER JOIN events e ON e.id = ec.event_id
    WHERE e.organizer_id = ?
");
$stmt->execute([$userId]);
$stats['total_comments'] = (int)$stmt->fetchColumn();

// Organizer events
$stmt = $pdo->prepare("
    SELECT e.*, c.category_name
    FROM events e
    INNER JOIN event_categories c ON c.id = e.category_id
    WHERE e.organizer_id = ?
    ORDER BY e.id DESC
");
$stmt->execute([$userId]);
$events = $stmt->fetchAll();

// Recent comments on organizer's events
$stmt = $pdo->prepare("
    SELECT
        ec.id,
        ec.comment,
        ec.created_at,
        ec.event_id,
        e.title AS event_title,
        u.full_name AS client_name,
        u.email AS client_email
    FROM event_comments ec
    INNER JOIN events e ON e.id = ec.event_id
    INNER JOIN users u ON u.id = ec.user_id
    WHERE e.organizer_id = ?
    ORDER BY ec.id DESC
    LIMIT 50
");
$stmt->execute([$userId]);
$comments = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4">
  <h2 class="mb-3">Organizer Dashboard</h2>
  <p class="text-muted">Welcome, <?php echo e($organizer['full_name']); ?></p>

  <?php if ($organizer['organizer_status'] === 'pending'): ?>
    <div class="alert alert-warning">
      Your organizer account is pending verification. You can log in, but you cannot create events until admin verifies your BIR and Business Permit.
    </div>
  <?php elseif ($organizer['organizer_status'] === 'rejected'): ?>
    <div class="alert alert-danger">
      Your organizer account has been rejected. Please contact the admin regarding your submitted documents.
    </div>
  <?php elseif ($organizer['organizer_status'] === 'approved'): ?>
    <div class="alert alert-success">
      Your organizer account is verified. You can create and manage events.
    </div>
  <?php endif; ?>

  <div class="row g-3 mb-4">
    <?php foreach ($stats as $label => $value): ?>
      <div class="col-md-3 col-6">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h3><?php echo (int)$value; ?></h3>
            <div class="text-muted text-capitalize"><?php echo e(str_replace('_', ' ', $label)); ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">My Events</h4>
            <a href="create_event.php" class="btn btn-primary btn-sm">Create Event</a>
          </div>

          <?php if (empty($events)): ?>
            <div class="alert alert-info mb-0">No events found yet.</div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($events as $event): ?>
                  <tr>
                    <td><?php echo e($event['title']); ?></td>
                    <td><?php echo e($event['category_name']); ?></td>
                    <td><?php echo e($event['event_date']); ?></td>
                    <td><?php echo e(ucfirst($event['status'])); ?></td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="mb-3">Recent Client Comments</h4>

          <?php if (empty($comments)): ?>
            <div class="alert alert-secondary mb-0">No comments yet on your events.</div>
          <?php else: ?>
            <div style="max-height: 600px; overflow-y: auto;">
              <?php foreach ($comments as $comment): ?>
                <div class="border rounded p-3 mb-3">
                  <div class="fw-bold"><?php echo e($comment['client_name']); ?></div>
                  <div class="small text-muted mb-2">
                    Event: <?php echo e($comment['event_title']); ?><br>
                    Date: <?php echo e($comment['created_at']); ?>
                  </div>
                  <div><?php echo nl2br(e($comment['comment'])); ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>