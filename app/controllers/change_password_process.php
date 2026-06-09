<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$user_id = $_SESSION['user_id'];
$current_password = $_POST['current_password'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

// Validation
if (strlen($new_password) < 6) {
    $_SESSION['error'] = "New password must be at least 6 characters.";
    header("Location: ../../public/change_password.php");
    exit();
}
if ($new_password !== $confirm_password) {
    $_SESSION['error'] = "New passwords do not match.";
    header("Location: ../../public/change_password.php");
    exit();
}

// Fetch current hash
$stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || !password_verify($current_password, $user['password'])) {
    $_SESSION['error'] = "Current password is incorrect.";
    header("Location: ../../public/change_password.php");
    exit();
}

// Update password
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
if ($stmt->execute([$new_hash, $user_id])) {
    $_SESSION['success'] = "Password updated successfully!";
} else {
    $_SESSION['error'] = "Error updating password. Please try again.";
}
header("Location: ../../public/change_password.php");
exit();