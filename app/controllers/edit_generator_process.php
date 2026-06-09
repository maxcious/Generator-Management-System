<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$model = $_POST['model'];
$capacity = $_POST['capacity'];
$price = $_POST['price'];
$fuel_type = $_POST['fuel_type'];
$status = $_POST['status'];

$stmt = $pdo->prepare("SELECT image FROM generators WHERE id = ?");
$stmt->execute([$id]);
$existing = $stmt->fetch();
$image_filename = $existing['image'];

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../../public/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $tmp_name = $_FILES['image']['tmp_name'];
    $original_name = basename($_FILES['image']['name']);
    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($ext, $allowed)) {
        $unique_name = uniqid('gen_', true) . '.' . $ext;
        $target_path = $upload_dir . $unique_name;
        if (move_uploaded_file($tmp_name, $target_path)) {
            if ($image_filename && file_exists($upload_dir . $image_filename)) {
                @unlink($upload_dir . $image_filename);
            }
            $image_filename = $unique_name;
        }
    }
}

$stmt = $pdo->prepare("UPDATE generators SET name = ?, model = ?, capacity = ?, price = ?, fuel_type = ?, status = ?, image = ? WHERE id = ?");
try {
    $stmt->execute([$name, $model, $capacity, $price, $fuel_type, $status, $image_filename, $id]);
    header("Location: ../../public/generators.php");
    exit();
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>