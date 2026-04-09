<?php $user = $_SESSION['user'] ?? null; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/hamuntu/index.php">HAMUNTU</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBarMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navBarMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="/hamuntu/<?php echo $user['role']; ?>/dashboard.php">Dashboard</a></li>
          <?php if ($user['role'] === 'organizer'): ?>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/organizer/create_event.php">Create Event</a></li>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/organizer/my_events.php">My Events</a></li>
          <?php endif; ?>
          <?php if ($user['role'] === 'client'): ?>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/client/events.php">Events</a></li>
          <?php endif; ?>
          <?php if ($user['role'] === 'organizer'): ?>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/client/events.php">Browse Events</a></li>
          <?php endif; ?>
          <?php if ($user['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/admin/users.php">Accounts</a></li>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/admin/approvals.php">Approvals</a></li>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/admin/logs.php">Logs</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="/hamuntu/chat/community_chat.php">Community Chat</a></li>
          <?php if ($user['role'] === 'client'): ?>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/chat/client_chat.php">Chat with Organizers</a></li>
          <?php endif; ?>
          <?php if ($user['role'] === 'organizer'): ?>
            <li class="nav-item"><a class="nav-link" href="/hamuntu/chat/organizer_chat.php">Chat with Clients</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <div class="d-flex gap-2 align-items-center text-white">
        <?php if ($user): ?>
          <span class="small">Hello, <?php echo htmlspecialchars($user['full_name']); ?></span>
          <a class="btn btn-light btn-sm" href="/hamuntu/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-light btn-sm" href="/hamuntu/index.php">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
