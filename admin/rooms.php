<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../php/db.php';

$pdo = getDb();

$editId = (int)($_GET['edit'] ?? 0);
$editRoom = null;
$errors = [];
$success = '';

if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editRoom = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $existing = $pdo->prepare('SELECT image FROM rooms WHERE id = ? LIMIT 1');
            $existing->execute([$id]);
            $row = $existing->fetch();

            if ($row && !empty($row['image'])) {
                deleteUploadedImage($row['image']);
            }

            $pdo->prepare('DELETE FROM rooms WHERE id = ?')->execute([$id]);
            $success = 'Room deleted successfully.';
        }
    }

    if ($action === 'add' || $action === 'update') {
        $roomName = trim((string)($_POST['room_name'] ?? ''));
        $price = (float)($_POST['price'] ?? 0);
        $capacity = (int)($_POST['capacity'] ?? 0);
        $description = trim((string)($_POST['description'] ?? ''));
        $status = in_array($_POST['status'] ?? 'available', ['available', 'booked', 'maintenance'], true) ? $_POST['status'] : 'available';
        $id = (int)($_POST['id'] ?? 0);

        if ($roomName === '') {
            $errors[] = 'Room name is required.';
        }
        if ($price <= 0) {
            $errors[] = 'Price must be greater than zero.';
        }
        if ($capacity <= 0) {
            $errors[] = 'Capacity must be greater than zero.';
        }
        if ($description === '') {
            $errors[] = 'Description is required.';
        }

        $imagePath = $action === 'update' ? ($editRoom['image'] ?? null) : null;

        if (!empty($_FILES['image']['name'])) {
            $uploaded = saveUploadedImage($_FILES['image'], __DIR__ . '/../uploads/rooms', $imagePath);
            if ($uploaded !== null) {
                $imagePath = $uploaded;
            } else {
                $errors[] = 'Image upload failed. Please use a valid JPG, PNG, or WEBP file under 2 MB.';
            }
        }

        if (empty($errors)) {
            if ($action === 'update' && $id > 0) {
                $stmt = $pdo->prepare('UPDATE rooms SET room_name = ?, description = ?, price = ?, capacity = ?, image = ?, status = ? WHERE id = ?');
                $stmt->execute([$roomName, $description, $price, $capacity, $imagePath, $status, $id]);
                $success = 'Room updated successfully.';
                $editId = $id;
                $editRoom = $pdo->prepare('SELECT * FROM rooms WHERE id = ? LIMIT 1')->execute([$id]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO rooms (room_name, description, price, capacity, image, status) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$roomName, $description, $price, $capacity, $imagePath, $status]);
                $success = 'Room added successfully.';
            }
        }
    }
}

if ($editId > 0 && $editRoom === null) {
    $stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editRoom = $stmt->fetch();
}

$rooms = $pdo->query('SELECT * FROM rooms ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Rooms | Sadaf Resort</title>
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
            <a href="rooms.php" class="active"><i class="fa-solid fa-bed me-2"></i> Rooms</a>
            <a href="gallery.php"><i class="fa-solid fa-images me-2"></i> Gallery</a>
            <a href="messages.php"><i class="fa-solid fa-envelope me-2"></i> Messages</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
          </aside>
        </div>
        <div class="col-lg-9">
          <div class="admin-card">
            <h2 class="mb-4"><?= $editRoom ? 'Edit Room' : 'Manage Rooms' ?></h2>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger"><?php foreach ($errors as $error): ?><div><?= htmlspecialchars($error) ?></div><?php endforeach; ?></div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
              <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="mb-4">
              <input type="hidden" name="action" value="<?= $editRoom ? 'update' : 'add' ?>" />
              <?php if ($editRoom): ?>
                <input type="hidden" name="id" value="<?= (int)$editRoom['id'] ?>" />
              <?php endif; ?>
              <div class="row g-3">
                <div class="col-md-4"><input class="form-control" type="text" name="room_name" placeholder="Room name" value="<?= htmlspecialchars($editRoom['room_name'] ?? '') ?>" required /></div>
                <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="price" placeholder="Price" value="<?= htmlspecialchars((string)($editRoom['price'] ?? '')) ?>" required /></div>
                <div class="col-md-2"><input class="form-control" type="number" name="capacity" placeholder="Capacity" value="<?= htmlspecialchars((string)($editRoom['capacity'] ?? '')) ?>" required /></div>
                <div class="col-md-2">
                  <select class="form-select" name="status">
                    <option value="available" <?= (($editRoom['status'] ?? 'available') === 'available' ? 'selected' : '') ?>>Available</option>
                    <option value="booked" <?= (($editRoom['status'] ?? 'available') === 'booked' ? 'selected' : '') ?>>Booked</option>
                    <option value="maintenance" <?= (($editRoom['status'] ?? 'available') === 'maintenance' ? 'selected' : '') ?>>Maintenance</option>
                  </select>
                </div>
                <div class="col-md-2"><input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" /></div>
                <div class="col-12"><textarea class="form-control" name="description" placeholder="Description" required><?= htmlspecialchars($editRoom['description'] ?? '') ?></textarea></div>
                <div class="col-12 d-flex gap-2">
                  <button class="btn btn-primary-custom" type="submit"><?= $editRoom ? 'Update Room' : 'Add Room' ?></button>
                  <?php if ($editRoom): ?>
                    <a href="rooms.php" class="btn btn-outline-secondary">Cancel</a>
                  <?php endif; ?>
                </div>
              </div>
            </form>

            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Room</th>
                    <th>Price</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rooms as $room): ?>
                    <tr>
                      <td><?= htmlspecialchars($room['room_name']) ?></td>
                      <td>PKR <?= number_format((float)$room['price'], 2) ?></td>
                      <td><?= htmlspecialchars((string)$room['capacity']) ?></td>
                      <td><?= htmlspecialchars($room['status']) ?></td>
                      <td class="d-flex gap-2">
                        <a href="rooms.php?edit=<?= (int)$room['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form method="post" onsubmit="return confirm('Delete this room?');">
                          <input type="hidden" name="action" value="delete" />
                          <input type="hidden" name="id" value="<?= (int)$room['id'] ?>" />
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
