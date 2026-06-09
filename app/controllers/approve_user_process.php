<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$id = $_POST['id'];
$stmt = $pdo->prepare("UPDATE users SET status = 'approved' WHERE id = ?");
$stmt->execute([$id]);
header("Location: ../../public/users.php");
exit();
?>