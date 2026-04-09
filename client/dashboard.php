<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('client');
$userId = (int)$_SESSION['user']['id'];
$stats = [
    'approved events' => (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status='approved' AND is_posted=1")->fetchColumn(),
    'approved joins' => (int)$pdo->query("SELECT COUNT(*) FROM event_joins WHERE client_id={$userId} AND status='approved'")->fetchColumn(),
    'pending joins' => (int)$pdo->query("SELECT COUNT(*) FROM event_joins WHERE client_id={$userId} AND status='pending'")->fetchColumn(),
    'my comments' => (int)$pdo->query("SELECT COUNT(*) FROM event_comments WHERE user_id={$userId}")->fetchColumn(),
];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <h2 class="mb-4">Client Dashboard</h2>
  <div class="row g-3">
    <?php foreach ($stats as $label => $value): ?>
      <div class="col-md-3 col-6"><div class="card shadow-sm"><div class="card-body"><h3><?php echo $value; ?></h3><div class="text-capitalize text-muted"><?php echo e($label); ?></div></div></div></div>
    <?php endforeach; ?>
  </div>

  <h3 class="mt-4 mb-3">My Join Requests</h3>
  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <?php
      $stmt = $pdo->prepare("
          SELECT ej.*, e.title as event_title, e.event_date, ej.organizer_comment
          FROM event_joins ej
          JOIN events e ON e.id = ej.event_id
          WHERE ej.client_id = ?
          ORDER BY ej.joined_at DESC
      ");
      $stmt->execute([$userId]);
      $joins = $stmt->fetchAll();
      ?>
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Status</th>
            <th>Organizer Comment</th>
            <th>Joined At</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($joins as $join): ?>
            <tr>
              <td><?php echo htmlspecialchars($join['event_title']); ?></td>
              <td><?php echo date('M d, Y', strtotime($join['event_date'])); ?></td>
              <td>
                <span class="badge bg-<?php
                  echo $join['status'] === 'approved' ? 'success' :
                       ($join['status'] === 'rejected' ? 'danger' : 'warning');
                ?>">
                  <?php echo ucfirst($join['status']); ?>
                </span>
              </td>
              <td><?php echo htmlspecialchars($join['organizer_comment'] ?? ''); ?></td>
              <td><?php echo date('M d, Y H:i', strtotime($join['joined_at'])); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
