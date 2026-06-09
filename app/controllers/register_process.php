<?php
session_start();
require_once '../../config/db.php';

$username = trim($_POST['username']);
$password = $_POST['password'];

if (strlen($username) < 3 || strlen($password) < 4) {
    $_SESSION['error'] = "Username must be at least 3 chars and password at least 4 chars.";
    header("Location: ../../public/register.php");
    exit();
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    $_SESSION['error'] = "Username already exists.";
    header("Location: ../../public/register.php");
    exit();
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, 'user', 'pending')");
$stmt->execute([$username, $hashed]);

$_SESSION['error'] = "Registration successful! Await admin approval.";
header("Location: ../../public/login.php");
exit();
?>