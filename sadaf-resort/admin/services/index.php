<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../../config/database.php';

$conn = require __DIR__ . '/../../config/database.php';

$result = $conn->query('SELECT * FROM services ORDER BY created_at DESC');
$services = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="mb-0">Manage Services</h1>
      <div>
        <a href="add.php" class="btn btn-primary">Add Service</a>
        <a href="../dashboard.php" class="btn btn-outline-secondary ms-2">Dashboard</a>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Icon</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($services)): ?>
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">No services found.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($services as $service): ?>
                  <tr>
                    <td>
                      <?php if (!empty($service['image'])): ?>
                        <img src="../../<?= e($service['image']) ?>" alt="<?= e($service['title']) ?>" width="80" height="60" style="object-fit:cover; border-radius:8px;" />
                      <?php else: ?>
                        <span class="text-muted">No image</span>
                      <?php endif; ?>
                    </td>
                    <td><?= e($service['title']) ?></td>
                    <td><?= e($service['icon']) ?></td>
                    <td>
                      <span class="badge <?= $service['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                        <?= e($service['status']) ?>
                      </span>
                    </td>
                    <td>
                      <a href="edit.php?id=<?= (int)$service['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                      <a href="delete.php?id=<?= (int)$service['id'] ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Delete this service?');">Delete</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
