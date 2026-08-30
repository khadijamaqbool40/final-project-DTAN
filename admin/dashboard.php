<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = getDbConnection();

    $stats = [
        'services' => (int) $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn(),
        'rooms' => (int) $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn(),
        'gallery' => (int) $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
        'messages' => (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn(),
    ];

    $recentMessages = $pdo->query(
        'SELECT id, name, email, subject, status, created_at FROM contacts ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

    $recentServices = $pdo->query(
        'SELECT id, title, status, created_at FROM services ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();
} catch (Throwable $e) {
    $stats = [
        'services' => 0,
        'rooms' => 0,
        'gallery' => 0,
        'messages' => 0,
    ];
    $recentMessages = [];
    $recentServices = [];
}

$adminName = $_SESSION['admin_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | Sadaf Resort</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    body {
      background: #f4f7fb;
      color: #1f2937;
    }
    .sidebar {
      background: #0f172a;
      min-height: 100vh;
      color: #fff;
    }
    .sidebar .brand {
      padding: 1.5rem 1.25rem;
      border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .nav-link {
      color: rgba(255,255,255,0.8);
      border-radius: 10px;
      margin: 0.2rem 0.75rem;
      padding: 0.8rem 1rem;
      transition: all 0.2s ease;
    }
    .nav-link:hover,
    .nav-link.active {
      background: rgba(255,255,255,0.08);
      color: #fff;
    }
    .topbar {
      background: #fff;
      border-bottom: 1px solid #e5e7eb;
      padding: 1rem 1.5rem;
    }
    .stat-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      padding: 1.4rem 1.2rem;
      box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }
    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      color: #fff;
    }
    .bg-service { background: #3b82f6; }
    .bg-room { background: #10b981; }
    .bg-gallery { background: #8b5cf6; }
    .bg-message { background: #f59e0b; }
    .card-panel {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }
    .table th,
    .table td {
      vertical-align: middle;
    }
    .quick-btn {
      border-radius: 12px;
      padding: 0.9rem 1rem;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 60px;
    }
  </style>
</head>
<body>
  <div class="container-fluid p-0">
    <div class="row g-0">
      <aside class="col-md-3 col-lg-2 sidebar">
        <div class="brand">
          <h4 class="mb-0"><i class="fa-solid fa-hotel me-2"></i>Sadaf Resort</h4>
        </div>

        <nav class="pt-3">
          <a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
          <a class="nav-link" href="services.php"><i class="fa-solid fa-concierge-bell me-2"></i>Services</a>
          <a class="nav-link" href="rooms.php"><i class="fa-solid fa-bed me-2"></i>Rooms</a>
          <a class="nav-link" href="gallery.php"><i class="fa-solid fa-images me-2"></i>Gallery</a>
          <a class="nav-link" href="messages.php"><i class="fa-solid fa-envelope me-2"></i>Messages</a>
          <a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
        </nav>
      </aside>

      <main class="col-md-9 col-lg-10">
        <div class="topbar d-flex justify-content-between align-items-center">
          <div>
            <h4 class="mb-0">Welcome, <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?></h4>
          </div>
          <div class="d-flex align-items-center gap-2">
            <a href="../index.html" class="btn btn-outline-dark btn-sm" target="_blank">
              <i class="fa-solid fa-globe me-1"></i> View Site
            </a>
            <a href="logout.php" class="btn btn-dark btn-sm">
              <i class="fa-solid fa-power-off me-1"></i> Logout
            </a>
          </div>
        </div>

        <div class="p-4">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <div>
              <h2 class="mb-1">Dashboard Overview</h2>
              <p class="text-muted mb-0">Manage your resort content and guest inquiries from one place.</p>
            </div>
          </div>

          <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
              <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                  <p class="text-muted mb-1">Total Services</p>
                  <h3 class="mb-0"><?= $stats['services'] ?></h3>
                </div>
                <div class="stat-icon bg-service">
                  <i class="fa-solid fa-concierge-bell"></i>
                </div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                  <p class="text-muted mb-1">Total Rooms</p>
                  <h3 class="mb-0"><?= $stats['rooms'] ?></h3>
                </div>
                <div class="stat-icon bg-room">
                  <i class="fa-solid fa-bed"></i>
                </div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                  <p class="text-muted mb-1">Total Gallery Images</p>
                  <h3 class="mb-0"><?= $stats['gallery'] ?></h3>
                </div>
                <div class="stat-icon bg-gallery">
                  <i class="fa-solid fa-images"></i>
                </div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                  <p class="text-muted mb-1">Total Contact Messages</p>
                  <h3 class="mb-0"><?= $stats['messages'] ?></h3>
                </div>
                <div class="stat-icon bg-message">
                  <i class="fa-solid fa-envelope"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-4 mb-4">
            <div class="col-md-3">
              <a href="services.php" class="quick-btn btn btn-primary w-100"><i class="fa-solid fa-concierge-bell me-2"></i>Manage Services</a>
            </div>
            <div class="col-md-3">
              <a href="rooms.php" class="quick-btn btn btn-success w-100"><i class="fa-solid fa-bed me-2"></i>Manage Rooms</a>
            </div>
            <div class="col-md-3">
              <a href="gallery.php" class="quick-btn btn btn-info text-white w-100"><i class="fa-solid fa-images me-2"></i>Manage Gallery</a>
            </div>
            <div class="col-md-3">
              <a href="messages.php" class="quick-btn btn btn-warning text-white w-100"><i class="fa-solid fa-envelope me-2"></i>Messages</a>
            </div>
          </div>

          <div class="row g-4">
            <div class="col-lg-6">
              <div class="card-panel p-4">
                <h5 class="mb-3">Recent Services</h5>
                <div class="table-responsive">
                  <table class="table table-borderless align-middle mb-0">
                    <thead>
                      <tr><th>Title</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                      <?php foreach ($recentServices as $service): ?>
                        <tr>
                          <td><?= htmlspecialchars($service['title']) ?></td>
                          <td><span class="badge bg-<?= $service['status'] === 'active' ? 'success' : 'secondary' ?>"><?= htmlspecialchars($service['status']) ?></span></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="card-panel p-4">
                <h5 class="mb-3">Recent Messages</h5>
                <div class="table-responsive">
                  <table class="table table-borderless align-middle mb-0">
                    <thead>
                      <tr><th>Name</th><th>Subject</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                      <?php foreach ($recentMessages as $message): ?>
                        <tr>
                          <td><?= htmlspecialchars($message['name']) ?></td>
                          <td><?= htmlspecialchars($message['subject']) ?></td>
                          <td><span class="badge bg-<?= $message['status'] === 'read' ? 'primary' : ($message['status'] === 'replied' ? 'info' : 'warning') ?>"><?= htmlspecialchars($message['status']) ?></span></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          </div>

          <div class="row g-4">
            <div class="col-lg-7">
              <div class="card-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="mb-0">Recent Messages</h5>
                  <a href="messages.php" class="btn btn-sm btn-outline-primary">View all</a>
                </div>

                <?php if (empty($recentMessages)): ?>
                  <p class="text-muted mb-0">No contact messages yet.</p>
                <?php else: ?>
                  <div class="table-responsive">
                    <table class="table table-hover mb-0">
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Subject</th>
                          <th>Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($recentMessages as $message): ?>
                          <tr>
                            <td><?= htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($message['subject'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(date('d M Y', strtotime($message['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="card-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="mb-0">Recent Services</h5>
                </div>

                <?php if (empty($recentServices)): ?>
                  <p class="text-muted mb-0">No services added yet.</p>
                <?php else: ?>
                  <div class="list-group list-group-flush">
                    <?php foreach ($recentServices as $service): ?>
                      <div class="list-group-item px-0 py-3 border-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                          <div>
                            <h6 class="mb-1"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h6>
                            <small class="text-muted"><?= htmlspecialchars(date('d M Y', strtotime($service['created_at'])), ENT_QUOTES, 'UTF-8') ?></small>
                          </div>
                          <span class="badge <?= strtolower($service['status']) === 'active' ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                            <?= htmlspecialchars($service['status'], ENT_QUOTES, 'UTF-8') ?>
                          </span>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
