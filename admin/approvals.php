<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE events SET status='approved', is_posted=1 WHERE id=?");
    $stmt->execute([$id]);
    log_activity($pdo, (int)$_SESSION['user']['id'], 'Approve Event', 'Approved event ID: ' . $id);
    header('Location: approvals.php');
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $pdo->prepare("UPDATE events SET status='rejected', is_posted=0 WHERE id=?");
    $stmt->execute([$id]);
    log_activity($pdo, (int)$_SESSION['user']['id'], 'Reject Event', 'Rejected event ID: ' . $id);
    header('Location: approvals.php');
    exit;
}

$events = $pdo->query("SELECT e.*, u.full_name AS organizer_name, c.category_name
                       FROM events e
                       JOIN users u ON u.id = e.organizer_id
                       JOIN event_categories c ON c.id = e.category_id
                       ORDER BY e.id DESC")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <h2 class="mb-3">Organizer Event Approvals</h2>
  <div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-bordered align-middle">
      <thead><tr><th>Title</th><th>Organizer</th><th>Category</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($events as $event): ?>
        <tr>
          <td><?php echo e($event['title']); ?></td>
          <td><?php echo e($event['organizer_name']); ?></td>
          <td><?php echo e($event['category_name']); ?></td>
          <td><?php echo e($event['event_date']); ?></td>
          <td><?php echo e($event['status']); ?></td>
          <td>
            <a class="btn btn-success btn-sm" href="?approve=<?php echo (int)$event['id']; ?>">Approve</a>
            <a class="btn btn-danger btn-sm" href="?reject=<?php echo (int)$event['id']; ?>">Reject</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
