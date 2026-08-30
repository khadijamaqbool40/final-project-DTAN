<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../php/db.php';

$pdo = getDb();

$editId = (int)($_GET['edit'] ?? 0);
$editService = null;
$errors = [];
$success = '';

if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editService = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $existing = $pdo->prepare('SELECT image FROM services WHERE id = ? LIMIT 1');
            $existing->execute([$id]);
            $row = $existing->fetch();

            if ($row && !empty($row['image'])) {
                deleteUploadedImage($row['image']);
            }

            $pdo->prepare('DELETE FROM services WHERE id = ?')->execute([$id]);
            $success = 'Service deleted successfully.';
        }
    }

    if ($action === 'add' || $action === 'update') {
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $icon = trim((string)($_POST['icon'] ?? ''));
        $status = in_array($_POST['status'] ?? 'active', ['active', 'inactive'], true) ? $_POST['status'] : 'active';
        $id = (int)($_POST['id'] ?? 0);

        if ($title === '') {
            $errors[] = 'Service title is required.';
        }
        if ($description === '') {
            $errors[] = 'Description is required.';
        }
        if ($icon === '') {
            $errors[] = 'Icon is required.';
        }

        $imagePath = $action === 'update' ? ($editService['image'] ?? null) : null;

        if (!empty($_FILES['image']['name'])) {
            $uploaded = saveUploadedImage($_FILES['image'], __DIR__ . '/../uploads/services', $imagePath);
            if ($uploaded !== null) {
                $imagePath = $uploaded;
            } else {
                $errors[] = 'Image upload failed. Please use a valid JPG, PNG, or WEBP file under 2 MB.';
            }
        }

        if (empty($errors)) {
            if ($action === 'update' && $id > 0) {
                $stmt = $pdo->prepare('UPDATE services SET title = ?, description = ?, icon = ?, image = ?, status = ? WHERE id = ?');
                $stmt->execute([$title, $description, $icon, $imagePath, $status, $id]);
                $success = 'Service updated successfully.';
                $editId = $id;
                $editService = $pdo->prepare('SELECT * FROM services WHERE id = ? LIMIT 1');
                $editService->execute([$id]);
                $editService = $editService->fetch();
            } else {
                $stmt = $pdo->prepare('INSERT INTO services (title, description, icon, image, status) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$title, $description, $icon, $imagePath, $status]);
                $success = 'Service added successfully.';
            }
        }
    }
}

if ($editId > 0 && $editService === null) {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editService = $stmt->fetch();
}

$services = $pdo->query('SELECT * FROM services ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Services | Sadaf Resort</title>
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
            <a href="services.php" class="active"><i class="fa-solid fa-concierge-bell me-2"></i> Services</a>
            <a href="rooms.php"><i class="fa-solid fa-bed me-2"></i> Rooms</a>
            <a href="gallery.php"><i class="fa-solid fa-images me-2"></i> Gallery</a>
            <a href="messages.php"><i class="fa-solid fa-envelope me-2"></i> Messages</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
          </aside>
        </div>
        <div class="col-lg-9">
          <div class="admin-card">
            <h2 class="mb-4"><?= $editService ? 'Edit Service' : 'Manage Services' ?></h2>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger"><?php foreach ($errors as $error): ?><div><?= htmlspecialchars($error) ?></div><?php endforeach; ?></div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
              <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="mb-4">
              <input type="hidden" name="action" value="<?= $editService ? 'update' : 'add' ?>" />
              <?php if ($editService): ?>
                <input type="hidden" name="id" value="<?= (int)$editService['id'] ?>" />
              <?php endif; ?>
              <div class="row g-3">
                <div class="col-md-4"><input class="form-control" type="text" name="title" placeholder="Service title" value="<?= htmlspecialchars($editService['title'] ?? '') ?>" required /></div>
                <div class="col-md-3"><input class="form-control" type="text" name="icon" placeholder="Icon key" value="<?= htmlspecialchars($editService['icon'] ?? '') ?>" required /></div>
                <div class="col-md-3">
                  <select class="form-select" name="status">
                    <option value="active" <?= (($editService['status'] ?? 'active') === 'active' ? 'selected' : '') ?>>Active</option>
                    <option value="inactive" <?= (($editService['status'] ?? 'active') === 'inactive' ? 'selected' : '') ?>>Inactive</option>
                  </select>
                </div>
                <div class="col-md-2"><input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" /></div>
                <div class="col-12"><textarea class="form-control" name="description" placeholder="Description" required><?= htmlspecialchars($editService['description'] ?? '') ?></textarea></div>
                <div class="col-12 d-flex gap-2">
                  <button class="btn btn-primary-custom" type="submit"><?= $editService ? 'Update Service' : 'Add Service' ?></button>
                  <?php if ($editService): ?>
                    <a href="services.php" class="btn btn-outline-secondary">Cancel</a>
                  <?php endif; ?>
                </div>
              </div>
            </form>

            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Icon</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($services as $service): ?>
                    <tr>
                      <td><?= htmlspecialchars($service['title']) ?></td>
                      <td><?= htmlspecialchars($service['icon']) ?></td>
                      <td><?= htmlspecialchars($service['status']) ?></td>
                      <td class="d-flex gap-2">
                        <a href="services.php?edit=<?= (int)$service['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form method="post" onsubmit="return confirm('Delete this service?');">
                          <input type="hidden" name="action" value="delete" />
                          <input type="hidden" name="id" value="<?= (int)$service['id'] ?>" />
                          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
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
