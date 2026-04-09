<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('organizer');

$userId = (int)$_SESSION['user']['id'];
$eventId = (int)($_GET['event_id'] ?? 0);

// Verify the event belongs to this organizer
$stmt = $pdo->prepare("SELECT title FROM events WHERE id = ? AND organizer_id = ?");
$stmt->execute([$eventId, $userId]);
$event = $stmt->fetch();

if (!$event) {
    die('Event not found or access denied.');
}

// Get join requests
$stmt = $pdo->prepare("
    SELECT ej.*, u.full_name, u.email
    FROM event_joins ej
    JOIN users u ON u.id = ej.client_id
    WHERE ej.event_id = ?
    ORDER BY ej.joined_at DESC
");
$stmt->execute([$eventId]);
$joins = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
    <h2 class="mb-3">Manage Join Requests - <?php echo htmlspecialchars($event['title']); ?></h2>
    <a href="my_events.php" class="btn btn-secondary mb-3">Back to My Events</a>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Client Name</th>
                        <th>Email</th>
                        <th>Joined At</th>
                        <th>Status</th>
                        <th>Comment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($joins as $join): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($join['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($join['email']); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($join['joined_at'])); ?></td>
                            <td>
                                <span class="badge bg-<?php
                                    echo $join['status'] === 'approved' ? 'success' :
                                         ($join['status'] === 'rejected' ? 'danger' : 'warning');
                                ?>">
                                    <?php echo ucfirst($join['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($join['organizer_comment'] ?? ''); ?></td>
                            <td>
                                <?php if ($join['status'] === 'pending'): ?>
                                    <button class="btn btn-sm btn-success" onclick="updateStatus(<?php echo $join['id']; ?>, 'approved')">Approve</button>
                                    <button class="btn btn-sm btn-danger" onclick="updateStatus(<?php echo $join['id']; ?>, 'rejected')">Reject</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for adding comments -->
<div class="modal fade" id="commentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Comment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="commentForm">
                    <input type="hidden" id="joinId" name="join_id">
                    <input type="hidden" id="newStatus" name="status">
                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment (optional)</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(joinId, status) {
    document.getElementById('joinId').value = joinId;
    document.getElementById('newStatus').value = status;
    document.getElementById('comment').value = '';
    new bootstrap.Modal(document.getElementById('commentModal')).show();
}

document.getElementById('commentForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    const response = await fetch('update_join_status.php', {
        method: 'POST',
        body: formData
    });

    if (response.ok) {
        location.reload();
    } else {
        alert('Error updating status');
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>