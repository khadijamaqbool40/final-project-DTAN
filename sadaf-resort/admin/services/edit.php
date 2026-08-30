<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../../includes/functions.php';

$conn = require __DIR__ . '/../../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM services WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon = trim($_POST['icon'] ?? '');
    $status = $_POST['status'] ?? 'active';

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if ($icon === '') {
        $errors[] = 'Icon is required.';
    }
    if (!in_array($status, ['active', 'inactive'], true)) {
        $status = 'active';
    }

    $imagePath = $service['image'];
    if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
        $uploaded = saveUploadedImage($_FILES['image'], __DIR__ . '/../../uploads/services', $imagePath);
        if ($uploaded !== null) {
            $imagePath = $uploaded;
        } else {
            $errors[] = 'Invalid image upload.';
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE services SET title = ?, description = ?, icon = ?, image = ?, status = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $title, $description, $icon, $imagePath, $status, $id);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="mb-0">Edit Service</h1>
      <a href="index.php" class="btn btn-outline-secondary">Back</a>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= e($_POST['title'] ?? $service['title']) ?>" required />
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= e($_POST['description'] ?? $service['description']) ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Icon</label>
            <input type="text" name="icon" class="form-control" value="<?= e($_POST['icon'] ?? $service['icon']) ?>" required />
          </div>

          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" />
            <?php if (!empty($service['image'])): ?>
              <div class="mt-2">
                <img src="../../<?= e($service['image']) ?>" alt="Current image" width="120" style="border-radius:8px;" />
              </div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="active" <?= (($service['status'] ?? 'active') === 'active' ? 'selected' : '') ?>>Active</option>
              <option value="inactive" <?= (($service['status'] ?? 'active') === 'inactive' ? 'selected' : '') ?>>Inactive</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary">Update Service</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
