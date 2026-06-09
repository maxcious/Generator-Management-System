<?php
session_start();
require_once '../../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    if ($user['status'] !== 'approved') {
        $_SESSION['error'] = "Account pending approval by admin.";
        header("Location: ../../public/login.php");
        exit();
    }
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header("Location: ../../public/dashboard.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid credentials";
    header("Location: ../../public/login.php");
    exit();
}
?>