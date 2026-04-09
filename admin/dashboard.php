<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');

$stats = [
    'users' => (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'organizers' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='organizer'")->fetchColumn(),
    'pending_organizers' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='organizer' AND organizer_status='pending'")->fetchColumn(),
    'verified_organizers' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='organizer' AND organizer_status='approved'")->fetchColumn(),
    'rejected_organizers' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='organizer' AND organizer_status='rejected'")->fetchColumn(),
    'clients' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn(),
    'pending_events' => (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status='pending'")->fetchColumn(),
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4">
  <h2 class="mb-4">Admin Dashboard</h2>

  <div class="row g-3">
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

  <div class="mt-4 d-flex flex-wrap gap-2">
    <a href="organizer_verification.php" class="btn btn-primary">Organizer Verification</a>
    <a href="approvals.php" class="btn btn-outline-success">Event Approvals</a>
    <a href="users.php" class="btn btn-outline-secondary">Created Accounts</a>
    <a href="logs.php" class="btn btn-outline-dark">Logs History</a>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>