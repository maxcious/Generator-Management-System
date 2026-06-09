<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$hire_id = $_POST['hire_id'] ?? null;

if ($hire_id) {
    // Get the hire to find the generator_id
    $stmt = $pdo->prepare("SELECT generator_id FROM hires WHERE id = ?");
    $stmt->execute([$hire_id]);
    $hire = $stmt->fetch();

    if ($hire) {
        // Mark hire as returned
        $pdo->prepare("UPDATE hires SET status = 'returned' WHERE id = ?")->execute([$hire_id]);
        // Mark generator as available
        $pdo->prepare("UPDATE generators SET status = 'available' WHERE id = ?")->execute([$hire['generator_id']]);
    }
}
header("Location: ../../public/hires.php");
exit();
?>