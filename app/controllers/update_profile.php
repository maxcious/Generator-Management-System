<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$user_id = $_SESSION['user_id'];
$email = trim($_POST['email']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Invalid email address.';
    header('Location: ../../public/profile.php');
    exit();
}

// Update email
$stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
if ($stmt->execute([$email, $user_id])) {
    $_SESSION['success'] = 'Profile updated successfully!';
} else {
    $_SESSION['error'] = 'Failed to update profile.';
}
header('Location: ../../public/profile.php');
exit();