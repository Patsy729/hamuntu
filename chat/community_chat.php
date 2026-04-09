<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if (!is_logged_in()) {
    header('Location: /hamuntu/index.php');
    exit;
}
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card shadow-sm"><div class="card-body">
        <h3>Community Chat</h3>
        <div id="chat-box" class="chat-box mb-3"></div>
        <form id="chat-form">
          <div class="input-group">
            <input type="text" name="message" id="message" class="form-control" placeholder="Type your message" required>
            <button class="btn btn-primary" type="submit">Send</button>
          </div>
        </form>
      </div></div>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm"><div class="card-body">
        <h4>AI Support</h4>
        <form id="ai-form" class="mb-3">
          <textarea class="form-control mb-2" id="ai-question" rows="4" placeholder="Ask about joining, creating, or viewing events"></textarea>
          <button class="btn btn-success btn-sm" type="submit">Ask AI</button>
        </form>
        <div id="ai-reply" class="small"></div>
      </div></div>
    </div>
  </div>
</div>
<script>
async function loadMessages() {
  const response = await fetch('fetch_messages.php');
  document.getElementById('chat-box').innerHTML = await response.text();
}

document.getElementById('chat-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const form = new FormData(this);
  await fetch('send_message.php', { method: 'POST', body: form });
  document.getElementById('message').value = '';
  loadMessages();
});

document.getElementById('ai-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const form = new FormData();
  form.append('question', document.getElementById('ai-question').value);
  const response = await fetch('ai_assistant.php', { method: 'POST', body: form });
  const data = await response.json();
  document.getElementById('ai-reply').textContent = data.reply || 'No reply.';
});

loadMessages();
setInterval(loadMessages, 3000);
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
