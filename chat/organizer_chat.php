<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('organizer');

$userId = (int)$_SESSION['user']['id'];
$clientId = isset($_GET['client_id']) ? (int)$_GET['client_id'] : null;

// Get list of clients who have messaged this organizer
$clients = $pdo->query("
    SELECT DISTINCT u.id, u.full_name
    FROM users u
    JOIN private_messages pm ON (pm.sender_id = u.id OR pm.recipient_id = u.id)
    WHERE u.role = 'client' AND (pm.sender_id = {$userId} OR pm.recipient_id = {$userId})
    ORDER BY u.full_name
")->fetchAll();

$chatMessages = [];
if ($clientId) {
    // Verify the client exists
    $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE id = ? AND role = 'client'");
    $stmt->execute([$clientId]);
    $client = $stmt->fetch();
    if (!$client) {
        header('Location: organizer_chat.php');
        exit;
    }

    // Get chat messages between this organizer and the client
    $stmt = $pdo->prepare("
        SELECT pm.*, u.full_name as sender_name
        FROM private_messages pm
        JOIN users u ON u.id = pm.sender_id
        WHERE (pm.sender_id = ? AND pm.recipient_id = ?) OR (pm.sender_id = ? AND pm.recipient_id = ?)
        ORDER BY pm.created_at ASC
    ");
    $stmt->execute([$userId, $clientId, $clientId, $userId]);
    $chatMessages = $stmt->fetchAll();
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
    <h2 class="mb-4">Chat with Clients</h2>

    <?php if (!$clientId): ?>
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Clients with Active Chats</h5>
                        <?php if (empty($clients)): ?>
                            <p class="text-muted">No active chats yet.</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($clients as $client): ?>
                                    <a href="?client_id=<?php echo $client['id']; ?>" class="list-group-item list-group-item-action">
                                        <?php echo htmlspecialchars($client['full_name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5>Chat with <?php echo htmlspecialchars($client['full_name']); ?></h5>
                        <a href="organizer_chat.php" class="btn btn-sm btn-secondary">Back to Clients</a>
                    </div>
                    <div class="card-body">
                        <div id="chat-box" class="chat-box mb-3" style="height: 400px; overflow-y: auto; border: 1px solid #ddd; padding: 10px;">
                            <?php foreach ($chatMessages as $msg): ?>
                                <div class="mb-2 <?php echo $msg['sender_id'] == $userId ? 'text-end' : ''; ?>">
                                    <strong><?php echo htmlspecialchars($msg['sender_name']); ?>:</strong>
                                    <?php echo htmlspecialchars($msg['message']); ?>
                                    <small class="text-muted"><?php echo date('M d, H:i', strtotime($msg['created_at'])); ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <form id="chat-form">
                            <input type="hidden" name="recipient_id" value="<?php echo $clientId; ?>">
                            <div class="input-group">
                                <input type="text" name="message" id="message" class="form-control" placeholder="Type your message" required>
                                <button class="btn btn-primary" type="submit">Send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
async function loadMessages() {
    if (!<?php echo $clientId ? 'true' : 'false'; ?>) return;
    const response = await fetch('fetch_organizer_messages.php?client_id=<?php echo $clientId; ?>');
    const messages = await response.text();
    document.getElementById('chat-box').innerHTML = messages;
    document.getElementById('chat-box').scrollTop = document.getElementById('chat-box').scrollHeight;
}

document.getElementById('chat-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = new FormData(this);
    await fetch('send_organizer_message.php', { method: 'POST', body: form });
    document.getElementById('message').value = '';
    loadMessages();
});

// Auto refresh messages every 5 seconds
setInterval(loadMessages, 5000);
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>