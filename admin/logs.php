<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');
$logs = $pdo->query("SELECT a.*, u.full_name, u.role FROM activity_logs a JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT 300")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <h2 class="mb-3">Logs History</h2>
  <div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-striped table-bordered">
      <thead><tr><th>Date</th><th>User</th><th>Role</th><th>Activity</th><th>Details</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
          <td><?php echo e($log['created_at']); ?></td>
          <td><?php echo e($log['full_name']); ?></td>
          <td><?php echo e($log['role']); ?></td>
          <td><?php echo e($log['activity']); ?></td>
          <td><?php echo e((string)$log['details']); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
