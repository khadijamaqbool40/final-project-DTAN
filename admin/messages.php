<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../php/db.php';

$pdo = getDb();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        $pdo->prepare('DELETE FROM contacts WHERE id = ?')->execute([$id]);
    }

    if ($action === 'toggle_status' && $id > 0) {
        $status = $_POST['status'] ?? 'new';
        if (!in_array($status, ['new', 'read', 'replied'], true)) {
            $status = 'new';
        }
        $pdo->prepare('UPDATE contacts SET status = ? WHERE id = ?')->execute([$status, $id]);
    }
}

$messages = $pdo->query('SELECT * FROM contacts ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Messages | Sadaf Resort</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <div class="admin-layout">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-3">
          <aside class="admin-sidebar">
            <h4 class="mb-4">Sadaf Admin</h4>
            <a href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
            <a href="services.php"><i class="fa-solid fa-concierge-bell me-2"></i> Services</a>
            <a href="rooms.php"><i class="fa-solid fa-bed me-2"></i> Rooms</a>
            <a href="gallery.php"><i class="fa-solid fa-images me-2"></i> Gallery</a>
            <a href="messages.php" class="active"><i class="fa-solid fa-envelope me-2"></i> Messages</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
          </aside>
        </div>
        <div class="col-lg-9">
          <div class="admin-card">
            <h2 class="mb-4">Contact Messages</h2>
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Message</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($messages as $message): ?>
                    <tr>
                      <td><?= htmlspecialchars($message['name']) ?></td>
                      <td><?= htmlspecialchars($message['email']) ?></td>
                      <td><?= htmlspecialchars($message['phone']) ?></td>
                      <td><?= htmlspecialchars($message['subject']) ?></td>
                      <td>
                        <span class="badge bg-<?= $message['status'] === 'read' ? 'primary' : ($message['status'] === 'replied' ? 'info' : 'warning') ?>"><?= htmlspecialchars($message['status']) ?></span>
                      </td>
                      <td><?= htmlspecialchars($message['message']) ?></td>
                      <td>
                        <div class="d-flex flex-column gap-2">
                          <form method="post">
                            <input type="hidden" name="action" value="toggle_status" />
                            <input type="hidden" name="id" value="<?= (int)$message['id'] ?>" />
                            <input type="hidden" name="status" value="<?= $message['status'] === 'read' ? 'new' : 'read' ?>" />
                            <button class="btn btn-sm btn-secondary w-100" type="submit"><?= $message['status'] === 'read' ? 'Mark unread' : 'Mark read' ?></button>
                          </form>
                          <form method="post" onsubmit="return confirm('Delete this message?');">
                            <input type="hidden" name="action" value="delete" />
                            <input type="hidden" name="id" value="<?= (int)$message['id'] ?>" />
                            <button class="btn btn-sm btn-danger w-100" type="submit">Delete</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
