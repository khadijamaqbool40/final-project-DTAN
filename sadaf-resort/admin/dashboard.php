<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
</head>
<body>
  <h1>Admin Dashboard</h1>
  <p>Welcome to the Sadaf Resort admin panel.</p>
  <ul>
    <li><a href="services/index.php">Manage Services</a></li>
    <li><a href="rooms/index.php">Manage Rooms</a></li>
    <li><a href="gallery/index.php">Manage Gallery</a></li>
    <li><a href="messages/index.php">Messages</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</body>
</html>
