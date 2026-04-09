<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');

if (isset($_GET['verify'])) {
    $id = (int)$_GET['verify'];

    $stmt = $pdo->prepare("
        UPDATE users
        SET organizer_status = 'approved',
            status = 'active',
            reviewed_by = ?,
            reviewed_at = NOW(),
            review_notes = ?
        WHERE id = ? AND role = 'organizer'
    ");
    $stmt->execute([
        (int)$_SESSION['user']['id'],
        'Organizer documents verified by admin.',
        $id
    ]);

    log_activity($pdo, (int)$_SESSION['user']['id'], 'Verify Organizer', 'Verified organizer account ID: ' . $id);
    header('Location: organizer_verification.php');
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];

    $stmt = $pdo->prepare("
        UPDATE users
        SET organizer_status = 'rejected',
            status = 'inactive',
            reviewed_by = ?,
            reviewed_at = NOW(),
            review_notes = ?
        WHERE id = ? AND role = 'organizer'
    ");
    $stmt->execute([
        (int)$_SESSION['user']['id'],
        'Organizer documents rejected by admin.',
        $id
    ]);

    log_activity($pdo, (int)$_SESSION['user']['id'], 'Reject Organizer', 'Rejected organizer account ID: ' . $id);
    header('Location: organizer_verification.php');
    exit;
}

$organizers = $pdo->query("
    SELECT 
        u.id,
        u.full_name,
        u.email,
        u.address,
        u.birthday,
        u.age,
        u.gender,
        u.marital_status,
        u.organizer_type,
        u.organizer_status,
        u.bir_document,
        u.business_permit,
        u.status,
        u.created_at,
        u.reviewed_at,
        u.review_notes
    FROM users u
    WHERE u.role = 'organizer'
    ORDER BY u.id DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4">
  <h2 class="mb-3">Organizer Verification</h2>

  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Organizer</th>
            <th>Details</th>
            <th>Documents</th>
            <th>Status</th>
            <th>Reviewed</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($organizers as $row): ?>
          <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td>
              <strong><?php echo e($row['full_name']); ?></strong><br>
              <small><?php echo e($row['email']); ?></small>
            </td>
            <td>
              <strong>Address:</strong> <?php echo e((string)$row['address']); ?><br>
              <strong>Birthday:</strong> <?php echo e((string)$row['birthday']); ?><br>
              <strong>Age:</strong> <?php echo e((string)$row['age']); ?><br>
              <strong>Gender:</strong> <?php echo e((string)$row['gender']); ?><br>
              <strong>Marital Status:</strong> <?php echo e((string)$row['marital_status']); ?><br>
              <strong>Organizer Type:</strong> <?php echo e((string)$row['organizer_type']); ?><br>
              <strong>Organizer Status:</strong> <?php echo e((string)$row['organizer_status']); ?>
            </td>
            <td>
              <?php if (!empty($row['bir_document'])): ?>
                <a href="../<?php echo e($row['bir_document']); ?>" target="_blank" class="btn btn-sm btn-outline-primary mb-1">View BIR</a><br>
              <?php else: ?>
                <span class="text-danger">No BIR uploaded</span><br>
              <?php endif; ?>

              <?php if (!empty($row['business_permit'])): ?>
                <a href="../<?php echo e($row['business_permit']); ?>" target="_blank" class="btn btn-sm btn-outline-success">View Permit</a>
              <?php else: ?>
                <span class="text-danger">No Business Permit uploaded</span>
              <?php endif; ?>
            </td>
            <td>
              <?php
                $badgeClass = 'bg-secondary';
                if ($row['status'] === 'pending') $badgeClass = 'bg-warning text-dark';
                elseif ($row['status'] === 'verified') $badgeClass = 'bg-success';
                elseif ($row['status'] === 'rejected') $badgeClass = 'bg-danger';
              ?>
              <span class="badge <?php echo $badgeClass; ?>">
                <?php echo e(ucfirst($row['status'])); ?>
              </span>
            </td>
            <td>
              <?php echo e((string)$row['reviewed_at']); ?><br>
              <small><?php echo e((string)$row['review_notes']); ?></small>
            </td>
            <td>
              <a class="btn btn-success btn-sm mb-1" href="?verify=<?php echo (int)$row['id']; ?>" onclick="return confirm('Verify this organizer?')">Verify</a>
              <a class="btn btn-danger btn-sm" href="?reject=<?php echo (int)$row['id']; ?>" onclick="return confirm('Reject this organizer?')">Reject</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>