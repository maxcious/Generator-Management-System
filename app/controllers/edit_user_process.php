<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$id = $_POST['id'];
$username = trim($_POST['username']);
$password = $_POST['password'] ?? '';
$role = $_POST['role'];
$status = $_POST['status'];

// Username uniqueness check (ignore current user)
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
$stmt->execute([$username, $id]);
if ($stmt->fetch()) {
    $_SESSION['error'] = "Username already taken by another user.";
    header("Location: ../../public/edit_user.php?id=" . urlencode($id));
    exit();
}

if ($password) {
    // Update everything including password
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ?, role = ?, status = ? WHERE id = ?");
    $stmt->execute([$username, $hashed, $role, $status, $id]);
} else {
    // Update without changing password
    $stmt = $pdo->prepare("UPDATE users SET username = ?, role = ?, status = ? WHERE id = ?");
    $stmt->execute([$username, $role, $status, $id]);
}

header("Location: ../../public/users.php");
exit();
?>