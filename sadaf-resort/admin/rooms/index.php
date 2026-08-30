<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Rooms</title>
</head>
<body>
  <h1>Manage Rooms</h1>
  <a href="add.php">Add Room</a> |
  <a href="../dashboard.php">Back to Dashboard</a>
</body>
</html>
