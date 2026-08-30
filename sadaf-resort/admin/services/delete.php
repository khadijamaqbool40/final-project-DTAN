<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../config/database.php';

$conn = require __DIR__ . '/../../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare('SELECT image FROM services WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();

    if ($service && !empty($service['image'])) {
        deleteUploadedImage($service['image']);
    }

    $deleteStmt = $conn->prepare('DELETE FROM services WHERE id = ?');
    $deleteStmt->bind_param('i', $id);
    $deleteStmt->execute();
}

header('Location: index.php');
exit;
