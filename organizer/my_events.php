<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('organizer');
$userId = (int)$_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT e.*, c.category_name FROM events e JOIN event_categories c ON c.id=e.category_id WHERE organizer_id=? ORDER BY e.id DESC");
$stmt->execute([$userId]);
$events = $stmt->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <h2 class="mb-3">My Events</h2>
  <div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-striped table-bordered">
      <thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($events as $event): ?>
        <tr>
          <td><?php echo e($event['title']); ?></td>
          <td><?php echo e($event['category_name']); ?></td>
          <td><?php echo e($event['event_date']); ?></td>
          <td><?php echo e($event['status']); ?></td>
          <td>
            <a href="edit_event.php?event_id=<?php echo $event['id']; ?>" class="btn btn-sm btn-secondary me-1">Edit</a>
            <a href="manage_joins.php?event_id=<?php echo $event['id']; ?>" class="btn btn-sm btn-primary">Manage Joins</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
