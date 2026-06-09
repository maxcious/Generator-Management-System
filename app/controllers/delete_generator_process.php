<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$id = $_POST['id'] ?? null;
if ($id) {
    // Find and delete image file
    $stmt = $pdo->prepare("SELECT image FROM generators WHERE id = ?");
    $stmt->execute([$id]);
    $gen = $stmt->fetch();
    if ($gen && $gen['image']) {
        $img_path = '../../public/uploads/' . $gen['image'];
        if (file_exists($img_path)) {
            @unlink($img_path);
        }
    }
    // Delete from DB
    $stmt = $pdo->prepare("DELETE FROM generators WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: ../../public/generators.php");
exit();
?>