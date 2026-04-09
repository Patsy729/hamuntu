<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('organizer');

$userId = (int)$_SESSION['user']['id'];

$stmt = $pdo->prepare("
    SELECT
        ec.id,
        ec.comment,
        ec.created_at,
        e.id AS event_id,
        e.title AS event_title,
        u.full_name AS client_name,
        u.email AS client_email
    FROM event_comments ec
    INNER JOIN events e ON e.id = ec.event_id
    INNER JOIN users u ON u.id = ec.user_id
    WHERE e.organizer_id = ?
    ORDER BY ec.id DESC
");
$stmt->execute([$userId]);
$comments = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4">
  <h2 class="mb-3">Client Comments on My Events</h2>

  <div class="card shadow-sm">
    <div class="card-body">
      <?php if (empty($comments)): ?>
        <div class="alert alert-info mb-0">No client comments found.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead>
              <tr>
                <th>Client</th>
                <th>Event</th>
                <th>Comment</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($comments as $row): ?>
              <tr>
                <td>
                  <strong><?php echo e($row['client_name']); ?></strong><br>
                  <small><?php echo e($row['client_email']); ?></small>
                </td>
                <td><?php echo e($row['event_title']); ?></td>
                <td><?php echo nl2br(e($row['comment'])); ?></td>
                <td><?php echo e($row['created_at']); ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>