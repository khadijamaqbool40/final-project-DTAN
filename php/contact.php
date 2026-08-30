<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../php/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../contact.html');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $phone === '' || $subject === '' || $message === '') {
    redirect('../contact.html?status=error');
}

try {
    $pdo = getDb();
    $stmt = $pdo->prepare('INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, $email, $phone, $subject, $message]);

    redirect('../contact.html?status=success');
} catch (Exception $e) {
    redirect('../contact.html?status=error');
}
