<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');

$users = $pdo->query("
    SELECT 
        id, full_name, email, role, status, created_at,
        address, birthday, age, gender, marital_status,
        organizer_type, organizer_status, bir_document, business_permit,
        reviewed_at, review_notes
    FROM users
    ORDER BY id DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4">
  <h2 class="mb-3">Created Accounts</h2>

  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name / Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Organizer Details</th>
            <th>Documents</th>
            <th>Review</th>
            <th>Created</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $row): ?>
          <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td>
              <strong><?php echo e($row['full_name']); ?></strong><br>
              <small><?php echo e($row['email']); ?></small>
            </td>
            <td><?php echo e($row['role']); ?></td>
            <td>
              <?php
                $badgeClass = 'bg-secondary';
                if ($row['status'] === 'pending') $badgeClass = 'bg-warning text-dark';
                elseif ($row['status'] === 'verified') $badgeClass = 'bg-success';
                elseif ($row['status'] === 'rejected') $badgeClass = 'bg-danger';
                elseif ($row['status'] === 'active') $badgeClass = 'bg-primary';
                elseif ($row['status'] === 'inactive') $badgeClass = 'bg-dark';
              ?>
              <span class="badge <?php echo $badgeClass; ?>">
                <?php echo e(ucfirst($row['status'])); ?>
              </span>
            </td>
            <td>
              <?php if ($row['role'] === 'organizer'): ?>
                <strong>Address:</strong> <?php echo e((string)$row['address']); ?><br>
                <strong>Birthday:</strong> <?php echo e((string)$row['birthday']); ?><br>
                <strong>Age:</strong> <?php echo e((string)$row['age']); ?><br>
                <strong>Gender:</strong> <?php echo e((string)$row['gender']); ?><br>
                <strong>Marital:</strong> <?php echo e((string)$row['marital_status']); ?><br>
                <strong>Type:</strong> <?php echo e((string)$row['organizer_type']); ?><br>
                <strong>Org. Status:</strong> <?php echo e((string)$row['organizer_status']); ?>
              <?php else: ?>
                <span class="text-muted">Not organizer</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($row['role'] === 'organizer'): ?>
                <?php if (!empty($row['bir_document'])): ?>
                  <a href="../<?php echo e($row['bir_document']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mb-1">View BIR</a><br>
                <?php else: ?>
                  <span class="text-danger">No BIR</span><br>
                <?php endif; ?>

                <?php if (!empty($row['business_permit'])): ?>
                  <a href="../<?php echo e($row['business_permit']); ?>" target="_blank" class="btn btn-sm btn-outline-success">View Permit</a>
                <?php else: ?>
                  <span class="text-danger">No Permit</span>
                <?php endif; ?>
              <?php else: ?>
                <span class="text-muted">N/A</span>
              <?php endif; ?>
            </td>
            <td>
              <?php echo e((string)$row['reviewed_at']); ?><br>
              <small><?php echo e((string)$row['review_notes']); ?></small>
            </td>
            <td><?php echo e($row['created_at']); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>