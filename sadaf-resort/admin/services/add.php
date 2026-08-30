<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../../includes/functions.php';

$conn = require __DIR__ . '/../../config/database.php';

$errors = [];
$success = '';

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

    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imagePath = uploadImage($_FILES['image'], __DIR__ . '/../../uploads/services');
        if ($imagePath === null) {
            $errors[] = 'Invalid image upload.';
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO services (title, description, icon, image, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $title, $description, $icon, $imagePath, $status);
        $stmt->execute();
        $success = 'Service added successfully.';
        $title = $description = $icon = '';
        $status = 'active';
        $_POST = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="mb-0">Add Service</h1>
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

    <?php if ($success !== ''): ?>
      <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= isset($_POST['title']) ? e($_POST['title']) : '' ?>" required />
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= isset($_POST['description']) ? e($_POST['description']) : '' ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Icon</label>
            <input type="text" name="icon" class="form-control" value="<?= isset($_POST['icon']) ? e($_POST['icon']) : '' ?>" placeholder="e.g. wifi" required />
          </div>

          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" />
          </div>

          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="active" <?= (($_POST['status'] ?? 'active') === 'active') ? 'selected' : '' ?>>Active</option>
              <option value="inactive" <?= (($_POST['status'] ?? 'active') === 'inactive') ? 'selected' : '' ?>>Inactive</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary">Save Service</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
