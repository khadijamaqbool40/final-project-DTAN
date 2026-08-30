<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../php/db.php';

$pdo = getDb();

$editId = (int)($_GET['edit'] ?? 0);
$editItem = null;
$errors = [];
$success = '';

if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $existing = $pdo->prepare('SELECT image FROM gallery WHERE id = ? LIMIT 1');
            $existing->execute([$id]);
            $row = $existing->fetch();

            if ($row && !empty($row['image'])) {
                deleteUploadedImage($row['image']);
            }

            $pdo->prepare('DELETE FROM gallery WHERE id = ?')->execute([$id]);
            $success = 'Gallery item deleted successfully.';
        }
    }

    if ($action === 'add' || $action === 'update') {
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? ''));
        $id = (int)($_POST['id'] ?? 0);

        if ($title === '') {
            $errors[] = 'Title is required.';
        }
        if ($category === '') {
            $errors[] = 'Category is required.';
        }

        $imagePath = $action === 'update' ? ($editItem['image'] ?? null) : null;

        if (!empty($_FILES['image']['name'])) {
            $uploaded = saveUploadedImage($_FILES['image'], __DIR__ . '/../uploads/gallery', $imagePath);
            if ($uploaded !== null) {
                $imagePath = $uploaded;
            } else {
                $errors[] = 'Image upload failed. Please use a valid JPG, PNG, or WEBP file under 2 MB.';
            }
        } elseif ($action === 'add') {
            $errors[] = 'Gallery image is required.';
        }

        if (empty($errors)) {
            if ($action === 'update' && $id > 0) {
                $stmt = $pdo->prepare('UPDATE gallery SET title = ?, category = ?, image = ? WHERE id = ?');
                $stmt->execute([$title, $category, $imagePath, $id]);
                $success = 'Gallery item updated successfully.';
                $editId = $id;
            } else {
                $stmt = $pdo->prepare('INSERT INTO gallery (title, image, category) VALUES (?, ?, ?)');
                $stmt->execute([$title, $imagePath, $category]);
                $success = 'Image added successfully.';
            }
        }
    }
}

if ($editId > 0 && $editItem === null) {
    $stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

$gallery = $pdo->query('SELECT * FROM gallery ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Gallery | Sadaf Resort</title>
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
            <a href="gallery.php" class="active"><i class="fa-solid fa-images me-2"></i> Gallery</a>
            <a href="messages.php"><i class="fa-solid fa-envelope me-2"></i> Messages</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
          </aside>
        </div>
        <div class="col-lg-9">
          <div class="admin-card">
            <h2 class="mb-4"><?= $editItem ? 'Edit Gallery Item' : 'Manage Gallery' ?></h2>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger"><?php foreach ($errors as $error): ?><div><?= htmlspecialchars($error) ?></div><?php endforeach; ?></div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
              <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="mb-4">
              <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'add' ?>" />
              <?php if ($editItem): ?>
                <input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>" />
              <?php endif; ?>
              <div class="row g-3">
                <div class="col-md-4"><input class="form-control" type="text" name="title" placeholder="Image title" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" required /></div>
                <div class="col-md-4"><input class="form-control" type="text" name="category" placeholder="Category" value="<?= htmlspecialchars($editItem['category'] ?? '') ?>" required /></div>
                <div class="col-md-4"><input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" /></div>
                <div class="col-12 d-flex gap-2">
                  <button class="btn btn-primary-custom" type="submit"><?= $editItem ? 'Update Image' : 'Add Image' ?></button>
                  <?php if ($editItem): ?>
                    <a href="gallery.php" class="btn btn-outline-secondary">Cancel</a>
                  <?php endif; ?>
                </div>
              </div>
            </form>

            <div class="row g-4">
              <?php foreach ($gallery as $item): ?>
                <div class="col-md-6 col-lg-4">
                  <div class="gallery-card">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" />
                    <div class="gallery-overlay"><?= htmlspecialchars($item['title']) ?></div>
                  </div>
                  <div class="mt-2 d-flex gap-2">
                    <a href="gallery.php?edit=<?= (int)$item['id'] ?>" class="btn btn-sm btn-warning flex-fill">Edit</a>
                    <form method="post" class="flex-fill" onsubmit="return confirm('Delete this image?');">
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="id" value="<?= (int)$item['id'] ?>" />
                      <button class="btn btn-sm btn-danger w-100" type="submit">Delete</button>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
